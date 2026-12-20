<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$trending_items = t2t_get_trending_articles(9);
$top10_items = array_slice(t2t_read_json_articles('article/JSON/Top10List.json'), 0, 6);
$all_articles = t2t_load_articles_index();
$stats_data = t2t_read_stats();

$all_catalog = [];
foreach ($all_articles as $item) {
    $link = $item['link'] ?? '';
    if ($link === '') continue;
    $slug = t2t_slug_from_link($link);
    if ($slug !== '' && !isset($all_catalog[$slug])) {
        $all_catalog[$slug] = $item;
    }
}

$popular_items = [];
if (!empty($stats_data)) {
    $sortedStats = $stats_data;
    uasort($sortedStats, function ($a, $b) {
        return ((int) ($b['views'] ?? 0)) <=> ((int) ($a['views'] ?? 0));
    });
    foreach ($sortedStats as $slug => $metrics) {
        $key = strtolower(preg_replace('#\.php$#i', '', (string) $slug));
        if (isset($all_catalog[$key])) {
            $entry = $all_catalog[$key];
            $entry['views'] = (int) ($metrics['views'] ?? 0);
            $entry['likes'] = (int) ($metrics['like'] ?? 0) + (int) ($metrics['love'] ?? 0);
            $popular_items[] = $entry;
            if (count($popular_items) >= 6) break;
        }
    }
}

$canonical_url = site_url('/trending');
$page_title = 'Trending & Most Popular K-Drama & K-Pop Stories | Top2Ten Asia';
$page_desc = 'Explore the most trending K-drama news, upcoming 2026–2027 release calendars, K-pop highlights, and reader-favorite Top 10 lists on Top2Ten Asia.';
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
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars(site_url('/assets/top2ten-brand-og.jpg')); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261232" />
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
            <article class="post">
                <header>
                    <div class="title">
                        <h1>Trending &amp; Popular on Top2Ten Asia</h1>
                        <p>What K-drama and K-pop fans are reading right now</p>
                    </div>
                </header>

                <section aria-label="Trending stories">
                    <h2 class="hub-section-heading"><i class="fa fa-fire trendingIcon" aria-hidden="true"></i> Trending Now</h2>
                    <div class="read-next-grid">
                        <?php foreach ($trending_items as $tIdx => $item) :
                            $href = t2t_resolve_url($item['link'] ?? '');
                            $img  = t2t_resolve_url($item['postImage'] ?? '');
                            $tViews = (int) ($item['views'] ?? 0);
                            $tReacts = (int) ($item['likes'] ?? 0) + (int) ($item['loves'] ?? 0);
                        ?>
                        <article class="read-next-card">
                            <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" loading="lazy" />
                            </a>
                            <div class="read-next-body">
                                <span class="read-next-cat">#<?php echo $tIdx + 1; ?> <?php echo htmlspecialchars($item['category'] ?? 'Trending'); ?><?php echo $tViews > 0 ? ' &bull; ' . number_format($tViews) . ' views' : ''; ?><?php echo $tReacts > 0 ? ' &bull; &#9829; ' . $tReacts : ''; ?></span>
                                <h3><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($item['title'] ?? ''); ?></a></h3>
                                <span class="read-next-date"><?php echo htmlspecialchars($item['date'] ?? ''); ?></span>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <?php if (!empty($popular_items)) : ?>
                <section aria-label="Most popular stories" style="margin-top:2.5em;">
                    <h2 class="hub-section-heading">Most Viewed &amp; Reader Favorites</h2>
                    <div class="read-next-grid">
                        <?php foreach ($popular_items as $pop) :
                            $href = t2t_resolve_url($pop['link'] ?? '');
                            $img  = t2t_resolve_url($pop['postImage'] ?? '');
                        ?>
                        <article class="read-next-card">
                            <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($pop['title'] ?? ''); ?>" loading="lazy" />
                            </a>
                            <div class="read-next-body">
                                <span class="read-next-cat"><?php echo htmlspecialchars($pop['category'] ?? 'Popular'); ?> &bull; <?php echo number_format((int) $pop['views']); ?> views</span>
                                <h3><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($pop['title'] ?? ''); ?></a></h3>
                                <span class="read-next-date"><?php echo htmlspecialchars($pop['date'] ?? ''); ?></span>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>

                <section aria-label="Top 10 highlights" style="margin-top:2.5em;">
                    <h2 class="hub-section-heading">Featured Top 10 Lists</h2>
                    <div class="read-next-grid">
                        <?php foreach ($top10_items as $t10) :
                            $href = t2t_resolve_url($t10['link'] ?? '');
                            $img  = t2t_resolve_url($t10['postImage'] ?? '');
                        ?>
                        <article class="read-next-card">
                            <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($t10['title'] ?? ''); ?>" loading="lazy" />
                            </a>
                            <div class="read-next-body">
                                <span class="read-next-cat"><?php echo htmlspecialchars($t10['category'] ?? 'Top 10'); ?></span>
                                <h3><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($t10['title'] ?? ''); ?></a></h3>
                                <span class="read-next-date"><?php echo htmlspecialchars($t10['date'] ?? ''); ?></span>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                    <p style="margin-top:1.5em;">
                        <a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>" class="button large">Browse All Top 10 Lists</a>
                    </p>
                </section>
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
