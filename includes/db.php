<?php
/**
 * Shared PDO MySQL connection helper with graceful null fallback.
 * When `includes/db-config.php` does not exist or credentials are placeholders,
 * returns null so endpoints can fall back cleanly to local JSON storage.
 */

function t2t_get_pdo(): ?PDO {
    static $cached = false;
    static $pdo = null;

    if ($cached) {
        return $pdo;
    }
    $cached = true;

    $cfgFile = __DIR__ . '/db-config.php';
    if (!is_file($cfgFile)) {
        return null;
    }

    require_once $cfgFile;

    if (!defined('T2T_DB_HOST') || !defined('T2T_DB_NAME') || !defined('T2T_DB_USER') || !defined('T2T_DB_PASS')) {
        return null;
    }
    if (T2T_DB_NAME === '' || strpos(T2T_DB_NAME, 'XXXXXXXXX') !== false) {
        return null;
    }

    $charset = defined('T2T_DB_CHARSET') ? T2T_DB_CHARSET : 'utf8mb4';
    $hosts = [T2T_DB_HOST];
    if (strtolower((string) T2T_DB_HOST) === 'localhost') {
        $hosts[] = '127.0.0.1';
    }

    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    foreach ($hosts as $h) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $h, T2T_DB_NAME, $charset);
        try {
            $pdo = new PDO($dsn, T2T_DB_USER, T2T_DB_PASS, $opts);
            return $pdo;
        } catch (Throwable $e) {
            $pdo = null;
        }
    }

    return $pdo;
}
