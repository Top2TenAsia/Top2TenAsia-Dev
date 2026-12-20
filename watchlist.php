<?php
require_once __DIR__ . '/includes/content-index.php';
$bp = t2t_bp();
$canonical_url = site_url('/watchlist');
$trending = array_slice(t2t_read_json_articles('article/JSON/Trending.json'), 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/includes/analytics.php'; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, follow" />
    <title>My Saved K-Drama Watchlist | Top2Ten Asia</title>
    <meta name="description" content="Your personal saved K-drama lists, upcoming release calendars, and actor watchlists on Top2Ten Asia." />
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261232" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />

    <meta property="og:site_name" content="Top2Ten Asia" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="My Saved K-Drama Watchlist | Top2Ten Asia" />
    <meta property="og:description" content="Your personal saved K-drama lists, upcoming release calendars, and actor watchlists on Top2Ten Asia." />
    <meta property="og:url" content="https://www.top2tenasia.xyz/watchlist" />
    <meta property="og:image" content="https://www.top2tenasia.xyz/assets/top2ten-brand-og.jpg" />
    <meta name="twitter:card" content="summary_large_image" />
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "My Saved K-Drama Watchlist | Top2Ten Asia",
        "description": "Your personal saved K-drama lists, upcoming release calendars, and actor watchlists on Top2Ten Asia.",
        "image": "https://www.top2tenasia.xyz/assets/top2ten-brand-og.jpg",
        "datePublished": "2026-12-19",
        "dateModified": "2026-12-19",
        "author": { "@type": "Organization", "name": "Top2Ten Asia" },
        "publisher": { "@type": "Organization", "name": "Top2Ten Asia" },
        "mainEntityOfPage": { "@type": "WebPage", "@id": "https://www.top2tenasia.xyz/watchlist" }
    }
    </script>
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include __DIR__ . '/article/header.php'; ?>
        <div id="main_other">
            <article class="post">
                <header>
                    <div class="title">
                        <h1>My Saved Watchlist</h1>
                        <p>Bookmark K-drama rankings and upcoming schedules in your browser for quick return visits</p>
                    </div>
                </header>
                <div id="t2t-watchlist-items"></div>
                <?php if (!empty($trending)) : ?>
                <section style="margin-top:2.5em;" aria-label="Recommended watchlists">
                    <h2 class="hub-section-heading">Recommended Guides to Save</h2>
                    <div class="read-next-grid">
                        <?php foreach ($trending as $tr) : ?>
                        <article class="read-next-card">
                            <a href="<?php echo htmlspecialchars(t2t_resolve_url($tr['link'] ?? '')); ?>" class="read-next-thumb">
                                <img src="<?php echo htmlspecialchars(t2t_resolve_url($tr['postImage'] ?? '')); ?>" alt="<?php echo htmlspecialchars($tr['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                            </a>
                            <div class="read-next-body">
                                <span class="read-next-cat"><?php echo htmlspecialchars($tr['category'] ?? 'Trending'); ?></span>
                                <h3><a href="<?php echo htmlspecialchars(t2t_resolve_url($tr['link'] ?? '')); ?>"><?php echo htmlspecialchars($tr['title'] ?? ''); ?></a></h3>
                                <span class="read-next-date"><?php echo htmlspecialchars($tr['date'] ?? ''); ?></span>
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
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/watchlist.js" defer></script>
</body>
</html>
