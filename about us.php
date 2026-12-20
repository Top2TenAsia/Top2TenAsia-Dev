<?php
require_once __DIR__ . '/includes/config.php';
$bp = rtrim(base_path(), '/');
$canonical_url = site_url('/about-us');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/includes/analytics.php'; ?>
    <?php include __DIR__ . '/includes/adsense-head.php'; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About Us | Top2Ten Asia — Korean Drama &amp; K-Pop News</title>
    <meta name="description" content="Learn about Top2Ten Asia, founded in 2020 by Harish and Manish Panwar to cover Korean dramas, actor rankings, upcoming K-drama schedules, and K-pop news." />
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:site_name" content="Top2Ten Asia" />
    <meta property="og:title" content="About Top2Ten Asia" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars(site_url('/assets/top2ten-brand-og.jpg')); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261232" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include __DIR__ . '/article/header.php'; ?>

        <div id="main_other">
            <section class="ed-about-banner">
                <div class="ed-about-banner-text">
                    <span class="ed-eyebrow">Independent K-Culture Publication</span>
                    <h1>About Top2Ten Asia</h1>
                    <p>Curated Korean drama rankings, 2026&ndash;2027 premiere calendars, cast profiles, and K-pop stories built for fans around the world since March 2020.</p>
                    <div class="ed-banner-actions">
                        <a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>" class="ed-btn-primary">Explore Top 10 Lists</a>
                        <a href="<?php echo htmlspecialchars($bp . '/trending'); ?>" class="ed-btn-outline">Trending Stories</a>
                    </div>
                </div>
                <div class="ed-about-banner-media">
                    <img src="<?php echo htmlspecialchars($bp); ?>/assets/top2ten-brand-og.jpg" alt="Top2Ten Asia Brand Banner" loading="lazy" />
                </div>
            </section>

            <div class="ed-stats-strip">
                <div class="ed-stat-tile">
                    <strong>2020</strong>
                    <span>Founded on March 21</span>
                </div>
                <div class="ed-stat-tile">
                    <strong>100+</strong>
                    <span>Curated Guides &amp; Lists</span>
                </div>
                <div class="ed-stat-tile">
                    <strong>128K+</strong>
                    <span>Instagram Community</span>
                </div>
                <div class="ed-stat-tile">
                    <strong>65K+</strong>
                    <span>Facebook Readers</span>
                </div>
            </div>

            <div class="ed-two-col">
                <article class="post ed-info-card">
                    <span class="ed-eyebrow">Origin</span>
                    <h2>Our Story</h2>
                    <p>Top2Ten Asia began in early 2020 when founder <strong>Harish Panwar</strong> started sharing K-drama recommendations with friends on Instagram under <strong>@top2ten.asia</strong>. On <strong>June 16, 2020</strong>, he partnered with co-founder <strong>Manish Panwar</strong> in New Delhi, India to launch this full publication.</p>
                    <p>Today, Top2Ten Asia connects K-drama and K-pop fans across Asia, the Americas, and Europe with clear, spoiler-conscious guides, real-time release trackers, and community trivia.</p>

                    <div class="ed-founders-box">
                        <img src="<?php echo htmlspecialchars($bp); ?>/assets/top2ten-cat-icon.png" alt="Top2Ten Asia" width="44" height="44" />
                        <div>
                            <strong>Harish Panwar &amp; Manish Panwar</strong>
                            <span>Founders &amp; Editors &bull; New Delhi, India</span>
                        </div>
                    </div>
                </article>

                <article class="post ed-info-card">
                    <span class="ed-eyebrow">Editorial Coverage</span>
                    <h2>What We Publish</h2>
                    <div class="ed-feature-list">
                        <div class="ed-feature-item">
                            <span class="ed-feature-dot">01</span>
                            <div>
                                <strong>Top 10 Watchlists &amp; Year-End Rankings</strong>
                                <p>Genre guides (rom-com, thriller, revenge, sci-fi), Netflix picks, and annual best-of lists.</p>
                            </div>
                        </div>
                        <div class="ed-feature-item">
                            <span class="ed-feature-dot">02</span>
                            <div>
                                <strong>Upcoming K-Drama Release Trackers</strong>
                                <p>Confirmed premiere dates, episode counts, networks, and global OTT streaming info.</p>
                            </div>
                        </div>
                        <div class="ed-feature-item">
                            <span class="ed-feature-dot">03</span>
                            <div>
                                <strong>Actor Filmographies &amp; Idol Spotlights</strong>
                                <p>Deep dives into top Korean actors, OST milestones, and K-pop idols turning into lead stars.</p>
                            </div>
                        </div>
                        <div class="ed-feature-item">
                            <span class="ed-feature-dot">04</span>
                            <div>
                                <strong>Interactive Quizzes &amp; Personal Watchlists</strong>
                                <p>Play K-drama trivia or bookmark rankings straight to your personal browser watchlist.</p>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <article class="post ed-connect-cta">
                <div>
                    <h2>Press, Corrections &amp; Collaborations</h2>
                    <p>Want to pitch a story, share official release stills, or inquire about partnerships? Reach our editorial desk anytime at <a href="mailto:contact@top2tenasia.xyz">contact@top2tenasia.xyz</a>.</p>
                </div>
                <div class="ed-banner-actions">
                    <a href="<?php echo htmlspecialchars($bp . '/contact-us'); ?>" class="ed-btn-primary">Contact Our Team</a>
                    <a href="<?php echo htmlspecialchars($bp . '/support-us'); ?>" class="ed-btn-outline">Support Our Work</a>
                </div>
            </article>

            <?php include __DIR__ . '/includes/newsletter-box.php'; ?>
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
