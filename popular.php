<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$all_articles = t2t_load_articles_index();

$stats_data = [];
$stats_path = __DIR__ . '/article/JSON/Stats.json';
if (is_file($stats_path)) {
    $decoded = json_decode((string) @file_get_contents($stats_path), true);
    if (is_array($decoded)) {
        $stats_data = $decoded;
    }
}

$catalog_by_slug = [];
foreach ($all_articles as $art) {
    $link = $art['link'] ?? '';
    if ($link === '') continue;
    $slug = strtolower(basename(preg_replace('#\.php$#i', '', $link)));
    if (!isset($catalog_by_slug[$slug])) {
        $catalog_by_slug[$slug] = $art;
    }
}

$popular_items = [];
if (!empty($stats_data)) {
    uasort($stats_data, function ($a, $b) {
        return ((int) ($b['views'] ?? 0)) <=> ((int) ($a['views'] ?? 0));
    });
    foreach ($stats_data as $slug => $metrics) {
        $key = strtolower(preg_replace('#\.php$#i', '', (string) $slug));
        if (isset($catalog_by_slug[$key])) {
            $entry = $catalog_by_slug[$key];
            $entry['views'] = (int) ($metrics['views'] ?? 0);
            $entry['likes'] = (int) ($metrics['like'] ?? 0) + (int) ($metrics['love'] ?? 0);
            $popular_items[] = $entry;
            if (count($popular_items) >= 18) break;
        }
    }
}
if (empty($popular_items)) {
    $popular_items = array_slice($all_articles, 0, 12);
}

$canonical_url = site_url('/popular');
$page_title    = 'Most Popular K-Drama Lists & Stories | Top2Ten Asia';
$page_desc     = 'Browse the most viewed Korean drama rankings, upcoming K-drama schedules, and reader-favorite stories on Top2Ten Asia.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/includes/analytics.php'; ?>
    <?php include __DIR__ . '/includes/adsense-head.php'; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>" />
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:site_name" content="Top2Ten Asia" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars(site_url('/assets/top2ten-brand-og.jpg')); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261231" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />
    <link rel="manifest" href="<?php echo htmlspecialchars($bp); ?>/site.webmanifest" />
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        "name": "<?php echo addslashes($page_title); ?>",
        "description": "<?php echo addslashes($page_desc); ?>",
        "url": "<?php echo addslashes($canonical_url); ?>"
    }
    </script>
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include __DIR__ . '/article/header.php'; ?>

        <div id="main_other">
            <section class="home-masthead">
                <h1>Most Popular on Top2Ten Asia</h1>
                <p class="home-masthead-sub">Reader-favorite K-drama guides, Instagram celebrity rankings, and top-viewed stories ranked by engagement.</p>
                <nav class="home-filter-pills" aria-label="Explore popular hubs">
                    <a href="<?php echo htmlspecialchars($bp . '/popular'); ?>" class="home-pill is-active">Most Popular</a>
                    <a href="<?php echo htmlspecialchars($bp . '/trending'); ?>" class="home-pill">Trending Now</a>
                    <a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>" class="home-pill">Top 10 Lists</a>
                    <a href="<?php echo htmlspecialchars($bp . '/category-kdrama'); ?>" class="home-pill">K-Drama Hub</a>
                </nav>
            </section>

            <div class="content-ads">
                <ins class="adsbygoogle" style="display:block" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>"
                    data-ad-slot="7971452142" data-ad-format="auto" data-full-width-responsive="true"></ins>
                <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
            </div>

            <article class="post">
                <div class="read-next-grid">
                    <?php foreach ($popular_items as $idx => $item) :
                        $href = t2t_resolve_url($item['link'] ?? '');
                        $img  = t2t_resolve_url($item['postImage'] ?? '');
                        $views = (int) ($item['views'] ?? 0);
                    ?>
                    <article class="read-next-card">
                        <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                            <img src="<?php echo htmlspecialchars($img); ?>"
                                 alt="<?php echo htmlspecialchars($item['title'] ?? ''); ?>"
                                 <?php echo $idx < 3 ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"'; ?> />
                        </a>
                        <div class="read-next-body">
                            <span class="read-next-cat">#<?php echo $idx + 1; ?> <?php echo htmlspecialchars($item['category'] ?? 'Popular'); ?><?php echo $views > 0 ? ' &bull; ' . number_format($views) . ' views' : ''; ?></span>
                            <h3><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($item['title'] ?? ''); ?></a></h3>
                            <span class="read-next-date"><?php echo htmlspecialchars($item['date'] ?? ''); ?></span>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </article>
        </div>

        <?php include __DIR__ . '/includes/site-footer.php'; ?>
    </div>

    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/jquery.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/browser.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/breakpoints.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/util.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/main.js" defer></script>
</body>
</html>
