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
$backfillFlag  = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 't2t_quiz_time_backfill_v1.done';

function t2t_lb_valid_decks(): array {
    return ['quick', 'kdrama2026', 'revenge', 'classics', 'kpop', 'hard'];
}

function t2t_lb_is_valid_qid(string $qid): bool {
    return (bool) preg_match('/^(?:qk_(?:[1-9]|10)|(?:k26|rev|cls|kp|hd)_(?:[1-9]|1[0-9]|20))$/', $qid);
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
            `first_answer_at` INT UNSIGNED NOT NULL DEFAULT 0,
            `last_answer_at` INT UNSIGNED NOT NULL DEFAULT 0,
            `elapsed_sec` INT UNSIGNED NOT NULL DEFAULT 0,
            `elapsed_sort` INT UNSIGNED NOT NULL DEFAULT 4294967295,
            `completed_decks` TEXT NULL,
            `created_at` INT UNSIGNED NOT NULL,
            `updated_at` INT UNSIGNED NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_username_key` (`username_key`),
            UNIQUE KEY `uniq_token_hash` (`token_hash`),
            KEY `idx_leaderboard_rank` (`correct_count`, `elapsed_sort`, `best_streak`, `updated_at`)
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

function t2t_lb_ensure_columns(PDO $pdo): void {
    $cols = [
        'first_answer_at' => "ALTER TABLE `quiz_players` ADD COLUMN `first_answer_at` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `best_streak`",
        'last_answer_at'  => "ALTER TABLE `quiz_players` ADD COLUMN `last_answer_at` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `first_answer_at`",
        'elapsed_sec'     => "ALTER TABLE `quiz_players` ADD COLUMN `elapsed_sec` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `last_answer_at`",
        'elapsed_sort'    => "ALTER TABLE `quiz_players` ADD COLUMN `elapsed_sort` INT UNSIGNED NOT NULL DEFAULT 4294967295 AFTER `elapsed_sec`",
    ];
    foreach ($cols as $col => $ddl) {
        try {
            $chk = $pdo->query("SHOW COLUMNS FROM `quiz_players` LIKE " . $pdo->quote($col));
            if (!$chk || !$chk->fetch()) {
                $pdo->exec($ddl);
            }
        } catch (Throwable $e) {
            // Ignore duplicate-column races across concurrent workers
        }
    }
    try {
        $pdo->exec("UPDATE `quiz_players` SET `elapsed_sort` = `elapsed_sec` WHERE `elapsed_sec` > 0 AND `elapsed_sort` = 4294967295");
    } catch (Throwable $e) {
        // Ignore if table is empty or already synced
    }
    try {
        $pdo->exec("
            UPDATE `quiz_players` p
            INNER JOIN (
                SELECT `player_id`, MIN(`solved_at`) AS `min_ts`, MAX(`solved_at`) AS `max_ts`
                FROM `quiz_solves`
                GROUP BY `player_id`
            ) s ON s.`player_id` = p.`id`
            SET p.`first_answer_at` = s.`min_ts`,
                p.`last_answer_at`  = s.`max_ts`,
                p.`elapsed_sec`     = GREATEST(1, s.`max_ts` - s.`min_ts`),
                p.`elapsed_sort`    = GREATEST(1, s.`max_ts` - s.`min_ts`)
            WHERE p.`elapsed_sec` = 0 AND s.`min_ts` > 0
        ");
    } catch (Throwable $e) {
        // Non-fatal if quiz_solves is empty
    }
    try {
        $pdo->exec("ALTER TABLE `quiz_players` DROP INDEX `idx_leaderboard_rank`, ADD INDEX `idx_leaderboard_rank` (`correct_count`, `elapsed_sort`, `best_streak`, `updated_at`)");
    } catch (Throwable $e) {
        // Non-fatal if index already updated or cannot alter concurrently
    }
}

/**
 * Insert valid unseen solves for a player in at most 2 fast indexed queries
 * instead of N per-question round-trips.
 */
function t2t_lb_insert_solves_batch(PDO $pdo, int $playerId, array $incomingItems, int $now, int $maxRoom = 55): array {
    if ($maxRoom <= 0) {
        return [0, 0, count($incomingItems)];
    }
    $candidates = [];
    foreach ($incomingItems as $gi) {
        if (!is_array($gi)) continue;
        $qid = trim((string) ($gi['id'] ?? ''));
        if (!t2t_lb_is_valid_qid($qid) || isset($candidates[$qid])) continue;
        $candidates[$qid] = !empty($gi['correct']) ? 1 : 0;
    }
    if (empty($candidates)) {
        return [0, 0, 0];
    }

    $qids = array_keys($candidates);
    $placeholders = implode(',', array_fill(0, count($qids), '?'));
    $chk = $pdo->prepare("SELECT `question_id` FROM `quiz_solves` WHERE `player_id` = ? AND `question_id` IN ($placeholders)");
    $chk->execute(array_merge([$playerId], $qids));
    $already = [];
    foreach ($chk->fetchAll(PDO::FETCH_COLUMN) as $existingId) {
        $already[(string) $existingId] = true;
    }

    $toInsert = [];
    $dupCount = count($already);
    $newS = 0;
    $newC = 0;
    foreach ($candidates as $qid => $ic) {
        if (isset($already[$qid])) continue;
        if ($newS >= $maxRoom) break;
        $toInsert[] = [$playerId, $qid, $ic, $now];
        $newS++;
        $newC += $ic;
    }

    if (!empty($toInsert)) {
        $rowSql = implode(',', array_fill(0, count($toInsert), '(?, ?, ?, ?)'));
        $params = [];
        foreach ($toInsert as $row) {
            $params[] = $row[0];
            $params[] = $row[1];
            $params[] = $row[2];
            $params[] = $row[3];
        }
        $ins = $pdo->prepare("INSERT IGNORE INTO `quiz_solves` (`player_id`, `question_id`, `is_correct`, `solved_at`) VALUES $rowSql");
        $ins->execute($params);
    }

    return [$newS, $newC, $dupCount];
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
        SELECT `username`, `solved_count`, `correct_count`, `best_streak`, `elapsed_sec`, `token_hash`
        FROM `quiz_players`
        ORDER BY `correct_count` DESC,
                 `elapsed_sort` ASC,
                 `best_streak` DESC,
                 `updated_at` ASC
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
            'elapsedSec' => (int) ($r['elapsed_sec'] ?? 0),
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
        SELECT `username`, `email`, `solved_count`, `correct_count`, `best_streak`, `elapsed_sec`, `elapsed_sort`, `completed_decks`, `updated_at`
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
    $eSec = (int) ($p['elapsed_sec'] ?? 0);
    $eSort = (int) ($p['elapsed_sort'] ?? ($eSec > 0 ? $eSec : 4294967295));
    $u = (int) $p['updated_at'];

    $rankStmt = $pdo->prepare("
        SELECT 1 + COUNT(*) FROM `quiz_players`
        WHERE (`correct_count` > :c1)
           OR (`correct_count` = :c2 AND `elapsed_sort` < :e1)
           OR (`correct_count` = :c3 AND `elapsed_sort` = :e2 AND `best_streak` > :b1)
           OR (`correct_count` = :c4 AND `elapsed_sort` = :e3 AND `best_streak` = :b2 AND `updated_at` < :u1)
    ");
    $rankStmt->execute([
        ':c1' => $c,
        ':c2' => $c, ':e1' => $eSort,
        ':c3' => $c, ':e2' => $eSort, ':b1' => $b,
        ':c4' => $c, ':e3' => $eSort, ':b2' => $b, ':u1' => $u,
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
        'elapsedSec'     => $eSec,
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
        $ca = (int) ($a['correct'] ?? 0);
        $cb = (int) ($b['correct'] ?? 0);
        if ($ca !== $cb) return $cb <=> $ca;
        $eaRaw = (int) ($a['elapsedSec'] ?? 0);
        $ebRaw = (int) ($b['elapsedSec'] ?? 0);
        $ea = $eaRaw > 0 ? $eaRaw : 4294967295;
        $eb = $ebRaw > 0 ? $ebRaw : 4294967295;
        if ($ea !== $eb) return $ea <=> $eb;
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
            'elapsedSec' => (int) ($p['elapsedSec'] ?? 0),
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
$isBeacon = !empty($input['beacon']);

$pdo = t2t_get_pdo();

if ($pdo !== null && !is_file($backfillFlag)) {
    try {
        t2t_lb_ensure_columns($pdo);
        t2t_lb_invalidate_top_cache($topCachePath);
        @file_put_contents($backfillFlag, (string) time());
    } catch (Throwable $e) {
        // Will retry next request if transient
    }
}

if ($method === 'GET' || $action === 'list') {
    $tok = t2t_lb_clean_token((string) ($_GET['token'] ?? ($input['token'] ?? '')));
    $tokHash = $tok !== '' ? hash('sha256', $tok) : '';

    if ($pdo !== null) {
        try {
            echo json_encode(t2t_lb_mysql_payload($pdo, $tokHash, $topCachePath, $isLite));
        } catch (PDOException $e) {
            if ($e->getCode() === '42S02' || $e->getCode() === '42S22') {
                t2t_lb_ensure_tables($pdo);
                t2t_lb_ensure_columns($pdo);
                t2t_lb_invalidate_top_cache($topCachePath);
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

$clientSpanSec = max(0, min(604800, (int) ($input['elapsedSec'] ?? ($input['elapsed_sec'] ?? 0))));
$clientBestStreak = max(0, min(55, (int) ($input['streak'] ?? 0)));

// =============================================================================
// MYSQL PRODUCTION PATH
// =============================================================================
if ($pdo !== null) {
    $now = time();

    $runMysql = static function () use ($pdo, $action, $input, $tokenHash, $incomingItems, $incomingDecks, $clientSpanSec, $clientBestStreak, $now, $topCachePath, $isLite, $isBeacon): array {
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

            $chkTok = $pdo->prepare("SELECT `id`, `email`, `solved_count`, `best_streak`, `first_answer_at`, `last_answer_at`, `elapsed_sec`, `completed_decks` FROM `quiz_players` WHERE `token_hash` = :th LIMIT 1 FOR UPDATE");
            $chkTok->execute([':th' => $tokenHash]);
            $existing = $chkTok->fetch();

            $doneDecks = [];
            $curSolved = 0;
            $curFirst = 0;
            $curLast = 0;
            $curElapsed = 0;
            $curBestStreak = $clientBestStreak;
            if ($existing) {
                $playerId  = (int) $existing['id'];
                $newEmail  = ($email !== '') ? $email : (string) $existing['email'];
                $curSolved = (int) ($existing['solved_count'] ?? 0);
                $curFirst  = (int) ($existing['first_answer_at'] ?? 0);
                $curLast   = (int) ($existing['last_answer_at'] ?? 0);
                $curElapsed = (int) ($existing['elapsed_sec'] ?? 0);
                $curBestStreak = max((int) ($existing['best_streak'] ?? 0), $clientBestStreak);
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
                    SET `username_key` = :uk, `username` = :u, `email` = :em, `best_streak` = :bs, `completed_decks` = :cd, `updated_at` = :ts
                    WHERE `id` = :id
                ");
                $upStmt->execute([
                    ':uk' => $key, ':u' => $username, ':em' => $newEmail,
                    ':bs' => $curBestStreak, ':cd' => json_encode(array_values($doneDecks)), ':ts' => $now, ':id' => $playerId,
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
                        (`username_key`, `username`, `email`, `token_hash`, `solved_count`, `correct_count`, `best_streak`, `first_answer_at`, `last_answer_at`, `elapsed_sec`, `elapsed_sort`, `completed_decks`, `created_at`, `updated_at`)
                    VALUES (:uk, :u, :em, :th, 0, 0, :bs, 0, 0, 0, 4294967295, :cd, :ca, :ua)
                ");
                $insStmt->execute([
                    ':uk' => $key, ':u' => $username, ':em' => $email, ':th' => $tokenHash,
                    ':bs' => $curBestStreak, ':cd' => json_encode($doneDecks), ':ca' => $now, ':ua' => $now,
                ]);
                $playerId = (int) $pdo->lastInsertId();
            }

            if (!empty($incomingItems)) {
                $room = max(0, 55 - $curSolved);
                [$newS, $newC] = t2t_lb_insert_solves_batch($pdo, $playerId, $incomingItems, $now, $room);
                if ($newS > 0) {
                    $newFirst = $curFirst > 0 ? $curFirst : (($clientSpanSec > 0 && $clientSpanSec <= 3600) ? max(1, $now - $clientSpanSec) : $now);
                    $newLast  = max($curLast, $now);
                    $newElap  = max($curElapsed, max(1, $newLast - $newFirst));
                    $newSort  = $newElap > 0 ? $newElap : 4294967295;
                    $updCnt = $pdo->prepare("
                        UPDATE `quiz_players`
                        SET `solved_count` = LEAST(55, `solved_count` + :ds),
                            `correct_count` = LEAST(55, `correct_count` + :dc),
                            `first_answer_at` = :fa,
                            `last_answer_at` = :la,
                            `elapsed_sec` = :es,
                            `elapsed_sort` = :eso,
                            `updated_at` = :ts
                        WHERE `id` = :id
                    ");
                    $updCnt->execute([
                        ':ds' => $newS, ':dc' => $newC,
                        ':fa' => $newFirst, ':la' => $newLast, ':es' => $newElap, ':eso' => $newSort,
                        ':ts' => $now, ':id' => $playerId,
                    ]);
                }
            }

            $pdo->commit();
            t2t_lb_invalidate_top_cache($topCachePath);
            $payload = t2t_lb_mysql_payload($pdo, $tokenHash, $topCachePath, $isLite);
            $payload['username'] = $username;
            return $payload;
        }

        if ($action === 'record' || $action === 'record_batch') {
            $streak = $clientBestStreak;
            $pdo->beginTransaction();

            $pStmt = $pdo->prepare("SELECT `id`, `solved_count`, `best_streak`, `first_answer_at`, `last_answer_at`, `elapsed_sec`, `completed_decks` FROM `quiz_players` WHERE `token_hash` = :th LIMIT 1 FOR UPDATE");
            $pStmt->execute([':th' => $tokenHash]);
            $p = $pStmt->fetch();

            if (!$p) {
                $pdo->rollBack();
                return ['ok' => false, 'code' => 'NOT_REGISTERED', 'message' => 'Set your fan name to record questions on the Top 10 leaderboard.'];
            }

            $playerId = (int) $p['id'];
            $room = max(0, 55 - (int) ($p['solved_count'] ?? 0));
            [$newS, $newC, $dupCount] = t2t_lb_insert_solves_batch($pdo, $playerId, $incomingItems, $now, $room);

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
                $fa = (int) ($p['first_answer_at'] ?? 0);
                $la = (int) ($p['last_answer_at'] ?? 0);
                $es = (int) ($p['elapsed_sec'] ?? 0);
                if ($newS > 0) {
                    $fa = $fa > 0 ? $fa : (($clientSpanSec > 0 && $clientSpanSec <= 3600) ? max(1, $now - $clientSpanSec) : $now);
                    $la = max($la, $now);
                    $es = max($es, max(1, $la - $fa));
                }
                $esSort = $es > 0 ? $es : 4294967295;
                $upd = $pdo->prepare("
                    UPDATE `quiz_players`
                    SET `solved_count` = LEAST(55, `solved_count` + :ds),
                        `correct_count` = LEAST(55, `correct_count` + :dc),
                        `best_streak` = :bs,
                        `first_answer_at` = :fa,
                        `last_answer_at` = :la,
                        `elapsed_sec` = :es,
                        `elapsed_sort` = :eso,
                        `completed_decks` = :cd,
                        `updated_at` = :ts
                    WHERE `id` = :id
                ");
                $upd->execute([
                    ':ds' => $newS, ':dc' => $newC, ':bs' => $best,
                    ':fa' => $fa, ':la' => $la, ':es' => $es, ':eso' => $esSort,
                    ':cd' => json_encode(array_values($doneDecks)), ':ts' => $now, ':id' => $playerId,
                ]);
                t2t_lb_invalidate_top_cache($topCachePath);
            }

            $pdo->commit();
            if ($isBeacon) {
                return ['ok' => true, 'beacon' => true, 'added' => $newS];
            }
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
        if ($e->getCode() === '42S02' || $e->getCode() === '42S22') {
            try {
                t2t_lb_ensure_tables($pdo);
                t2t_lb_ensure_columns($pdo);
                t2t_lb_invalidate_top_cache($topCachePath);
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
                    $entry['bestStreak'] = max((int) ($entry['bestStreak'] ?? 0), $clientBestStreak);
                    $entry['updatedAt'] = time();
                } else {
                    $entry = [
                        'username' => $username, 'email' => $email, 'tokenHash' => $tokenHash,
                        'solved' => 0, 'correct' => 0, 'bestStreak' => $clientBestStreak,
                        'firstAnswerAt' => 0, 'lastAnswerAt' => 0, 'elapsedSec' => 0,
                        'solvedIds' => [], 'completedDecks' => [],
                        'createdAt' => time(), 'updatedAt' => time(),
                    ];
                }

                $seenIds = array_fill_keys((array) ($entry['solvedIds'] ?? []), true);
                $regNew = 0;
                foreach ($incomingItems as $gi) {
                    if (!is_array($gi)) continue;
                    $qid = trim((string) ($gi['id'] ?? ''));
                    if (t2t_lb_is_valid_qid($qid) && !isset($seenIds[$qid])) {
                        if (count($entry['solvedIds']) >= 55) break;
                        $seenIds[$qid] = true;
                        $entry['solvedIds'][] = $qid;
                        $entry['solved'] = count($entry['solvedIds']);
                        if (!empty($gi['correct'])) $entry['correct'] = min($entry['solved'], (int) $entry['correct'] + 1);
                        $regNew++;
                    }
                }
                if ($regNew > 0) {
                    $jNow = time();
                    $jFa = (int) ($entry['firstAnswerAt'] ?? 0);
                    $jLa = (int) ($entry['lastAnswerAt'] ?? 0);
                    $jEs = (int) ($entry['elapsedSec'] ?? 0);
                    $jFa = $jFa > 0 ? $jFa : (($clientSpanSec > 0 && $clientSpanSec <= 3600) ? max(1, $jNow - $clientSpanSec) : $jNow);
                    $jLa = max($jLa, $jNow);
                    $entry['firstAnswerAt'] = $jFa;
                    $entry['lastAnswerAt']  = $jLa;
                    $entry['elapsedSec']    = max($jEs, max(1, $jLa - $jFa));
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
            $streak = $clientBestStreak;
            $seenIds = array_fill_keys((array) ($players[$foundKey]['solvedIds'] ?? []), true);
            $newS = 0;
            $dupCount = 0;
            foreach ($incomingItems as $gi) {
                if (!is_array($gi)) continue;
                $qid = trim((string) ($gi['id'] ?? ''));
                if (!t2t_lb_is_valid_qid($qid)) continue;
                if (!isset($seenIds[$qid])) {
                    if (count($players[$foundKey]['solvedIds'] ?? []) >= 55) {
                        $dupCount++;
                        continue;
                    }
                    $seenIds[$qid] = true;
                    $players[$foundKey]['solvedIds'][] = $qid;
                    $players[$foundKey]['solved'] = count($players[$foundKey]['solvedIds']);
                    if (!empty($gi['correct'])) $players[$foundKey]['correct'] = min($players[$foundKey]['solved'], (int) ($players[$foundKey]['correct'] ?? 0) + 1);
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
                $jNow = time();
                if ($newS > 0) {
                    $jFa = (int) ($players[$foundKey]['firstAnswerAt'] ?? 0);
                    $jLa = (int) ($players[$foundKey]['lastAnswerAt'] ?? 0);
                    $jEs = (int) ($players[$foundKey]['elapsedSec'] ?? 0);
                    $jFa = $jFa > 0 ? $jFa : (($clientSpanSec > 0 && $clientSpanSec <= 3600) ? max(1, $jNow - $clientSpanSec) : $jNow);
                    $jLa = max($jLa, $jNow);
                    $players[$foundKey]['firstAnswerAt'] = $jFa;
                    $players[$foundKey]['lastAnswerAt']  = $jLa;
                    $players[$foundKey]['elapsedSec']    = max($jEs, max(1, $jLa - $jFa));
                }
                $players[$foundKey]['updatedAt'] = $jNow;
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
