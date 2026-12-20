<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$all_articles = t2t_load_articles_index();

$focus = strtolower(trim((string) ($_GET['focus'] ?? 'all')));
$tabs = [
    'all'    => 'All K-Drama',
    'guides' => '2026–2027 Calendars & Guides',
    'top10'  => 'Top 10 Watchlists',
    'news'   => 'Casting & Star Spotlights',
];
if (!array_key_exists($focus, $tabs)) {
    $focus = 'all';
}

$kdrama_items = array_values(array_filter($all_articles, function ($item) use ($focus) {
    $cat   = strtolower((string) ($item['category'] ?? ''));
    $title = strtolower((string) ($item['title'] ?? ''));
    $link  = strtolower((string) ($item['link'] ?? ''));
    $type  = strtolower((string) ($item['type'] ?? ''));
    $tags  = strtolower(implode(' ', (array) ($item['tags'] ?? [])));

    $is_kdrama = (strpos($cat, 'k-drama') !== false || strpos($cat, 'korean') !== false || strpos($tags, 'k-drama') !== false || strpos($title, 'drama') !== false);
    if (!$is_kdrama) {
        return false;
    }
    if ($focus === 'guides') {
        return strpos($title, '2026') !== false || strpos($title, '2027') !== false || strpos($title, 'ranked') !== false || strpos($link, 'upcoming') !== false;
    }
    if ($focus === 'top10') {
        return $type === 'top10' || strpos($cat, 'top 10') !== false || strpos($title, 'top 10') !== false || strpos($title, 'best ') !== false;
    }
    if ($focus === 'news') {
        return $type === 'article' && strpos($title, 'top 10') === false && strpos($title, 'ranked') === false;
    }
    return true;
}));

$canonical_url = site_url('/category-kdrama');
$page_title    = 'K-Drama Hub: Latest News, Cast Guides & Top 10 Watchlists | Top2Ten Asia';
$page_desc     = 'Explore Korean drama news, upcoming 2026–2027 K-drama release schedules, actor rankings, and curated Top 10 K-drama watchlists on Top2Ten Asia.';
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
    <meta property="og:image" content="<?php echo htmlspecialchars(site_url('/assets/k-drama.png')); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261232" />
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
                <h1>K-Drama Hub &amp; Editorial Archive</h1>
                <p class="home-masthead-sub">Every Korean drama ranking, 2026–2027 premiere schedule, actor career spotlight, and fan-favorite story on Top2Ten Asia (<?php echo count($kdrama_items); ?> stories).</p>
                <nav class="home-filter-pills" aria-label="Filter K-Drama hub">
                    <?php foreach ($tabs as $tkey => $tlabel) :
                        $turl = ($bp ?: '') . '/category-kdrama' . ($tkey === 'all' ? '' : '?focus=' . urlencode($tkey));
                    ?>
                        <a href="<?php echo htmlspecialchars($turl); ?>" class="home-pill<?php echo $focus === $tkey ? ' is-active' : ''; ?>"><?php echo htmlspecialchars($tlabel); ?></a>
                    <?php endforeach; ?>
                </nav>
            </section>

            <div class="content-ads">
                <ins class="adsbygoogle" style="display:block" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>"
                    data-ad-slot="7971452142" data-ad-format="auto" data-full-width-responsive="true"></ins>
                <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
            </div>

            <article class="post">
                <div class="read-next-grid">
                    <?php foreach ($kdrama_items as $idx => $item) :
                        $href = t2t_resolve_url($item['link'] ?? '');
                        $img  = t2t_resolve_url($item['postImage'] ?? '');
                    ?>
                    <article class="read-next-card">
                        <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                            <img src="<?php echo htmlspecialchars($img); ?>"
                                 alt="<?php echo htmlspecialchars($item['title'] ?? ''); ?>"
                                 <?php echo $idx < 3 ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"'; ?> />
                        </a>
                        <div class="read-next-body">
                            <span class="read-next-cat"><?php echo htmlspecialchars($item['category'] ?? 'K-Drama'); ?></span>
                            <h3><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($item['title'] ?? ''); ?></a></h3>
                            <?php if (!empty($item['excerpt'])) : ?>
                                <p class="search-card-excerpt"><?php echo htmlspecialchars($item['excerpt']); ?></p>
                            <?php endif; ?>
                            <span class="read-next-date"><?php echo htmlspecialchars($item['date'] ?? ''); ?></span>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </article>

            <div class="content-ads">
                <ins class="adsbygoogle" style="display:block" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>"
                    data-ad-slot="6466798782" data-ad-format="auto" data-full-width-responsive="true"></ins>
                <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
            </div>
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
