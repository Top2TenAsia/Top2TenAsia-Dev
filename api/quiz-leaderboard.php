<?php
/**
 * Quiz Leaderboard API (Hostinger MySQL primary + automatic local JSON fallback).
 *
 * - Validates unique fan usernames + optional private email for Christmas Top 10 outreach.
 * - Enforces per-question deduplication so solved counts cannot be inflated by repeats.
 * - Returns Top 10 rankings publicly while keeping emails and token hashes private.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$storePath = dirname(__DIR__) . '/article/JSON/QuizLeaderboard.json';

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

function t2t_lb_read_json(string $path): array {
    if (!is_file($path)) {
        return [];
    }
    $raw = @file_get_contents($path);
    if ($raw === false || $raw === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function t2t_lb_sort_json(array $players): array {
    $list = array_values($players);
    usort($list, static function (array $a, array $b): int {
        $sa = (int) ($a['solved'] ?? 0);
        $sb = (int) ($b['solved'] ?? 0);
        if ($sa !== $sb) {
            return $sb <=> $sa;
        }
        $ca = (int) ($a['correct'] ?? 0);
        $cb = (int) ($b['correct'] ?? 0);
        if ($ca !== $cb) {
            return $cb <=> $ca;
        }
        $ba = (int) ($a['bestStreak'] ?? 0);
        $bb = (int) ($b['bestStreak'] ?? 0);
        if ($ba !== $bb) {
            return $bb <=> $ba;
        }
        return ((int) ($a['updatedAt'] ?? 0)) <=> ((int) ($b['updatedAt'] ?? 0));
    });
    return $list;
}

function t2t_lb_json_payload(array $players, string $tokenHash = ''): array {
    $sorted = t2t_lb_sort_json($players);
    $top    = [];
    $myRank = null;
    $me     = null;

    foreach ($sorted as $idx => $p) {
        $rank   = $idx + 1;
        $solved = (int) ($p['solved'] ?? 0);
        $corr   = (int) ($p['correct'] ?? 0);
        $acc    = $solved > 0 ? (int) round(($corr / $solved) * 100) : 0;
        $isMe   = ($tokenHash !== '' && isset($p['tokenHash']) && hash_equals((string) $p['tokenHash'], $tokenHash));

        $row = [
            'rank'       => $rank,
            'username'   => (string) ($p['username'] ?? 'Player'),
            'solved'     => $solved,
            'correct'    => $corr,
            'accuracy'   => $acc,
            'bestStreak' => (int) ($p['bestStreak'] ?? 0),
            'isMe'       => $isMe,
        ];

        if ($isMe) {
            $myRank = $rank;
            $me     = $row;
            $me['hasEmail']       = !empty($p['email']);
            $me['completedDecks'] = array_values((array) ($p['completedDecks'] ?? []));
            $me['solvedIds']      = array_values((array) ($p['solvedIds'] ?? []));
        }
        if ($idx < 10) {
            $top[] = $row;
        }
    }

    return [
        'ok'           => true,
        'totalPlayers' => count($sorted),
        'leaderboard'  => $top,
        'myRank'       => $myRank,
        'me'           => $me,
    ];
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

function t2t_lb_mysql_payload(PDO $pdo, string $tokenHash = ''): array {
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
        $acc    = $solved > 0 ? (int) round(($corr / $solved) * 100) : 0;
        $isMe   = ($tokenHash !== '' && hash_equals((string) $r['token_hash'], $tokenHash));
        $top[]  = [
            'rank'       => $rankCounter,
            'username'   => (string) $r['username'],
            'solved'     => $solved,
            'correct'    => $corr,
            'accuracy'   => $acc,
            'bestStreak' => (int) $r['best_streak'],
            'isMe'       => $isMe,
        ];
    }

    $myRank = null;
    $me     = null;
    if ($tokenHash !== '') {
        $meStmt = $pdo->prepare("
            SELECT `id`, `username`, `email`, `solved_count`, `correct_count`, `best_streak`, `completed_decks`, `updated_at`
            FROM `quiz_players`
            WHERE `token_hash` = :th
            LIMIT 1
        ");
        $meStmt->execute([':th' => $tokenHash]);
        $p = $meStmt->fetch();
        if ($p) {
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

            $qStmt = $pdo->prepare("SELECT `question_id` FROM `quiz_solves` WHERE `player_id` = :pid");
            $qStmt->execute([':pid' => (int) $p['id']]);
            $qIds = array_column($qStmt->fetchAll(), 'question_id');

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
                'solvedIds'      => array_values($qIds),
            ];
        }
    }

    return [
        'ok'           => true,
        'totalPlayers' => $totalPlayers,
        'leaderboard'  => $top,
        'myRank'       => $myRank,
        'me'           => $me,
    ];
}

// Parse JSON body if sent as application/json
$input = $_POST;
$ct = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($ct, 'application/json') !== false) {
    $rawBody = file_get_contents('php://input');
    $parsed = $rawBody ? json_decode($rawBody, true) : null;
    if (is_array($parsed)) {
        $input = array_merge($input, $parsed);
    }
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = trim((string) ($input['action'] ?? ($_GET['action'] ?? 'list')));

$pdo = t2t_get_pdo();
if ($pdo !== null) {
    try {
        t2t_lb_ensure_tables($pdo);
    } catch (Throwable $e) {
        $pdo = null;
    }
}

if ($method === 'GET' || $action === 'list') {
    $tok = t2t_lb_clean_token((string) ($_GET['token'] ?? ($input['token'] ?? '')));
    $tokHash = $tok !== '' ? hash('sha256', $tok) : '';

    if ($pdo !== null) {
        echo json_encode(t2t_lb_mysql_payload($pdo, $tokHash));
    } else {
        $players = t2t_lb_read_json($storePath);
        echo json_encode(t2t_lb_json_payload($players, $tokHash));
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

// =============================================================================
// MYSQL PRODUCTION PATH
// =============================================================================
if ($pdo !== null) {
    $now = time();

    if ($action === 'register') {
        $username = t2t_lb_clean_username((string) ($input['username'] ?? ''));
        $email    = trim((string) ($input['email'] ?? ''));

        if (!t2t_lb_valid_username($username)) {
            echo json_encode([
                'ok'      => false,
                'code'    => 'INVALID_USERNAME',
                'message' => 'Use 2–20 letters, numbers, spaces, underscores, or dots.',
            ]);
            exit;
        }
        if ($email !== '' && (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            echo json_encode([
                'ok'      => false,
                'code'    => 'INVALID_EMAIL',
                'message' => 'Please enter a valid email address (or leave it blank).',
            ]);
            exit;
        }

        $key = strtolower($username);
        $guestItems = is_array($input['solvedItems'] ?? null) ? $input['solvedItems'] : [];
        $guestDecks = is_array($input['completedDecks'] ?? null) ? $input['completedDecks'] : [];

        try {
            $pdo->beginTransaction();

            $chkName = $pdo->prepare("SELECT `id`, `token_hash` FROM `quiz_players` WHERE `username_key` = :uk LIMIT 1 FOR UPDATE");
            $chkName->execute([':uk' => $key]);
            $owner = $chkName->fetch();

            if ($owner && !hash_equals((string) $owner['token_hash'], $tokenHash)) {
                $pdo->rollBack();
                echo json_encode([
                    'ok'      => false,
                    'code'    => 'USERNAME_EXISTS',
                    'message' => 'That username already exists! Please pick another fan name.',
                ]);
                exit;
            }

            $chkTok = $pdo->prepare("SELECT `id`, `email`, `completed_decks`, `best_streak` FROM `quiz_players` WHERE `token_hash` = :th LIMIT 1 FOR UPDATE");
            $chkTok->execute([':th' => $tokenHash]);
            $existing = $chkTok->fetch();

            if ($existing) {
                $playerId = (int) $existing['id'];
                $newEmail = ($email !== '') ? $email : (string) $existing['email'];
                $doneDecks = $existing['completed_decks'] ? json_decode((string) $existing['completed_decks'], true) : [];
                if (!is_array($doneDecks)) {
                    $doneDecks = [];
                }
                foreach ($guestDecks as $gd) {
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
                    ':uk' => $key,
                    ':u'  => $username,
                    ':em' => $newEmail,
                    ':cd' => json_encode(array_values($doneDecks)),
                    ':ts' => $now,
                    ':id' => $playerId,
                ]);
            } else {
                $cleanDecks = [];
                foreach ($guestDecks as $gd) {
                    $gdStr = trim((string) $gd);
                    if (in_array($gdStr, t2t_lb_valid_decks(), true) && !in_array($gdStr, $cleanDecks, true)) {
                        $cleanDecks[] = $gdStr;
                    }
                }
                $insStmt = $pdo->prepare("
                    INSERT INTO `quiz_players`
                        (`username_key`, `username`, `email`, `token_hash`, `solved_count`, `correct_count`, `best_streak`, `completed_decks`, `created_at`, `updated_at`)
                    VALUES (:uk, :u, :em, :th, 0, 0, 0, :cd, :ca, :ua)
                ");
                $insStmt->execute([
                    ':uk' => $key,
                    ':u'  => $username,
                    ':em' => $email,
                    ':th' => $tokenHash,
                    ':cd' => json_encode($cleanDecks),
                    ':ca' => $now,
                    ':ua' => $now,
                ]);
                $playerId = (int) $pdo->lastInsertId();
            }

            if (!empty($guestItems)) {
                $insSolve = $pdo->prepare("
                    INSERT IGNORE INTO `quiz_solves` (`player_id`, `question_id`, `is_correct`, `solved_at`)
                    VALUES (:pid, :qid, :ic, :sa)
                ");
                foreach ($guestItems as $gi) {
                    if (!is_array($gi)) {
                        continue;
                    }
                    $qid = trim((string) ($gi['id'] ?? ''));
                    if (t2t_lb_is_valid_qid($qid)) {
                        $insSolve->execute([
                            ':pid' => $playerId,
                            ':qid' => $qid,
                            ':ic'  => !empty($gi['correct']) ? 1 : 0,
                            ':sa'  => $now,
                        ]);
                    }
                }
                $totStmt = $pdo->prepare("SELECT COUNT(*) AS sc, COALESCE(SUM(`is_correct`), 0) AS cc FROM `quiz_solves` WHERE `player_id` = :pid");
                $totStmt->execute([':pid' => $playerId]);
                $tots = $totStmt->fetch();
                $updCnt = $pdo->prepare("UPDATE `quiz_players` SET `solved_count` = :sc, `correct_count` = :cc, `updated_at` = :ts WHERE `id` = :id");
                $updCnt->execute([
                    ':sc' => (int) ($tots['sc'] ?? 0),
                    ':cc' => (int) ($tots['cc'] ?? 0),
                    ':ts' => $now,
                    ':id' => $playerId,
                ]);
            }

            $pdo->commit();
            $payload = t2t_lb_mysql_payload($pdo, $tokenHash);
            $payload['username'] = $username;
            echo json_encode($payload);
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            http_response_code(500);
            echo json_encode(['ok' => false, 'code' => 'DB_ERROR', 'message' => 'Could not save player profile. Please try again.']);
            exit;
        }
    }

    if ($action === 'record') {
        $qid           = trim((string) ($input['questionId'] ?? ''));
        $completedDeck = trim((string) ($input['completedDeck'] ?? ''));
        $isCorrect     = !empty($input['correct']) ? 1 : 0;
        $streak        = max(0, min(55, (int) ($input['streak'] ?? 0)));

        try {
            $pdo->beginTransaction();

            $pStmt = $pdo->prepare("SELECT `id`, `best_streak`, `completed_decks` FROM `quiz_players` WHERE `token_hash` = :th LIMIT 1 FOR UPDATE");
            $pStmt->execute([':th' => $tokenHash]);
            $p = $pStmt->fetch();

            if (!$p) {
                $pdo->rollBack();
                echo json_encode([
                    'ok'      => false,
                    'code'    => 'NOT_REGISTERED',
                    'message' => 'Set your fan name to record questions on the Top 10 leaderboard.',
                ]);
                exit;
            }

            $playerId      = (int) $p['id'];
            $alreadySolved = false;
            $changed       = false;

            if (t2t_lb_is_valid_qid($qid)) {
                $insSolve = $pdo->prepare("
                    INSERT IGNORE INTO `quiz_solves` (`player_id`, `question_id`, `is_correct`, `solved_at`)
                    VALUES (:pid, :qid, :ic, :sa)
                ");
                $insSolve->execute([
                    ':pid' => $playerId,
                    ':qid' => $qid,
                    ':ic'  => $isCorrect,
                    ':sa'  => $now,
                ]);
                if ($insSolve->rowCount() > 0) {
                    $changed = true;
                } else {
                    $alreadySolved = true;
                }
            }

            $doneDecks = $p['completed_decks'] ? json_decode((string) $p['completed_decks'], true) : [];
            if (!is_array($doneDecks)) {
                $doneDecks = [];
            }
            if ($completedDeck !== '' && in_array($completedDeck, t2t_lb_valid_decks(), true) && !in_array($completedDeck, $doneDecks, true)) {
                $doneDecks[] = $completedDeck;
                $changed = true;
            }

            if ($changed) {
                $totStmt = $pdo->prepare("SELECT COUNT(*) AS sc, COALESCE(SUM(`is_correct`), 0) AS cc FROM `quiz_solves` WHERE `player_id` = :pid");
                $totStmt->execute([':pid' => $playerId]);
                $tots = $totStmt->fetch();

                $best = max((int) $p['best_streak'], $streak);
                $upd = $pdo->prepare("
                    UPDATE `quiz_players`
                    SET `solved_count` = :sc, `correct_count` = :cc, `best_streak` = :bs, `completed_decks` = :cd, `updated_at` = :ts
                    WHERE `id` = :id
                ");
                $upd->execute([
                    ':sc' => (int) ($tots['sc'] ?? 0),
                    ':cc' => (int) ($tots['cc'] ?? 0),
                    ':bs' => $best,
                    ':cd' => json_encode(array_values($doneDecks)),
                    ':ts' => $now,
                    ':id' => $playerId,
                ]);
            }

            $pdo->commit();
            $payload = t2t_lb_mysql_payload($pdo, $tokenHash);
            $payload['alreadySolved'] = $alreadySolved;
            echo json_encode($payload);
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            http_response_code(500);
            echo json_encode(['ok' => false, 'code' => 'DB_ERROR', 'message' => 'Could not record solve right now.']);
            exit;
        }
    }

    echo json_encode(['ok' => false, 'code' => 'UNKNOWN_ACTION', 'message' => 'Unsupported action.']);
    exit;
}

// =============================================================================
// LOCAL JSON FALLBACK PATH (when includes/db-config.php is not configured)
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
            $response = [
                'ok'      => false,
                'code'    => 'INVALID_USERNAME',
                'message' => 'Use 2–20 letters, numbers, spaces, underscores, or dots.',
            ];
        } elseif ($email !== '' && (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            $response = [
                'ok'      => false,
                'code'    => 'INVALID_EMAIL',
                'message' => 'Please enter a valid email address (or leave it blank).',
            ];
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
                $response = [
                    'ok'      => false,
                    'code'    => 'USERNAME_EXISTS',
                    'message' => 'That username already exists! Please pick another fan name.',
                ];
            } else {
                $guestItems = is_array($input['solvedItems'] ?? null) ? $input['solvedItems'] : [];
                $guestDecks = is_array($input['completedDecks'] ?? null) ? $input['completedDecks'] : [];

                if ($existingByToken !== null && isset($players[$existingByToken])) {
                    $entry = $players[$existingByToken];
                    if ($existingByToken !== $key) {
                        unset($players[$existingByToken]);
                    }
                    $entry['username']  = $username;
                    if ($email !== '') {
                        $entry['email'] = $email;
                    }
                    $entry['updatedAt'] = time();
                } else {
                    $entry = [
                        'username'       => $username,
                        'email'          => $email,
                        'tokenHash'      => $tokenHash,
                        'solved'         => 0,
                        'correct'        => 0,
                        'bestStreak'     => 0,
                        'solvedIds'      => [],
                        'completedDecks' => [],
                        'createdAt'      => time(),
                        'updatedAt'      => time(),
                    ];
                }

                $seenIds = array_fill_keys((array) ($entry['solvedIds'] ?? []), true);
                foreach ($guestItems as $gi) {
                    if (!is_array($gi)) {
                        continue;
                    }
                    $qid = trim((string) ($gi['id'] ?? ''));
                    if (t2t_lb_is_valid_qid($qid) && !isset($seenIds[$qid])) {
                        $seenIds[$qid] = true;
                        $entry['solvedIds'][] = $qid;
                        $entry['solved'] = (int) $entry['solved'] + 1;
                        if (!empty($gi['correct'])) {
                            $entry['correct'] = (int) $entry['correct'] + 1;
                        }
                    }
                }
                $doneDecks = array_fill_keys((array) ($entry['completedDecks'] ?? []), true);
                foreach ($guestDecks as $gd) {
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

                $response = t2t_lb_json_payload($players, $tokenHash);
                $response['username'] = $username;
            }
        }
    } elseif ($action === 'record') {
        $foundKey = null;
        foreach ($players as $k => $p) {
            if (isset($p['tokenHash']) && hash_equals((string) $p['tokenHash'], $tokenHash)) {
                $foundKey = (string) $k;
                break;
            }
        }

        if ($foundKey === null) {
            $response = [
                'ok'      => false,
                'code'    => 'NOT_REGISTERED',
                'message' => 'Set your fan name to record questions on the Top 10 leaderboard.',
            ];
        } else {
            $qid           = trim((string) ($input['questionId'] ?? ''));
            $completedDeck = trim((string) ($input['completedDeck'] ?? ''));
            $isCorrect     = !empty($input['correct']) ? 1 : 0;
            $streak        = max(0, min(55, (int) ($input['streak'] ?? 0)));

            $changed = false;
            $alreadySolved = false;

            if (t2t_lb_is_valid_qid($qid)) {
                $seenIds = (array) ($players[$foundKey]['solvedIds'] ?? []);
                if (!in_array($qid, $seenIds, true)) {
                    $seenIds[] = $qid;
                    $players[$foundKey]['solvedIds']  = $seenIds;
                    $players[$foundKey]['solved']     = count($seenIds);
                    $players[$foundKey]['correct']    = (int) ($players[$foundKey]['correct'] ?? 0) + $isCorrect;
                    $players[$foundKey]['bestStreak'] = max((int) ($players[$foundKey]['bestStreak'] ?? 0), $streak);
                    $players[$foundKey]['updatedAt']  = time();
                    $changed = true;
                } else {
                    $alreadySolved = true;
                }
            }

            if ($completedDeck !== '' && in_array($completedDeck, t2t_lb_valid_decks(), true)) {
                $done = (array) ($players[$foundKey]['completedDecks'] ?? []);
                if (!in_array($completedDeck, $done, true)) {
                    $done[] = $completedDeck;
                    $players[$foundKey]['completedDecks'] = $done;
                    $players[$foundKey]['updatedAt']      = time();
                    $changed = true;
                }
            }

            if ($changed) {
                ftruncate($fp, 0);
                rewind($fp);
                fwrite($fp, json_encode($players, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                fflush($fp);
            }

            $response = t2t_lb_json_payload($players, $tokenHash);
            $response['alreadySolved'] = $alreadySolved;
        }
    } else {
        $response = ['ok' => false, 'code' => 'UNKNOWN_ACTION', 'message' => 'Unsupported action.'];
    }

    flock($fp, LOCK_UN);
}
fclose($fp);

echo json_encode($response);
