<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$home_url = ($bp === '' || $bp === '/') ? '/' : $bp . '/';
$canonical_url = site_url('/links');
$page_title = 'Top2Ten Asia Links | Latest K-Drama & K-Pop Guides';
$page_desc = 'K-drama rankings, casting news, release calendars, and must-watch lists from Top2Ten Asia. Jump straight into our 10 latest articles and Quiz Arena.';
$og_img = site_url('/assets/top2ten-cat-icon.png');

// Automatically pull the 10 latest articles from articles-index.json
$all_articles = t2t_load_articles_index();
$latest_10 = array_slice($all_articles, 0, 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/includes/analytics.php'; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#ff4b5c" />
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>" />
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:site_name" content="Top2Ten Asia" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars($og_img); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #881337;
            color: #ffffff;
            -webkit-font-smoothing: antialiased;
        }
        body {
            background: linear-gradient(180deg, #ff4d5f 0%, #e11d48 38%, #9f1239 76%, #7f1031 100%);
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100dvh;
            padding: 18px 16px 40px;
        }
        .lt-shell {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
        }
        .lt-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .lt-topbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .lt-chip-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(76, 5, 25, 0.38);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #ffffff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.16s ease, background-color 0.16s ease;
        }
        .lt-chip-btn.is-icon {
            width: 38px;
            padding: 0;
        }
        .lt-chip-btn:hover {
            background: rgba(76, 5, 25, 0.56);
            transform: translateY(-1px);
        }
        .lt-chip-btn svg {
            width: 17px;
            height: 17px;
            display: block;
        }
        .lt-hero {
            text-align: center;
            margin-bottom: 22px;
        }
        .lt-logo-wrap {
            width: 124px;
            height: 124px;
            margin: 0 auto 14px;
            border-radius: 32px;
            background: radial-gradient(circle at 30% 25%, rgba(255, 255, 255, 0.28), rgba(255, 255, 255, 0.08));
            border: 2px solid rgba(255, 255, 255, 0.32);
            box-shadow: 0 16px 34px rgba(76, 5, 25, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            overflow: hidden;
        }
        .lt-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 22px;
            display: block;
        }
        .lt-hero h1 {
            margin: 0 0 8px;
            font-family: "Outfit", "Plus Jakarta Sans", sans-serif;
            font-size: clamp(1.7rem, 5vw, 2.05rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.15;
            color: #ffffff;
        }
        .lt-hero p {
            margin: 0 auto;
            max-width: 390px;
            font-size: 0.94rem;
            line-height: 1.5;
            color: rgba(255, 241, 242, 0.94);
            font-weight: 500;
        }
        .lt-section-label {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(255, 228, 230, 0.85);
            margin: 18px 0 10px;
            text-align: center;
        }
        .lt-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .lt-card {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 8px 10px 8px 8px;
            border-radius: 18px;
            background: #fff2f4;
            border: 1px solid rgba(255, 255, 255, 0.65);
            box-shadow: 0 8px 20px rgba(76, 5, 25, 0.18);
            text-decoration: none;
            color: #3a0d1b;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
            -webkit-tap-highlight-color: transparent;
        }
        .lt-card:hover {
            transform: translateY(-2px) scale(1.005);
            background: #ffffff;
            box-shadow: 0 12px 26px rgba(76, 5, 25, 0.25);
        }
        .lt-card:active {
            transform: translateY(0) scale(0.99);
        }
        .lt-card.is-featured {
            background: #4c0519;
            border-color: rgba(255, 228, 230, 0.28);
            color: #ffffff;
        }
        .lt-card.is-featured:hover {
            background: #5f0921;
        }
        .lt-thumb {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            background: #ffe4e6;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .lt-card.is-featured .lt-thumb {
            background: rgba(255, 255, 255, 0.14);
            color: #fda4af;
        }
        .lt-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .lt-thumb svg {
            width: 24px;
            height: 24px;
        }
        .lt-copy {
            flex: 1 1 auto;
            min-width: 0;
        }
        .lt-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-size: 0.9rem;
            font-weight: 700;
            line-height: 1.32;
            color: inherit;
        }
        .lt-meta {
            display: block;
            margin-top: 2px;
            font-size: 0.72rem;
            font-weight: 600;
            color: #9f1239;
            opacity: 0.85;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .lt-card.is-featured .lt-meta {
            color: #fecdd3;
            opacity: 0.92;
        }
        .lt-copy-btn {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            border: none;
            background: transparent;
            color: #9f1239;
            opacity: 0.55;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            cursor: pointer;
            transition: opacity 0.15s ease, background-color 0.15s ease;
        }
        .lt-card.is-featured .lt-copy-btn {
            color: #fecdd3;
        }
        .lt-copy-btn:hover {
            opacity: 1;
            background: rgba(159, 18, 57, 0.1);
        }
        .lt-copy-btn svg {
            width: 16px;
            height: 16px;
        }
        .lt-socials {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 26px 0 18px;
        }
        .lt-social-btn {
            width: 42px;
            height: 42px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.24);
            background: rgba(76, 5, 25, 0.34);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: transform 0.16s ease, background-color 0.16s ease;
        }
        .lt-social-btn:hover {
            transform: translateY(-2px);
            background: rgba(76, 5, 25, 0.58);
        }
        .lt-social-btn svg {
            width: 19px;
            height: 19px;
        }
        .lt-footer {
            text-align: center;
            font-size: 0.78rem;
            color: rgba(255, 228, 230, 0.86);
        }
        .lt-footer a {
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.45);
            padding-bottom: 1px;
        }
        .lt-toast {
            position: fixed;
            left: 50%;
            bottom: 24px;
            transform: translateX(-50%) translateY(16px);
            background: #1f0710;
            color: #ffffff;
            padding: 9px 16px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            opacity: 0;
            pointer-events: none;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
            transition: opacity 0.2s ease, transform 0.2s ease;
            z-index: 99;
        }
        .lt-toast.is-show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        @media (max-width: 420px) {
            .lt-thumb { width: 48px; height: 48px; border-radius: 10px; }
            .lt-title { font-size: 0.85rem; }
            .lt-card { border-radius: 16px; gap: 10px; }
        }
    </style>
</head>
<body>
    <main class="lt-shell">
        <div class="lt-topbar">
            <a href="<?php echo htmlspecialchars($home_url); ?>" class="lt-chip-btn is-icon" aria-label="Go to Top2Ten Asia Home" title="Home">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20h14V9.5"/></svg>
            </a>
            <div class="lt-topbar-right">
                <a href="<?php echo htmlspecialchars($bp . '/contact-us'); ?>" class="lt-chip-btn">Message</a>
                <button type="button" class="lt-chip-btn is-icon" id="lt-share-page" aria-label="Share this links page" title="Share">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
                </button>
            </div>
        </div>

        <header class="lt-hero">
            <div class="lt-logo-wrap">
                <img src="<?php echo htmlspecialchars($bp); ?>/assets/top2ten-cat-icon.png" alt="Top2Ten Asia Logo" width="104" height="104" />
            </div>
            <h1>Top2Ten Asia</h1>
            <p>K-drama rankings, casting news, release calendars, and must-watch lists from Top2Ten Asia.</p>
        </header>

        <section class="lt-links" aria-label="Featured">
            <a href="<?php echo htmlspecialchars($bp . '/quiz'); ?>" class="lt-card is-featured">
                <span class="lt-thumb" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                </span>
                <span class="lt-copy">
                    <span class="lt-title">Play Christmas K-Drama &amp; K-Pop Quiz</span>
                    <span class="lt-meta">55 questions &bull; Join the Top 10 Leaderboard</span>
                </span>
                <span class="lt-copy-btn" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </span>
            </a>
        </section>

        <div class="lt-section-label">Latest 10 Articles</div>

        <nav class="lt-links" aria-label="Latest 10 articles">
            <?php foreach ($latest_10 as $idx => $art) :
                $title = (string) ($art['title'] ?? 'Top2Ten Asia Article');
                $href  = t2t_resolve_url($art['link'] ?? '');
                $full_url = site_url(ltrim((string) ($art['link'] ?? ''), '/'));
                $img   = t2t_resolve_url($art['postImage'] ?? '');
                $cat   = (string) ($art['category'] ?? 'K-Drama');
                $date  = (string) ($art['date'] ?? '');
                $meta_text = trim($cat . ($date !== '' ? ' • ' . $date : ''));
                $img_attr = $idx < 3 ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"';
            ?>
            <div class="lt-card-wrap">
                <a href="<?php echo htmlspecialchars($href); ?>" class="lt-card">
                    <span class="lt-thumb">
                        <?php if ($img !== '') : ?>
                        <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($title); ?>" width="54" height="54" <?php echo $img_attr; ?> />
                        <?php else : ?>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="4"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                        <?php endif; ?>
                    </span>
                    <span class="lt-copy">
                        <span class="lt-title"><?php echo htmlspecialchars($title); ?></span>
                        <span class="lt-meta"><?php echo htmlspecialchars($meta_text); ?></span>
                    </span>
                    <button type="button" class="lt-copy-btn" data-copy-url="<?php echo htmlspecialchars($full_url); ?>" aria-label="Copy link for <?php echo htmlspecialchars($title); ?>" title="Copy link">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="5" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="12" cy="19" r="1.8"/></svg>
                    </button>
                </a>
            </div>
            <?php endforeach; ?>
        </nav>

        <div class="lt-socials" aria-label="Follow Top2Ten Asia">
            <a href="https://www.instagram.com/top2ten.asia/" target="_blank" rel="noopener noreferrer" class="lt-social-btn" aria-label="Instagram" title="Instagram">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="https://www.facebook.com/top2ten.asia/" target="_blank" rel="noopener noreferrer" class="lt-social-btn" aria-label="Facebook" title="Facebook">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="https://twitter.com/top2tenasia" target="_blank" rel="noopener noreferrer" class="lt-social-btn" aria-label="X / Twitter" title="Twitter">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
            </a>
            <a href="https://in.pinterest.com/Top2Ten_Asia/" target="_blank" rel="noopener noreferrer" class="lt-social-btn" aria-label="Pinterest" title="Pinterest">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 20l4-9"/><path d="M10.7 14c.437 1.263 1.43 2 2.55 2 2.071 0 3.75-1.554 3.75-4a5 5 0 1 0-9.7 1.7"/></svg>
            </a>
            <a href="mailto:contact@top2tenasia.xyz" class="lt-social-btn" aria-label="Email" title="Email Us">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
            </a>
        </div>

        <footer class="lt-footer">
            <a href="<?php echo htmlspecialchars($home_url); ?>">Visit Full Website &rarr;</a>
        </footer>
    </main>

    <div class="lt-toast" id="lt-toast" role="status" aria-live="polite">Link copied!</div>

    <script>
    (function() {
        var toast = document.getElementById('lt-toast');
        var timer = null;
        function showToast(msg) {
            if (!toast) return;
            toast.textContent = msg;
            toast.classList.add('is-show');
            if (timer) clearTimeout(timer);
            timer = setTimeout(function() { toast.classList.remove('is-show'); }, 2000);
        }
        function copyText(text, label) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function() { showToast(label); });
            } else {
                var ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); showToast(label); } catch (e) {}
                document.body.removeChild(ta);
            }
        }
        var shareBtn = document.getElementById('lt-share-page');
        if (shareBtn) {
            shareBtn.addEventListener('click', function() {
                var url = <?php echo json_encode($canonical_url); ?>;
                if (navigator.share) {
                    navigator.share({ title: 'Top2Ten Asia Links', url: url }).catch(function() {});
                } else {
                    copyText(url, 'Bio page link copied!');
                }
            });
        }
        document.querySelectorAll('[data-copy-url]').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                copyText(btn.getAttribute('data-copy-url'), 'Article link copied!');
            });
        });
    })();
    </script>
</body>
</html>
