<?php
/**
 * High-Efficiency Quiz Leaderboard API (Hostinger MySQL primary + local JSON fallback).
 *
 * Load & Concurrency Optimizations:
 *  - Zero DDL queries on normal requests (auto-creates tables only on SQLSTATE 42S02).
 *  - 10-second micro-cache for the public Top 10 + player count snapshot.
 *  - Batch solve endpoint (`action=record_batch`) with atomic incremental counters (no COUNT/SUM scans).
 *  - Optional `lite=1` flag skips Top 10 query during mid-round saves.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$storePath     = dirname(__DIR__) . '/article/JSON/QuizLeaderboard.json';
$topCachePath  = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 't2t_quiz_top10_cache.json';

function t2t_lb_valid_decks(): array {
    return ['quick', 'kdrama2026', 'revenge', 'classics', 'kpop', 'hard'];
}

function t2t_lb_is_valid_qid(string $qid): bool {
    return (bool) preg_match('/^(?:qk_[1-5]|(?:k26|rev|cls|kp|hd)_(?:[1-9]|10))$/', $qid);
}

function t2t_lb_clean_username(string $name): string {
    return (string) preg_replace('/\s+/', ' ', trim($name));
}

function t2t_lb_valid_username(string $name): bool {
    $len = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
    if ($len < 2 || $len > 20) {
        return false;
    }
    return (bool) preg_match('/^[A-Za-z0-9][A-Za-z0-9 _.\-]{1,19}$/', $name);
}

function t2t_lb_clean_token(string $tok): string {
    $tok = preg_replace('/[^A-Za-z0-9_\-]/', '', trim($tok));
    return strlen($tok) >= 12 ? substr($tok, 0, 64) : '';
}

function t2t_lb_invalidate_top_cache(string $cachePath): void {
    if (is_file($cachePath)) {
        @unlink($cachePath);
    }
}

function t2t_lb_ensure_tables(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `quiz_players` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `username_key` VARCHAR(64) NOT NULL,
            `username` VARCHAR(32) NOT NULL,
            `email` VARCHAR(150) NOT NULL DEFAULT '',
            `token_hash` CHAR(64) NOT NULL,
            `solved_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
            `correct_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
            `best_streak` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
            `completed_decks` TEXT NULL,
            `created_at` INT UNSIGNED NOT NULL,
            `updated_at` INT UNSIGNED NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_username_key` (`username_key`),
            UNIQUE KEY `uniq_token_hash` (`token_hash`),
            KEY `idx_leaderboard_rank` (`solved_count`, `correct_count`, `best_streak`, `updated_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `quiz_solves` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `player_id` INT UNSIGNED NOT NULL,
            `question_id` VARCHAR(32) NOT NULL,
            `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
            `solved_at` INT UNSIGNED NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_player_question` (`player_id`, `question_id`),
            CONSTRAINT `fk_quiz_solves_player`
                FOREIGN KEY (`player_id`) REFERENCES `quiz_players` (`id`)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
}

function t2t_lb_mysql_top_snapshot(PDO $pdo, string $cachePath): array {
    if (is_file($cachePath) && (time() - (int) @filemtime($cachePath)) < 10) {
        $raw = @file_get_contents($cachePath);
        if ($raw !== false) {
            $cached = json_decode($raw, true);
            if (is_array($cached) && isset($cached['leaderboard'])) {
                return $cached;
            }
        }
    }

    $totalPlayers = (int) $pdo->query("SELECT COUNT(*) FROM `quiz_players`")->fetchColumn();
    $topStmt = $pdo->query("
        SELECT `username`, `solved_count`, `correct_count`, `best_streak`, `token_hash`
        FROM `quiz_players`
        ORDER BY `solved_count` DESC, `correct_count` DESC, `best_streak` DESC, `updated_at` ASC
        LIMIT 10
    ");

    $top = [];
    $rankCounter = 0;
    foreach ($topStmt->fetchAll() as $r) {
        $rankCounter++;
        $solved = (int) $r['solved_count'];
        $corr   = (int) $r['correct_count'];
        $top[]  = [
            'rank'       => $rankCounter,
            'username'   => (string) $r['username'],
            'solved'     => $solved,
            'correct'    => $corr,
            'accuracy'   => $solved > 0 ? (int) round(($corr / $solved) * 100) : 0,
            'bestStreak' => (int) $r['best_streak'],
            'th'         => (string) $r['token_hash'],
        ];
    }

    $snap = ['totalPlayers' => $totalPlayers, 'leaderboard' => $top];
    @file_put_contents($cachePath, json_encode($snap), LOCK_EX);
    return $snap;
}

function t2t_lb_mysql_me(PDO $pdo, string $tokenHash): array {
    if ($tokenHash === '') {
        return [null, null];
    }

    $meStmt = $pdo->prepare("
        SELECT `username`, `email`, `solved_count`, `correct_count`, `best_streak`, `completed_decks`, `updated_at`
        FROM `quiz_players`
        WHERE `token_hash` = :th
        LIMIT 1
    ");
    $meStmt->execute([':th' => $tokenHash]);
    $p = $meStmt->fetch();
    if (!$p) {
        return [null, null];
    }

    $s = (int) $p['solved_count'];
    $c = (int) $p['correct_count'];
    $b = (int) $p['best_streak'];
    $u = (int) $p['updated_at'];

    $rankStmt = $pdo->prepare("
        SELECT 1 + COUNT(*) FROM `quiz_players`
        WHERE (`solved_count` > :s1)
           OR (`solved_count` = :s2 AND `correct_count` > :c1)
           OR (`solved_count` = :s3 AND `correct_count` = :c2 AND `best_streak` > :b1)
           OR (`solved_count` = :s4 AND `correct_count` = :c3 AND `best_streak` = :b2 AND `updated_at` < :u1)
    ");
    $rankStmt->execute([
        ':s1' => $s, ':s2' => $s, ':c1' => $c,
        ':s3' => $s, ':c2' => $c, ':b1' => $b,
        ':s4' => $s, ':c3' => $c, ':b2' => $b, ':u1' => $u,
    ]);
    $myRank = (int) $rankStmt->fetchColumn();

    $doneDecks = $p['completed_decks'] ? json_decode((string) $p['completed_decks'], true) : [];
    if (!is_array($doneDecks)) {
        $doneDecks = [];
    }

    $me = [
        'rank'           => $myRank,
        'username'       => (string) $p['username'],
        'solved'         => $s,
        'correct'        => $c,
        'accuracy'       => $s > 0 ? (int) round(($c / $s) * 100) : 0,
        'bestStreak'     => $b,
        'isMe'           => true,
        'hasEmail'       => !empty($p['email']),
        'completedDecks' => array_values($doneDecks),
    ];
    return [$myRank, $me];
}

function t2t_lb_mysql_payload(PDO $pdo, string $tokenHash, string $cachePath, bool $lite = false): array {
    [$myRank, $me] = t2t_lb_mysql_me($pdo, $tokenHash);
    if ($lite) {
        return ['ok' => true, 'myRank' => $myRank, 'me' => $me];
    }

    $snap = t2t_lb_mysql_top_snapshot($pdo, $cachePath);
    $publicTop = [];
    foreach ($snap['leaderboard'] as $row) {
        $isMe = ($tokenHash !== '' && isset($row['th']) && hash_equals((string) $row['th'], $tokenHash));
        unset($row['th']);
        $row['isMe'] = $isMe;
        $publicTop[] = $row;
    }

    return [
        'ok'           => true,
        'engine'       => 'mysql',
        'totalPlayers' => (int) ($snap['totalPlayers'] ?? 0),
        'leaderboard'  => $publicTop,
        'myRank'       => $myRank,
        'me'           => $me,
    ];
}

// JSON fallback helpers
function t2t_lb_read_json(string $path): array {
    if (!is_file($path)) {
        return [];
    }
    $raw = @file_get_contents($path);
    $decoded = ($raw !== false && $raw !== '') ? json_decode($raw, true) : [];
    return is_array($decoded) ? $decoded : [];
}

function t2t_lb_json_payload(array $players, string $tokenHash = '', bool $lite = false): array {
    $list = array_values($players);
    usort($list, static function (array $a, array $b): int {
        $sa = (int) ($a['solved'] ?? 0);
        $sb = (int) ($b['solved'] ?? 0);
        if ($sa !== $sb) return $sb <=> $sa;
        $ca = (int) ($a['correct'] ?? 0);
        $cb = (int) ($b['correct'] ?? 0);
        if ($ca !== $cb) return $cb <=> $ca;
        $ba = (int) ($a['bestStreak'] ?? 0);
        $bb = (int) ($b['bestStreak'] ?? 0);
        if ($ba !== $bb) return $bb <=> $ba;
        return ((int) ($a['updatedAt'] ?? 0)) <=> ((int) ($b['updatedAt'] ?? 0));
    });

    $top = [];
    $myRank = null;
    $me = null;
    foreach ($list as $idx => $p) {
        $rank   = $idx + 1;
        $solved = (int) ($p['solved'] ?? 0);
        $corr   = (int) ($p['correct'] ?? 0);
        $isMe   = ($tokenHash !== '' && isset($p['tokenHash']) && hash_equals((string) $p['tokenHash'], $tokenHash));
        $row = [
            'rank'       => $rank,
            'username'   => (string) ($p['username'] ?? 'Player'),
            'solved'     => $solved,
            'correct'    => $corr,
            'accuracy'   => $solved > 0 ? (int) round(($corr / $solved) * 100) : 0,
            'bestStreak' => (int) ($p['bestStreak'] ?? 0),
            'isMe'       => $isMe,
        ];
        if ($isMe) {
            $myRank = $rank;
            $me = $row;
            $me['hasEmail']       = !empty($p['email']);
            $me['completedDecks'] = array_values((array) ($p['completedDecks'] ?? []));
        }
        if (!$lite && $idx < 10) {
            $top[] = $row;
        }
    }

    if ($lite) {
        return ['ok' => true, 'myRank' => $myRank, 'me' => $me];
    }
    return [
        'ok'           => true,
        'engine'       => 'json',
        'totalPlayers' => count($list),
        'leaderboard'  => $top,
        'myRank'       => $myRank,
        'me'           => $me,
    ];
}

// Parse request body cleanly (supports fetch JSON + navigator.sendBeacon text/plain JSON)
$input = $_POST;
$rawBody = file_get_contents('php://input');
if ($rawBody !== false && $rawBody !== '') {
    $trimmed = ltrim($rawBody);
    if ($trimmed !== '' && ($trimmed[0] === '{' || $trimmed[0] === '[')) {
        $parsed = json_decode($rawBody, true);
        if (is_array($parsed)) {
            $input = array_merge($input, $parsed);
        }
    }
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = trim((string) ($input['action'] ?? ($_GET['action'] ?? 'list')));
$isLite = !empty($input['lite']) || !empty($_GET['lite']);

$pdo = t2t_get_pdo();

if ($method === 'GET' || $action === 'list') {
    $tok = t2t_lb_clean_token((string) ($_GET['token'] ?? ($input['token'] ?? '')));
    $tokHash = $tok !== '' ? hash('sha256', $tok) : '';

    if ($pdo !== null) {
        try {
            echo json_encode(t2t_lb_mysql_payload($pdo, $tokHash, $topCachePath, $isLite));
        } catch (PDOException $e) {
            if ($e->getCode() === '42S02') {
                t2t_lb_ensure_tables($pdo);
                echo json_encode(t2t_lb_mysql_payload($pdo, $tokHash, $topCachePath, $isLite));
            } else {
                echo json_encode(t2t_lb_json_payload(t2t_lb_read_json($storePath), $tokHash, $isLite));
            }
        }
    } else {
        echo json_encode(t2t_lb_json_payload(t2t_lb_read_json($storePath), $tokHash, $isLite));
    }
    exit;
}

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'code' => 'METHOD_NOT_ALLOWED', 'message' => 'Use GET or POST.']);
    exit;
}

$token = t2t_lb_clean_token((string) ($input['token'] ?? ''));
if ($token === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'code' => 'MISSING_TOKEN', 'message' => 'Session token missing. Reload page and try again.']);
    exit;
}
$tokenHash = hash('sha256', $token);

// Normalize solve items from both single `record` and `record_batch` / `register`
$incomingItems = [];
if (is_array($input['solvedItems'] ?? null)) {
    $incomingItems = array_slice($input['solvedItems'], 0, 55);
} elseif (!empty($input['questionId'])) {
    $incomingItems[] = [
        'id'      => (string) $input['questionId'],
        'correct' => !empty($input['correct']) ? 1 : 0,
    ];
}

$incomingDecks = [];
if (is_array($input['completedDecks'] ?? null)) {
    $incomingDecks = $input['completedDecks'];
}
if (!empty($input['completedDeck'])) {
    $incomingDecks[] = (string) $input['completedDeck'];
}

// =============================================================================
// MYSQL PRODUCTION PATH
// =============================================================================
if ($pdo !== null) {
    $now = time();

    $runMysql = static function () use ($pdo, $action, $input, $tokenHash, $incomingItems, $incomingDecks, $now, $topCachePath, $isLite): array {
        if ($action === 'register') {
            $username = t2t_lb_clean_username((string) ($input['username'] ?? ''));
            $email    = trim((string) ($input['email'] ?? ''));

            if (!t2t_lb_valid_username($username)) {
                return ['ok' => false, 'code' => 'INVALID_USERNAME', 'message' => 'Use 2–20 letters, numbers, spaces, underscores, or dots.'];
            }
            if ($email !== '' && (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
                return ['ok' => false, 'code' => 'INVALID_EMAIL', 'message' => 'Please enter a valid email address (or leave it blank).'];
            }

            $key = strtolower($username);
            $pdo->beginTransaction();

            $chkName = $pdo->prepare("SELECT `token_hash` FROM `quiz_players` WHERE `username_key` = :uk LIMIT 1 FOR UPDATE");
            $chkName->execute([':uk' => $key]);
            $owner = $chkName->fetch();

            if ($owner && !hash_equals((string) $owner['token_hash'], $tokenHash)) {
                $pdo->rollBack();
                return ['ok' => false, 'code' => 'USERNAME_EXISTS', 'message' => 'That username already exists! Please pick another fan name.'];
            }

            $chkTok = $pdo->prepare("SELECT `id`, `email`, `completed_decks` FROM `quiz_players` WHERE `token_hash` = :th LIMIT 1 FOR UPDATE");
            $chkTok->execute([':th' => $tokenHash]);
            $existing = $chkTok->fetch();

            $doneDecks = [];
            if ($existing) {
                $playerId  = (int) $existing['id'];
                $newEmail  = ($email !== '') ? $email : (string) $existing['email'];
                $prevDecks = $existing['completed_decks'] ? json_decode((string) $existing['completed_decks'], true) : [];
                $doneDecks = is_array($prevDecks) ? $prevDecks : [];
                foreach ($incomingDecks as $gd) {
                    $gdStr = trim((string) $gd);
                    if (in_array($gdStr, t2t_lb_valid_decks(), true) && !in_array($gdStr, $doneDecks, true)) {
                        $doneDecks[] = $gdStr;
                    }
                }
                $upStmt = $pdo->prepare("
                    UPDATE `quiz_players`
                    SET `username_key` = :uk, `username` = :u, `email` = :em, `completed_decks` = :cd, `updated_at` = :ts
                    WHERE `id` = :id
                ");
                $upStmt->execute([
                    ':uk' => $key, ':u' => $username, ':em' => $newEmail,
                    ':cd' => json_encode(array_values($doneDecks)), ':ts' => $now, ':id' => $playerId,
                ]);
            } else {
                foreach ($incomingDecks as $gd) {
                    $gdStr = trim((string) $gd);
                    if (in_array($gdStr, t2t_lb_valid_decks(), true) && !in_array($gdStr, $doneDecks, true)) {
                        $doneDecks[] = $gdStr;
                    }
                }
                $insStmt = $pdo->prepare("
                    INSERT INTO `quiz_players`
                        (`username_key`, `username`, `email`, `token_hash`, `solved_count`, `correct_count`, `best_streak`, `completed_decks`, `created_at`, `updated_at`)
                    VALUES (:uk, :u, :em, :th, 0, 0, 0, :cd, :ca, :ua)
                ");
                $insStmt->execute([
                    ':uk' => $key, ':u' => $username, ':em' => $email, ':th' => $tokenHash,
                    ':cd' => json_encode($doneDecks), ':ca' => $now, ':ua' => $now,
                ]);
                $playerId = (int) $pdo->lastInsertId();
            }

            if (!empty($incomingItems)) {
                $insSolve = $pdo->prepare("INSERT IGNORE INTO `quiz_solves` (`player_id`, `question_id`, `is_correct`, `solved_at`) VALUES (:pid, :qid, :ic, :sa)");
                $newS = 0;
                $newC = 0;
                foreach ($incomingItems as $gi) {
                    if (!is_array($gi)) continue;
                    $qid = trim((string) ($gi['id'] ?? ''));
                    if (!t2t_lb_is_valid_qid($qid)) continue;
                    $ic = !empty($gi['correct']) ? 1 : 0;
                    $insSolve->execute([':pid' => $playerId, ':qid' => $qid, ':ic' => $ic, ':sa' => $now]);
                    if ($insSolve->rowCount() > 0) {
                        $newS++;
                        $newC += $ic;
                    }
                }
                if ($newS > 0) {
                    $updCnt = $pdo->prepare("
                        UPDATE `quiz_players`
                        SET `solved_count` = LEAST(55, `solved_count` + :ds),
                            `correct_count` = LEAST(55, `correct_count` + :dc),
                            `updated_at` = :ts
                        WHERE `id` = :id
                    ");
                    $updCnt->execute([':ds' => $newS, ':dc' => $newC, ':ts' => $now, ':id' => $playerId]);
                }
            }

            $pdo->commit();
            t2t_lb_invalidate_top_cache($topCachePath);
            $payload = t2t_lb_mysql_payload($pdo, $tokenHash, $topCachePath, $isLite);
            $payload['username'] = $username;
            return $payload;
        }

        if ($action === 'record' || $action === 'record_batch') {
            $streak = max(0, min(55, (int) ($input['streak'] ?? 0)));
            $pdo->beginTransaction();

            $pStmt = $pdo->prepare("SELECT `id`, `best_streak`, `completed_decks` FROM `quiz_players` WHERE `token_hash` = :th LIMIT 1 FOR UPDATE");
            $pStmt->execute([':th' => $tokenHash]);
            $p = $pStmt->fetch();

            if (!$p) {
                $pdo->rollBack();
                return ['ok' => false, 'code' => 'NOT_REGISTERED', 'message' => 'Set your fan name to record questions on the Top 10 leaderboard.'];
            }

            $playerId = (int) $p['id'];
            $newS = 0;
            $newC = 0;
            $dupCount = 0;

            if (!empty($incomingItems)) {
                $insSolve = $pdo->prepare("INSERT IGNORE INTO `quiz_solves` (`player_id`, `question_id`, `is_correct`, `solved_at`) VALUES (:pid, :qid, :ic, :sa)");
                foreach ($incomingItems as $gi) {
                    if (!is_array($gi)) continue;
                    $qid = trim((string) ($gi['id'] ?? ''));
                    if (!t2t_lb_is_valid_qid($qid)) continue;
                    $ic = !empty($gi['correct']) ? 1 : 0;
                    $insSolve->execute([':pid' => $playerId, ':qid' => $qid, ':ic' => $ic, ':sa' => $now]);
                    if ($insSolve->rowCount() > 0) {
                        $newS++;
                        $newC += $ic;
                    } else {
                        $dupCount++;
                    }
                }
            }

            $doneDecks = $p['completed_decks'] ? json_decode((string) $p['completed_decks'], true) : [];
            if (!is_array($doneDecks)) $doneDecks = [];
            $deckAdded = false;
            foreach ($incomingDecks as $gd) {
                $gdStr = trim((string) $gd);
                if (in_array($gdStr, t2t_lb_valid_decks(), true) && !in_array($gdStr, $doneDecks, true)) {
                    $doneDecks[] = $gdStr;
                    $deckAdded = true;
                }
            }

            if ($newS > 0 || $deckAdded || $streak > (int) $p['best_streak']) {
                $best = max((int) $p['best_streak'], $streak);
                $upd = $pdo->prepare("
                    UPDATE `quiz_players`
                    SET `solved_count` = LEAST(55, `solved_count` + :ds),
                        `correct_count` = LEAST(55, `correct_count` + :dc),
                        `best_streak` = :bs,
                        `completed_decks` = :cd,
                        `updated_at` = :ts
                    WHERE `id` = :id
                ");
                $upd->execute([
                    ':ds' => $newS, ':dc' => $newC, ':bs' => $best,
                    ':cd' => json_encode(array_values($doneDecks)), ':ts' => $now, ':id' => $playerId,
                ]);
                t2t_lb_invalidate_top_cache($topCachePath);
            }

            $pdo->commit();
            $payload = t2t_lb_mysql_payload($pdo, $tokenHash, $topCachePath, $isLite);
            $payload['alreadySolved'] = ($newS === 0 && $dupCount > 0);
            $payload['added'] = $newS;
            return $payload;
        }

        return ['ok' => false, 'code' => 'UNKNOWN_ACTION', 'message' => 'Unsupported action.'];
    };

    try {
        echo json_encode($runMysql());
        exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($e->getCode() === '42S02') {
            try {
                t2t_lb_ensure_tables($pdo);
                echo json_encode($runMysql());
                exit;
            } catch (Throwable $e2) {
                http_response_code(500);
                echo json_encode(['ok' => false, 'code' => 'DB_ERROR', 'message' => 'Could not initialize quiz tables.']);
                exit;
            }
        }
        http_response_code(500);
        echo json_encode(['ok' => false, 'code' => 'DB_ERROR', 'message' => 'Database busy, please try again.']);
        exit;
    }
}

// =============================================================================
// LOCAL JSON FALLBACK PATH (when includes/db-config.php is absent)
// =============================================================================
$dir = dirname($storePath);
if (!is_dir($dir)) {
    @mkdir($dir, 0775, true);
}
$fp = @fopen($storePath, 'c+');
if (!$fp) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'code' => 'STORAGE_ERROR', 'message' => 'Could not access leaderboard store.']);
    exit;
}

$response = ['ok' => false, 'code' => 'UNKNOWN', 'message' => 'Invalid request.'];

if (flock($fp, LOCK_EX)) {
    $raw     = stream_get_contents($fp);
    $decoded = ($raw !== false && $raw !== '') ? json_decode($raw, true) : [];
    $players = is_array($decoded) ? $decoded : [];

    if ($action === 'register') {
        $username = t2t_lb_clean_username((string) ($input['username'] ?? ''));
        $email    = trim((string) ($input['email'] ?? ''));

        if (!t2t_lb_valid_username($username)) {
            $response = ['ok' => false, 'code' => 'INVALID_USERNAME', 'message' => 'Use 2–20 letters, numbers, spaces, underscores, or dots.'];
        } elseif ($email !== '' && (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            $response = ['ok' => false, 'code' => 'INVALID_EMAIL', 'message' => 'Please enter a valid email address (or leave it blank).'];
        } else {
            $key = strtolower($username);
            $existingByToken = null;
            foreach ($players as $k => $p) {
                if (isset($p['tokenHash']) && hash_equals((string) $p['tokenHash'], $tokenHash)) {
                    $existingByToken = (string) $k;
                    break;
                }
            }

            if (isset($players[$key]) && ((string) ($players[$key]['tokenHash'] ?? '') === '' || !hash_equals((string) $players[$key]['tokenHash'], $tokenHash))) {
                $response = ['ok' => false, 'code' => 'USERNAME_EXISTS', 'message' => 'That username already exists! Please pick another fan name.'];
            } else {
                if ($existingByToken !== null && isset($players[$existingByToken])) {
                    $entry = $players[$existingByToken];
                    if ($existingByToken !== $key) unset($players[$existingByToken]);
                    $entry['username'] = $username;
                    if ($email !== '') $entry['email'] = $email;
                    $entry['updatedAt'] = time();
                } else {
                    $entry = [
                        'username' => $username, 'email' => $email, 'tokenHash' => $tokenHash,
                        'solved' => 0, 'correct' => 0, 'bestStreak' => 0,
                        'solvedIds' => [], 'completedDecks' => [],
                        'createdAt' => time(), 'updatedAt' => time(),
                    ];
                }

                $seenIds = array_fill_keys((array) ($entry['solvedIds'] ?? []), true);
                foreach ($incomingItems as $gi) {
                    if (!is_array($gi)) continue;
                    $qid = trim((string) ($gi['id'] ?? ''));
                    if (t2t_lb_is_valid_qid($qid) && !isset($seenIds[$qid])) {
                        $seenIds[$qid] = true;
                        $entry['solvedIds'][] = $qid;
                        $entry['solved'] = (int) $entry['solved'] + 1;
                        if (!empty($gi['correct'])) $entry['correct'] = (int) $entry['correct'] + 1;
                    }
                }
                $doneDecks = array_fill_keys((array) ($entry['completedDecks'] ?? []), true);
                foreach ($incomingDecks as $gd) {
                    $gdStr = trim((string) $gd);
                    if (in_array($gdStr, t2t_lb_valid_decks(), true) && !isset($doneDecks[$gdStr])) {
                        $doneDecks[$gdStr] = true;
                        $entry['completedDecks'][] = $gdStr;
                    }
                }

                $players[$key] = $entry;
                ftruncate($fp, 0);
                rewind($fp);
                fwrite($fp, json_encode($players, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                fflush($fp);

                $response = t2t_lb_json_payload($players, $tokenHash, $isLite);
                $response['username'] = $username;
            }
        }
    } elseif ($action === 'record' || $action === 'record_batch') {
        $foundKey = null;
        foreach ($players as $k => $p) {
            if (isset($p['tokenHash']) && hash_equals((string) $p['tokenHash'], $tokenHash)) {
                $foundKey = (string) $k;
                break;
            }
        }

        if ($foundKey === null) {
            $response = ['ok' => false, 'code' => 'NOT_REGISTERED', 'message' => 'Set your fan name to record questions on the Top 10 leaderboard.'];
        } else {
            $streak = max(0, min(55, (int) ($input['streak'] ?? 0)));
            $seenIds = array_fill_keys((array) ($players[$foundKey]['solvedIds'] ?? []), true);
            $newS = 0;
            $dupCount = 0;
            foreach ($incomingItems as $gi) {
                if (!is_array($gi)) continue;
                $qid = trim((string) ($gi['id'] ?? ''));
                if (!t2t_lb_is_valid_qid($qid)) continue;
                if (!isset($seenIds[$qid])) {
                    $seenIds[$qid] = true;
                    $players[$foundKey]['solvedIds'][] = $qid;
                    $players[$foundKey]['solved'] = count($players[$foundKey]['solvedIds']);
                    if (!empty($gi['correct'])) $players[$foundKey]['correct'] = (int) ($players[$foundKey]['correct'] ?? 0) + 1;
                    $newS++;
                } else {
                    $dupCount++;
                }
            }
            $doneDecks = array_fill_keys((array) ($players[$foundKey]['completedDecks'] ?? []), true);
            $deckAdded = false;
            foreach ($incomingDecks as $gd) {
                $gdStr = trim((string) $gd);
                if (in_array($gdStr, t2t_lb_valid_decks(), true) && !isset($doneDecks[$gdStr])) {
                    $doneDecks[$gdStr] = true;
                    $players[$foundKey]['completedDecks'][] = $gdStr;
                    $deckAdded = true;
                }
            }
            if ($newS > 0 || $deckAdded || $streak > (int) ($players[$foundKey]['bestStreak'] ?? 0)) {
                $players[$foundKey]['bestStreak'] = max((int) ($players[$foundKey]['bestStreak'] ?? 0), $streak);
                $players[$foundKey]['updatedAt']  = time();
                ftruncate($fp, 0);
                rewind($fp);
                fwrite($fp, json_encode($players, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                fflush($fp);
            }
            $response = t2t_lb_json_payload($players, $tokenHash, $isLite);
            $response['alreadySolved'] = ($newS === 0 && $dupCount > 0);
            $response['added'] = $newS;
        }
    } else {
        $response = ['ok' => false, 'code' => 'UNKNOWN_ACTION', 'message' => 'Unsupported action.'];
    }

    flock($fp, LOCK_UN);
}
fclose($fp);

echo json_encode($response);
