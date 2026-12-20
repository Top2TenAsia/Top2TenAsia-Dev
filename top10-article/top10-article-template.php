<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}
if (!isset($year) || !isset($title) || !isset($slug) || !isset($list)) {
    header('HTTP/1.0 404 Not Found');
    exit;
}
$canonical = $canonical ?? "/top10-article/$slug";
$description = $description ?? "The best K-dramas of {$year} — our ranked list of the top 10 Korean dramas to watch.";
$featured_img = $featured_img ?? 'assets/vincenzo.webp';
$t2t_root_dir = dirname(__DIR__);
require_once $t2t_root_dir . '/includes/content-index.php';
$full_url = site_url($canonical);
$og_image = site_url('/' . ltrim($featured_img, '/'));
$bp = t2t_bp();
$related_items = t2t_related_articles($canonical, 'K-Drama Top 10 List', [$year, 'k-drama'], 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $t2t_root_dir . '/includes/analytics.php'; ?>
    <?php include $t2t_root_dir . '/includes/adsense-head.php'; ?>
    <title><?php echo htmlspecialchars($title); ?> [Highly Recommended]</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261232" />
    <meta property="og:site_name" content="Top2Ten Asia" />
    <meta property="og:title" content="<?php echo htmlspecialchars($title); ?>" />
    <meta property="og:type" content="article" />
    <meta property="og:description" content="<?php echo htmlspecialchars($description); ?>" />
    <meta property="og:url" content="<?php echo htmlspecialchars($full_url); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="canonical" href="<?php echo htmlspecialchars($full_url); ?>" />
    <meta name="description" content="<?php echo htmlspecialchars($description); ?>" />
    <meta name="owner" content="Harish Panwar" />
    <style>
        .post.top10-year .content-section h3 { font-family: "Outfit", "Plus Jakarta Sans", sans-serif; font-weight: 800; color: #e11d48; font-size: 1.05em; letter-spacing: 0.02em; line-height: 1.4; text-transform: none; }
        .post.top10-year .content-section .image.featured { text-align: center; }
        .post.top10-year .content-section .image.featured img { width: 100%; max-width: 420px; height: auto; border-radius: 12px; object-fit: cover; margin: 0 auto 1em; display: block; box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        .post.top10-year .intro-section h3 { font-family: "Outfit", "Plus Jakarta Sans", sans-serif; font-weight: 800; color: #3c3b3b; }
    </style>
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "<?php echo addslashes($title); ?>",
        "description": "<?php echo addslashes($description); ?>",
        "image": "<?php echo addslashes($og_image); ?>",
        "datePublished": "<?php echo (int) $year; ?>-12-31",
        "dateModified": "<?php echo (int) $year; ?>-12-31",
        "author": { "@type": "Organization", "name": "Top2Ten Asia" },
        "publisher": { "@type": "Organization", "name": "Top2Ten Asia" },
        "mainEntityOfPage": { "@type": "WebPage", "@id": "<?php echo addslashes($full_url); ?>" }
    }
    </script>
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include $t2t_root_dir . '/article/header.php'; ?>
        <div id="main_other">
            <article class="post top10-year">
                <header>
                    <div class="title">
                        <h1><?php echo htmlspecialchars($title); ?></h1>
                        <p>Top 10 List: Best K-Drama of <?php echo (int)$year; ?></p>
                    </div>
                    <div class="meta">
                        <time class="published" datetime="<?php echo (int)$year; ?>-12-31"><?php echo (int)$year; ?></time>
                        <a href="<?php echo htmlspecialchars($bp . '/about-us'); ?>" class="author"><span class="name">Top2Ten Asia</span><img src="<?php echo htmlspecialchars($bp); ?>/article/images/avatar.jpg" alt="" /></a>
                    </div>
                </header>
                <?php $article_slug = $slug; include $t2t_root_dir . '/includes/article-views.php'; include $t2t_root_dir . '/includes/article-stats-bar.php'; ?>
                <span class="image featured"><img src="<?php echo htmlspecialchars($bp); ?>/<?php echo htmlspecialchars($featured_img); ?>" alt="<?php echo htmlspecialchars($title); ?>" fetchpriority="high" /></span>
                <div class="intro-section">
                    <p>Korean dramas in <?php echo (int)$year; ?> gave us unforgettable stories, from record-breaking hits to underrated gems. This list ranks the <strong>top 10 best K-dramas of <?php echo (int)$year; ?></strong> based on ratings, impact, and audience love.</p>
                    <p>Whether you're catching up or rewatching, here are the dramas that defined <?php echo (int)$year; ?>—with a short note on why each one made the list. Use it as your watchlist and enjoy.</p>
                </div>
                <div class="content-ads">
                    <ins class="adsbygoogle" style="display:block" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>" data-ad-slot="7971452142" data-ad-format="auto" data-full-width-responsive="true"></ins>
                    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
                </div>
                <?php
                $ad_positions = [3, 6];
                foreach ($list as $i => $item):
                    $num = $item['num'];
                    $name = $item['name'];
                    $sub = $item['sub'] ?? '';
                    $img = $item['img'] ?? $featured_img;
                    $text = $item['text'] ?? '';
                    $img_src = (strpos($img, '/') === 0 || strpos($img, 'http') === 0) ? $img : $bp . '/' . $img;
                    if ($i > 0 && in_array($num, $ad_positions)): ?>
                <div class="content-ads">
                    <ins class="adsbygoogle" style="display:block" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>" data-ad-slot="6466798782" data-ad-format="auto" data-full-width-responsive="true"></ins>
                    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
                </div>
                <?php endif; ?>
                <div class="content-section">
                    <h3><?php echo (int)$num; ?>. <?php echo htmlspecialchars($name); ?><?php if ($sub) echo ' (' . htmlspecialchars($sub) . ')'; ?></h3>
                    <p class="image featured"><img src="<?php echo htmlspecialchars($img_src); ?>" alt="<?php echo htmlspecialchars($name); ?>" loading="lazy" decoding="async" /></p>
                    <p><?php echo $text; ?></p>
                </div>
                <?php endforeach; ?>
                <div class="intro-section" style="margin-top:2em;">
                    <h3>More Top 10 Lists</h3>
                    <p>Explore our other <a href="<?php echo htmlspecialchars($bp); ?>/top-10-lists">Top 10 K-Drama lists</a> for the best by genre, year, and platform. Stay tuned to Top2Ten Asia for more recommendations and K-drama news.</p>
                </div>
                <div class="content-ads">
                    <ins class="adsbygoogle" style="display:block" data-ad-format="auto" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>" data-ad-slot="8842870052" data-full-width-responsive="true"></ins>
                    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
                </div>
                <?php if (!empty($related_items)) : ?>
                <section class="read-next-section" aria-label="Read next on Top2Ten Asia">
                    <div class="read-next-header">
                        <h3>Related &amp; Read Next</h3>
                        <div class="read-next-quick-links">
                            <a href="<?php echo htmlspecialchars($bp ?: '/'); ?>/">Latest</a>
                            <a href="<?php echo htmlspecialchars($bp . '/trending'); ?>">Trending</a>
                            <a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>">Top 10 Lists</a>
                        </div>
                    </div>
                    <div class="read-next-grid">
                    <?php foreach ($related_items as $rn) : ?>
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
                <?php include $t2t_root_dir . '/includes/quiz-promo-box.php'; ?>
                <?php include $t2t_root_dir . '/includes/newsletter-box.php'; ?>
                <footer>
                    <?php
                    $donation_location = 'top10_article_footer';
                    $donation_article = $slug;
                    include $t2t_root_dir . '/includes/donation-support-links.php';
                    ?>
                </footer>
            </article>
        </div>
        <?php include $t2t_root_dir . '/includes/sidebar-editorial.php'; ?>
    </div>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/jquery.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/browser.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/breakpoints.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/util.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/main.js" defer></script>
</body>
</html>
