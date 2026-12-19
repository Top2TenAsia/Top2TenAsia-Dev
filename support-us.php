<?php
require_once __DIR__ . '/includes/donation-config.php';

$bp = rtrim(base_path(), '/');
$settings = donation_settings();
$primary = donation_primary_method();
$methods = array_filter($settings['methods'], static function ($method) {
    return !empty($method['url']);
});
$amounts = $settings['amounts'];
$source = donation_detect_source();
$pagePath = donation_current_page_path();
$articleSlug = donation_current_article_slug();
$notice = $_GET['setup'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/includes/analytics.php'; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#ff4b5c" />
    <title>Support Top2Ten Asia | Help Keep Our K-Drama Guides Free</title>
    <meta name="description" content="Support Top2Ten Asia with a quick one-time contribution via UPI/Paytm, PayPal, or Buy Me a Coffee to fuel independent Korean entertainment coverage." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261231" />
    <link rel="canonical" href="https://www.top2tenasia.xyz/support-us" />
    <meta property="og:site_name" content="Top2Ten Asia" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Support Top2Ten Asia" />
    <meta property="og:description" content="Support Top2Ten Asia with a quick one-time contribution using the easiest payment method for you." />
    <meta property="og:url" content="https://www.top2tenasia.xyz/support-us" />
    <meta property="og:image" content="https://www.top2tenasia.xyz/assets/top2ten-brand-og.jpg" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include __DIR__ . '/article/header.php'; ?>
        <div id="main_other">
            <section class="ed-support-hero">
                <div class="ed-support-hero-content">
                    <span class="ed-eyebrow">Reader-Powered Journalism</span>
                    <h1>Fuel Independent K-Drama &amp; K-Pop Coverage</h1>
                    <p>If our 2026&ndash;2027 release calendars, actor rankings, and Top 10 watchlists helped you discover your next favorite series, consider buying our small team a coffee or ramen.</p>
                </div>
                <div class="ed-support-hero-badge">
                    <img src="<?php echo htmlspecialchars($bp); ?>/assets/top2ten-cat-icon.png" alt="Top2Ten Asia mascot" width="96" height="96" />
                </div>
            </section>

            <div class="ed-impact-grid">
                <div class="ed-impact-card">
                    <span class="ed-impact-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </span>
                    <strong>Fresh Release Calendars</strong>
                    <p>Keeps our upcoming 2026&ndash;2027 K-drama &amp; webtoon adaptation trackers updated weekly.</p>
                </div>
                <div class="ed-impact-card">
                    <span class="ed-impact-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </span>
                    <strong>Hand-Curated Rankings</strong>
                    <p>Zero clickbait fillers&mdash;every list is researched with cast, episodes, and streaming links.</p>
                </div>
                <div class="ed-impact-card">
                    <span class="ed-impact-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </span>
                    <strong>Fast &amp; Ad-Light</strong>
                    <p>Covers server hosting and lets us keep reading pages clean without intrusive popups.</p>
                </div>
            </div>

            <article class="post ed-donate-box">
                <?php if ($notice === 'payment-method-missing') : ?>
                    <p class="donation-support-notice">Your preferred payment method is currently unavailable. Please choose one of the options below.</p>
                <?php endif; ?>

                <section
                    class="donation-support-page ed-donate-inner"
                    data-donation-support-page
                    data-source="<?php echo htmlspecialchars($source); ?>"
                    data-page="<?php echo htmlspecialchars($pagePath); ?>"
                    data-article="<?php echo htmlspecialchars($articleSlug); ?>"
                >
                    <div class="ed-donate-step">
                        <span class="ed-step-num">1</span>
                        <div>
                            <h2>Choose an amount</h2>
                            <p>Every contribution goes directly toward hosting and content research.</p>
                        </div>
                    </div>

                    <div class="donation-support-page__amounts ed-amount-row">
                        <?php foreach ($amounts as $index => $amount) : ?>
                            <button type="button" class="donation-sheet__amount-btn<?php echo $index === 0 ? ' is-selected' : ''; ?>" data-donation-select-amount="<?php echo (int) $amount; ?>">
                                &#8377;<?php echo (int) $amount; ?>
                            </button>
                        <?php endforeach; ?>
                        <button type="button" class="donation-sheet__amount-btn" data-donation-select-amount="custom">Custom Amount</button>
                    </div>

                    <div class="ed-donate-step" style="margin-top:1.75em;">
                        <span class="ed-step-num">2</span>
                        <div>
                            <h2>Pick a payment method</h2>
                            <p>Mobile-friendly checkout for both Indian UPI and international cards.</p>
                        </div>
                    </div>

                    <div class="donation-support-page__grid ed-method-grid">
                        <?php foreach ($methods as $method) : ?>
                            <a
                                href="<?php echo htmlspecialchars(donation_outbound_url($method['key'], ['amount' => $amounts[0], 'location' => 'support_page', 'variant' => 'control', 'article' => $articleSlug, 'page' => $pagePath, 'source' => $source])); ?>"
                                class="donation-method-card ed-method-card<?php echo $primary && $method['key'] === $primary['key'] ? ' is-primary' : ''; ?>"
                                data-donation-link
                                data-method="<?php echo htmlspecialchars($method['key']); ?>"
                                data-amount="<?php echo (int) $amounts[0]; ?>"
                                data-location="support_page"
                            >
                                <span class="donation-method-card__top">
                                    <span class="donation-method-card__label"><?php echo htmlspecialchars($method['label']); ?></span>
                                    <span class="donation-method-card__badge"><?php echo htmlspecialchars($method['badge']); ?></span>
                                </span>
                                <span class="donation-method-card__text"><?php echo htmlspecialchars($method['description']); ?></span>
                                <span class="ed-method-cta">Proceed with <?php echo htmlspecialchars($method['short_label']); ?> &rarr;</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>

                <div class="ed-support-free-note">
                    <strong>Want to support us for free?</strong> Share your favorite Top 10 watchlist with a friend, play our <a href="<?php echo htmlspecialchars($bp . '/quiz'); ?>">K-Drama Quiz</a>, or join our newsletter below!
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
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/donation.js" defer></script>
</body>
</html>
