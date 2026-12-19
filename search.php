<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$query = trim((string) ($_GET['q'] ?? $_GET['query'] ?? ''));
$results = $query !== '' ? t2t_search_articles($query) : [];
$suggestions = empty($results) ? t2t_read_json_articles('article/JSON/Trending.json') : [];
$suggestions = array_slice($suggestions, 0, 6);
$canonical_url = site_url('/search');
$page_title = $query !== '' ? ('Search: ' . $query . ' | Top2Ten Asia') : 'Search K-Dramas, Actors & K-Pop | Top2Ten Asia';
$popular_tags = ['Webtoon', '2026', 'Netflix', 'Kim Ji-won', 'Kim Yoo-jung', 'BTS', 'Thriller', 'Rom-Com'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/includes/analytics.php'; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, follow" />
    <meta name="theme-color" content="#ff4b5c" />
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="Search Top2Ten Asia articles, Top 10 K-drama rankings, actor guides, upcoming 2026–2027 schedules, and K-pop updates." />
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261231" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />
    <meta property="og:site_name" content="Top2Ten Asia" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
    <meta property="og:description" content="Search Top2Ten Asia articles, Top 10 K-drama rankings, actor guides, upcoming 2026–2027 schedules, and K-pop updates." />
    <meta property="og:url" content="https://www.top2tenasia.xyz/search" />
    <meta property="og:image" content="https://www.top2tenasia.xyz/assets/top2ten-brand-og.jpg" />
    <meta name="twitter:card" content="summary_large_image" />
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "<?php echo addslashes($page_title); ?>",
        "description": "Search Top2Ten Asia articles, Top 10 K-drama rankings, actor guides, upcoming 2026–2027 schedules, and K-pop updates.",
        "url": "https://www.top2tenasia.xyz/search"
    }
    </script>
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include __DIR__ . '/article/header.php'; ?>

        <div id="main_other">
            <section class="home-masthead">
                <span class="home-masthead-kicker">Explore Top2Ten Asia</span>
                <h1>Search K-Dramas, Actors &amp; K-Pop</h1>
                <p class="home-masthead-sub">Find Top 10 watchlists, cast guides, upcoming 2026–2027 release dates, and K-pop updates.</p>

                <form method="get" action="<?php echo htmlspecialchars($bp . '/search'); ?>" class="search-page-form" role="search">
                    <div class="search-input-group">
                        <span class="search-input-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7.5"/><line x1="20.5" y1="20.5" x2="16.4" y2="16.4"/></svg>
                        </span>
                        <input type="text" id="t2t-search-input" name="q" value="<?php echo htmlspecialchars($query); ?>" placeholder="Try: Kim Yoo Jung, Netflix, Webtoon, BTS..." aria-label="Search articles" autocomplete="off" />
                        <button type="button" id="t2t-search-clear" class="search-clear-btn" aria-label="Clear search"<?php echo $query === '' ? ' hidden' : ''; ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>
                    <button type="submit" class="button search-submit-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7.5"/><line x1="20.5" y1="20.5" x2="16.4" y2="16.4"/></svg>
                        <span>Search</span>
                    </button>
                </form>

                <div class="search-history-section" id="t2t-search-history-wrap" hidden>
                    <div class="search-history-hdr">
                        <span class="search-history-title">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg>
                            Recent Searches
                        </span>
                        <button type="button" class="search-history-clear-all" id="t2t-clear-history-btn">Clear History</button>
                    </div>
                    <div class="search-history-chips" id="t2t-search-history-chips"></div>
                </div>

                <div class="search-trending-tags">
                    <span class="search-tags-label">Popular Topics:</span>
                    <?php foreach ($popular_tags as $tag) : ?>
                        <a href="<?php echo htmlspecialchars($bp . '/search?q=' . urlencode($tag)); ?>" class="home-pill<?php echo strcasecmp($query, $tag) === 0 ? ' is-active' : ''; ?>"><?php echo htmlspecialchars($tag); ?></a>
                    <?php endforeach; ?>
                </div>
            </section>

            <article class="post">
                <?php if ($query !== '') : ?>
                    <p class="search-summary">
                        Found <strong><?php echo count($results); ?></strong> <?php echo count($results) === 1 ? 'result' : 'results'; ?> for &ldquo;<strong><?php echo htmlspecialchars($query); ?></strong>&rdquo;.
                    </p>
                <?php endif; ?>

                <?php if (!empty($results)) : ?>
                    <div class="read-next-grid">
                        <?php foreach ($results as $item) :
                            $href = t2t_resolve_url($item['link'] ?? '');
                            $img  = t2t_resolve_url($item['postImage'] ?? '');
                        ?>
                        <article class="read-next-card">
                            <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                            </a>
                            <div class="read-next-body">
                                <span class="read-next-cat"><?php echo htmlspecialchars($item['category'] ?? 'Article'); ?></span>
                                <h2><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($item['title'] ?? ''); ?></a></h2>
                                <?php if (!empty($item['excerpt'])) : ?>
                                    <p class="search-card-excerpt"><?php echo htmlspecialchars($item['excerpt']); ?></p>
                                <?php endif; ?>
                                <span class="read-next-date"><?php echo htmlspecialchars($item['date'] ?? ''); ?></span>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <?php if ($query !== '') : ?>
                        <p>No exact matches found for &ldquo;<?php echo htmlspecialchars($query); ?>&rdquo;. Try searching by actor name, genre (e.g. <em>thriller</em>, <em>rom-com</em>, <em>Netflix</em>), or explore our trending reads below.</p>
                    <?php endif; ?>
                    <?php if (!empty($suggestions)) : ?>
                        <h2 class="hub-section-heading">Trending &amp; Popular Reads</h2>
                        <div class="read-next-grid">
                            <?php foreach ($suggestions as $item) :
                                $href = t2t_resolve_url($item['link'] ?? '');
                                $img  = t2t_resolve_url($item['postImage'] ?? '');
                            ?>
                            <article class="read-next-card">
                                <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                                    <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                                </a>
                                <div class="read-next-body">
                                    <span class="read-next-cat"><?php echo htmlspecialchars($item['category'] ?? 'Trending'); ?></span>
                                    <h3><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($item['title'] ?? ''); ?></a></h3>
                                    <span class="read-next-date"><?php echo htmlspecialchars($item['date'] ?? ''); ?></span>
                                </div>
                            </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </article>
        </div>

        <?php include __DIR__ . '/includes/site-footer.php'; ?>
    </div>

    <script>
    (function(){
        var KEY = 't2t_search_history_v1';
        var bp = <?php echo json_encode($bp); ?>;
        var currentQuery = <?php echo json_encode($query); ?>;
        var input = document.getElementById('t2t-search-input');
        var clearBtn = document.getElementById('t2t-search-clear');
        var histWrap = document.getElementById('t2t-search-history-wrap');
        var histChips = document.getElementById('t2t-search-history-chips');
        var clearAllBtn = document.getElementById('t2t-clear-history-btn');

        function loadHistory() {
            try {
                var arr = JSON.parse(localStorage.getItem(KEY) || '[]');
                return Array.isArray(arr) ? arr : [];
            } catch (e) { return []; }
        }
        function saveHistory(arr) {
            try { localStorage.setItem(KEY, JSON.stringify(arr)); } catch (e) {}
        }

        if (currentQuery && typeof window.t2tSaveSearchTerm === 'function') {
            window.t2tSaveSearchTerm(currentQuery);
        }

        function renderHistory() {
            if (!histWrap || !histChips) return;
            var list = loadHistory();
            if (!list.length) {
                histWrap.hidden = true;
                histChips.innerHTML = '';
                return;
            }
            histWrap.hidden = false;
            histChips.innerHTML = '';
            list.forEach(function(term) {
                var pill = document.createElement('div');
                pill.className = 'search-history-chip';

                var link = document.createElement('a');
                link.href = bp + '/search?q=' + encodeURIComponent(term);
                link.className = 'search-history-link';
                link.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg><span></span>';
                link.querySelector('span').textContent = term;

                var rm = document.createElement('button');
                rm.type = 'button';
                rm.className = 'search-history-rm';
                rm.setAttribute('aria-label', 'Remove ' + term + ' from history');
                rm.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
                rm.addEventListener('click', function() {
                    var next = loadHistory().filter(function(x){ return x !== term; });
                    saveHistory(next);
                    renderHistory();
                });

                pill.appendChild(link);
                pill.appendChild(rm);
                histChips.appendChild(pill);
            });
        }

        if (input && clearBtn) {
            input.addEventListener('input', function() {
                clearBtn.hidden = input.value.trim() === '';
            });
            clearBtn.addEventListener('click', function() {
                input.value = '';
                clearBtn.hidden = true;
                input.focus();
            });
        }

        if (clearAllBtn) {
            clearAllBtn.addEventListener('click', function() {
                saveHistory([]);
                renderHistory();
            });
        }

        renderHistory();
    })();
    </script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/jquery.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/browser.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/breakpoints.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/util.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/main.js" defer></script>
</body>
</html>
