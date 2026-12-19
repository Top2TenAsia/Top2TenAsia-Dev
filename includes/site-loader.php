<?php
/**
 * Lightweight, non-blocking Cute Cat Page Loader with randomized friendly fan messages.
 * Controlled via ENABLE_CUTE_CAT_LOADER in includes/theme-config.php.
 *
 * Performance & SEO design:
 *  - Pure inline SVG (0 extra network requests).
 *  - Never sets display:none on main page content so LCP & search crawlers see content immediately.
 *  - Dismisses smoothly on DOMContentLoaded (capped at 450ms max) and on link navigation.
 */
if (!function_exists('t2t_is_season_active')) {
    require_once __DIR__ . '/theme-config.php';
}
if (!defined('ENABLE_CUTE_CAT_LOADER') || !ENABLE_CUTE_CAT_LOADER) {
    return;
}
$is_winter_cat = t2t_is_season_active('christmas_newyear');
?>
<div id="t2t-cat-loader" class="t2t-cat-loader<?php echo $is_winter_cat ? ' is-winter' : ''; ?>" role="status" aria-live="polite" aria-label="Loading Top2Ten Asia">
    <div class="t2t-cat-card">
        <?php if ($is_winter_cat) : ?>
        <div class="t2t-cat-winter-strip" aria-hidden="true">
            <span class="t2t-mini-bulb is-red"></span>
            <span class="t2t-mini-bulb is-gold"></span>
            <span class="t2t-mini-bulb is-green"></span>
            <span class="t2t-mini-bulb is-ice"></span>
            <span class="t2t-mini-bulb is-red"></span>
        </div>
        <?php endif; ?>
        <div class="t2t-kitty-wrap" aria-hidden="true">
            <svg class="t2t-kitty-svg" viewBox="0 0 120 110" width="76" height="70" xmlns="http://www.w3.org/2000/svg">
                <!-- Cute wagging tail -->
                <path class="t2t-kitty-tail" d="M88 82 C104 78, 108 56, 96 52" fill="none" stroke="#ff6b81" stroke-width="7" stroke-linecap="round"/>
                <!-- Cozy body -->
                <ellipse cx="60" cy="82" rx="28" ry="20" fill="#fff5f7" stroke="#22252e" stroke-width="3"/>
                <!-- Winter scarf & festive Santa beanie when holiday theme active -->
                <?php if ($is_winter_cat) : ?>
                <path d="M37 68 Q60 76 83 68" fill="none" stroke="#16a34a" stroke-width="6.5" stroke-linecap="round"/>
                <path d="M68 70 L72 86" fill="none" stroke="#e11d48" stroke-width="5.5" stroke-linecap="round"/>
                <path d="M40 24 Q58 2 84 18 L80 28 L42 28 Z" fill="#e11d48" stroke="#22252e" stroke-width="2.2" stroke-linejoin="round"/>
                <circle cx="86" cy="18" r="4.5" fill="#ffffff" stroke="#22252e" stroke-width="2"/>
                <?php endif; ?>
                <!-- Ears -->
                <path d="M30 40 L24 14 L48 28 Z" fill="#fff5f7" stroke="#22252e" stroke-width="3" stroke-linejoin="round"/>
                <path d="M90 40 L96 14 L72 28 Z" fill="#fff5f7" stroke="#22252e" stroke-width="3" stroke-linejoin="round"/>
                <path d="M31 35 L28 20 L43 29 Z" fill="#ffb3c1"/>
                <path d="M89 35 L92 20 L77 29 Z" fill="#ffb3c1"/>
                <!-- Head -->
                <ellipse cx="60" cy="48" rx="34" ry="26" fill="#fff5f7" stroke="#22252e" stroke-width="3"/>
                <!-- Blush cheeks -->
                <ellipse cx="38" cy="54" rx="5.5" ry="3.2" fill="#ff9eb0" opacity="0.75"/>
                <ellipse cx="82" cy="54" rx="5.5" ry="3.2" fill="#ff9eb0" opacity="0.75"/>
                <!-- Happy blinking eyes -->
                <g class="t2t-kitty-eyes">
                    <circle cx="45" cy="45" r="4.2" fill="#22252e"/>
                    <circle cx="46.5" cy="43.6" r="1.4" fill="#ffffff"/>
                    <circle cx="75" cy="45" r="4.2" fill="#22252e"/>
                    <circle cx="76.5" cy="43.6" r="1.4" fill="#ffffff"/>
                </g>
                <!-- Tiny nose + :3 smile -->
                <polygon points="57,51 63,51 60,54.5" fill="#ff4b5c"/>
                <path d="M53 56 Q56.5 60 60 55.5 Q63.5 60 67 56" fill="none" stroke="#22252e" stroke-width="2.2" stroke-linecap="round"/>
                <!-- Little paws -->
                <ellipse cx="46" cy="95" rx="7" ry="5" fill="#ffffff" stroke="#22252e" stroke-width="2.5"/>
                <ellipse cx="74" cy="95" rx="7" ry="5" fill="#ffffff" stroke="#22252e" stroke-width="2.5"/>
                <!-- Tiny floating heart / snow sparkle -->
                <path class="t2t-kitty-heart" d="M103 24 C103 21, 98 20, 97 23 C96 20, 91 21, 91 24 C91 28, 97 31, 97 31 C97 31, 103 28, 103 24 Z" fill="<?php echo $is_winter_cat ? '#38bdf8' : '#ff4b5c'; ?>"/>
            </svg>
        </div>
        <div class="t2t-cat-text">
            <strong>Top2Ten Asia</strong>
            <span id="t2t-cat-msg">Brewing your next K-Drama obsession...</span>
        </div>
        <div class="t2t-cat-bar" aria-hidden="true"><span></span></div>
    </div>
</div>
<noscript><style>#t2t-cat-loader{display:none!important;}</style></noscript>
<script>
(function() {
    var loader = document.getElementById('t2t-cat-loader');
    var msgEl = document.getElementById('t2t-cat-msg');
    if (!loader) return;

    var messages = [
        "Brewing your next K-Drama obsession...",
        "Manifesting a happy ending for your second lead...",
        "Cueing that iconic OST chorus...",
        "Fetching fresh 2026 watchlists & star rankings...",
        "Checking Cha Eun-woo & Kim Ji-won updates...",
        "Popcorn ready? Episode 1 starts in a second...",
        "Sprinkling pure K-Drama magic on your screen..."
    ];
    <?php if ($is_winter_cat) : ?>
    messages.unshift("Warm cocoa + a snowy K-Drama marathon ahead...", "Happy Holidays! Unwrapping cozy winter K-Dramas...");
    <?php endif; ?>

    function pickMsg() {
        if (msgEl) {
            msgEl.textContent = messages[Math.floor(Math.random() * messages.length)];
        }
    }
    pickMsg();

    var closed = false;
    function hideLoader() {
        if (closed) return;
        closed = true;
        loader.classList.add('is-hidden');
        setTimeout(function() {
            loader.style.display = 'none';
        }, 280);
    }

    if (document.readyState === 'interactive' || document.readyState === 'complete') {
        setTimeout(hideLoader, 240);
    } else {
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(hideLoader, 220);
        });
    }
    // Hard safety cap so slow third-party resources never hold the loader
    setTimeout(hideLoader, 550);

    // Show quick cute kitty transition when clicking internal article/page links
    document.addEventListener('click', function(e) {
        var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!a) return;
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || a.target === '_blank') return;
        var href = a.getAttribute('href') || '';
        if (!href || href.charAt(0) === '#' || href.indexOf('mailto:') === 0 || href.indexOf('javascript:') === 0) return;
        try {
            var u = new URL(a.href, window.location.href);
            if (u.origin !== window.location.origin || u.pathname === window.location.pathname && u.search === window.location.search) return;
            pickMsg();
            closed = false;
            loader.style.display = 'flex';
            requestAnimationFrame(function() {
                loader.classList.remove('is-hidden');
            });
            setTimeout(hideLoader, 1600);
        } catch (err) {}
    });

    window.addEventListener('pageshow', function(ev) {
        if (ev.persisted) hideLoader();
    });
})();
</script>
