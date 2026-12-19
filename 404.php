<?php
http_response_code(404);
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$trending_cards = t2t_get_trending_articles(3);
$top10_cards = array_slice(t2t_read_json_articles('article/JSON/Top10List.json'), 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/includes/analytics.php'; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, follow" />
    <title>Plot Twist: Episode Not Found (404) | Top2Ten Asia</title>
    <meta name="description" content="This page wandered off the K-drama set. Search Top2Ten Asia or explore our trending Korean dramas, Top 10 rankings, and 2026–2027 release guides." />
    <meta name="theme-color" content="#ff4b5c" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261231" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />

    <link rel="canonical" href="https://www.top2tenasia.xyz/404" />
    <meta property="og:site_name" content="Top2Ten Asia" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Plot Twist: Episode Not Found (404) | Top2Ten Asia" />
    <meta property="og:description" content="This page wandered off the K-drama set. Search Top2Ten Asia or explore our trending Korean dramas, Top 10 rankings, and 2026–2027 release guides." />
    <meta property="og:url" content="https://www.top2tenasia.xyz/404" />
    <meta property="og:image" content="https://www.top2tenasia.xyz/assets/top2ten-brand-og.jpg" />
    <meta name="twitter:card" content="summary_large_image" />
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Plot Twist: Episode Not Found (404) | Top2Ten Asia",
        "description": "This page wandered off the K-drama set. Search Top2Ten Asia or explore our trending Korean dramas, Top 10 rankings, and 2026–2027 release guides.",
        "image": "https://www.top2tenasia.xyz/assets/top2ten-brand-og.jpg",
        "datePublished": "2026-12-19",
        "dateModified": "2026-12-19",
        "author": { "@type": "Organization", "name": "Top2Ten Asia" },
        "publisher": { "@type": "Organization", "name": "Top2Ten Asia" },
        "mainEntityOfPage": { "@type": "WebPage", "@id": "https://www.top2tenasia.xyz/404" }
    }
    </script>
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include __DIR__ . '/article/header.php'; ?>

        <div id="main_other">
            <article class="post kdrama-404-card">
                <div class="kdrama-404-hero">
                    <span class="kdrama-404-badge"><i class="fa fa-film" aria-hidden="true"></i> Episode 404 &bull; Missing Scene</span>
                    <div class="kdrama-404-code" aria-hidden="true">404</div>
                    <h1>Plot Twist: This Page Left the Script!</h1>
                    <p class="kdrama-404-lead">Even the highest-rated K-dramas have an unexpected cliffhanger. The story you were looking for may have been moved, renamed, or wrapped filming—but your next binge-worthy guide is right below.</p>

                    <form method="get" action="<?php echo htmlspecialchars($bp . '/search'); ?>" class="kdrama-404-search" role="search">
                        <input type="text" name="q" placeholder="Search K-dramas, actors, Netflix, BTS, Webtoons..." aria-label="Search Top2Ten Asia" />
                        <button type="submit" class="button primary">Search</button>
                    </form>

                    <nav class="kdrama-404-pills" aria-label="Popular destinations">
                        <a href="<?php echo htmlspecialchars($bp ?: '/'); ?>/" class="home-pill is-active">Latest Stories</a>
                        <a href="<?php echo htmlspecialchars($bp . '/trending'); ?>" class="home-pill">Trending Now</a>
                        <a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>" class="home-pill">Top 10 Lists</a>
                        <a href="<?php echo htmlspecialchars($bp . '/article/best-korean-dramas-of-2026'); ?>" class="home-pill">Best of 2026</a>
                        <a href="<?php echo htmlspecialchars($bp . '/article/Upcoming-Webtoon-Based-K-Dramas-2027'); ?>" class="home-pill">2027 Webtoons</a>
                        <a href="<?php echo htmlspecialchars($bp . '/watchlist'); ?>" class="home-pill">My Watchlist</a>
                    </nav>
                </div>

                <?php if (!empty($trending_cards)) : ?>
                <section class="kdrama-404-section" aria-label="Trending K-Drama Reads">
                    <h2 class="hub-section-heading"><i class="fa fa-fire trendingIcon" aria-hidden="true"></i> Trending While You&rsquo;re Here</h2>
                    <div class="read-next-grid">
                        <?php foreach ($trending_cards as $card) :
                            $href = t2t_resolve_url($card['link'] ?? '');
                            $img  = t2t_resolve_url($card['postImage'] ?? '');
                        ?>
                        <article class="read-next-card">
                            <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($card['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                            </a>
                            <div class="read-next-body">
                                <span class="read-next-cat"><?php echo htmlspecialchars($card['category'] ?? 'Trending'); ?></span>
                                <h3><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($card['title'] ?? ''); ?></a></h3>
                                <span class="read-next-date"><?php echo htmlspecialchars($card['date'] ?? ''); ?></span>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>

                <?php if (!empty($top10_cards)) : ?>
                <section class="kdrama-404-section" aria-label="Top 10 K-Drama Watchlists">
                    <h2 class="hub-section-heading">Popular Top 10 Watchlists</h2>
                    <div class="read-next-grid">
                        <?php foreach ($top10_cards as $card) :
                            $href = t2t_resolve_url($card['link'] ?? '');
                            $img  = t2t_resolve_url($card['postImage'] ?? '');
                        ?>
                        <article class="read-next-card">
                            <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($card['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                            </a>
                            <div class="read-next-body">
                                <span class="read-next-cat"><?php echo htmlspecialchars($card['category'] ?? 'Top 10'); ?></span>
                                <h3><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($card['title'] ?? ''); ?></a></h3>
                                <span class="read-next-date"><?php echo htmlspecialchars($card['date'] ?? ''); ?></span>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>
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
