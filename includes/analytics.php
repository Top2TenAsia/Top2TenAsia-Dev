<?php
/**
 * Shared Google Analytics include + retention event tracking.
 * Fires only on production host (top2tenasia.xyz) so local/dev sessions never pollute GA4 data.
 */
if (!function_exists('is_production_host')) {
    require_once __DIR__ . '/config.php';
}

if (is_production_host() && defined('GA_MEASUREMENT_ID') && GA_MEASUREMENT_ID !== '') :
    $ga_id = htmlspecialchars(GA_MEASUREMENT_ID, ENT_QUOTES, 'UTF-8');
?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $ga_id; ?>"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo $ga_id; ?>');

    // Retention & Engagement Event Tracking (Read Next, Watchlist, Reactions, Scroll Milestones)
    (function() {
        var sent50 = false, sent90 = false;
        window.addEventListener('scroll', function() {
            var docH = document.documentElement.scrollHeight - window.innerHeight;
            if (docH <= 200) return;
            var pct = (window.scrollY || window.pageYOffset || 0) / docH;
            if (!sent50 && pct >= 0.5) {
                sent50 = true;
                gtag('event', 'scroll_depth', { event_category: 'engagement', event_label: '50_percent' });
            }
            if (!sent90 && pct >= 0.9) {
                sent90 = true;
                gtag('event', 'scroll_depth', { event_category: 'engagement', event_label: '90_percent' });
            }
        }, { passive: true });

        document.addEventListener('click', function(e) {
            var el = e.target && e.target.closest ? e.target.closest('a, button') : null;
            if (!el) return;
            if (el.closest('.read-next-card')) {
                gtag('event', 'read_next_click', { event_category: 'retention', event_label: el.getAttribute('href') || '' });
            } else if (el.hasAttribute('data-watchlist-btn')) {
                gtag('event', 'watchlist_toggle', { event_category: 'retention', event_label: el.getAttribute('data-watchlist-url') || location.pathname });
            } else if (el.classList.contains('article-reaction-btn')) {
                gtag('event', 'article_reaction', { event_category: 'engagement', event_label: el.getAttribute('data-reaction') || 'react' });
            } else if (el.classList.contains('home-pill')) {
                gtag('event', 'category_filter_click', { event_category: 'navigation', event_label: (el.textContent || '').trim() });
            }
        });
    })();
    </script>
<?php endif; ?>
