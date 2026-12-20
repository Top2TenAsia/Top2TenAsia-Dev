<?php
require_once __DIR__ . '/includes/config.php';
$bp = rtrim(base_path(), '/');
$canonical_url = site_url('/contact-us');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/includes/analytics.php'; ?>
    <?php include __DIR__ . '/includes/adsense-head.php'; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Us | Top2Ten Asia</title>
    <meta name="description" content="Contact the Top2Ten Asia editorial team at contact@top2tenasia.xyz for K-drama news tips, corrections, partnerships, and press inquiries." />
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:site_name" content="Top2Ten Asia" />
    <meta property="og:title" content="Contact Us | Top2Ten Asia" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:description" content="Contact the Top2Ten Asia editorial team at contact@top2tenasia.xyz for K-drama news tips, corrections, partnerships, and press inquiries." />
    <meta property="og:image" content="<?php echo htmlspecialchars(site_url('/assets/top2ten-brand-og.jpg')); ?>" />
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
            <section class="ed-contact-hero">
                <div>
                    <span class="ed-eyebrow">Editorial Desk</span>
                    <h1>Get in Touch with Top2Ten Asia</h1>
                    <p>Whether you have a breaking K-drama casting tip, need to update release details, or want to collaborate with our team, we&rsquo;d love to hear from you.</p>
                </div>
                <div class="ed-email-pill-box">
                    <span class="ed-email-label">Official Editorial Email</span>
                    <a href="mailto:contact@top2tenasia.xyz" class="ed-email-addr">contact@top2tenasia.xyz</a>
                    <div class="ed-email-actions">
                        <a href="mailto:contact@top2tenasia.xyz" class="ed-btn-primary">Send Email</a>
                        <button type="button" class="ed-btn-outline" id="t2t-copy-email-btn" data-email="contact@top2tenasia.xyz">Copy Address</button>
                    </div>
                </div>
            </section>

            <div class="ed-contact-grid">
                <a href="mailto:contact@top2tenasia.xyz?subject=K-Drama%20News%20Tip%20or%20Topic%20Suggestion" class="ed-contact-card">
                    <span class="ed-contact-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    </span>
                    <strong>News Tips &amp; Drama Requests</strong>
                    <p>Want us to cover an upcoming K-drama, webtoon adaptation, or actor filmography? Pitch a topic.</p>
                    <span class="ed-contact-link">Email Tip &rarr;</span>
                </a>

                <a href="mailto:contact@top2tenasia.xyz?subject=Brand%20Partnership%20or%20Press%20Inquiry" class="ed-contact-card">
                    <span class="ed-contact-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    </span>
                    <strong>Press &amp; Brand Partnerships</strong>
                    <p>Media kits, streaming platform screeners, sponsored features, and promotional collaborations.</p>
                    <span class="ed-contact-link">Partner With Us &rarr;</span>
                </a>

                <a href="mailto:contact@top2tenasia.xyz?subject=Correction%20or%20Site%20Feedback" class="ed-contact-card">
                    <span class="ed-contact-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                    </span>
                    <strong>Corrections &amp; Reader Support</strong>
                    <p>Spotted an outdated broadcast date, cast change, or broken link? Let our editors know.</p>
                    <span class="ed-contact-link">Report Update &rarr;</span>
                </a>
            </div>

            <article class="post ed-social-showcase">
                <h2>Connect With Our Community</h2>
                <p>Follow Top2Ten Asia for daily K-drama reels, casting confirmations, and fan polls.</p>
                <div class="ed-social-cards">
                    <a href="https://www.instagram.com/top2ten.asia/" target="_blank" rel="noopener noreferrer" class="ed-social-card ed-soc-ig">
                        <i class="icon brands fa-instagram" aria-hidden="true"></i>
                        <div>
                            <strong>Instagram</strong>
                            <span>@top2ten.asia &bull; 128K+</span>
                        </div>
                    </a>
                    <a href="https://www.facebook.com/top2ten.asia/" target="_blank" rel="noopener noreferrer" class="ed-social-card ed-soc-fb">
                        <i class="icon brands fa-facebook-f" aria-hidden="true"></i>
                        <div>
                            <strong>Facebook</strong>
                            <span>top2ten.asia &bull; 65K+</span>
                        </div>
                    </a>
                    <a href="https://twitter.com/top2tenasia" target="_blank" rel="noopener noreferrer" class="ed-social-card ed-soc-x">
                        <i class="icon brands fa-twitter" aria-hidden="true"></i>
                        <div>
                            <strong>Twitter / X</strong>
                            <span>@top2tenasia</span>
                        </div>
                    </a>
                    <a href="https://in.pinterest.com/Top2Ten_Asia/" target="_blank" rel="noopener noreferrer" class="ed-social-card ed-soc-pin">
                        <i class="icon brands fa-pinterest" aria-hidden="true"></i>
                        <div>
                            <strong>Pinterest</strong>
                            <span>Top2Ten_Asia</span>
                        </div>
                    </a>
                </div>
            </article>

            <?php include __DIR__ . '/includes/newsletter-box.php'; ?>
        </div>

        <?php include __DIR__ . '/includes/site-footer.php'; ?>
    </div>

    <script>
    (function() {
        var btn = document.getElementById('t2t-copy-email-btn');
        if (!btn) return;
        btn.addEventListener('click', function() {
            var email = btn.getAttribute('data-email') || 'contact@top2tenasia.xyz';
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(email).then(function() {
                    btn.textContent = 'Copied ✓';
                    setTimeout(function() { btn.textContent = 'Copy Address'; }, 2200);
                });
            } else {
                window.location.href = 'mailto:' + email;
            }
        });
    })();
    </script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/jquery.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/browser.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/breakpoints.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/util.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/main.js" defer></script>
</body>
</html>
