<?php
/**
 * Event-Specific Falling Christmas Overlay (Gift Boxes, Christmas Trees, Stars & Snowflakes).
 * Optimized with reusable SVG <symbol> sprite and post-paint activation so page load is unaffected.
 * Automatically disabled when ACTIVE_SEASON_THEME in includes/theme-config.php is set to 'none'.
 */
if (!function_exists('t2t_is_season_active')) {
    require_once __DIR__ . '/theme-config.php';
}
if (!t2t_is_season_active('christmas_newyear')) {
    return;
}
$items = array(
    array('id' => 't2t-sym-gift-red',   'w' => 20, 'h' => 20),
    array('id' => 't2t-sym-snow',       'w' => 15, 'h' => 15),
    array('id' => 't2t-sym-tree',       'w' => 20, 'h' => 22),
    array('id' => 't2t-sym-star',       'w' => 14, 'h' => 14),
    array('id' => 't2t-sym-gift-green', 'w' => 19, 'h' => 19),
    array('id' => 't2t-sym-snow',       'w' => 14, 'h' => 14),
    array('id' => 't2t-sym-tree',       'w' => 19, 'h' => 21),
    array('id' => 't2t-sym-gift-red',   'w' => 18, 'h' => 18),
    array('id' => 't2t-sym-star',       'w' => 13, 'h' => 13),
    array('id' => 't2t-sym-snow',       'w' => 15, 'h' => 15)
);
?>
<svg width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true">
    <defs>
        <symbol id="t2t-sym-gift-red" viewBox="0 0 32 32">
            <rect x="4" y="12" width="24" height="16" rx="2.5" fill="#e11d48"/>
            <rect x="3" y="8" width="26" height="5.5" rx="2" fill="#be123c"/>
            <rect x="14" y="8" width="4" height="20" fill="#fbbf24"/>
            <rect x="4" y="17" width="24" height="3.5" fill="#fbbf24"/>
            <path d="M16 8 C12 2, 7 5, 11 8 Z" fill="#fbbf24"/>
            <path d="M16 8 C20 2, 25 5, 21 8 Z" fill="#fbbf24"/>
        </symbol>
        <symbol id="t2t-sym-gift-green" viewBox="0 0 32 32">
            <rect x="4" y="12" width="24" height="16" rx="2.5" fill="#15803d"/>
            <rect x="3" y="8" width="26" height="5.5" rx="2" fill="#166534"/>
            <rect x="14" y="8" width="4" height="20" fill="#fde047"/>
            <rect x="4" y="17" width="24" height="3.5" fill="#f87171"/>
            <path d="M16 8 C12 2, 7 5, 11 8 Z" fill="#fde047"/>
            <path d="M16 8 C20 2, 25 5, 21 8 Z" fill="#fde047"/>
        </symbol>
        <symbol id="t2t-sym-tree" viewBox="0 0 32 36">
            <polygon points="16,2 17.6,5.5 21.3,6 18.6,8.4 19.3,12 16,10.2 12.7,12 13.4,8.4 10.7,6 14.4,5.5" fill="#fbbf24"/>
            <polygon points="16,7 7,17 25,17" fill="#16a34a"/>
            <polygon points="16,13 5,24 27,24" fill="#15803d"/>
            <polygon points="16,19 4,30 28,30" fill="#166534"/>
            <rect x="13.5" y="30" width="5" height="5" rx="1" fill="#78350f"/>
            <circle cx="13" cy="20" r="1.4" fill="#f43f5e"/>
            <circle cx="19" cy="22" r="1.4" fill="#fde047"/>
            <circle cx="14" cy="27" r="1.4" fill="#38bdf8"/>
        </symbol>
        <symbol id="t2t-sym-snow" viewBox="0 0 24 24">
            <g fill="none" stroke="#38bdf8" stroke-width="2.1" stroke-linecap="round">
                <line x1="12" y1="2" x2="12" y2="22"/>
                <line x1="2" y1="12" x2="22" y2="12"/>
                <line x1="4.9" y1="4.9" x2="19.1" y2="19.1"/>
                <line x1="19.1" y1="4.9" x2="4.9" y2="19.1"/>
            </g>
        </symbol>
        <symbol id="t2t-sym-star" viewBox="0 0 24 24">
            <polygon points="12,2 14.9,8.6 22,9.3 16.6,14 18.2,21 12,17.3 5.8,21 7.4,14 2,9.3 9.1,8.6" fill="#fbbf24"/>
        </symbol>
    </defs>
</svg>
<div class="t2t-snow-layer" id="t2t-snow-layer" aria-hidden="true">
    <?php foreach ($items as $it) : ?>
        <span class="t2t-flake"><svg width="<?php echo (int) $it['w']; ?>" height="<?php echo (int) $it['h']; ?>"><use href="#<?php echo $it['id']; ?>"/></svg></span>
    <?php endforeach; ?>
</div>
<script>
(function() {
    var layer = document.getElementById('t2t-snow-layer');
    if (!layer) return;
    function activateSnow() {
        layer.classList.add('is-active');
    }
    if ('requestIdleCallback' in window) {
        requestIdleCallback(activateSnow, { timeout: 600 });
    } else {
        setTimeout(activateSnow, 250);
    }
})();
</script>
