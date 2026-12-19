<?php
/**
 * Closes the main column and opens the related-articles sidebar.
 * Include immediately before mini-post.php (after in-article ads).
 */
if (!function_exists('t2t_related_articles')) {
    require_once dirname(__DIR__, 2) . '/includes/content-index.php';
}
$bp = t2t_bp();
$req_path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/';
$matched = t2t_related_articles($req_path, $article_category ?? '', $article_tags ?? [], 3);

$readnext_cards = [];
foreach ($matched as $item) {
    $readnext_cards[] = [
        'title'    => $item['title'] ?? '',
        'date'     => $item['date'] ?? '',
        'category' => $item['category'] ?? 'Trending',
        'href'     => t2t_resolve_url($item['link'] ?? ''),
        'img'      => t2t_resolve_url($item['postImage'] ?? ''),
    ];
}
?>
<?php if (!empty($readnext_cards)) : ?>
<section class="read-next-section" aria-label="Read next on Top2Ten Asia">
    <div class="read-next-header">
        <h3>Related &amp; Read Next</h3>
        <div class="read-next-quick-links">
            <button type="button" class="watchlist-toggle-btn" data-watchlist-btn data-watchlist-url="<?php echo htmlspecialchars($req_path); ?>" data-watchlist-cat="<?php echo htmlspecialchars($article_category ?? 'K-Drama'); ?>" aria-pressed="false">
                <i class="fa fa-bookmark" aria-hidden="true"></i>
                <span class="watchlist-btn-label">Save to Watchlist</span>
            </button>
            <a href="<?php echo htmlspecialchars($bp . '/watchlist'); ?>">My Watchlist</a>
            <a href="<?php echo htmlspecialchars($bp ?: '/'); ?>/">Latest</a>
            <a href="<?php echo htmlspecialchars($bp . '/trending'); ?>">Trending</a>
            <a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>">Top 10 Lists</a>
            <a href="<?php echo htmlspecialchars($bp . '/category-kdrama'); ?>">K-Drama</a>
        </div>
    </div>
    <div class="read-next-grid">
<?php foreach ($readnext_cards as $rn) : ?>
        <article class="read-next-card">
            <a href="<?php echo htmlspecialchars($rn['href']); ?>" class="read-next-thumb">
                <img src="<?php echo htmlspecialchars($rn['img']); ?>" alt="<?php echo htmlspecialchars($rn['title']); ?>" loading="lazy" decoding="async" />
            </a>
            <div class="read-next-body">
                <span class="read-next-cat"><?php echo htmlspecialchars($rn['category']); ?></span>
                <h4><a href="<?php echo htmlspecialchars($rn['href']); ?>"><?php echo htmlspecialchars($rn['title']); ?></a></h4>
                <span class="read-next-date"><?php echo htmlspecialchars($rn['date']); ?></span>
            </div>
        </article>
<?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php
require_once dirname(__DIR__, 2) . '/includes/donation-config.php';
if (DONATION_SUPPORT_POPUP_ENABLED) {
    include __DIR__ . '/donation-panel.php';
    ?>
<script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/donation.js"></script>
    <?php
}
?>
<?php
if (empty($quiz_promo_rendered)) {
    include dirname(__DIR__, 2) . '/includes/quiz-promo-box.php';
}
?>
<script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/watchlist.js" defer></script>
<?php include dirname(__DIR__, 2) . '/includes/newsletter-box.php'; ?>
</div><!-- .single-article-main -->
<aside class="article-related-sidebar" aria-label="Related articles">
