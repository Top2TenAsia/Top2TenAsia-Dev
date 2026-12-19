<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$all_lists = t2t_read_json_articles('article/JSON/Top10List.json');

$active_filter = strtolower(trim((string) ($_GET['filter'] ?? 'all')));
$filters = [
    'all'    => 'All Lists',
    'genre'  => 'By Genre & Platform',
    'year'   => 'By Year (2016–2025)',
    'stars'  => 'Actors, Actresses & OSTs',
    'guides' => '2026–2027 Guides',
];
if (!array_key_exists($active_filter, $filters)) {
    $active_filter = 'all';
}

$filtered_lists = array_values(array_filter($all_lists, function ($item) use ($active_filter) {
    if ($active_filter === 'all') {
        return true;
    }
    $title = strtolower((string) ($item['title'] ?? ''));
    $link  = strtolower((string) ($item['link'] ?? ''));
    if ($active_filter === 'guides') {
        return strpos($title, '2026') !== false || strpos($title, '2027') !== false || strpos($link, 'upcoming') !== false;
    }
    if ($active_filter === 'stars') {
        return strpos($title, 'instagram') !== false || strpos($title, 'ost') !== false || strpos($title, 'idol') !== false || strpos($title, 'kim yoo jung') !== false;
    }
    if ($active_filter === 'year') {
        return (bool) preg_match('/\b(2016|2018|2020|2021|2022|2023|2024|2025|each year|decade)\b/i', $title);
    }
    // genre
    return (bool) preg_match('/\b(comedy|action|netflix|rom-com|science-fiction|sci-fi|historical|business|thriller)\b/i', $title);
}));

$canonical_url = site_url('/top-10-lists');
$page_title = 'Top 10 Lists [K-Drama & K-Pop Rankings] | Top2Ten Asia';
$page_desc = 'Browse Top2Ten Asia\'s curated Top 10 Korean drama and K-pop rankings by genre, year, streaming platform, Instagram followers, and upcoming 2026–2027 watchlists.';
?>
<!DOCTYPE HTML>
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
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars(site_url('/assets/k-drama.png')); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261231" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        "name": "<?php echo addslashes($page_title); ?>",
        "description": "<?php echo addslashes($page_desc); ?>",
        "url": "<?php echo addslashes($canonical_url); ?>"
    }
    </script>

    <meta name="twitter:card" content="summary_large_image" />
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include __DIR__ . '/article/header.php'; ?>

        <div id="main_other">
            <section class="home-masthead">
                <h1>Top 10 K-Drama &amp; K-Pop Lists</h1>
                <p class="home-masthead-sub">Ranked Korean drama guides by genre, release year, Netflix picks, celebrity Instagram rankings, and 2026–2027 watchlists.</p>
                <nav class="home-filter-pills" aria-label="Filter Top 10 lists">
                    <?php foreach ($filters as $fkey => $flabel) :
                        $furl = ($bp ?: '') . '/top-10-lists' . ($fkey === 'all' ? '' : '?filter=' . urlencode($fkey));
                    ?>
                        <a href="<?php echo htmlspecialchars($furl); ?>" class="home-pill<?php echo $active_filter === $fkey ? ' is-active' : ''; ?>"><?php echo htmlspecialchars($flabel); ?></a>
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
                    <?php foreach ($filtered_lists as $idx => $item) :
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
                            <span class="read-next-cat"><?php echo htmlspecialchars($item['category'] ?? 'Top 10'); ?></span>
                            <h2><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($item['title'] ?? ''); ?></a></h2>
                            <?php if (!empty($item['excerpt'])) : ?>
                                <p class="search-card-excerpt"><?php echo htmlspecialchars($item['excerpt']); ?></p>
                            <?php endif; ?>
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
