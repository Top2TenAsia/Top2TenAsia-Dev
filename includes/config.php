<?php
/**
 * Site config - single place for base URL, base path, analytics, and monetization IDs.
 * Change SITE_BASE_URL here when moving to staging or another domain.
 * Use site_url() for canonical and og:url in PHP; internal links use base_path() so they work in subfolders (e.g. local /Top2TenAsia-Dev/).
 */
if (!defined('SITE_BASE_URL')) {
    define('SITE_BASE_URL', 'https://www.top2tenasia.xyz');
}

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}

/**
 * Google Analytics tag ID.
 * Replace with your native GA4 Measurement ID (e.g. 'G-XXXXXXXXXX') once confirmed in GA4 Admin > Data Streams.
 */
if (!defined('GA_MEASUREMENT_ID')) {
    define('GA_MEASUREMENT_ID', 'UA-160757768-2');
}

/**
 * Google AdSense Publisher ID.
 */
if (!defined('ADSENSE_CLIENT_ID')) {
    define('ADSENSE_CLIENT_ID', 'ca-pub-2272028859368526');
}

if (!defined('ADSENSE_PUB_ID')) {
    define('ADSENSE_PUB_ID', 'pub-2272028859368526');
}

/**
 * True only when running on the live production domain (excludes localhost / dev traffic from GA4).
 */
function is_production_host() {
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $host = preg_replace('/:\d+$/', '', $host);
    if ($host === '' || strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
        return false;
    }
    return strpos($host, 'top2tenasia.xyz') !== false;
}

/**
 * Base path for internal links (empty on production, /Top2TenAsia-Dev when running locally in that folder).
 * Prevents links from "skipping" the project folder when opened as https://localhost/Top2TenAsia-Dev/
 */
if (!defined('BASE_PATH')) {
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $is_production = (strpos($host, 'top2tenasia.xyz') !== false);
    $uri = $_SERVER['REQUEST_URI'] ?? $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
    $uri = str_replace('\\', '/', $uri);
    $scriptDir = str_replace('\\', '/', __DIR__);
    $in_subfolder = (strpos($uri, '/Top2TenAsia-Dev') !== false)
        || (stripos($scriptDir, 'Top2TenAsia-Dev') !== false && (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false));
    define('BASE_PATH', (!$is_production && $in_subfolder) ? '/Top2TenAsia-Dev' : '');
}

/**
 * Echo-safe base path for href and src (always starts with / or is empty).
 * Usage: <a href="<?php echo base_path(); ?>/">Home</a>
 */
function base_path() {
    return defined('BASE_PATH') ? BASE_PATH : '';
}

/**
 * Absolute URL for a path (for meta tags, canonical, og:url).
 * @param string $path Root-relative path, e.g. /article/foo or /top-10-lists
 * @return string
 */
function site_url($path = '') {
    $path = ltrim($path, '/');
    return rtrim(SITE_BASE_URL, '/') . ($path ? '/' . $path : '');
}
