<?php
/**
 * Event-Specific Seasonal Holiday Banner (placed safely inside #main on homepage).
 * Controlled via ACTIVE_SEASON_THEME in includes/theme-config.php.
 */
if (!function_exists('t2t_is_season_active')) {
    require_once __DIR__ . '/theme-config.php';
}
if (!t2t_is_season_active('christmas_newyear')) {
    return;
}
$s_bp = function_exists('base_path') ? rtrim(base_path(), '/') : '';
$s_label = defined('SEASON_BANNER_LABEL') ? SEASON_BANNER_LABEL : 'Winter Watchlist';
$s_text  = defined('SEASON_BANNER_TEXT') ? SEASON_BANNER_TEXT : 'Cozy Christmas & New Year K-Drama Season — Warm up with our 2026 Top 15 Picks & Quiz';
$s_href  = $s_bp . (defined('SEASON_BANNER_LINK') ? SEASON_BANNER_LINK : '/article/best-korean-dramas-of-2026');
?>
<div class="t2t-season-ribbon" id="t2t-season-ribbon" role="region" aria-label="Holiday seasonal picks">
    <div class="t2t-season-inner">
        <span class="t2t-season-tree-icon" aria-hidden="true">
            <svg viewBox="0 0 36 36" width="28" height="28" xmlns="http://www.w3.org/2000/svg">
                <polygon points="18,2 19.6,5.3 23.2,5.8 20.6,8.2 21.2,11.8 18,10.1 14.8,11.8 15.4,8.2 12.8,5.8 16.4,5.3" fill="#fbbf24"/>
                <polygon points="18,7 9,17 27,17" fill="#16a34a"/>
                <polygon points="18,13 7,24 29,24" fill="#15803d"/>
                <polygon points="18,19 5,30 31,30" fill="#166534"/>
                <rect x="15.5" y="30" width="5" height="4.5" rx="1" fill="#78350f"/>
                <rect x="3" y="27" width="8" height="7" rx="1.2" fill="#e11d48"/>
                <rect x="6.2" y="27" width="1.6" height="7" fill="#fbbf24"/>
                <rect x="25" y="28" width="8" height="6" rx="1.2" fill="#0284c7"/>
                <rect x="28.2" y="28" width="1.6" height="6" fill="#fde047"/>
                <circle cx="15" cy="20" r="1.4" fill="#f43f5e"/>
                <circle cx="21" cy="22" r="1.4" fill="#fde047"/>
                <circle cx="16" cy="27" r="1.4" fill="#38bdf8"/>
            </svg>
        </span>
        <div class="t2t-season-copy">
            <span class="t2t-season-pill"><?php echo htmlspecialchars($s_label, ENT_QUOTES, 'UTF-8'); ?></span>
            <a href="<?php echo htmlspecialchars($s_href, ENT_QUOTES, 'UTF-8'); ?>" class="t2t-season-link">
                <?php echo htmlspecialchars($s_text, ENT_QUOTES, 'UTF-8'); ?> &rarr;
            </a>
        </div>
        <button type="button" class="t2t-season-close" id="t2t-season-close" aria-label="Dismiss holiday banner">&times;</button>
    </div>
</div>
<script>
(function() {
    var key = 't2t_winter_banner_2026_dismissed';
    var bar = document.getElementById('t2t-season-ribbon');
    var btn = document.getElementById('t2t-season-close');
    if (!bar) return;
    try {
        if (localStorage.getItem(key) === '1') { bar.style.display = 'none'; }
    } catch (e) {}
    if (btn) {
        btn.addEventListener('click', function() {
            bar.style.display = 'none';
            try { localStorage.setItem(key, '1'); } catch (e) {}
        });
    }
})();
</script>
