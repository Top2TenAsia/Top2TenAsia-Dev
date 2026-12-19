<?php
if (defined('T2T_READ_NEXT_RENDERED')) {
    return;
}
define('T2T_READ_NEXT_RENDERED', true);
if (!function_exists('t2t_related_articles')) {
    require_once __DIR__ . '/content-index.php';
}
$rn_bp = t2t_bp();
$rn_req = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/';
$rn_items = t2t_related_articles($rn_req, $article_category ?? 'K-Drama Top 10 List', $article_tags ?? [], 3);
if (!empty($rn_items)) :
?>
<section class="read-next-section" aria-label="Read next on Top2Ten Asia">
    <div class="read-next-header">
        <h3>Related &amp; Read Next</h3>
        <div class="read-next-quick-links">
            <a href="<?php echo htmlspecialchars($rn_bp ?: '/'); ?>/">Latest</a>
            <a href="<?php echo htmlspecialchars($rn_bp . '/trending'); ?>">Trending</a>
            <a href="<?php echo htmlspecialchars($rn_bp . '/top-10-lists'); ?>">Top 10 Lists</a>
            <a href="<?php echo htmlspecialchars($rn_bp . '/category-kdrama'); ?>">K-Drama</a>
        </div>
    </div>
    <div class="read-next-grid">
<?php foreach ($rn_items as $rn) : ?>
        <article class="read-next-card">
            <a href="<?php echo htmlspecialchars(t2t_resolve_url($rn['link'] ?? '')); ?>" class="read-next-thumb">
                <img src="<?php echo htmlspecialchars(t2t_resolve_url($rn['postImage'] ?? '')); ?>" alt="<?php echo htmlspecialchars($rn['title'] ?? ''); ?>" loading="lazy" decoding="async" />
            </a>
            <div class="read-next-body">
                <span class="read-next-cat"><?php echo htmlspecialchars($rn['category'] ?? 'Top 10'); ?></span>
                <h4><a href="<?php echo htmlspecialchars(t2t_resolve_url($rn['link'] ?? '')); ?>"><?php echo htmlspecialchars($rn['title'] ?? ''); ?></a></h4>
                <span class="read-next-date"><?php echo htmlspecialchars($rn['date'] ?? ''); ?></span>
            </div>
        </article>
<?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php
if (empty($quiz_promo_rendered)) {
    include __DIR__ . '/quiz-promo-box.php';
}
?>
<?php include __DIR__ . '/newsletter-box.php'; ?>
