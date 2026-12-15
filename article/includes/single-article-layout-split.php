<?php
/**
 * Closes the main column and opens the related-articles sidebar.
 * Include immediately before mini-post.php (after in-article ads).
 */
if (!function_exists('base_path')) {
    require_once dirname(__DIR__, 2) . '/includes/config.php';
}
$bp = rtrim(base_path(), '/');

$readnext_normalize = function ($p) {
    $p = rtrim((string) $p, '/');
    if ($p === '') return '/';
    $p = preg_replace('#\.php$#i', '', $p);
    return strtolower($p);
};

$req_path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
if ($bp !== '' && strpos($req_path, $bp) === 0) {
    $req_path = substr($req_path, strlen($bp)) ?: '/';
}
$current_norm = $readnext_normalize($req_path);

$readnext_cards = array();
$article_json_path = dirname(__DIR__) . '/JSON/Article.json';
if (is_file($article_json_path)) {
    $decoded_art = json_decode((string) @file_get_contents($article_json_path), true);
    if (isset($decoded_art['1']['articles']) && is_array($decoded_art['1']['articles'])) {
        foreach ($decoded_art['1']['articles'] as $item) {
            $raw_link = $item['link'] ?? '';
            if ($raw_link === '') continue;
            $item_norm = $readnext_normalize(parse_url($raw_link, PHP_URL_PATH) ?: $raw_link);
            if ($item_norm === $current_norm) continue;
            $href = preg_match('#^https?://#i', $raw_link) ? $raw_link : ($bp . '/' . ltrim($raw_link, '/'));
            $raw_img = $item['postImage'] ?? '';
            $img = preg_match('#^https?://#i', $raw_img) ? $raw_img : ($bp . '/' . ltrim($raw_img, '/'));
            $readnext_cards[] = array(
                'title'    => $item['title'] ?? '',
                'date'     => $item['date'] ?? '',
                'category' => $item['category'] ?? 'Trending',
                'href'     => $href,
                'img'      => $img,
            );
            if (count($readnext_cards) >= 3) break;
        }
    }
}
?>
<?php if (!empty($readnext_cards)) : ?>
<section class="read-next-section" aria-label="Read next on Top2Ten Asia">
    <div class="read-next-header">
        <h3>Read Next on Top2Ten Asia</h3>
        <div class="read-next-quick-links">
            <a href="<?php echo htmlspecialchars($bp ?: '/'); ?>/">Latest News</a>
            <a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>">Top 10 Lists</a>
            <a href="<?php echo htmlspecialchars($bp . '/category-kdrama'); ?>">K-Drama</a>
        </div>
    </div>
    <div class="read-next-grid">
<?php foreach ($readnext_cards as $rn) : ?>
        <article class="read-next-card">
            <a href="<?php echo htmlspecialchars($rn['href']); ?>" class="read-next-thumb">
                <img src="<?php echo htmlspecialchars($rn['img']); ?>" alt="<?php echo htmlspecialchars($rn['title']); ?>" loading="lazy" />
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
<script src="<?php echo base_path(); ?>/article/assets/js/donation.js"></script>
    <?php
}
?>
</div><!-- .single-article-main -->
<aside class="article-related-sidebar" aria-label="Related articles">
