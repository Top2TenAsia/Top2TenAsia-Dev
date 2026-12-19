<?php
/**
 * Shared Event / Seasonal Theme & UI Loader Configuration.
 *
 * To switch off or change the seasonal theme across the ENTIRE site,
 * edit ONLY the ACTIVE_SEASON_THEME constant below:
 *   - 'christmas_newyear'  -> Cool frosted winter accents, light snowfall & holiday ribbon
 *   - 'none'               -> Standard editorial Top2Ten Asia theme (no seasonal styling)
 */
if (!defined('ACTIVE_SEASON_THEME')) {
    define('ACTIVE_SEASON_THEME', 'christmas_newyear');
}

if (!defined('SEASON_BANNER_LABEL')) {
    define('SEASON_BANNER_LABEL', 'Winter Watchlist');
}

if (!defined('SEASON_BANNER_TEXT')) {
    define('SEASON_BANNER_TEXT', 'Cozy Christmas & New Year K-Drama Season — Warm up with our 2026 Top 15 Picks & Quiz');
}

if (!defined('SEASON_BANNER_LINK')) {
    define('SEASON_BANNER_LINK', '/article/best-korean-dramas-of-2026');
}

if (!defined('ENABLE_CUTE_CAT_LOADER')) {
    define('ENABLE_CUTE_CAT_LOADER', true);
}

/**
 * Returns true if the specified seasonal theme (or any non-'none' theme) is active.
 */
function t2t_is_season_active($name = '') {
    $cur = defined('ACTIVE_SEASON_THEME') ? (string) ACTIVE_SEASON_THEME : 'none';
    if ($cur === '' || $cur === 'none') {
        return false;
    }
    return $name === '' ? true : ($cur === $name);
}
