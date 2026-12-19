<?php
/**
 * Twinkling Christmas & New Year Fairy String Lights attached neatly under #header.
 * Controlled via ACTIVE_SEASON_THEME in includes/theme-config.php.
 */
if (!function_exists('t2t_is_season_active')) {
    require_once __DIR__ . '/theme-config.php';
}
if (!t2t_is_season_active('christmas_newyear')) {
    return;
}
$bulbs = array('red', 'gold', 'green', 'ice', 'red', 'gold', 'green', 'ice', 'red', 'gold', 'green', 'ice', 'red', 'gold', 'green', 'ice', 'red', 'gold', 'green', 'ice');
?>
<div class="t2t-xmas-lights" aria-hidden="true">
    <svg class="t2t-lights-wire" viewBox="0 0 1200 18" preserveAspectRatio="none">
        <path d="M0,2 Q30,13 60,3 T120,3 T180,3 T240,3 T300,3 T360,3 T420,3 T480,3 T540,3 T600,3 T660,3 T720,3 T780,3 T840,3 T900,3 T960,3 T1020,3 T1080,3 T1140,3 T1200,3" fill="none" stroke="rgba(100,116,139,0.45)" stroke-width="1.5"/>
    </svg>
    <div class="t2t-bulbs-row">
        <?php foreach ($bulbs as $idx => $color) : ?>
            <span class="t2t-bulb t2t-bulb-<?php echo $color; ?><?php echo ($idx % 2 === 1) ? ' is-alt' : ''; ?>"></span>
        <?php endforeach; ?>
    </div>
</div>
