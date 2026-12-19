<?php
/**
 * Article stats bar: view count + reactions (Like, Love).
 * Requires $article_slug to be set before including.
 * Reads from article/JSON/Stats.json and reacts via api/reaction.php.
 */
if (!isset($article_slug) || $article_slug === '') {
    return;
}
if (!function_exists('base_path')) {
    require_once dirname(__DIR__) . '/includes/config.php';
}
if (!defined('T2T_ARTICLE_STATS_RENDERED')) {
    define('T2T_ARTICLE_STATS_RENDERED', true);
}
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}
$stats_path = dirname(__DIR__) . '/article/JSON/Stats.json';
$view_count = 0;
$like_count = 0;
$love_count = 0;
if (file_exists($stats_path)) {
    $json = @json_decode(file_get_contents($stats_path), true);
    if (is_array($json) && isset($json[$article_slug])) {
        $view_count = (int) ($json[$article_slug]['views'] ?? 0);
        $like_count = (int) ($json[$article_slug]['like'] ?? 0);
        $love_count = (int) ($json[$article_slug]['love'] ?? 0);
    }
}
$current_reaction = $_SESSION['reaction'][$article_slug] ?? '';
$t2t_stats_base = function_exists('base_path') ? rtrim(base_path(), '/') : '';
$formatted_views = $view_count >= 1000 ? (round($view_count / 1000, 1) . 'k') : (string) $view_count;
?>
<div class="article-stats-bar" data-article-slug="<?php echo htmlspecialchars($article_slug); ?>" data-base-path="<?php echo htmlspecialchars($t2t_stats_base); ?>">
    <span class="article-stats-views"><i class="fa fa-eye" aria-hidden="true"></i> <span class="article-stat-num"><?php echo htmlspecialchars($formatted_views); ?></span> views</span>
    <div class="article-stats-reactions">
        <button type="button" class="article-reaction-btn<?php echo $current_reaction === 'like' ? ' reacted' : ''; ?>" data-reaction="like" aria-label="Like">
            <span class="article-reaction-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M1 21h4V9H1v12zm22-11c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.59 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-2z"/></svg></span>
            <span class="article-stat-num"><?php echo $like_count; ?></span>
        </button>
        <button type="button" class="article-reaction-btn<?php echo $current_reaction === 'love' ? ' reacted' : ''; ?>" data-reaction="love" aria-label="Love">
            <span class="article-reaction-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg></span>
            <span class="article-stat-num"><?php echo $love_count; ?></span>
        </button>
    </div>
</div>
<?php if (!defined('T2T_STATS_SCRIPT_PRINTED')) : define('T2T_STATS_SCRIPT_PRINTED', true); ?>
<script>
(function() {
    document.addEventListener('click', function(e) {
        var btn = e.target && e.target.closest ? e.target.closest('.article-reaction-btn') : null;
        if (!btn) return;
        var bar = btn.closest('.article-stats-bar');
        if (!bar) return;
        var slug = bar.getAttribute('data-article-slug');
        var base = bar.getAttribute('data-base-path') || '';
        var reaction = btn.getAttribute('data-reaction');
        var buttons = Array.prototype.slice.call(bar.querySelectorAll('.article-reaction-btn'));
        var url = base + '/api/reaction.php';

        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'article=' + encodeURIComponent(slug) + '&reaction=' + encodeURIComponent(reaction)
        })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (!data || typeof data.like !== 'number' || typeof data.love !== 'number') return;
                buttons.forEach(function(b) {
                    var num = b.querySelector('.article-stat-num');
                    if (num) {
                        num.textContent = b.getAttribute('data-reaction') === 'like' ? data.like : data.love;
                    }
                    b.classList.remove('reacted');
                });
                if (data.current === 'like' || data.current === 'love') {
                    var active = bar.querySelector('.article-reaction-btn[data-reaction="' + data.current + '"]');
                    if (active) active.classList.add('reacted');
                }
            })
            .catch(function() {});
    });
})();
</script>
<?php endif; ?>
