<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$all_articles = t2t_load_articles_index();
$trending_items = t2t_get_trending_articles(6);
$topten_items = array_slice(t2t_read_json_articles('article/JSON/Top10List.json'), 0, 7);

$active_cat = strtolower(trim((string) ($_GET['cat'] ?? 'all')));
$allowed_cats = [
    'all'      => 'All Stories',
    'kdrama'   => 'K-Drama',
    'kpop'     => 'K-Pop',
    'top10'    => 'Top 10 Lists',
    'upcoming' => '2026–2027 Guides',
];
if (!array_key_exists($active_cat, $allowed_cats)) {
    $active_cat = 'all';
}

$filtered = array_values(array_filter($all_articles, function ($item) use ($active_cat) {
    if ($active_cat === 'all') {
        return true;
    }
    $cat   = strtolower((string) ($item['category'] ?? ''));
    $title = strtolower((string) ($item['title'] ?? ''));
    $link  = strtolower((string) ($item['link'] ?? ''));
    $tags  = strtolower(implode(' ', (array) ($item['tags'] ?? [])));
    if ($active_cat === 'kpop') {
        return strpos($cat, 'k-pop') !== false || strpos($tags, 'k-pop') !== false || strpos($title, 'bts') !== false || strpos($title, 'blackpink') !== false;
    }
    if ($active_cat === 'top10') {
        return ($item['type'] ?? '') === 'top10' || strpos($cat, 'top 10') !== false || strpos($cat, 'list') !== false;
    }
    if ($active_cat === 'upcoming') {
        return strpos($title, '2026') !== false || strpos($title, '2027') !== false || strpos($title, 'upcoming') !== false || strpos($link, 'upcoming') !== false;
    }
    // kdrama
    return strpos($cat, 'k-drama') !== false || strpos($cat, 'korean') !== false;
}));

$per_page = 12;
$total_items = count($filtered);
$total_pages = max(1, (int) ceil($total_items / $per_page));
$current_page = max(1, min($total_pages, (int) ($_GET['page'] ?? 1)));
$offset = ($current_page - 1) * $per_page;
$page_articles = array_slice($filtered, $offset, $per_page);

$build_home_url = function ($cat, $page) use ($bp) {
    $params = [];
    if ($cat !== 'all') {
        $params['cat'] = $cat;
    }
    if ($page > 1) {
        $params['page'] = $page;
    }
    $base = ($bp ?: '') . '/';
    return $params ? ($base . '?' . http_build_query($params)) : $base;
};

$canonical_url = site_url('/');
if ($current_page > 1 && $active_cat === 'all') {
    $canonical_url = site_url('/?page=' . $current_page);
}
$page_title = 'Top2Ten Asia — Trending K-Drama & K-Pop News, Rankings & Release Guides';
$page_desc  = 'Top2Ten Asia covers Korean dramas, Top 10 watchlists, 2026–2027 K-drama release calendars, actor rankings, and K-pop news.';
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
    <meta property="og:url" content="<?php echo htmlspecialchars(site_url('/')); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars(site_url('/assets/top2ten-brand-og.jpg')); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261232" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />
    <link rel="manifest" href="<?php echo htmlspecialchars($bp); ?>/site.webmanifest" />
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Top2Ten Asia",
        "url": "<?php echo addslashes(site_url('/')); ?>",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "<?php echo addslashes(site_url('/search')); ?>?q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>

    <meta name="twitter:card" content="summary_large_image" />
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include __DIR__ . '/article/header.php'; ?>

        <!-- Main -->
        <div id="main">
            <?php include __DIR__ . '/includes/seasonal-banner.php'; ?>
            <section class="ed-topic-bar" aria-label="Browse topics">
                <h1 class="ed-page-title">Latest in K-Drama &amp; K-Pop</h1>
                <nav class="ed-topic-tabs" aria-label="Filter stories by topic">
                    <?php foreach ($allowed_cats as $cat_key => $cat_label) : ?>
                        <a href="<?php echo htmlspecialchars($build_home_url($cat_key, 1)); ?>"
                           class="ed-topic-tab<?php echo $active_cat === $cat_key ? ' is-active' : ''; ?>">
                            <?php echo htmlspecialchars($cat_label); ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </section>

            <?php if (empty($page_articles)) : ?>
                <article class="post">
                    <p>No articles found in this category. <a href="<?php echo htmlspecialchars($bp ?: '/'); ?>/">View all stories</a>.</p>
                </article>
            <?php else : ?>
                <?php
                $has_lead = ($current_page === 1 && !empty($page_articles));
                $lead_art = $has_lead ? $page_articles[0] : null;
                $side_picks = $has_lead ? array_slice($page_articles, 1, 2) : [];
                $grid_articles = $has_lead ? array_slice($page_articles, 3) : $page_articles;
                if ($lead_art) :
                    $lead_link = t2t_resolve_url($lead_art['link'] ?? '');
                    $lead_img  = t2t_resolve_url($lead_art['postImage'] ?? '');
                    $lead_iso  = t2t_iso_date($lead_art['date'] ?? '');
                    $lead_cat  = $lead_art['category'] ?? 'K-Drama';
                ?>
                <section class="ed-hero-mosaic" aria-label="Featured stories">
                    <article class="ed-lead-story">
                        <a href="<?php echo htmlspecialchars($lead_link); ?>" class="ed-lead-media">
                            <img src="<?php echo htmlspecialchars($lead_img); ?>"
                                 alt="<?php echo htmlspecialchars($lead_art['title'] ?? ''); ?>"
                                 fetchpriority="high" />
                        </a>
                        <div class="ed-lead-body">
                            <div class="ed-meta-row">
                                <a href="<?php echo htmlspecialchars($build_home_url($active_cat === 'all' ? (($lead_art['type'] ?? '') === 'top10' ? 'top10' : 'kdrama') : $active_cat, 1)); ?>" class="ed-eyebrow"><?php echo htmlspecialchars($lead_cat); ?></a>
                                <time class="ed-date"<?php echo $lead_iso ? ' datetime="' . htmlspecialchars($lead_iso) . '"' : ''; ?>><?php echo htmlspecialchars($lead_art['date'] ?? ''); ?></time>
                                <button type="button" class="ed-bookmark-icon" data-watchlist-btn data-compact-label
                                    data-watchlist-url="<?php echo htmlspecialchars($lead_link); ?>"
                                    data-watchlist-title="<?php echo htmlspecialchars($lead_art['title'] ?? ''); ?>"
                                    data-watchlist-cat="<?php echo htmlspecialchars($lead_cat); ?>"
                                    aria-label="Save to watchlist" title="Save to Watchlist">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                                </button>
                            </div>
                            <h2><a href="<?php echo htmlspecialchars($lead_link); ?>"><?php echo htmlspecialchars($lead_art['title'] ?? ''); ?></a></h2>
                            <?php if (!empty($lead_art['excerpt'])) : ?>
                                <p class="ed-excerpt"><?php echo htmlspecialchars($lead_art['excerpt']); ?></p>
                            <?php endif; ?>
                        </div>
                    </article>

                    <?php if (!empty($side_picks)) : ?>
                    <div class="ed-side-stack">
                        <?php foreach ($side_picks as $sp) :
                            $sp_link = t2t_resolve_url($sp['link'] ?? '');
                            $sp_img  = t2t_resolve_url($sp['postImage'] ?? '');
                            $sp_iso  = t2t_iso_date($sp['date'] ?? '');
                            $sp_cat  = $sp['category'] ?? 'K-Drama';
                        ?>
                        <article class="ed-stack-card">
                            <a href="<?php echo htmlspecialchars($sp_link); ?>" class="ed-stack-thumb">
                                <img src="<?php echo htmlspecialchars($sp_img); ?>"
                                     alt="<?php echo htmlspecialchars($sp['title'] ?? ''); ?>"
                                     fetchpriority="high" />
                            </a>
                            <div class="ed-stack-body">
                                <span class="ed-eyebrow"><?php echo htmlspecialchars($sp_cat); ?></span>
                                <h3><a href="<?php echo htmlspecialchars($sp_link); ?>"><?php echo htmlspecialchars($sp['title'] ?? ''); ?></a></h3>
                                <time class="ed-date"<?php echo $sp_iso ? ' datetime="' . htmlspecialchars($sp_iso) . '"' : ''; ?>><?php echo htmlspecialchars($sp['date'] ?? ''); ?></time>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </section>
                <?php endif; ?>

                <?php if ($current_page === 1 && !empty($trending_items)) : ?>
                <section class="home-mobile-trending" aria-label="Trending Stories">
                    <div class="home-mobile-trending-hdr">
                        <h2>Trending Now</h2>
                        <a href="<?php echo htmlspecialchars($bp . '/trending'); ?>">View all &rarr;</a>
                    </div>
                    <div class="home-mobile-trending-track">
                        <?php foreach ($trending_items as $mIdx => $tr) :
                            $mLink = t2t_resolve_url($tr['link'] ?? '');
                            $mImg  = t2t_resolve_url($tr['postImage'] ?? '');
                        ?>
                        <a href="<?php echo htmlspecialchars($mLink); ?>" class="home-mobile-trend-chip">
                            <img src="<?php echo htmlspecialchars($mImg); ?>" alt="<?php echo htmlspecialchars($tr['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                            <div class="home-mobile-trend-info">
                                <span class="home-mobile-trend-rank"><?php echo $mIdx + 1; ?>. <?php echo htmlspecialchars($tr['category'] ?? 'Trending'); ?></span>
                                <strong><?php echo htmlspecialchars($tr['title'] ?? ''); ?></strong>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>

                <div class="ed-feed-grid">
                <?php foreach ($grid_articles as $gIndex => $art) :
                    $link = t2t_resolve_url($art['link'] ?? '');
                    $img  = t2t_resolve_url($art['postImage'] ?? '');
                    $iso  = t2t_iso_date($art['date'] ?? '');
                    $acat = $art['category'] ?? 'K-Drama';
                ?>
                    <article class="ed-card">
                        <a href="<?php echo htmlspecialchars($link); ?>" class="ed-card-media">
                            <img src="<?php echo htmlspecialchars($img); ?>"
                                 alt="<?php echo htmlspecialchars($art['title'] ?? ''); ?>"
                                 loading="lazy" decoding="async" />
                        </a>
                        <div class="ed-card-body">
                            <div class="ed-meta-row">
                                <a href="<?php echo htmlspecialchars($build_home_url($active_cat === 'all' ? (($art['type'] ?? '') === 'top10' ? 'top10' : 'kdrama') : $active_cat, 1)); ?>" class="ed-eyebrow"><?php echo htmlspecialchars($acat); ?></a>
                                <time class="ed-date"<?php echo $iso ? ' datetime="' . htmlspecialchars($iso) . '"' : ''; ?>><?php echo htmlspecialchars($art['date'] ?? ''); ?></time>
                                <button type="button" class="ed-bookmark-icon" data-watchlist-btn data-compact-label
                                    data-watchlist-url="<?php echo htmlspecialchars($link); ?>"
                                    data-watchlist-title="<?php echo htmlspecialchars($art['title'] ?? ''); ?>"
                                    data-watchlist-cat="<?php echo htmlspecialchars($acat); ?>"
                                    aria-label="Save to watchlist" title="Save to Watchlist">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                                </button>
                            </div>
                            <h2><a href="<?php echo htmlspecialchars($link); ?>"><?php echo htmlspecialchars($art['title'] ?? ''); ?></a></h2>
                            <?php if (!empty($art['excerpt'])) : ?>
                                <p class="ed-excerpt"><?php echo htmlspecialchars($art['excerpt']); ?></p>
                            <?php endif; ?>
                        </div>
                    </article>

                    <?php if ($gIndex === 1) : ?>
                    <div class="content-ads home-infeed-ad">
                        <ins class="adsbygoogle" style="display:block" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>"
                            data-ad-slot="7971452142" data-ad-format="auto" data-full-width-responsive="true"></ins>
                        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                </div>

                <?php
                $quiz_promo_deck  = 'daily';
                $quiz_promo_title = 'Challenge Yourself: Today&rsquo;s 5-Question K-Drama Sprint';
                $quiz_promo_desc  = 'Pick a category below—2026 Hits, Revenge Thrillers, Classics, or K-Pop Idols—with 64+ unseen-first questions.';
                include __DIR__ . '/includes/quiz-promo-box.php';
                ?>

                <?php include __DIR__ . '/includes/newsletter-box.php'; ?>

                <?php if (count($page_articles) >= 6) : ?>
                <div class="content-ads home-infeed-ad">
                    <ins class="adsbygoogle" style="display:block" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>"
                        data-ad-slot="6466798782" data-ad-format="auto" data-full-width-responsive="true"></ins>
                    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
                </div>
                <?php endif; ?>

                <nav class="home-pagination" aria-label="Pagination">
                    <ul class="actions pagination">
                        <li>
                            <?php if ($current_page > 1) : ?>
                                <a href="<?php echo htmlspecialchars($build_home_url($active_cat, $current_page - 1)); ?>" class="button large previous">Previous Page</a>
                            <?php else : ?>
                                <span class="disabled button large previous" aria-disabled="true">Previous Page</span>
                            <?php endif; ?>
                        </li>
                        <li class="pagination-status">Page <?php echo $current_page; ?> of <?php echo $total_pages; ?></li>
                        <li>
                            <?php if ($current_page < $total_pages) : ?>
                                <a href="<?php echo htmlspecialchars($build_home_url($active_cat, $current_page + 1)); ?>" class="button large next">Next Page</a>
                            <?php else : ?>
                                <span class="disabled button large next" aria-disabled="true">Next Page</span>
                            <?php endif; ?>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <section id="sidebar">
            <!-- Trending Numbered List -->
            <section class="ed-sidebar-section">
                <div class="ed-sidebar-hdr">
                    <h2 class="sidebar-heading">Trending Now</h2>
                    <a href="<?php echo htmlspecialchars($bp . '/trending'); ?>" class="ed-sidebar-more">All &rarr;</a>
                </div>
                <ol class="ed-trending-list">
                    <?php foreach ($trending_items as $tIdx => $tr) :
                        $tLink = t2t_resolve_url($tr['link'] ?? '');
                        $tImg  = t2t_resolve_url($tr['postImage'] ?? '');
                    ?>
                    <li class="ed-trending-row">
                        <span class="ed-trending-num"><?php echo $tIdx + 1; ?></span>
                        <div class="ed-trending-text">
                            <span class="ed-trending-cat"><?php echo htmlspecialchars($tr['category'] ?? 'Trending'); ?></span>
                            <a href="<?php echo htmlspecialchars($tLink); ?>" class="ed-trending-title"><?php echo htmlspecialchars($tr['title'] ?? ''); ?></a>
                        </div>
                        <a href="<?php echo htmlspecialchars($tLink); ?>" class="ed-trending-thumb">
                            <img src="<?php echo htmlspecialchars($tImg); ?>" alt="<?php echo htmlspecialchars($tr['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <!-- Posts List: Top 10 -->
            <section>
                <h2>Top 10 Lists</h2>
                <ul class="posts">
                    <?php foreach ($topten_items as $p) :
                        $pLink = t2t_resolve_url($p['link'] ?? '');
                        $pImg  = t2t_resolve_url($p['postImage'] ?? '');
                        $pIso  = t2t_iso_date($p['date'] ?? '');
                    ?>
                    <li>
                        <article>
                            <header>
                                <h3><a href="<?php echo htmlspecialchars($pLink); ?>"><?php echo htmlspecialchars($p['title'] ?? ''); ?></a></h3>
                                <time class="published"<?php echo $pIso ? ' datetime="' . htmlspecialchars($pIso) . '"' : ''; ?>><?php echo htmlspecialchars($p['date'] ?? ''); ?></time>
                            </header>
                            <a href="<?php echo htmlspecialchars($pLink); ?>" class="image"><img src="<?php echo htmlspecialchars($pImg); ?>" alt="<?php echo htmlspecialchars($p['title'] ?? ''); ?>" loading="lazy" /></a>
                        </article>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <p style="margin-top:0.75em;"><a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>" class="button small fit">Browse All Top 10 Lists</a></p>
            </section>

            <!-- About -->
            <section class="blurb">
                <h2>About</h2>
                <p>Top2Ten Asia is a Korean entertainment media website providing curated coverage of Korean dramas, actor rankings, and pop culture since March 21, 2020.</p>
                <ul class="actions">
                    <li><a href="<?php echo htmlspecialchars($bp . '/about-us'); ?>" class="button">Learn More</a></li>
                </ul>
            </section>

            <?php include __DIR__ . '/includes/site-footer.php'; ?>
        </section>
    </div>

    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/jquery.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/browser.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/breakpoints.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/util.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/main.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/watchlist.js" defer></script>
</body>
</html>
