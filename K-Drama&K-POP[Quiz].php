<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$allowed_decks = array('quick', 'kdrama2026', 'revenge', 'classics', 'kpop', 'hard');
$req_deck = isset($_GET['deck']) ? strtolower(trim((string) $_GET['deck'])) : 'quick';
if ($req_deck === 'daily' || $req_deck === 'mixed') {
    $req_deck = 'quick';
}
$initial_deck = in_array($req_deck, $allowed_decks, true) ? $req_deck : 'quick';
$canonical_url = site_url('/quiz');
$page_title    = 'Christmas K-Drama & K-Pop Quiz Arena | Top2Ten Asia';
$page_desc     = 'Start with Quick Quiz and clear all 6 K-Drama & K-Pop categories (55 questions total). Faster finish time breaks ties in the Top 10 Christmas Leaderboard!';
$related_lists = array_slice(t2t_read_json_articles('article/JSON/Top10List.json'), 0, 3);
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
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars(site_url('/assets/Top2Ten%20Quiz.webp')); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261242" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($bp); ?>/assets/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($bp); ?>/assets/favicon-16x16.png" />
    <link rel="manifest" href="<?php echo htmlspecialchars($bp); ?>/site.webmanifest" />
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "<?php echo addslashes($page_title); ?>",
        "description": "<?php echo addslashes($page_desc); ?>",
        "url": "<?php echo addslashes($canonical_url); ?>"
    }
    </script>
</head>
<body class="is-preload">
    <div id="wrapper">
        <?php include __DIR__ . '/article/header.php'; ?>

        <div id="main_other">
            <section class="home-masthead">
                <div class="quiz-masthead-meta">
                    <span class="ed-eyebrow">Christmas Ranking Challenge &bull; 55 Questions &bull; Speed Tiebreaker</span>
                    <button type="button" class="quiz-player-chip" id="quiz-player-chip" title="Set or update your leaderboard profile">
                        <span class="quiz-player-dot" aria-hidden="true"></span>
                        <span id="quiz-player-chip-text">Set Fan Name</span>
                    </button>
                </div>
                <h1>K-Drama &amp; K-Pop Quiz Arena</h1>
                <p class="home-masthead-sub">Start with <strong>Quick Quiz</strong> and finish 55 unique questions across 6 categories&mdash;every solve boosts your rank, and faster time from first to last answer breaks ties! Top 10 by Christmas win a shoutout on Instagram &amp; Facebook.</p>
                <div class="quiz-hub-tabs" role="navigation" aria-label="Choose a quiz category" id="quiz-hub-tabs">
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=quick" data-quiz-deck="quick" class="home-pill<?php echo $initial_deck === 'quick' ? ' is-active' : ''; ?>">Quick Quiz (5 Qs)</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=kdrama2026" data-quiz-deck="kdrama2026" class="home-pill<?php echo $initial_deck === 'kdrama2026' ? ' is-active' : ''; ?>">2026&ndash;2027 Hits</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=revenge" data-quiz-deck="revenge" class="home-pill<?php echo $initial_deck === 'revenge' ? ' is-active' : ''; ?>">Revenge Thrillers</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=classics" data-quiz-deck="classics" class="home-pill<?php echo $initial_deck === 'classics' ? ' is-active' : ''; ?>">Classics &amp; OSTs</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=kpop" data-quiz-deck="kpop" class="home-pill<?php echo $initial_deck === 'kpop' ? ' is-active' : ''; ?>">K-Pop Idols</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=hard" data-quiz-deck="hard" class="home-pill<?php echo $initial_deck === 'hard' ? ' is-active' : ''; ?>">Superfan Mode</a>
                </div>
            </section>

            <div class="content-ads quiz-mini-ad-banner quiz-mini-ad-top">
                <!-- Top2Ten Quiz - Top Mini Banner -->
                <ins class="adsbygoogle" style="display:block" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>"
                    data-ad-slot="8104266317" data-ad-format="horizontal" data-full-width-responsive="true"></ins>
                <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
            </div>

            <article class="post">
                <div class="quiz-panel" id="t2t-quiz-app" aria-live="polite">
                    <div class="quiz-topbar">
                        <div class="quiz-meta-left">
                            <span class="quiz-progress" id="quiz-progress">Question 1 of 5</span>
                            <span class="quiz-topic-tag" id="quiz-topic-tag">Quick Quiz</span>
                        </div>
                        <div class="quiz-meta-right">
                            <span class="quiz-streak-pill" id="quiz-streak-pill" hidden>Streak: 0</span>
                            <span class="quiz-score-badge" id="quiz-score-pill">Score: 0 / 5</span>
                        </div>
                    </div>

                    <div class="quiz-meter-track" aria-hidden="true">
                        <div class="quiz-meter-fill" id="quiz-meter-fill"></div>
                    </div>

                    <div id="quiz-stage">
                        <h2 class="quiz-question-title" id="quiz-question">Loading quiz...</h2>
                        <div class="quiz-options-grid" id="quiz-options"></div>
                        <div class="quiz-feedback-box" id="quiz-feedback" hidden></div>
                        <div class="quiz-controls-row">
                            <button type="button" class="ed-btn-primary" id="quiz-next-btn" hidden>Next Question &rarr;</button>
                            <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=kdrama2026" class="ed-btn-primary quiz-next-quiz-cta" id="quiz-next-deck-btn" hidden>Next Quiz &rarr;</a>
                        </div>
                    </div>

                    <div class="quiz-complete-card" id="quiz-result-card" hidden>
                        <div class="quiz-result-ring">
                            <strong id="quiz-final-score">5/5</strong>
                            <span id="quiz-final-pct">100%</span>
                        </div>
                        <span class="ed-eyebrow" id="quiz-complete-eyebrow">Category Completed</span>
                        <h2 id="quiz-final-rank">Great Job!</h2>
                        <p id="quiz-final-summary" class="quiz-final-summary"></p>
                        <div class="quiz-result-stats">
                            <div><strong id="quiz-res-streak">0</strong><span>Best Streak</span></div>
                            <div><strong id="quiz-res-total-solved">0/55</strong><span>Total Solved</span></div>
                            <div><strong id="quiz-res-cats-done">1/6</strong><span>Categories</span></div>
                        </div>
                        <div class="quiz-result-actions">
                            <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=kdrama2026" class="ed-btn-primary" id="quiz-result-next-btn">Next Quiz &rarr;</a>
                            <button type="button" class="ed-btn-outline" id="quiz-result-lb-btn">View Top 10 Leaderboard</button>
                            <button type="button" class="ed-btn-outline" id="quiz-share-btn">Share Score</button>
                        </div>

                        <div class="quiz-next-decks-wrap" id="quiz-next-decks">
                            <h3 class="quiz-next-decks-title">Remaining Categories</h3>
                            <div class="quiz-next-decks-grid" id="quiz-next-decks-grid"></div>
                        </div>
                    </div>
                </div>

                <div class="content-ads quiz-mini-ad-banner quiz-mini-ad-bottom">
                    <!-- Bottom Mini Banner -->
                    <ins class="adsbygoogle" style="display:block" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>"
                        data-ad-slot="9272364988" data-ad-format="horizontal" data-full-width-responsive="true"></ins>
                    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
                </div>

                <?php if (!empty($related_lists)) : ?>
                <section aria-label="Study guides for the quiz" style="margin-top:2em;">
                    <h2 class="hub-section-heading">Explore K-Drama Guides &amp; Rankings</h2>
                    <div class="read-next-grid">
                        <?php foreach ($related_lists as $rn) :
                            $href = t2t_resolve_url($rn['link'] ?? '');
                            $img  = t2t_resolve_url($rn['postImage'] ?? '');
                        ?>
                        <article class="read-next-card">
                            <a href="<?php echo htmlspecialchars($href); ?>" class="read-next-thumb">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($rn['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                            </a>
                            <div class="read-next-body">
                                <span class="read-next-cat"><?php echo htmlspecialchars($rn['category'] ?? 'Top 10'); ?></span>
                                <h3><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($rn['title'] ?? ''); ?></a></h3>
                                <span class="read-next-date"><?php echo htmlspecialchars($rn['date'] ?? ''); ?></span>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>
            </article>

            <?php include __DIR__ . '/includes/newsletter-box.php'; ?>
        </div>

        <?php include __DIR__ . '/includes/site-footer.php'; ?>
    </div>

    <!-- Floating Hovering Bottom-Right Leaderboard Button -->
    <button type="button" class="quiz-lb-fab" id="quiz-lb-fab" aria-label="Open Quiz Leaderboard">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
        <span class="quiz-lb-fab-label">Leaderboard</span>
        <span class="quiz-lb-fab-badge" id="quiz-lb-fab-badge">Top 10</span>
    </button>

    <!-- Centered Mobile-Friendly Username & Optional Email Popup -->
    <div class="quiz-modal-backdrop" id="quiz-name-modal" role="dialog" aria-modal="true" aria-labelledby="quiz-name-title" aria-hidden="true" hidden>
        <div class="quiz-modal-card quiz-name-card">
            <button type="button" class="quiz-modal-close" id="quiz-name-close" aria-label="Close popup">&times;</button>
            <span class="ed-eyebrow">Christmas Quiz Event</span>
            <h2 id="quiz-name-title">Enter Your Fan Name</h2>
            <p class="quiz-modal-sub">Top 10 players by Christmas win a shoutout on Top2Ten Asia&rsquo;s Instagram &amp; Facebook!</p>
            <div id="quiz-name-form" class="quiz-name-box">
                <label class="quiz-input-label" for="quiz-username-input">Unique Username (2&ndash;20 chars) *</label>
                <input type="text" id="quiz-username-input" class="quiz-name-input" maxlength="20" autocomplete="nickname" enterkeyhint="next" placeholder="e.g. KdramaQueen, ArmyV2026" />

                <label class="quiz-input-label quiz-email-label" for="quiz-email-input">Email <span class="quiz-opt-muted">(optional &mdash; for winner shoutout)</span></label>
                <input type="email" id="quiz-email-input" class="quiz-name-input quiz-email-input" maxlength="120" autocomplete="email" enterkeyhint="done" placeholder="you@example.com" />

                <div class="quiz-name-error" id="quiz-name-error" role="alert" hidden></div>
                <div class="quiz-modal-actions">
                    <button type="button" class="ed-btn-primary quiz-name-submit" id="quiz-name-submit">Save &amp; Play</button>
                    <button type="button" class="quiz-skip-btn" id="quiz-name-skip">Skip for now</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Centered Scrollable Top 10 Leaderboard Modal with Christmas Countdown -->
    <div class="quiz-modal-backdrop" id="quiz-lb-modal" role="dialog" aria-modal="true" aria-labelledby="quiz-lb-title" aria-hidden="true" hidden>
        <div class="quiz-modal-card quiz-lb-sheet">
            <div class="quiz-lb-header">
                <div>
                    <span class="ed-eyebrow" id="quiz-lb-count">Top 10 Christmas Leaderboard</span>
                    <h2 id="quiz-lb-title">Quiz Rankings</h2>
                </div>
                <button type="button" class="quiz-modal-close" id="quiz-lb-close" aria-label="Close leaderboard">&times;</button>
            </div>

            <div class="quiz-xmas-banner" aria-label="Christmas Quiz Event Countdown">
                <div class="quiz-xmas-copy">
                    <strong>Christmas Top 10 Shoutout Event</strong>
                    <span>Top 10 get featured on our Instagram &amp; Facebook when the timer ends!</span>
                </div>
                <div class="quiz-xmas-timer" id="quiz-xmas-timer" aria-live="off">--d : --h : --m : --s</div>
            </div>

            <div class="quiz-lb-me-bar" id="quiz-lb-me"></div>

            <div class="quiz-lb-scroll" id="quiz-lb-list">
                <div class="quiz-lb-loading">Loading Top 10 rankings...</div>
            </div>
        </div>
    </div>

    <script>
    (function() {
        var bp = <?php echo json_encode($bp); ?>;
        var INITIAL_DECK = <?php echo json_encode($initial_deck); ?>;

        var DECK_ORDER = ['quick', 'kdrama2026', 'revenge', 'classics', 'kpop', 'hard'];
        var DECK_META = [
            { id: 'quick',      title: 'Quick Quiz (5 Qs)',    sub: '5 quick warmup questions' },
            { id: 'kdrama2026', title: '2026–2027 Hits',       sub: '10 questions on 2026 & 2027 dramas' },
            { id: 'revenge',    title: 'Revenge Thrillers',    sub: '10 questions: The Glory, Taxi Driver & more' },
            { id: 'classics',   title: 'Classics & OSTs',      sub: '10 questions on timeless hits & ballads' },
            { id: 'kpop',       title: 'K-Pop Idols & Actors', sub: '10 questions on BTS, BLACKPINK & idol stars' },
            { id: 'hard',       title: 'Superfan Mode',        sub: '10 deep trivia questions' }
        ];

        // 110 strictly unique, non-overlapping, fact-checked questions (10 + 20 + 20 + 20 + 20 + 20); each run draws 55 randomized questions (5 + 10*5)
        var DECK_DRAW_COUNT = { quick: 5, kdrama2026: 10, revenge: 10, classics: 10, kpop: 10, hard: 10 };
        var DECKS = {
            quick: [
                { id: "qk_1", cat: "Quick Warmup", q: "Which 2024 tvN hit starring Kim Ji-won and Kim Soo-hyun became the network's highest-rated drama?", o: ["Queen of Tears", "Crash Landing on You", "Goblin", "Reply 1988"], a: 0, note: "Queen of Tears broke tvN's all-time viewership record.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "qk_2", cat: "Quick Warmup", q: "In Netflix's 'The Glory', who stars as revenge architect Moon Dong-eun?", o: ["Song Hye-kyo", "Han So-hee", "Seo Yea-ji", "Kim Hee-ae"], a: 0, note: "Song Hye-kyo earned widespread acclaim as Moon Dong-eun.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "qk_3", cat: "Quick Warmup", q: "Who became the first idol-turned-actor to win Baeksang Best Actor (TV) for 'The Red Sleeve'?", o: ["Lee Jun-ho (2PM)", "Park Jin-young (GOT7)", "Cha Eun-woo (ASTRO)", "Im Si-wan (ZE:A)"], a: 0, note: "Lee Jun-ho made Baeksang history for his performance as Yi San.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" },
                { id: "qk_4", cat: "Quick Warmup", q: "In 'Business Proposal', which actor starred as CEO Kang Tae-moo opposite Kim Se-jeong?", o: ["Ahn Hyo-seop", "Park Seo-joon", "Song Kang", "Lee Min-ho"], a: 0, note: "Ahn Hyo-seop and Kim Se-jeong won Best Couple for this hit.", link: "/article/best-webtoon-based-k-dramas-of-all-time" },
                { id: "qk_5", cat: "Quick Warmup", q: "Which 2024 time-travel romance made Byeon Woo-seok's band Eclipse and 'Sudden Shower' a global craze?", o: ["Lovely Runner", "Twinkling Watermelon", "A Time Called You", "18 Again"], a: 0, note: "Byeon Woo-seok and Kim Hye-yoon led Lovely Runner." },
                { id: "qk_6", cat: "Quick Warmup", q: "Lee Do-hyun and Go Min-si star together in which heartbreaking 1980 Gwangju romance?", o: ["Youth of May", "Snowdrop", "Mr. Sunshine", "2521"], a: 0, note: "Youth of May remains one of K-drama's most beloved period melodramas." },
                { id: "qk_7", cat: "Quick Warmup", q: "In 'Extraordinary Attorney Woo', which marine creatures is Park Eun-bin's genius lawyer obsessed with?", o: ["Whales & Dolphins", "Sea Turtles", "Penguins", "Jellyfish"], a: 0, note: "Park Eun-bin won the Baeksang TV Daesang for playing Woo Young-woo." },
                { id: "qk_8", cat: "Quick Warmup", q: "Which childhood game opens the deadly tournament in Season 1 of Netflix's 'Squid Game'?", o: ["Red Light, Green Light", "Tug of War", "Dalgona Candy", "Glass Stepping Stones"], a: 0, note: "Young-hee's Red Light, Green Light scene became an instant global phenomenon." },
                { id: "qk_9", cat: "Quick Warmup", q: "Who starred as demon Jung Gu-won opposite Kim Yoo-jung's heiress Do Do-hee in 'My Demon'?", o: ["Song Kang", "Lee Jae-wook", "Kim Young-dae", "Rowoon"], a: 0, note: "Song Kang and Kim Yoo-jung made My Demon a global Netflix hit.", link: "/article/Must-Watch-K-Dramas-Starring-Kim-Yoo-Jung" },
                { id: "qk_10", cat: "Quick Warmup", q: "In 'Hospital Playlist', Jo Jung-suk topped real-life music charts singing which upbeat karaoke remake?", o: ["Aloha", "Aroma", "Butterfly", "Rain and You"], a: 0, note: "Jo Jung-suk's 'Aloha' became one of Korea's biggest OST hits of 2020." }
            ],
            kdrama2026: [
                { id: "k26_1", cat: "2026 Rom-Com", q: "In Netflix's 2026 hit 'Can This Love Be Translated?', Kim Seon-ho stars as multilingual interpreter Joo Ho-jin opposite whom?", o: ["Go Youn-jung", "Kim Ji-won", "Park Bo-young", "Shin Hye-sun"], a: 0, note: "Written by the Hong Sisters, it opened 2026 at #1 on Netflix.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_2", cat: "2026 Period", q: "Which 2026 period espionage romance starring Kim Yoo-jung and GOT7's Park Jin-young hit a 14.3% finale rating on tvN?", o: ["100 Days of Deception", "The Remarried Empress", "Perfect Crown", "Undercover Miss Hong"], a: 0, note: "100 Days of Deception ranked #2 on our Best K-Dramas of 2026 list.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_3", cat: "2026 Fantasy", q: "Shin Min-a, Ju Ji-hoon, Lee Jong-suk, and Lee Se-young headline which November 2026 Disney+ fantasy series?", o: ["The Remarried Empress", "My Royal Nemesis", "Phantom Lawyer", "The Art of Sarah"], a: 0, note: "Empress Navier remarries Prince Heinrey on the very same court floor.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_4", cat: "2026 Medical Noir", q: "Kim Ji-won plays genius freelance surgeon Gye Soo-jung in which 2026 SBS thriller?", o: ["Doctor X: Age of the White Mafia", "Phantom Lawyer", "Siren's Kiss", "The Judge Returns"], a: 0, note: "Kim Ji-won leads Doctor X alongside veteran Lee Jung-eun.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "k26_5", cat: "2026 Action", q: "So Ji-sub portrays former black-ops operative Manager Kim in which gritty 2026 webtoon adaptation?", o: ["Agent Kim Reactivated (Manager Kim)", "Bloodhounds Season 2", "Teach You a Lesson", "Weak Hero Class 2"], a: 0, note: "Agent Kim Reactivated ranks among 2026's top action dramas.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_6", cat: "2026 Rom-Com", q: "BLACKPINK's Jisoo and Seo In-guk star together in which 2026 Netflix virtual-dating rom-com?", o: ["Boyfriend on Demand", "Can This Love Be Translated?", "My Royal Nemesis", "Perfect Crown"], a: 0, note: "Jisoo plays overworked webtoon producer Seo Mi-rae.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_7", cat: "2026 Mystery", q: "Shin Hae-sun plays elusive luxury brand director Sarah Kim opposite Lee Jun-hyuk in which 2026 Netflix thriller?", o: ["The Art of Sarah", "Siren's Kiss", "Undercover Miss Hong", "Dear X"], a: 0, note: "The Art of Sarah packed 8 tight episodes of identity-fraud twists.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_8", cat: "2026 Comedy", q: "Lim Ji-yeon plays a Joseon concubine reborn inside a modern actress opposite Heo Nam-jun in which 2026 SBS comedy?", o: ["My Royal Nemesis", "The Remarried Empress", "Phantom Lawyer", "Undercover Miss Hong"], a: 0, note: "My Royal Nemesis climbed global Netflix charts in May 2026.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_9", cat: "2027 Webtoon", q: "Who is cast as Sung Jin-woo in Netflix's upcoming 2027 live-action adaptation of 'Solo Leveling'?", o: ["Byeon Woo-seok", "Song Kang", "Lee Jae-wook", "Park Jin-young"], a: 0, note: "Byeon Woo-seok leads Solo Leveling in our 2027 webtoon calendar.", link: "/article/Upcoming-Webtoon-Based-K-Dramas-2027" },
                { id: "k26_10", cat: "2027 Webtoon", q: "Song Kang and Kim So-hyun reunite in which 12-episode MBC 2027 webtoon romance?", o: ["White Scandal", "Romance 101", "Iseop's Romance", "A Casual Lie"], a: 0, note: "They play top actor Dan Yi-hyeok and former child actress Ji Eun-seol.", link: "/article/Upcoming-Webtoon-Based-K-Dramas-2027" },
                { id: "k26_11", cat: "2026 Comedy", q: "Park Shin-hye goes undercover into a shady corporate hierarchy alongside Ko Kyung-pyo in which 2026 tvN/Netflix hit?", o: ["Undercover Miss Hong", "The Art of Sarah", "Boyfriend on Demand", "My Royal Nemesis"], a: 0, note: "Undercover Miss Hong won near-9.0 community scores in 2026.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_12", cat: "2026 Romance", q: "IU and Byeon Woo-seok enter a contract marriage inside a modern Korean monarchy in which 2026 Disney+ series?", o: ["Perfect Crown", "The Remarried Empress", "100 Days of Deception", "Boyfriend on Demand"], a: 0, note: "IU plays chaebol heiress Sung Hee-joo opposite Prince Lee An.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_13", cat: "2026 Action", q: "Woo Do-hwan and Lee Sang-yi square off against Rain's underground fighting villain in which 2026 Netflix sequel?", o: ["Bloodhounds Season 2", "Teach You a Lesson", "Agent Kim Reactivated", "The Judge Returns"], a: 0, note: "Rain joined Woo Do-hwan and Lee Sang-yi for 7 intense episodes.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_14", cat: "2026 Thriller", q: "Park Min-young portrays mysterious art auctioneer Han Seol-ah opposite Wi Ha-joon in which 2026 tvN thriller?", o: ["Siren's Kiss", "The Art of Sarah", "Doctor X", "Siren Song"], a: 0, note: "Siren's Kiss adapts the Japanese mystery Koori no Sekai.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_15", cat: "2026 Legal", q: "Yoo Yeon-seok plays spirit-possessed attorney Shin Yi-rang alongside Esom in which 2026 SBS comedy?", o: ["Phantom Lawyer", "The Judge Returns", "Teach You a Lesson", "Perfect Crown"], a: 0, note: "Restless ghosts possess Yoo Yeon-seok mid-trial in Phantom Lawyer.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_16", cat: "2026 Legal", q: "Ji Sung returns as a time-slip magistrate fighting judicial corruption alongside Park Hee-soon in which 2026 MBC drama?", o: ["The Judge Returns", "Phantom Lawyer", "Teach You a Lesson", "Undercover Miss Hong"], a: 0, note: "Ji Sung and Won Jin-ah also starred in this 14-episode thriller.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_17", cat: "2026 Action", q: "Kim Mu-yeol and Lee Sung-min play fearless inspectors reforming lawless schools in which 2026 Netflix series?", o: ["Teach You a Lesson", "Bloodhounds Season 2", "Agent Kim Reactivated", "The Judge Returns"], a: 0, note: "Teach You a Lesson drew ~9.0 MyDramaList scores for its cathartic action.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_18", cat: "2027 Webtoon", q: "Who stars as S-rank hunter Cha Hae-in opposite Byeon Woo-seok in Netflix's 2027 'Solo Leveling' drama?", o: ["Han So-hee", "Go Youn-jung", "Kim Hye-yoon", "Kim So-hyun"], a: 0, note: "Han So-hee joins Byeon Woo-seok and Lee Sung-min in Solo Leveling.", link: "/article/Upcoming-Webtoon-Based-K-Dramas-2027" },
                { id: "k26_19", cat: "2027 Webtoon", q: "Hwang In-youp, Cho Yi-hyun, and THE BOYZ's Younghoon star in which 2027 ENA campus romance?", o: ["Romance 101", "White Scandal", "Iseop's Romance", "High School Queen"], a: 0, note: "Adapted from Namsoo's hit Naver webtoon Romance 101.", link: "/article/Upcoming-Webtoon-Based-K-Dramas-2027" },
                { id: "k26_20", cat: "2027 Webtoon", q: "Woo Do-hwan and Chae Soo-bin headline which May 2027 SBS/Netflix webtoon series?", o: ["Flowers Are Bait", "A Casual Lie", "My Reason to Die", "I Wanna Be You"], a: 0, note: "Flowers Are Bait spans 12 episodes in SBS's May 2027 slate.", link: "/article/Upcoming-Webtoon-Based-K-Dramas-2027" }
            ],
            revenge: [
                { id: "rev_1", cat: "The Glory", q: "In 'The Glory', which strategic board game does Moon Dong-eun master to enter Ha Do-yeong's orbit?", o: ["Go (Baduk)", "Chess", "Shogi", "Checkers"], a: 0, note: "Quiet Baduk matches let Dong-eun step inside Yeon-jin's household.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_2", cat: "Taxi Driver", q: "What is the name of the secret vigilante service led by Lee Je-hoon's Kim Do-gi in 'Taxi Driver'?", o: ["Rainbow Taxi", "Midnight Cabs", "Gold Star Dispatch", "Blackbird Taxi"], a: 0, note: "Rainbow Taxi delivers payback where legal loopholes fail victims.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_3", cat: "Marry My Husband", q: "How many years back in time does Kang Ji-won travel in 'Marry My Husband'?", o: ["10 years", "3 years", "5 years", "20 years"], a: 0, note: "Park Min-young wakes up 10 years earlier and redirects her fate.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_4", cat: "Vincenzo", q: "Before arriving in Seoul, what was Vincenzo Cassano's (Song Joong-ki) job in Italy?", o: ["Mafia Consigliere Lawyer", "Interpol Agent", "Opera Conductor", "Museum Curator"], a: 0, note: "He returns from Italy to recover gold hidden under Geumga Plaza.", link: "/top-10-best-korean-dramas-on-netflix" },
                { id: "rev_5", cat: "My Name", q: "In Netflix's 'My Name', Han So-hee's Yoon Ji-woo infiltrates which police unit under an alias?", o: ["Narcotics Unit", "Cyber Crimes", "Traffic Division", "Homicide Internal"], a: 0, note: "She joins the Narcotics Unit to uncover her father's killer.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_6", cat: "Reborn Rich", q: "In 'Reborn Rich', Song Joong-ki's character awakens as the youngest grandson of which chaebol empire?", o: ["Soonyang Group", "Babel Group", "Queens Group", "Jangga Co."], a: 0, note: "Using future market knowledge, Jin Do-joon buys out Soonyang.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_7", cat: "The Penthouse", q: "What is the name of the luxury 100-story apartment building at the heart of 'The Penthouse'?", o: ["Hera Palace", "Sky Castle", "Cheongdam Heights", "Royal Crown"], a: 0, note: "Hera Palace hosted three seasons of shocking makjang twists.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_8", cat: "Dear X", q: "In 'Dear X', Kim Yoo-jung plays A-list actress Baek Ah-jin hiding ruthless manipulation behind what?", o: ["An angel-like public smile", "A twin sister's passport", "An underground mask", "A fake witness"], a: 0, note: "Kim Yoo-jung delivered a bold psychological thriller pivot in Dear X.", link: "/article/Must-Watch-K-Dramas-Starring-Kim-Yoo-Jung" },
                { id: "rev_9", cat: "Lawless Lawyer", q: "Lee Joon-gi stars as ex-mobster turned courtroom fighter Bong Sang-pil in which 2018 tvN hit?", o: ["Lawless Lawyer", "Again My Life", "Why Her?", "Doctor Lawyer"], a: 0, note: "Bong Sang-pil pairs martial arts with sharp legal traps.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_10", cat: "Itaewon Class", q: "What is the name of Park Sae-ro-yi's street pub in 'Itaewon Class'?", o: ["DanBam", "Honey Night", "Seoul Lantern", "Blue Moon"], a: 0, note: "DanBam grows into an unstoppable rival against Jangga Co.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_11", cat: "The Glory", q: "In 'The Glory', who is Moon Dong-eun's chief school-bullying tormenter (played by Lim Ji-yeon)?", o: ["Park Yeon-jin", "Choi Hye-jeong", "Lee Sa-ra", "Kang Hyeon-nam"], a: 0, note: "Lim Ji-yeon swept Best Supporting Actress awards as Park Yeon-jin.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_12", cat: "The Glory", q: "To get close to Park Yeon-jin's daughter at Semyeong Elementary, Moon Dong-eun becomes teacher for which grade?", o: ["1st Grade", "4th Grade", "6th Grade", "Kindergarten"], a: 0, note: "Every move in Dong-eun's 18-year plan was mapped to the day.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_13", cat: "Again My Life", q: "In 'Again My Life', Lee Joon-gi plays prosecutor Kim Hee-woo given a second life to defeat which corrupt politician?", o: ["Jo Tae-sub", "Joo Dan-tae", "Jin Yang-chul", "Park Tae-yang"], a: 0, note: "Lee Joon-gi delivered crisp action and courtroom payback in Again My Life.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_14", cat: "Mask Girl", q: "In Netflix's 'Mask Girl', three actresses (Lee Han-byeol, Nana, Go Hyun-jung) portray which lead character?", o: ["Kim Mo-mi", "Kang Ji-won", "Yoon Ji-woo", "Oh Soo-jae"], a: 0, note: "Mask Girl used three actresses to capture Kim Mo-mi across decades." },
                { id: "rev_15", cat: "Eve", q: "In tvN's 'Eve', Seo Yea-ji portrays Lee Ra-el executing a 13-year divorce lawsuit targeting which LY Group chairman?", o: ["Kang Yoon-gyeom", "Han Do-yeong", "Ha Do-yeong", "Oh Seung-taek"], a: 0, note: "Seo Yea-ji returned with fierce tango glamour and calculated vengeance.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_16", cat: "Perfect Marriage Revenge", q: "In 'Perfect Marriage Revenge', Jung Yoo-min's Han Yi-joo enters a time-travel contract marriage with which heir?", o: ["Seo Do-guk", "Yoo Ji-hyuk", "Min Hwan", "Lee Jin-hyuk"], a: 0, note: "Sung Hoon's Seo Do-guk backs Han Yi-joo's fiery payback.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_17", cat: "Wonderful World", q: "Kim Nam-joo and ASTRO's Cha Eun-woo co-star in which gripping 2024 MBC revenge mystery?", o: ["Wonderful World", "Mine", "Little Women", "The Red Sleeve"], a: 0, note: "Cha Eun-woo took a gritty dramatic turn as Kwon Sun-yul." },
                { id: "rev_18", cat: "The World of the Married", q: "In 'The World of the Married', Kim Hee-ae's Dr. Ji Sun-woo uncovers betrayal by her husband Lee Tae-oh, played by whom?", o: ["Park Hae-joon", "Uhm Ki-joon", "Kim Young-min", "Jang Hyuk"], a: 0, note: "The World of the Married broke JTBC viewership records in 2020." },
                { id: "rev_19", cat: "A Shop for Killers", q: "In Disney+'s 'A Shop for Killers', who plays Jeong Ji-an's enigmatic arms-dealer uncle Jeong Jin-man?", o: ["Lee Dong-wook", "Gong Yoo", "Lee Jung-jae", "Wi Ha-joon"], a: 0, note: "Lee Dong-wook and Kim Hye-jun turned A Shop for Killers into an action hit." },
                { id: "rev_20", cat: "The Devil Judge", q: "In 'The Devil Judge', Ji Sung's chief judge Kang Yo-han clashes in court with idealist associate judge Kim Ga-on, played by whom?", o: ["Park Jin-young (GOT7)", "Lee Jae-wook", "Ok Taec-yeon", "Kang Tae-oh"], a: 0, note: "GOT7's Jinyoung held his own scene-for-scene opposite Ji Sung." }
            ],
            classics: [
                { id: "cls_1", cat: "Classic Romance", q: "Who starred as North Korean army captain Ri Jeong-hyeok in 'Crash Landing on You'?", o: ["Hyun Bin", "Gong Yoo", "Lee Min-ho", "Park Bo-gum"], a: 0, note: "Hyun Bin and Son Ye-jin later married in real life in 2022.", link: "/article/Son-Ye-Jin-and-Hyun-Bin-are-getting-married" },
                { id: "cls_2", cat: "Iconic OST", q: "Chanyeol and Punch sang 'Stay With Me', the most-viewed K-Drama OST for which 2016 fantasy hit?", o: ["Goblin (Guardian)", "Moon Lovers", "Legend of the Blue Sea", "Signal"], a: 0, note: "'Stay With Me' leads our Top 10 Most Viewed K-Drama OSTs.", link: "/Top-10-Most-Viewed-K-Drama-OSTs-On-Youtube" },
                { id: "cls_3", cat: "Historical Hit", q: "Park Bo-gum and Kim Yoo-jung starred together in which 2016 Joseon palace romance?", o: ["Love in the Moonlight", "Hwarang", "The Red Sleeve", "Mr. Queen"], a: 0, note: "Love in the Moonlight ranks among 2016's biggest hits.", link: "/top-10-best-korean-drama-of-2016" },
                { id: "cls_4", cat: "Slice of Life", q: "Which beloved 1988 Seoul neighborhood series follows Duk-sun and her four Ssangmun-dong friends?", o: ["Reply 1988", "Hospital Playlist", "Twenty-Five Twenty-One", "Our Blues"], a: 0, note: "Reply 1988 remains the all-time benchmark for slice-of-life TV." },
                { id: "cls_5", cat: "Kim Ji-won", q: "In 'My Liberation Notes', Kim Ji-won's Yeom Mi-jeong famously asks Son Suk-ku's Mr. Gu to do what?", o: ["Worship me", "Drive me to Seoul", "Write me letters", "Forget my name"], a: 0, note: "My Liberation Notes ranks #2 in our Kim Ji-won guide.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "cls_6", cat: "Military Romance", q: "Kim Ji-won and Jin Goo played star-crossed soldiers Yoon Myung-ju and Seo Dae-young in which 2016 drama?", o: ["Descendants of the Sun", "Healer", "The K2", "Mr. Sunshine"], a: 0, note: "The Goo-Won pair sparked massive Second Lead Syndrome.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "cls_7", cat: "Rom-Com Classic", q: "Park Seo-joon plays MMA hopeful Ko Dong-man opposite Kim Ji-won's Choi Ae-ra in which 2017 comedy?", o: ["Fight for My Way", "She Was Pretty", "What's Wrong with Secretary Kim", "Hwarang"], a: 0, note: "Choi Ae-ra's 'aegyo' scene remains an iconic fan favorite.", link: "/top-10-best-rom-com-k-dramas" },
                { id: "cls_8", cat: "Action Romance", q: "Ji Chang-wook plays night courier Seo Jung-hoo opposite Park Min-young in which beloved action thriller?", o: ["Healer", "Vagabond", "City Hunter", "Suspicious Partner"], a: 0, note: "Healer tops our Top 10 Best Action K-Dramas ranking.", link: "/top-10-best-action-korean-dramas" },
                { id: "cls_9", cat: "Fantasy Classic", q: "In 'Hotel Del Luna', who plays stylish centuries-old ghostly hotel CEO Jang Man-wol?", o: ["IU", "Bae Suzy", "Park Shin-hye", "Moon Ga-young"], a: 0, note: "IU rocked dozens of iconic couture outfits as Jang Man-wol." },
                { id: "cls_10", cat: "2013-14 Mega Hit", q: "Which smash hit paired Jun Ji-hyun as diva actress Cheon Song-yi with Kim Soo-hyun's 400-year-old alien?", o: ["My Love from the Star", "The Heirs", "Pinocchio", "Kill Me, Heal Me"], a: 0, note: "My Love from the Star sparked a fried-chicken-and-beer craze across Asia." },
                { id: "cls_11", cat: "Teen Classic", q: "Lee Min-ho and Park Shin-hye starred at elite Jeguk High School in which iconic 2013 SBS drama?", o: ["The Heirs", "Boys Over Flowers", "School 2015", "Pinocchio"], a: 0, note: "The Heirs also featured Kim Woo-bin, Kim Ji-won, and Krystal Jung.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "cls_12", cat: "Time-Slip Sageuk", q: "Which 2016 SBS sageuk paired IU as Hae Soo with Lee Joon-gi as 4th Prince Wang So?", o: ["Moon Lovers: Scarlet Heart Ryeo", "The King's Affection", "Empress Ki", "Arthdal Chronicles"], a: 0, note: "Fans still clamor for a Season 2 reunion years later." },
                { id: "cls_13", cat: "Campus Rom-Com", q: "In 'Weightlifting Fairy Kim Bok-joo', Lee Sung-kyung's character uses which famous awkward ice-breaker question?", o: ["Do you like Messi?", "Do you like ramen?", "Do you like snow?", "Do you like weightlifting?"], a: 0, note: "'Do you like Messi?' became an instant K-drama meme classic.", link: "/top-10-best-rom-com-k-dramas" },
                { id: "cls_14", cat: "Iconic OST", q: "Which Korean R&B vocal powerhouse sang 'Always', the signature ballad of 'Descendants of the Sun'?", o: ["Yoon Mi-rae", "Ailee", "Gummy", "Lyn"], a: 0, note: "Yoon Mi-rae's 'Always' ranks among the most-played K-Drama OSTs ever.", link: "/Top-10-Most-Viewed-K-Drama-OSTs-On-Youtube" },
                { id: "cls_15", cat: "2009 Classic", q: "In 'Boys Over Flowers', Lee Min-ho played F4 heir Gu Jun-pyo opposite Ku Hye-sun's fiery swimmer whom?", o: ["Geum Jan-di", "Cha Eun-sang", "Ko Moon-young", "Oh Ha-ni"], a: 0, note: "Boys Over Flowers helped launch the global Hallyu drama wave." },
                { id: "cls_16", cat: "Medical Classic", q: "Han Suk-kyu, Yoo Yeon-seok, and Seo Hyun-jin launched the Doldam Hospital universe in which 2016 hit?", o: ["Dr. Romantic", "Good Doctor", "Doctor Stranger", "Doctors"], a: 0, note: "Dr. Romantic ran across three acclaimed seasons on SBS." },
                { id: "cls_17", cat: "Historical Epic", q: "In 'Mr. Sunshine', Lee Byung-hun plays U.S. Marine Eugene Choi opposite Kim Tae-ri's noblewoman whom?", o: ["Go Ae-shin", "Na Hee-do", "Yoon Myung-ju", "Shin Chae-kyung"], a: 0, note: "Mr. Sunshine remains one of Kim Eun-sook's highest-rated masterpieces." },
                { id: "cls_18", cat: "Office Rom-Com", q: "Park Seo-joon plays narcissistic vice-chairman Lee Young-joon opposite Park Min-young in which 2018 tvN hit?", o: ["What's Wrong with Secretary Kim", "Her Private Life", "She Was Pretty", "Touch Your Heart"], a: 0, note: "Their iconic office banter defined 2018 rom-com television.", link: "/top-10-best-rom-com-k-dramas" },
                { id: "cls_19", cat: "Iconic OST", q: "Girls' Generation leader Taeyeon delivered which chart-topping ballad for 'Hotel Del Luna'?", o: ["All About You", "Stay With Me", "Everytime", "I Will Go to You Like the First Snow"], a: 0, note: "Taeyeon's 'All About You' swept Korean digital charts in 2019.", link: "/Top-10-Most-Viewed-K-Drama-OSTs-On-Youtube" },
                { id: "cls_20", cat: "2007 Classic", q: "Yoon Eun-hye plays Go Eun-chan pretending to be a boy to get hired by Gong Yoo in which 2007 classic?", o: ["Coffee Prince", "My Girl", "Full House", "Secret Garden"], a: 0, note: "Coffee Prince remains a beloved trailblazer of Korean rom-coms." }
            ],
            kpop: [
                { id: "kp_1", cat: "Idol Actor", q: "ASTRO member Cha Eun-woo starred as Lee Su-ho in which hit webtoon adaptation?", o: ["True Beauty", "Weak Hero Class 1", "A Business Proposal", "Navillera"], a: 0, note: "Cha Eun-woo also leads Instagram rankings among K-drama actors.", link: "/top-10-most-followed-kdrama-actors-on-instagram" },
                { id: "kp_2", cat: "K-Pop Records", q: "Which BLACKPINK member made Billboard Hot 100 history alongside Bruno Mars with 'APT.'?", o: ["Rosé", "Lisa", "Jennie", "Jisoo"], a: 0, note: "Rosé's 'APT.' set historic Billboard chart records.", link: "/article/BLACKPINK-Ros%C3%A9-History-Billboard-Top-3" },
                { id: "kp_3", cat: "Idol Actress", q: "Former Miss A star Bae Suzy played aspiring tech CEO Seo Dal-mi opposite Nam Joo-hyuk in which series?", o: ["Start-Up", "Doona!", "Anna", "Uncontrollably Fond"], a: 0, note: "Start-Up brought Suzy, Nam Joo-hyuk, and Kim Seon-ho together.", link: "/Nam-Joo-Hyuk-and-Bae-Suzy-will-be-together-in-the-TVN's-new-upcoming-drama-Start-Up" },
                { id: "kp_4", cat: "BTS History", q: "Which 2021 English hit single saw BTS break 5 Guinness World Records on YouTube?", o: ["Butter", "Dynamite", "Permission to Dance", "Life Goes On"], a: 0, note: "Butter smashed YouTube premiere and 24-hour viewership records.", link: "/BTS-ROCKS-AGAIN-BY-BREAKING-5-GUINESS-WORLD-RECORDS" },
                { id: "kp_5", cat: "Idol Actor", q: "ZE:A's Im Si-wan won raves playing rookie office intern Jang Geu-rae in which acclaimed series?", o: ["Misaeng (Incomplete Life)", "Tracer", "Run On", "Summer Strike"], a: 0, note: "Misaeng established Im Si-wan as an A-list dramatic actor.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" },
                { id: "kp_6", cat: "K-Pop Records", q: "BTS's milestone comeback album 'ARIRANG' shattered first-week sales records in which year?", o: ["2026", "2023", "2022", "2024"], a: 0, note: "Read full chart details in our ARIRANG comeback report.", link: "/article/BTS-Smashes-First-Week-Sales-Record-With-ARIRANG-Comeback" },
                { id: "kp_7", cat: "Idol Actor", q: "EXO's Do Kyung-soo (D.O.) starred as an amnesiac crown prince in '100 Days My Prince' opposite whom?", o: ["Nam Ji-hyun", "Kim So-hyun", "Park Eun-bin", "Kim Yoo-jung"], a: 0, note: "100 Days My Prince became a massive cable tvN hit.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" },
                { id: "kp_8", cat: "Idol Actress", q: "Girls' Generation's Im Yoon-ah starred opposite 2PM's Lee Jun-ho in which 2023 hotel rom-com?", o: ["King the Land", "Big Mouth", "Hush", "The K2"], a: 0, note: "Their pairing topped global Netflix TV rankings.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" },
                { id: "kp_9", cat: "Idol Actor", q: "Former Wanna One singer Park Ji-hoon starred as tactical student fighter Yeon Si-eun in which webtoon hit?", o: ["Weak Hero Class 1", "All of Us Are Dead", "Extracurricular", "D.P."], a: 0, note: "Weak Hero Class ranks among our Top Webtoon K-Dramas.", link: "/article/best-webtoon-based-k-dramas-of-all-time" },
                { id: "kp_10", cat: "Idol Actor", q: "ZE:A member Park Hyung-sik played playful CEO Ahn Min-hyuk opposite Park Bo-young in which hit?", o: ["Strong Woman Do Bong-soon", "Doctor Slump", "Happiness", "Soundtrack #1"], a: 0, note: "Min-Min and Bong-Bong remain an all-time rom-com favorite.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" },
                { id: "kp_11", cat: "BTS Acting", q: "Which BTS member made his K-drama acting debut as cheerful knight Han-sung in 2016's 'Hwarang'?", o: ["V (Kim Tae-hyung)", "Jin", "Jungkook", "Jimin"], a: 0, note: "V formed the real-life Wooga Squad friendship alongside Park Seo-joon and Park Hyung-sik." },
                { id: "kp_12", cat: "Idol Actor", q: "Former SF9 star Rowoon played self-aware comic character Haru in 'Extraordinary You' opposite whom?", o: ["Kim Hye-yoon", "Park Eun-bin", "Cho Yi-hyun", "Shin Ye-eun"], a: 0, note: "Rowoon and Kim Hye-yoon made Extraordinary You a breakout campus fantasy." },
                { id: "kp_13", cat: "Idol Actor", q: "GOT7's Park Jin-young stole hearts as Yoo Babi in 'Yumi's Cells Season 2' opposite whom?", o: ["Kim Go-eun", "Han So-hee", "Bae Suzy", "Kim Tae-ri"], a: 0, note: "Yumi's Cells Season 2 showcased Jin-young's effortless rom-com charm.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" },
                { id: "kp_14", cat: "Idol Villain", q: "2PM's Ok Taec-yeon shocked fans playing unhinged Babel Group chairman Jang Han-seok in which Netflix hit?", o: ["Vincenzo", "Blind", "Save Me", "Secret Royal Inspector & Joy"], a: 0, note: "Taec-yeon's villain reveal stunned Vincenzo viewers mid-season." },
                { id: "kp_15", cat: "Idol Actor", q: "After playing Yoo Deok-hwa in 'Goblin', BTOB's Yook Sung-jae led which 2022 MBC fantasy drama?", o: ["The Golden Spoon", "Mystic Pop-up Bar", "Who Are You: School 2015", "The Haunted Palace"], a: 0, note: "The Golden Spoon pitted wealth against destiny over 16 twisty episodes." },
                { id: "kp_16", cat: "Idol Actress", q: "Apink main vocalist Jung Eun-ji won praise playing fiercely loyal Kang Ji-gu in which female-friendship hit?", o: ["Work Later, Drink Now", "Reply 1997", "Miss Night and Day", "Trot Lovers"], a: 0, note: "Jung Eun-ji starred alongside Lee Sun-bin and Han Sun-hwa." },
                { id: "kp_17", cat: "K-Pop History", q: "Which 2012 viral smash by PSY became the first YouTube video ever to reach 1 billion views?", o: ["Gangnam Style", "Gentleman", "Daddy", "That That"], a: 0, note: "Gangnam Style shattered YouTube's view counter and kicked off global K-pop awareness." },
                { id: "kp_18", cat: "BLACKPINK Acting", q: "BLACKPINK's Lisa made her international acting debut in Season 3 of which Emmy-winning HBO series?", o: ["The White Lotus", "Euphoria", "Succession", "The Last of Us"], a: 0, note: "Lisa appeared as Mook in Season 3 of The White Lotus, filmed in Thailand." },
                { id: "kp_19", cat: "4th Gen K-Pop", q: "Which girl group made a surprise 2022 debut with consecutive mega-hits 'Attention' and 'Hype Boy'?", o: ["NewJeans", "IVE", "LE SSERAFIM", "aespa"], a: 0, note: "NewJeans' Y2K-inspired debut reshaped 4th-gen K-pop charts worldwide." },
                { id: "kp_20", cat: "Idol Actress", q: "Former gugudan singer Kim Se-jeong played supernatural counter Do Ha-na in which hit OCN/Netflix series?", o: ["The Uncanny Counter", "School 2017", "Brewing Love", "Today's Webtoon"], a: 0, note: "Kim Se-jeong shone in both action stunts and rom-coms.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" }
            ],
            hard: [
                { id: "hd_1", cat: "Writer Lore", q: "Which acclaimed screenwriter penned 'Goblin', 'Descendants of the Sun', AND 'The Glory'?", o: ["Kim Eun-sook", "Park Ji-eun", "Noh Hee-kyung", "Hong Sisters"], a: 0, note: "Kim Eun-sook shaped two decades of Korean television hits." },
                { id: "hd_2", cat: "2020 Thriller", q: "In 'Flower of Evil', what is Baek Hee-sung's (Lee Joon-gi) hidden birth identity?", o: ["Do Hyun-soo", "Kim Moo-jin", "Jung Mi-sook", "Cha Ji-won"], a: 0, note: "Flower of Evil ranked #1 on our Best K-Dramas of 2020 list.", link: "/top-10-best-korean-dramas-of-2020" },
                { id: "hd_3", cat: "Time & Mystery", q: "In 'Signal', how do detectives Lee Jae-han and Park Hae-young communicate across decades?", o: ["A battery-less walkie-talkie", "An old cassette tape", "A rotary payphone", "A vintage camera"], a: 0, note: "Its 11:23 PM radio transmissions set a crime-thriller gold standard." },
                { id: "hd_4", cat: "Medical Lore", q: "What is the name of the band formed by the five doctor friends in 'Hospital Playlist'?", o: ["Mido and Falasol", "Yulje Five", "99z Band", "Bong Salon"], a: 0, note: "The five actors learned instruments and sang on their own OSTs!" },
                { id: "hd_5", cat: "Cast Reunion", q: "Lee Dong-wook and Yoo In-na reunited after 'Goblin' to lead which 2019 legal rom-com?", o: ["Touch Your Heart", "Tale of the Nine Tailed", "Bad and Crazy", "Bubblegum"], a: 0, note: "Fans loved seeing their Goblin chemistry carry into a happy rom-com." },
                { id: "hd_6", cat: "Webtoon Lore", q: "Which psychological thriller starred Im Si-wan and Lee Dong-wook inside the creepy Eden Residence?", o: ["Strangers from Hell", "Sweet Home", "Hellbound", "Mouse"], a: 0, note: "Adapted from Kim Yong-ki's chilling Naver webtoon." },
                { id: "hd_7", cat: "OST Deep Cut", q: "Gaho's energizing anthem 'Start Over' became synonymous with which 2020 underdog drama?", o: ["Itaewon Class", "Record of Youth", "Start-Up", "Hot Stove League"], a: 0, note: "'Start Over' became a global motivational anthem." },
                { id: "hd_8", cat: "Writer Lore", q: "Which star writer wrote 'My Love from the Star', 'Crash Landing on You', AND 'Queen of Tears'?", o: ["Park Ji-eun", "Kim Eun-hee", "Lee Woo-jung", "Park Hae-young"], a: 0, note: "Park Ji-eun holds multiple cable ratings records." },
                { id: "hd_9", cat: "Horror Epic", q: "In Netflix's Joseon zombie series 'Kingdom', what triggers the deadly resurrection outbreak?", o: ["The resurrection plant", "A cursed royal seal", "Poisoned palace tea", "A northern eclipse"], a: 0, note: "Written by Signal's Kim Eun-hee, Kingdom fused horror and politics." },
                { id: "hd_10", cat: "Sports Romance", q: "In 'Twenty-Five Twenty-One', what sport does Kim Tae-ri's character Na Hee-do compete in?", o: ["Fencing", "Archery", "Swimming", "Speed Skating"], a: 0, note: "Kim Tae-ri won the Baeksang Best Actress award for Na Hee-do." },
                { id: "hd_11", cat: "Disney+ Action", q: "In 'Moving', what superhuman ability does Han Hyo-joo's former black-ops agent Lee Mi-hyun possess?", o: ["Superhuman senses", "Flight", "Rapid regeneration", "Pyrokinesis"], a: 0, note: "Their son Bong-seok inherits both his mom's senses and his dad's flight." },
                { id: "hd_12", cat: "Prestige Drama", q: "Which 2018 tvN masterpiece starred Lee Sun-kyun as weary engineer Park Dong-hoon alongside IU's Lee Ji-an?", o: ["My Mister", "Misaeng", "Lost", "My Liberation Notes"], a: 0, note: "My Mister won Best Drama at the 55th Baeksang Arts Awards." },
                { id: "hd_13", cat: "Director & Writer", q: "Which famous director-and-writer duo created BOTH the 'Reply' trilogy AND 'Hospital Playlist'?", o: ["Shin Won-ho & Lee Woo-jung", "Kim Won-seok & Park Hae-young", "Lee Eung-bok & Kim Eun-sook", "Ahn Gil-ho & Kim Eun-hee"], a: 0, note: "They also partnered on Prison Playbook." },
                { id: "hd_14", cat: "Crime Thriller", q: "In tvN's 'Mouse', Lee Seung-gi's Jung Ba-reum is tied to an experimental prenatal test detecting what?", o: ["A psychopath gene", "Photographic memory", "Color blindness", "Sleepwalking"], a: 0, note: "Mouse delivered some of the biggest plot twists in 2021 television." },
                { id: "hd_15", cat: "Comedy Sageuk", q: "In 'Mr. Queen', modern chef Jang Bong-hwan wakes up trapped inside which Joseon royal's body?", o: ["Queen Cheorin", "Queen Inhyeon", "Empress Myeongseong", "Queen Munjeong"], a: 0, note: "Shin Hae-sun's comedic timing opposite Kim Jung-hyun won massive praise." },
                { id: "hd_16", cat: "Monster Horror", q: "Which 2020 Netflix creature thriller starring Song Kang and Lee Do-hyun takes place in Green Home apartments?", o: ["Sweet Home", "All of Us Are Dead", "Gyeongseong Creature", "Parasyte: The Grey"], a: 0, note: "Sweet Home ran for three apocalyptic seasons on Netflix." },
                { id: "hd_17", cat: "Child Star Lore", q: "Who played young Heo Yeon-woo in 2012's mega-hit 'Moon Embracing the Sun' opposite Yeo Jin-goo?", o: ["Kim Yoo-jung", "Kim So-hyun", "Kim Sae-ron", "Park Eun-bin"], a: 0, note: "Kim Yoo-jung swept Best Young Actress honors at age 13.", link: "/article/Must-Watch-K-Dramas-Starring-Kim-Yoo-Jung" },
                { id: "hd_18", cat: "Royal Sageuk", q: "In 'Under the Queen's Umbrella', how many royal sons must Kim Hye-soo's Queen Im Hwa-ryeong fiercely protect?", o: ["Five sons", "Two sons", "Three sons", "Seven sons"], a: 0, note: "Queen Hwa-ryeong trains her unruly princes amid deadly palace politics." },
                { id: "hd_19", cat: "Legal Mystery", q: "In 'Stranger (Secret Forest)', what is Cho Seung-woo's emotion-blunted prosecutor character's full name?", o: ["Hwang Shi-mok", "Han Yeo-jin", "Seo Dong-jae", "Lee Chang-jun"], a: 0, note: "Hwang Shi-mok and Bae Doona's Han Yeo-jin made Stranger a global critic darling." },
                { id: "hd_20", cat: "Fantasy Lore", q: "In Part 1 & 2 of the Hong Sisters' 'Alchemy of Souls', what was assassin Naksu's real birth name?", o: ["Cho Yeong", "Jin Bu-yeon", "Mu-deok", "Jang Uk"], a: 0, note: "Part 2 revealed Cho Yeong's true face portrayed by Go Youn-jung." }
            ]
        };

        var LABELS = ['A', 'B', 'C', 'D'];
        var TOTAL_ALL_QS = 55;
        var TOKEN_KEY = 't2t_quiz_player_token_v1';
        var USER_KEY = 't2t_quiz_username_v1';
        var EMAIL_KEY = 't2t_quiz_email_v1';
        var SKIP_KEY = 't2t_quiz_name_skipped_v1';
        var DONE_DECKS_KEY = 't2t_quiz_completed_v2';
        var SOLVED_MAP_KEY = 't2t_quiz_solved_map_v2';
        var STREAK_KEY = 't2t_quiz_streak_v1';
        var BEST_STREAK_KEY = 't2t_quiz_best_streak_v1';
        var FIRST_ANS_TS_KEY = 't2t_quiz_first_ans_ts_v1';
        var LAST_ANS_TS_KEY = 't2t_quiz_last_ans_ts_v1';
        var LB_API = bp + '/api/quiz-leaderboard.php';

        var currentDeck = DECKS[INITIAL_DECK] ? INITIAL_DECK : 'quick';
        var qIndex = 0;
        var score = 0;
        var streak = 0;
        var bestStreak = 0;
        var answered = false;
        var xmasInterval = null;

        var progressEl   = document.getElementById('quiz-progress');
        var topicTagEl   = document.getElementById('quiz-topic-tag');
        var meterEl      = document.getElementById('quiz-meter-fill');
        var streakEl     = document.getElementById('quiz-streak-pill');
        var scoreEl      = document.getElementById('quiz-score-pill');
        var stageEl      = document.getElementById('quiz-stage');
        var resultEl     = document.getElementById('quiz-result-card');
        var qEl          = document.getElementById('quiz-question');
        var optsEl       = document.getElementById('quiz-options');
        var fbEl         = document.getElementById('quiz-feedback');
        var nextBtn      = document.getElementById('quiz-next-btn');
        var nextDeckBtn  = document.getElementById('quiz-next-deck-btn');
        var resNextBtn   = document.getElementById('quiz-result-next-btn');
        var resLbBtn     = document.getElementById('quiz-result-lb-btn');
        var shareBtn     = document.getElementById('quiz-share-btn');
        var nextDecksEl  = document.getElementById('quiz-next-decks-grid');
        var nextDecksWrap= document.getElementById('quiz-next-decks');
        var completeEyeEl= document.getElementById('quiz-complete-eyebrow');

        var lbFab        = document.getElementById('quiz-lb-fab');
        var lbFabBadge   = document.getElementById('quiz-lb-fab-badge');
        var lbModal      = document.getElementById('quiz-lb-modal');
        var lbClose      = document.getElementById('quiz-lb-close');
        var lbListEl     = document.getElementById('quiz-lb-list');
        var lbMeEl       = document.getElementById('quiz-lb-me');
        var lbCountEl    = document.getElementById('quiz-lb-count');
        var xmasTimerEl  = document.getElementById('quiz-xmas-timer');

        var nameModal    = document.getElementById('quiz-name-modal');
        var nameClose    = document.getElementById('quiz-name-close');
        var nameSkip     = document.getElementById('quiz-name-skip');
        var nameInput    = document.getElementById('quiz-username-input');
        var emailInput   = document.getElementById('quiz-email-input');
        var nameError    = document.getElementById('quiz-name-error');
        var nameSubmit   = document.getElementById('quiz-name-submit');
        var playerChip   = document.getElementById('quiz-player-chip');
        var playerChipTxt= document.getElementById('quiz-player-chip-text');

        function readCookie(name) {
            try {
                var m = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/([.$?*|{}()[\]\\/+^])/g, '\\$1') + '=([^;]*)'));
                return m ? decodeURIComponent(m[1]) : '';
            } catch (e) { return ''; }
        }

        function writeCookie(name, val, days) {
            try {
                var exp = new Date(Date.now() + days * 86400000).toUTCString();
                var sec = (window.location && window.location.protocol === 'https:') ? '; Secure' : '';
                document.cookie = name + '=' + encodeURIComponent(val) + '; expires=' + exp + '; path=/; SameSite=Lax' + sec;
            } catch (e) {}
        }

        function t2tReadStore(key) {
            var v = '';
            try { v = localStorage.getItem(key) || ''; } catch (e) {}
            if (!v) {
                v = readCookie(key);
                if (v) { try { localStorage.setItem(key, v); } catch (e) {} }
            }
            return v;
        }

        function t2tWriteStore(key, val) {
            try { localStorage.setItem(key, val); } catch (e) {}
            writeCookie(key, val, 365);
        }

        function readJsonStore(key, fallback) {
            try {
                var raw = t2tReadStore(key);
                if (!raw) return fallback;
                var parsed = JSON.parse(raw);
                return parsed || fallback;
            } catch (e) { return fallback; }
        }

        function getPlayerToken() {
            var t = t2tReadStore(TOKEN_KEY);
            if (t && t.length >= 12) return t;
            try {
                var arr = new Uint8Array(16);
                if (window.crypto && window.crypto.getRandomValues) {
                    window.crypto.getRandomValues(arr);
                } else {
                    for (var i = 0; i < arr.length; i++) arr[i] = Math.floor(Math.random() * 256);
                }
                t = Array.prototype.map.call(arr, function(b) {
                    return ('0' + b.toString(16)).slice(-2);
                }).join('');
                t2tWriteStore(TOKEN_KEY, t);
                return t;
            } catch (e) {
                return 'guest_' + String(Date.now());
            }
        }

        function getSavedUsername() { return t2tReadStore(USER_KEY); }
        function getSavedEmail() { return t2tReadStore(EMAIL_KEY); }

        function setSavedProfile(u, email) {
            if (u) {
                t2tWriteStore(USER_KEY, u);
                try { sessionStorage.removeItem(SKIP_KEY); } catch (e) {}
            }
            if (email !== undefined && email !== null && email !== '') {
                t2tWriteStore(EMAIL_KEY, email);
            }
            updatePlayerChip(u);
        }

        function updatePlayerChip(u) {
            if (!playerChipTxt) return;
            playerChipTxt.textContent = u ? ('@' + u) : 'Set Fan Name';
            if (playerChip) playerChip.classList.toggle('has-name', !!u);
        }

        function getCompletedDecks() {
            var arr = readJsonStore(DONE_DECKS_KEY, []);
            return Array.isArray(arr) ? arr : [];
        }

        function addCompletedDeck(deckId) {
            var arr = getCompletedDecks();
            if (arr.indexOf(deckId) === -1) {
                arr.push(deckId);
                t2tWriteStore(DONE_DECKS_KEY, JSON.stringify(arr));
            }
            syncTabStates();
        }

        function getStoredStreak() {
            var n = parseInt(t2tReadStore(STREAK_KEY), 10);
            return (!isNaN(n) && n > 0) ? Math.min(TOTAL_ALL_QS, n) : 0;
        }

        function getStoredBestStreak() {
            var n = parseInt(t2tReadStore(BEST_STREAK_KEY), 10);
            return (!isNaN(n) && n > 0) ? Math.min(TOTAL_ALL_QS, n) : 0;
        }

        function saveStreakState(cur, best) {
            t2tWriteStore(STREAK_KEY, String(Math.max(0, Math.min(TOTAL_ALL_QS, cur))));
            t2tWriteStore(BEST_STREAK_KEY, String(Math.max(0, Math.min(TOTAL_ALL_QS, best))));
        }

        function getClientElapsedSec() {
            var f = parseInt(t2tReadStore(FIRST_ANS_TS_KEY), 10);
            var l = parseInt(t2tReadStore(LAST_ANS_TS_KEY), 10);
            if (!isNaN(f) && !isNaN(l) && f > 0 && l >= f) {
                return Math.max(1, Math.min(604800, Math.round((l - f) / 1000)));
            }
            return 0;
        }

        function touchAnswerTimestamp() {
            var nowMs = Date.now();
            var f = parseInt(t2tReadStore(FIRST_ANS_TS_KEY), 10);
            if (isNaN(f) || f <= 0) {
                t2tWriteStore(FIRST_ANS_TS_KEY, String(nowMs));
            }
            t2tWriteStore(LAST_ANS_TS_KEY, String(nowMs));
        }

        function formatDurationSec(sec) {
            sec = parseInt(sec, 10) || 0;
            if (sec <= 0) return '';
            if (sec < 60) return sec + 's';
            var m = Math.floor(sec / 60);
            var s = sec % 60;
            if (m < 60) return m + 'm ' + (s < 10 ? '0' : '') + s + 's';
            var h = Math.floor(m / 60);
            m = m % 60;
            return h + 'h ' + m + 'm';
        }

        function mergeServerProgress(me) {
            if (!me) return;
            if (typeof me.bestStreak === 'number' && me.bestStreak > bestStreak) {
                bestStreak = Math.min(TOTAL_ALL_QS, me.bestStreak);
                saveStreakState(streak, bestStreak);
            }
            if (Array.isArray(me.completedDecks) && me.completedDecks.length > 0) {
                var arr = getCompletedDecks();
                var changed = false;
                me.completedDecks.forEach(function(d) {
                    if (arr.indexOf(d) === -1) { arr.push(d); changed = true; }
                });
                if (changed) t2tWriteStore(DONE_DECKS_KEY, JSON.stringify(arr));
            }
            syncTabStates();
        }

        function getSolvedMap() {
            var obj = readJsonStore(SOLVED_MAP_KEY, {});
            return (obj && typeof obj === 'object' && !Array.isArray(obj)) ? obj : {};
        }

        function saveLocalSolve(qid, isCorrect) {
            var map = getSolvedMap();
            if (!(qid in map)) {
                map[qid] = isCorrect ? 1 : 0;
                t2tWriteStore(SOLVED_MAP_KEY, JSON.stringify(map));
            }
        }

        function getSolvedItemsArray() {
            var map = getSolvedMap();
            return Object.keys(map).map(function(id) { return { id: id, correct: map[id] ? 1 : 0 }; });
        }

        function getNextUncompletedDeck(excludeDeck) {
            var done = getCompletedDecks();
            var idx = DECK_ORDER.indexOf(excludeDeck || currentDeck);
            for (var step = 1; step <= DECK_ORDER.length; step++) {
                var cand = DECK_ORDER[(idx + step) % DECK_ORDER.length];
                if (done.indexOf(cand) === -1) return cand;
            }
            return null;
        }

        function getDeckMeta(id) {
            for (var i = 0; i < DECK_META.length; i++) {
                if (DECK_META[i].id === id) return DECK_META[i];
            }
            return DECK_META[0];
        }

        function syncTabStates() {
            var tabs = document.querySelectorAll('#quiz-hub-tabs a[data-quiz-deck]');
            var done = getCompletedDecks();
            tabs.forEach(function(tab) {
                var d = tab.getAttribute('data-quiz-deck');
                var isDone = done.indexOf(d) !== -1;
                tab.classList.toggle('is-completed', isDone);
                if (isDone) {
                    tab.setAttribute('aria-disabled', 'true');
                    tab.setAttribute('title', 'Already completed');
                    if (!tab.querySelector('.quiz-tab-done')) {
                        var sp = document.createElement('span');
                        sp.className = 'quiz-tab-done';
                        sp.textContent = ' ✓';
                        tab.appendChild(sp);
                    }
                }
            });
        }

        function trackEvent(name, label) {
            if (typeof window.gtag === 'function') {
                window.gtag('event', name, { event_category: 'quiz', event_label: label });
            }
        }

        function syncModalScrollLock() {
            var nameClosed = !nameModal || nameModal.hidden;
            var lbClosed = !lbModal || lbModal.hidden;
            if (nameClosed && lbClosed) {
                document.body.classList.remove('quiz-modal-open');
            } else {
                document.body.classList.add('quiz-modal-open');
            }
        }

        function openModalAnimated(el) {
            if (!el) return;
            if (el._t2tCloseTimer) {
                clearTimeout(el._t2tCloseTimer);
                el._t2tCloseTimer = null;
            }
            el.hidden = false;
            el.setAttribute('aria-hidden', 'false');
            syncModalScrollLock();
            requestAnimationFrame(function() {
                requestAnimationFrame(function() {
                    el.classList.add('is-open');
                });
            });
        }

        function closeModalAnimated(el, onDone) {
            if (!el || el.hidden) {
                syncModalScrollLock();
                if (onDone) onDone();
                return;
            }
            if (el._t2tCloseTimer) {
                clearTimeout(el._t2tCloseTimer);
                el._t2tCloseTimer = null;
            }
            el.classList.remove('is-open');
            el.setAttribute('aria-hidden', 'true');
            el._t2tCloseTimer = setTimeout(function() {
                el._t2tCloseTimer = null;
                el.hidden = true;
                syncModalScrollLock();
                if (onDone) onDone();
            }, 260);
        }

        function openNameModal(prefill) {
            if (!nameModal) return;
            if (nameError) { nameError.hidden = true; nameError.textContent = ''; }
            if (nameInput) nameInput.value = prefill !== undefined ? prefill : getSavedUsername();
            if (emailInput) emailInput.value = getSavedEmail();
            openModalAnimated(nameModal);
            setTimeout(function() { if (nameInput) nameInput.focus(); }, 220);
        }

        function closeNameModal(markSkipped, onDone) {
            if (markSkipped && !getSavedUsername()) {
                try { sessionStorage.setItem(SKIP_KEY, '1'); } catch (e) {}
            }
            closeModalAnimated(nameModal, onDone);
        }

        function updateXmasCountdown() {
            if (!xmasTimerEl) return;
            var target = new Date('2026-12-26T00:00:00+05:30').getTime();
            var diff = target - Date.now();
            if (diff <= 0) {
                xmasTimerEl.textContent = 'Event Ended — Winners Soon!';
                return;
            }
            var d = Math.floor(diff / 86400000);
            var h = Math.floor((diff % 86400000) / 3600000);
            var m = Math.floor((diff % 3600000) / 60000);
            var s = Math.floor((diff % 60000) / 1000);
            xmasTimerEl.textContent =
                String(d).padStart(2, '0') + 'd : ' +
                String(h).padStart(2, '0') + 'h : ' +
                String(m).padStart(2, '0') + 'm : ' +
                String(s).padStart(2, '0') + 's';
        }

        function updateFabSummary(payload) {
            if (!lbFabBadge || !payload) return;
            if (payload.me && payload.myRank) {
                lbFabBadge.textContent = '#' + payload.myRank + ' • ' + payload.me.solved + ' solved';
            } else if (payload.totalPlayers > 0) {
                lbFabBadge.textContent = 'Top 10 (' + payload.totalPlayers + ')';
            } else {
                lbFabBadge.textContent = 'Top 10';
            }
        }

        var lastLeaderboardPayload = null;

        function renderLeaderboardData(payload) {
            if (Array.isArray(payload && payload.leaderboard)) {
                lastLeaderboardPayload = payload;
            }
            updateFabSummary(payload);
            if (!lbListEl || !lbMeEl) return;

            if (lbCountEl && typeof payload.totalPlayers === 'number') {
                var tp = payload.totalPlayers;
                lbCountEl.textContent = tp === 1 ? 'Top 10 • 1 Ranked Fan' : ('Top 10 • ' + tp + ' Ranked Fans');
            }

            lbMeEl.innerHTML = '';
            var me = payload.me;
            var savedName = getSavedUsername();
            var localCount = getSolvedItemsArray().length;

            if (me) {
                mergeServerProgress(me);
                var left = document.createElement('div');
                left.className = 'quiz-lb-me-info';
                var title = document.createElement('strong');
                title.textContent = 'Your Rank: #' + payload.myRank + ' (@' + me.username + ')';
                var sub = document.createElement('span');
                var meTime = (me.elapsedSec && me.elapsedSec > 0) ? (' • ' + formatDurationSec(me.elapsedSec)) : '';
                sub.textContent = me.solved + '/' + TOTAL_ALL_QS + ' solved • ' + me.accuracy + '% acc' + meTime + (me.hasEmail ? ' • Email saved' : '');
                left.appendChild(title);
                left.appendChild(sub);

                var editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.className = 'quiz-lb-edit-btn';
                editBtn.textContent = 'Edit Profile';
                editBtn.addEventListener('click', function() {
                    closeLeaderboard(function() {
                        openNameModal(me.username);
                    });
                });
                lbMeEl.appendChild(left);
                lbMeEl.appendChild(editBtn);
            } else {
                var gLeft = document.createElement('div');
                gLeft.className = 'quiz-lb-me-info';
                var gTitle = document.createElement('strong');
                gTitle.textContent = savedName ? ('@' + savedName) : 'Playing as Guest';
                var gSub = document.createElement('span');
                gSub.textContent = localCount > 0
                    ? (localCount + ' solved locally — set your name to enter Top 10!')
                    : 'Set your fan name to join the Christmas Top 10!';
                gLeft.appendChild(gTitle);
                gLeft.appendChild(gSub);

                var joinBtn = document.createElement('button');
                joinBtn.type = 'button';
                joinBtn.className = 'ed-btn-primary quiz-lb-join-btn';
                joinBtn.textContent = 'Set Name';
                joinBtn.addEventListener('click', function() {
                    closeLeaderboard(function() {
                        openNameModal('');
                    });
                });
                lbMeEl.appendChild(gLeft);
                lbMeEl.appendChild(joinBtn);
            }

            if (!Array.isArray(payload.leaderboard)) {
                return;
            }
            lbListEl.innerHTML = '';
            var rows = payload.leaderboard.slice(0, 10);
            if (rows.length === 0) {
                var empty = document.createElement('div');
                empty.className = 'quiz-lb-empty';
                empty.textContent = 'No rankings yet! Be the first fan in the Top 10 Christmas Leaderboard.';
                lbListEl.appendChild(empty);
                return;
            }

            rows.forEach(function(r) {
                var row = document.createElement('div');
                row.className = 'quiz-lb-row' + (r.isMe ? ' is-me' : '') + (r.rank <= 3 ? (' is-top-' + r.rank) : '');

                var rankBadge = document.createElement('span');
                rankBadge.className = 'quiz-lb-rank';
                rankBadge.textContent = '#' + r.rank;

                var userCol = document.createElement('div');
                userCol.className = 'quiz-lb-user';
                var uName = document.createElement('strong');
                uName.textContent = r.username + (r.isMe ? ' (You)' : '');
                var uMeta = document.createElement('span');
                var rowTime = (r.elapsedSec && r.elapsedSec > 0) ? (' • ' + formatDurationSec(r.elapsedSec)) : '';
                uMeta.textContent = r.correct + ' right (' + r.accuracy + '%)' + rowTime + (r.bestStreak >= 3 ? (' • ' + r.bestStreak + ' streak') : '');
                userCol.appendChild(uName);
                userCol.appendChild(uMeta);

                var scoreCol = document.createElement('div');
                scoreCol.className = 'quiz-lb-score';
                var sNum = document.createElement('strong');
                sNum.textContent = String(r.solved);
                var sLbl = document.createElement('span');
                sLbl.textContent = 'solved';
                scoreCol.appendChild(sNum);
                scoreCol.appendChild(sLbl);

                row.appendChild(rankBadge);
                row.appendChild(userCol);
                row.appendChild(scoreCol);
                lbListEl.appendChild(row);
            });
        }

        var autoSyncAttempted = false;

        function fetchLeaderboard(openAfter, liteMode) {
            var tok = getPlayerToken();
            var qs = '?action=list&token=' + encodeURIComponent(tok) + (liteMode ? '&lite=1' : '');
            fetch(LB_API + qs, { cache: 'no-store' })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (!data || !data.ok) return;
                    if (data.me && data.me.username) {
                        setSavedProfile(data.me.username, null);
                        renderLeaderboardData(data);
                        return;
                    }
                    var savedUname = getSavedUsername();
                    if (savedUname && !autoSyncAttempted) {
                        autoSyncAttempted = true;
                        fetch(LB_API, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                action: 'register',
                                username: savedUname,
                                email: getSavedEmail(),
                                token: tok,
                                solvedItems: getSolvedItemsArray(),
                                completedDecks: getCompletedDecks(),
                                streak: bestStreak,
                                elapsedSec: getClientElapsedSec(),
                                lite: liteMode ? 1 : 0
                            })
                        })
                        .then(function(r2) { return r2.json(); })
                        .then(function(d2) {
                            if (d2 && d2.ok) {
                                renderLeaderboardData(d2);
                            } else {
                                renderLeaderboardData(data);
                            }
                        })
                        .catch(function() { renderLeaderboardData(data); });
                        return;
                    }
                    renderLeaderboardData(data);
                })
                .catch(function() {
                    if (openAfter && lbListEl) {
                        lbListEl.innerHTML = '<div class="quiz-lb-empty">Could not load leaderboard right now.</div>';
                    }
                });
        }

        var pendingItems = [];
        var pendingDecks = [];
        var pendingStreak = 0;

        function flushPendingToServer(useBeacon, liteMode, forceOpenLeaderboard) {
            var uname = getSavedUsername();
            if (!uname || (pendingItems.length === 0 && pendingDecks.length === 0)) {
                if (forceOpenLeaderboard) fetchLeaderboard(true, false);
                return;
            }
            var itemsCopy = pendingItems.splice(0, pendingItems.length);
            var decksCopy = pendingDecks.splice(0, pendingDecks.length);
            var streakCopy = pendingStreak;
            pendingStreak = 0;

            var payloadObj = {
                action: 'record_batch',
                token: getPlayerToken(),
                solvedItems: itemsCopy,
                completedDecks: decksCopy,
                streak: streakCopy,
                elapsedSec: getClientElapsedSec(),
                lite: liteMode ? 1 : 0
            };
            var payloadStr = JSON.stringify(payloadObj);

            if (useBeacon && navigator.sendBeacon) {
                try {
                    payloadObj.beacon = 1;
                    var beaconStr = JSON.stringify(payloadObj);
                    var sent = navigator.sendBeacon(LB_API, new Blob([beaconStr], { type: 'text/plain;charset=UTF-8' }));
                    if (sent) return;
                } catch (e) {}
            }

            fetch(LB_API, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: payloadStr
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data && data.ok) {
                    renderLeaderboardData(data);
                } else if (data && data.code === 'NOT_REGISTERED') {
                    fetch(LB_API, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            action: 'register',
                            username: uname,
                            email: getSavedEmail(),
                            token: getPlayerToken(),
                            solvedItems: getSolvedItemsArray(),
                            completedDecks: getCompletedDecks(),
                            streak: Math.max(bestStreak, getStoredBestStreak()),
                            elapsedSec: getClientElapsedSec(),
                            lite: liteMode ? 1 : 0
                        })
                    }).then(function(r2) { return r2.json(); }).then(function(d2) {
                        if (d2 && d2.ok) renderLeaderboardData(d2);
                    });
                }
            })
            .catch(function() {
                if (forceOpenLeaderboard && lbListEl) {
                    lbListEl.innerHTML = '<div class="quiz-lb-empty">Could not load leaderboard right now.</div>';
                }
            });
        }

        function openLeaderboard() {
            if (!lbModal) return;
            updateXmasCountdown();
            if (!xmasInterval) {
                xmasInterval = setInterval(updateXmasCountdown, 1000);
            }
            if (lastLeaderboardPayload) {
                renderLeaderboardData(lastLeaderboardPayload);
            }
            openModalAnimated(lbModal);
            flushPendingToServer(false, false, true);
            trackEvent('quiz_leaderboard_open', getSavedUsername() || 'guest');
        }

        function closeLeaderboard(onDone) {
            closeModalAnimated(lbModal, onDone);
        }

        function recordSolveToServer(qid, isCorrect, completedDeckName, curStreak, forceFlushNow) {
            saveLocalSolve(qid, isCorrect);
            var cnt = getSolvedItemsArray().length;
            if (lbFabBadge && cnt > 0 && lbFabBadge.textContent.indexOf('#') !== 0) {
                lbFabBadge.textContent = cnt + ' solved';
            }

            if (!getSavedUsername()) return;

            pendingItems.push({ id: qid, correct: isCorrect ? 1 : 0 });
            if (completedDeckName && pendingDecks.indexOf(completedDeckName) === -1) {
                pendingDecks.push(completedDeckName);
            }
            if (curStreak > pendingStreak) pendingStreak = curStreak;

            if (forceFlushNow || pendingItems.length >= 5) {
                flushPendingToServer(false, true, false);
            }
        }

        function fisherYates(arr) {
            var copy = arr.slice();
            for (var i = copy.length - 1; i > 0; i--) {
                var j = Math.floor(Math.random() * (i + 1));
                var tmp = copy[i];
                copy[i] = copy[j];
                copy[j] = tmp;
            }
            return copy;
        }

        var deckQuestions = [];

        function renderRemainingDecksGrid() {
            if (!nextDecksEl || !nextDecksWrap) return;
            nextDecksEl.innerHTML = '';
            var done = getCompletedDecks();
            var openList = DECK_META.filter(function(d) { return done.indexOf(d.id) === -1; });
            if (openList.length === 0) {
                nextDecksWrap.hidden = true;
                return;
            }
            nextDecksWrap.hidden = false;
            openList.slice(0, 3).forEach(function(d) {
                var a = document.createElement('a');
                a.href = bp + '/quiz?deck=' + encodeURIComponent(d.id);
                a.className = 'quiz-next-deck-card';
                var st = document.createElement('strong');
                st.textContent = d.title;
                var sp = document.createElement('span');
                sp.textContent = d.sub;
                var go = document.createElement('em');
                go.textContent = 'Start Quiz →';
                a.appendChild(st);
                a.appendChild(sp);
                a.appendChild(go);
                nextDecksEl.appendChild(a);
            });
        }

        function showDeckCompletedScreen(alreadyDone) {
            stageEl.hidden = true;
            resultEl.hidden = false;
            nextBtn.hidden = true;
            if (nextDeckBtn) nextDeckBtn.hidden = true;

            var total = deckQuestions.length || DECK_DRAW_COUNT[currentDeck] || 10;
            meterEl.style.width = '100%';
            progressEl.textContent = alreadyDone ? 'Category Already Completed' : ('Completed ' + total + ' Questions');
            topicTagEl.textContent = getDeckMeta(currentDeck).title;

            var done = getCompletedDecks();
            var nextId = getNextUncompletedDeck(currentDeck);
            var totalSolved = Math.min(TOTAL_ALL_QS, getSolvedItemsArray().length);

            if (alreadyDone) {
                document.getElementById('quiz-final-score').textContent = '✓';
                document.getElementById('quiz-final-pct').textContent = 'Done';
                completeEyeEl.textContent = 'No Repeats Allowed';
                document.getElementById('quiz-final-rank').textContent = getDeckMeta(currentDeck).title + ' Completed!';
                document.getElementById('quiz-final-summary').textContent = nextId
                    ? 'You already completed this category. Jump straight to your next open quiz below!'
                    : 'Amazing! You finished all 6 quiz categories (55 unique questions). Check your Top 10 Christmas rank!';
            } else {
                var pct = Math.round((score / total) * 100);
                document.getElementById('quiz-final-score').textContent = score + '/' + total;
                document.getElementById('quiz-final-pct').textContent = pct + '%';
                if (nextId) {
                    completeEyeEl.textContent = 'Category Completed';
                    document.getElementById('quiz-final-rank').textContent = getDeckMeta(currentDeck).title + ' Done!';
                    document.getElementById('quiz-final-summary').textContent = 'Nice score! Jump into the next open quiz category below to climb the Top 10 Christmas Leaderboard.';
                } else {
                    completeEyeEl.textContent = 'All 6 Categories Completed!';
                    document.getElementById('quiz-final-rank').textContent = '55/55 Christmas Quiz Complete!';
                    document.getElementById('quiz-final-summary').textContent = 'You cleared every single category! Check your rank in the Top 10 Christmas Leaderboard for our social shoutout.';
                }
            }

            document.getElementById('quiz-res-streak').textContent = String(bestStreak);
            document.getElementById('quiz-res-total-solved').textContent = totalSolved + '/' + TOTAL_ALL_QS;
            document.getElementById('quiz-res-cats-done').textContent = done.length + '/' + DECK_ORDER.length;

            if (resNextBtn) {
                if (nextId) {
                    var nm = getDeckMeta(nextId);
                    resNextBtn.href = bp + '/quiz?deck=' + encodeURIComponent(nextId);
                    resNextBtn.textContent = 'Next Quiz: ' + nm.title + ' →';
                    resNextBtn.hidden = false;
                } else {
                    resNextBtn.hidden = true;
                }
            }
            renderRemainingDecksGrid();
        }

        function startDeck(name) {
            currentDeck = DECKS[name] ? name : 'quick';
            syncTabStates();

            var raw = DECKS[currentDeck] || DECKS.quick;
            var needCount = DECK_DRAW_COUNT[currentDeck] || 10;
            var solvedMap = getSolvedMap();
            var unseenRaw = fisherYates(raw.filter(function(item) { return !(item.id in solvedMap); }));
            var seenRaw   = fisherYates(raw.filter(function(item) { return (item.id in solvedMap); }));
            var picked    = unseenRaw.concat(seenRaw).slice(0, needCount);

            deckQuestions = picked.map(function(item) {
                var pairs = item.o.map(function(txt, i) { return { txt: txt, correct: i === item.a }; });
                return {
                    id: item.id,
                    cat: item.cat || 'K-Drama',
                    q: item.q,
                    o: fisherYates(pairs),
                    note: item.note,
                    link: item.link || ''
                };
            });

            if (getCompletedDecks().indexOf(currentDeck) !== -1) {
                showDeckCompletedScreen(true);
                return;
            }

            qIndex = 0;
            score = 0;
            streak = getStoredStreak();
            bestStreak = Math.max(streak, getStoredBestStreak());
            answered = false;
            stageEl.hidden = false;
            resultEl.hidden = true;
            if (streak >= 2) {
                streakEl.textContent = streak + ' Streak';
                streakEl.hidden = false;
            } else {
                streakEl.hidden = true;
            }
            if (nextDeckBtn) nextDeckBtn.hidden = true;
            if (shareBtn) shareBtn.textContent = 'Share Score';
            trackEvent('quiz_start', currentDeck);
            renderQuestion();
        }

        function renderQuestion() {
            answered = false;
            fbEl.hidden = true;
            fbEl.innerHTML = '';
            nextBtn.hidden = true;
            if (nextDeckBtn) nextDeckBtn.hidden = true;
            optsEl.innerHTML = '';

            if (qIndex >= deckQuestions.length) {
                showDeckCompletedScreen(false);
                return;
            }

            var item = deckQuestions[qIndex];
            var total = deckQuestions.length;
            progressEl.textContent = 'Question ' + (qIndex + 1) + ' of ' + total;
            topicTagEl.textContent = item.cat;
            scoreEl.textContent = 'Score: ' + score + ' / ' + total;
            meterEl.style.width = Math.round((qIndex / total) * 100) + '%';
            qEl.textContent = item.q;

            item.o.forEach(function(opt, idx) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'button quiz-option-btn';

                var badge = document.createElement('span');
                badge.className = 'quiz-opt-letter';
                badge.textContent = LABELS[idx] || String(idx + 1);

                var txtSpan = document.createElement('span');
                txtSpan.className = 'quiz-opt-text';
                txtSpan.textContent = opt.txt;

                btn.appendChild(badge);
                btn.appendChild(txtSpan);

                btn.addEventListener('click', function() {
                    if (answered) return;
                    answered = true;
                    touchAnswerTimestamp();
                    var allBtns = optsEl.querySelectorAll('button');
                    allBtns.forEach(function(b, bi) {
                        b.setAttribute('aria-disabled', 'true');
                        b.classList.add('is-locked');
                        b.blur();
                        if (item.o[bi].correct) b.classList.add('is-correct');
                    });
                    if (opt.correct) {
                        score++;
                        streak++;
                        if (streak > bestStreak) bestStreak = streak;
                    } else {
                        streak = 0;
                        btn.classList.add('is-wrong');
                    }
                    saveStreakState(streak, bestStreak);

                    if (streak >= 2) {
                        streakEl.textContent = streak + ' Streak';
                        streakEl.hidden = false;
                    } else {
                        streakEl.hidden = true;
                    }

                    scoreEl.textContent = 'Score: ' + score + ' / ' + total;
                    meterEl.style.width = Math.round(((qIndex + 1) / total) * 100) + '%';

                    var isLastQ = (qIndex + 1 >= total);
                    var doneDeck = '';
                    if (isLastQ) {
                        doneDeck = currentDeck;
                        addCompletedDeck(currentDeck);
                        trackEvent('quiz_complete', currentDeck + ':' + score + '/' + total);
                    }
                    recordSolveToServer(item.id, opt.correct, doneDeck, bestStreak, isLastQ);

                    var extra = item.link ? ' <a href="' + bp + item.link + '">Read guide &rarr;</a>' : '';
                    fbEl.innerHTML = (opt.correct ? '<strong>Correct!</strong> ' : '<strong>Not quite!</strong> ') + item.note + extra;
                    fbEl.hidden = false;

                    var activeCta = null;
                    if (!isLastQ) {
                        nextBtn.textContent = 'Next Question →';
                        nextBtn.hidden = false;
                        activeCta = nextBtn;
                    } else {
                        var nextId = getNextUncompletedDeck(currentDeck);
                        if (nextId && nextDeckBtn) {
                            var nm = getDeckMeta(nextId);
                            nextDeckBtn.href = bp + '/quiz?deck=' + encodeURIComponent(nextId);
                            nextDeckBtn.textContent = 'Next Quiz: ' + nm.title + ' →';
                            nextDeckBtn.hidden = false;
                            activeCta = nextDeckBtn;
                        } else {
                            nextBtn.textContent = 'Complete All 6 Quizzes →';
                            nextBtn.hidden = false;
                            activeCta = nextBtn;
                        }
                    }

                    if (activeCta && window.innerWidth <= 900) {
                        requestAnimationFrame(function() {
                            var rect = activeCta.getBoundingClientRect();
                            var safeBottom = (window.innerHeight || document.documentElement.clientHeight) - 86;
                            if (rect.bottom > safeBottom) {
                                var delta = Math.min(rect.bottom - safeBottom, 240);
                                try {
                                    window.scrollBy({ top: delta, behavior: 'smooth' });
                                } catch (e) {
                                    window.scrollBy(0, delta);
                                }
                            }
                        });
                    }
                });
                optsEl.appendChild(btn);
            });
        }

        // Prevent clicking already-completed tabs
        document.querySelectorAll('#quiz-hub-tabs a[data-quiz-deck]').forEach(function(tab) {
            tab.addEventListener('click', function(e) {
                var d = tab.getAttribute('data-quiz-deck');
                if (getCompletedDecks().indexOf(d) !== -1) {
                    e.preventDefault();
                }
            });
        });

        nextBtn.addEventListener('click', function() {
            qIndex++;
            renderQuestion();
        });

        if (resLbBtn) {
            resLbBtn.addEventListener('click', function() { openLeaderboard(); });
        }

        if (shareBtn) {
            shareBtn.addEventListener('click', function() {
                var totalSolved = getSolvedItemsArray().length;
                var msg = 'I have solved ' + totalSolved + '/' + TOTAL_ALL_QS + ' questions in the Top2Ten Asia Christmas K-Drama & K-Pop Quiz! Join the Top 10: https://www.top2tenasia.xyz/quiz';
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(msg).then(function() {
                        shareBtn.textContent = 'Copied! ✓';
                        setTimeout(function() { shareBtn.textContent = 'Share Score'; }, 2400);
                    });
                } else {
                    window.prompt('Copy your score to share:', msg);
                }
            });
        }

        if (playerChip) {
            playerChip.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                openNameModal();
            });
        }
        if (lbFab) {
            lbFab.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                openLeaderboard();
            });
        }
        if (lbClose) {
            lbClose.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeLeaderboard();
            });
        }
        if (lbModal) {
            lbModal.addEventListener('click', function(e) {
                e.stopPropagation();
                if (e.target === lbModal) {
                    e.preventDefault();
                    closeLeaderboard();
                }
            });
        }
        if (nameClose) {
            nameClose.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeNameModal(true);
            });
        }
        if (nameSkip) {
            nameSkip.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeNameModal(true);
            });
        }
        if (nameModal) {
            nameModal.addEventListener('click', function(e) {
                e.stopPropagation();
                if (e.target === nameModal) {
                    e.preventDefault();
                    closeNameModal(true);
                }
            });
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (nameModal && !nameModal.hidden) closeNameModal(true);
                if (lbModal && !lbModal.hidden) closeLeaderboard();
            }
        });

        function submitUsernameChoice() {
            var rawName = nameInput ? nameInput.value.trim() : '';
            var rawEmail = emailInput ? emailInput.value.trim() : '';
            if (!rawName) {
                if (nameError) {
                    nameError.textContent = 'Please enter a username (2–20 characters).';
                    nameError.hidden = false;
                }
                if (nameInput) nameInput.focus();
                return;
            }
            if (rawEmail && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(rawEmail)) {
                if (nameError) {
                    nameError.textContent = 'Please enter a valid email address (or leave it empty).';
                    nameError.hidden = false;
                }
                if (emailInput) emailInput.focus();
                return;
            }
            if (nameSubmit) {
                nameSubmit.disabled = true;
                nameSubmit.textContent = 'Checking...';
            }
            if (nameError) nameError.hidden = true;

            fetch(LB_API, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'register',
                    username: rawName,
                    email: rawEmail,
                    token: getPlayerToken(),
                    solvedItems: getSolvedItemsArray(),
                    completedDecks: getCompletedDecks(),
                    streak: Math.max(bestStreak, getStoredBestStreak()),
                    elapsedSec: getClientElapsedSec()
                })
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data && data.ok) {
                    setSavedProfile(data.username || rawName, rawEmail);
                    renderLeaderboardData(data);
                    closeNameModal(false);
                    trackEvent('quiz_username_saved', data.username || rawName);
                } else {
                    if (nameError) {
                        nameError.textContent = (data && data.message) ? data.message : 'That username already exists! Try another one.';
                        nameError.hidden = false;
                    }
                    if (nameInput) nameInput.focus();
                }
            })
            .catch(function() {
                if (nameError) {
                    nameError.textContent = 'Could not check username right now. Try again.';
                    nameError.hidden = false;
                }
            })
            .finally(function() {
                if (nameSubmit) {
                    nameSubmit.disabled = false;
                    nameSubmit.textContent = 'Save & Play';
                }
            });
        }

        if (nameSubmit) {
            nameSubmit.addEventListener('click', function(e) {
                e.preventDefault();
                submitUsernameChoice();
            });
        }
        if (nameInput) {
            nameInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (emailInput) emailInput.focus();
                    else submitUsernameChoice();
                }
            });
        }
        if (emailInput) {
            emailInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    submitUsernameChoice();
                }
            });
        }

        window.addEventListener('pagehide', function() {
            flushPendingToServer(true, true, false);
        });
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'hidden') {
                flushPendingToServer(true, true, false);
            }
        });

        startDeck(INITIAL_DECK);
        updatePlayerChip(getSavedUsername());
        if (getSavedUsername()) {
            fetchLeaderboard(false, true);
        }

        var hasSkipped = false;
        try { hasSkipped = sessionStorage.getItem(SKIP_KEY) === '1'; } catch (e) {}
        if (!getSavedUsername() && !hasSkipped) {
            setTimeout(function() {
                if (!getSavedUsername() && (!nameModal || nameModal.hidden)) openNameModal('');
            }, 850);
        }
    })();
    </script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/jquery.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/browser.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/breakpoints.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/util.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/main.js" defer></script>
</body>
</html>
