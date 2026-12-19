<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$allowed_decks = array('mixed', 'kdrama2026', 'classics', 'kpop', 'hard');
$req_deck = isset($_GET['deck']) ? strtolower(trim((string) $_GET['deck'])) : 'mixed';
$initial_deck = in_array($req_deck, $allowed_decks, true) ? $req_deck : 'mixed';
$canonical_url = site_url('/quiz');
$page_title    = 'K-Drama & K-Pop Interactive Quiz Hub | Top2Ten Asia';
$page_desc     = 'Play randomized K-Drama and K-Pop quizzes with 40+ questions across 2026–2027 upcoming webtoons, classic hits, OST trivia, and idol-turned-actors.';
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
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261231" />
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
                <span class="ed-eyebrow">40+ Question Bank &bull; Shuffled Every Play</span>
                <h1>K-Drama &amp; K-Pop Quiz Arena</h1>
                <p class="home-masthead-sub">Every round draws a fresh random set of questions across 2026&ndash;2027 webtoon adaptations, iconic classics, OSTs, and K-pop idols turned top actors.</p>
                <div class="quiz-hub-tabs" role="navigation" aria-label="Choose a quiz category">
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=mixed" class="home-pill<?php echo $initial_deck === 'mixed' ? ' is-active' : ''; ?>">Random Mix (10 Qs)</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=kdrama2026" class="home-pill<?php echo $initial_deck === 'kdrama2026' ? ' is-active' : ''; ?>">2026&ndash;2027 Releases</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=classics" class="home-pill<?php echo $initial_deck === 'classics' ? ' is-active' : ''; ?>">Classic Hits &amp; OSTs</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=kpop" class="home-pill<?php echo $initial_deck === 'kpop' ? ' is-active' : ''; ?>">K-Pop Idols &amp; Actors</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=hard" class="home-pill<?php echo $initial_deck === 'hard' ? ' is-active' : ''; ?>">Superfan Challenge</a>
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
                            <span class="quiz-progress" id="quiz-progress">Question 1 of 10</span>
                            <span class="quiz-topic-tag" id="quiz-topic-tag">2026 K-Drama</span>
                        </div>
                        <div class="quiz-meta-right">
                            <span class="quiz-streak-pill" id="quiz-streak-pill" hidden>Streak: 0</span>
                            <span class="quiz-score-badge" id="quiz-score-pill">Score: 0 / 10</span>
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
                            <button type="button" class="ed-btn-outline" id="quiz-restart-btn">New Random Questions</button>
                        </div>
                    </div>

                    <div class="quiz-complete-card" id="quiz-result-card" hidden>
                        <div class="quiz-result-ring">
                            <strong id="quiz-final-score">10/10</strong>
                            <span id="quiz-final-pct">100%</span>
                        </div>
                        <span class="ed-eyebrow">Quiz Complete</span>
                        <h2 id="quiz-final-rank">Baeksang Grand Daesang!</h2>
                        <p id="quiz-final-summary" class="quiz-final-summary"></p>
                        <div class="quiz-result-stats">
                            <div><strong id="quiz-res-streak">0</strong><span>Best Streak</span></div>
                            <div><strong id="quiz-res-best">0%</strong><span>Personal Best</span></div>
                            <div><strong id="quiz-res-played">1</strong><span>Quizzes Played</span></div>
                        </div>
                        <div class="quiz-result-actions">
                            <button type="button" class="ed-btn-primary" id="quiz-play-again-btn">Play New Random Set</button>
                            <button type="button" class="ed-btn-outline" id="quiz-share-btn">Copy Shareable Score</button>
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

    <script>
    (function() {
        var bp = <?php echo json_encode($bp); ?>;
        var INITIAL_DECK = <?php echo json_encode($initial_deck); ?>;
        var DECKS = {
            kdrama2026: [
                { cat: "2026 K-Drama", q: "Which actress headlines 'Doctor X: Age of the White Mafia' as genius surgeon Gye Soo-jung?", o: ["Kim Ji-won", "Han So-hee", "Park Bo-young", "Shin Min-a"], a: 0, note: "Kim Ji-won leads Doctor X alongside Lee Jung-eun.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { cat: "2026 K-Drama", q: "IU and Byeon Woo-seok star together in which 2026 modern constitutional-monarchy romance?", o: ["Perfect Crown", "The Wonderfools", "Between Steps", "Merry Berry Love"], a: 0, note: "Perfect Crown pairs IU and Byeon Woo-seok on Disney+ and MBC." },
                { cat: "2027 Webtoon", q: "Who portrays Sung Jin-woo in Netflix's live-action webtoon adaptation 'Solo Leveling'?", o: ["Byeon Woo-seok", "Song Kang", "Lee Jae-wook", "Cha Eun-woo"], a: 0, note: "Byeon Woo-seok leads the 2027 Solo Leveling live-action series.", link: "/article/Upcoming-Webtoon-Based-K-Dramas-2027" },
                { cat: "2026 K-Drama", q: "Which Webtoon sequel brings back Kim Go-eun as Yumi in 2026?", o: ["Yumi's Cells Season 3", "True Beauty 2", "Sweet Home 4", "All of Us Are Dead 2"], a: 0, note: "Yumi's Cells Season 3 follows Yumi after achieving her dream as a published writer." },
                { cat: "2026 K-Drama", q: "Which 2026 period espionage romance pairs Kim Yoo-jung with GOT7's Park Jin-young?", o: ["100 Days of Deception", "The Remarried Empress", "kiDnap GAME", "The Perfect Lie"], a: 0, note: "100 Days of Deception leads our Best Korean Dramas of 2026 list.", link: "/article/best-korean-dramas-of-2026" },
                { cat: "2026 Action", q: "Woo Do-hwan and Lee Sang-yi return in which hit Netflix action crime sequel?", o: ["Bloodhounds Season 2", "Vagabond 2", "Taxi Driver 4", "Weak Hero 3"], a: 0, note: "Bloodhounds Season 2 premiered on Netflix in 2026." },
                { cat: "2026 Thriller", q: "Which pan-Asian thriller stars Lee Joon-gi alongside Japanese actor Sakaguchi Kentaro?", o: ["kiDnap GAME", "Dead-End Job", "The Perfect Lie", "Final Table"], a: 0, note: "kiDnap GAME brings Lee Joon-gi into a high-tension cross-border thriller.", link: "/article/Lee-Joon-Gi-New-Drama-Kidnap-Game" },
                { cat: "2026 Comedy", q: "Park Eun-bin and Cha Eun-woo headline which superhero comedy action drama?", o: ["The Wonderfools", "The Remarried Empress", "Love in Disguise", "Your Personal Taxi"], a: 0, note: "The Wonderfools follows quirky small-town neighbors who suddenly gain powers." },
                { cat: "2027 Webtoon", q: "Which beloved Naver romance webtoon adaptation pairs Kim So-hyun with Song Kang again?", o: ["Love Alarm 3", "Romance 101", "White Scandal", "High School Queen"], a: 2, note: "Keep track of all 9 upcoming 2027 webtoon K-dramas in our calendar.", link: "/article/Upcoming-Webtoon-Based-K-Dramas-2027" },
                { cat: "2026 Fantasy", q: "Shin Min-a, Joo Ji-hoon, Lee Jong-suk, and Lee Se-young star in which lavish fantasy webtoon adaptation?", o: ["The Remarried Empress", "Iseop's Romance", "Flowers Are Bait", "Perfect Crown"], a: 0, note: "The Remarried Empress boasts one of the most stacked fantasy casts in K-drama." }
            ],
            classics: [
                { cat: "Revenge Drama", q: "Which revenge thriller starring Song Hye-kyo follows Moon Dong-eun's years-long plan against her bullies?", o: ["The Glory", "My Name", "Reborn Rich", "Taxi Driver"], a: 0, note: "The Glory became a global Netflix phenomenon.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { cat: "Classic Romance", q: "In 'Crash Landing on You', Captain Ri Jeong-hyeok is played by which actor?", o: ["Hyun Bin", "Gong Yoo", "Lee Min-ho", "Park Seo-joon"], a: 0, note: "Hyun Bin and co-star Son Ye-jin later married in real life in 2022!" },
                { cat: "Webtoon Rom-Com", q: "Which office rom-com starring Ahn Hyo-seop and Kim Se-jeong began as a hit Kakao webtoon?", o: ["Business Proposal", "What's Wrong with Secretary Kim", "Her Private Life", "King the Land"], a: 0, note: "A Business Proposal became one of Netflix's most rewatched rom-coms.", link: "/article/best-webtoon-based-k-dramas-of-all-time" },
                { cat: "Iconic OST", q: "Chanyeol and Punch's massive duet 'Stay With Me' belongs to which 2016 fantasy drama?", o: ["Goblin (Guardian)", "Moon Lovers", "Legend of the Blue Sea", "Signal"], a: 0, note: "'Stay With Me' leads our Top 10 Most Viewed K-Drama OSTs on YouTube.", link: "/Top-10-Most-Viewed-K-Drama-OSTs-On-Youtube" },
                { cat: "Historical Hit", q: "Park Bo-gum and Kim Yoo-jung starred together in which 2016 palace romance?", o: ["Love in the Moonlight", "Hwarang", "Mr. Queen", "The Red Sleeve"], a: 0, note: "Love in the Moonlight ranked near the top of our Best K-Dramas of 2016.", link: "/top-10-best-korean-drama-of-2016" },
                { cat: "Slice of Life", q: "Which warm 1988 Seoul neighborhood series won fans' hearts with Duk-sun and her four friends?", o: ["Reply 1988", "Hospital Playlist", "Twenty Five Twenty One", "Our Blues"], a: 0, note: "Reply 1988 remains the gold standard for heartwarming slice-of-life K-dramas." },
                { cat: "2024 Hit", q: "Kim Ji-won and Kim Soo-hyun played estranged married chaebol couple Hong Hae-in & Baek Hyun-woo in which smash hit?", o: ["Queen of Tears", "My Liberation Notes", "Lovestruck in the City", "Arthdal Chronicles"], a: 0, note: "Queen of Tears became tvN's highest-rated drama of all time.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { cat: "Time-Slip Romance", q: "Which 2024 sleeper-hit time-travel romance starred Byeon Woo-seok as idol Ryu Sun-jae and Kim Hye-yoon as Im Sol?", o: ["Lovely Runner", "Twinkling Watermelon", "A Time Called You", "18 Again"], a: 0, note: "Lovely Runner sparked a global Eclipse / Sudden Shower soundtrack craze." },
                { cat: "Action Classic", q: "Ji Chang-wook plays stealth night courier Seo Jung-hoo alongside Park Min-young in which beloved action thriller?", o: ["Healer", "The K2", "City Hunter", "Vagabond"], a: 0, note: "Healer tops our Best Action K-Dramas ranking for romance + choreography.", link: "/top-10-best-action-korean-dramas" },
                { cat: "Classic OST", q: "Which hit drama featured Ailee's emotional ballad 'I Will Go to You Like the First Snow'?", o: ["Goblin", "Descendants of the Sun", "My Love from the Star", "Hotel Del Luna"], a: 0, note: "Ailee's Goblin OST topped Gaon yearly charts and remains iconic." }
            ],
            kpop: [
                { cat: "Idol Actor", q: "Which GOT7 member earned Baeksang acclaim and headlines '100 Days of Deception'?", o: ["Park Jin-young", "BamBam", "Jackson Wang", "Yugyeom"], a: 0, note: "Park Jin-young is one of Korea's most respected idol-turned-actors.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" },
                { cat: "Instagram King", q: "ASTRO member Cha Eun-woo starred as Lee Su-ho in which webtoon adaptation?", o: ["True Beauty", "Weak Hero Class 1", "Reborn Rich", "Mouse"], a: 0, note: "Cha Eun-woo also leads our Most Followed K-Drama Actors ranking.", link: "/top-10-most-followed-kdrama-actors-on-instagram" },
                { cat: "K-Pop Records", q: "Which BLACKPINK member made Billboard Hot 100 history alongside Bruno Mars with 'APT.'?", o: ["Rosé", "Jisoo", "Lisa", "Jennie"], a: 0, note: "Rosé's 'APT.' shattered records for female K-pop soloists.", link: "/article/BLACKPINK-Ros%C3%A9-History-Billboard-Top-3" },
                { cat: "Idol Actress", q: "Former Miss A idol Bae Suzy starred as aspiring CEO Seo Dal-mi in which tech drama?", o: ["Start-Up", "Doona!", "Vagabond", "Anna"], a: 0, note: "Start-Up teamed Bae Suzy with Nam Joo-hyuk and Kim Seon-ho." },
                { cat: "Baeksang Winner", q: "2PM's Lee Jun-ho made history winning Baeksang Best Actor for which historical drama?", o: ["The Red Sleeve", "King the Land", "Good Manager", "Rain or Shine"], a: 0, note: "Lee Jun-ho became the first idol-actor to win the Baeksang TV Best Actor trophy." },
                { cat: "BTS History", q: "Which massive 2021 English single saw BTS break multiple Guinness World Records on YouTube?", o: ["Butter", "Dynamite", "Permission to Dance", "Boy With Luv"], a: 0, note: "Butter smashed premiere and 24-hour YouTube music video records.", link: "/BTS-ROCKS-AGAIN-BY-BREAKING-5-GUINESS-WORLD-RECORDS" },
                { cat: "Idol Actor", q: "ZE:A member Im Si-wan received rave reviews for which tense office survival classic?", o: ["Misaeng (Incomplete Life)", "My Mister", "Strangers from Hell", "Tracer"], a: 0, note: "Misaeng launched Im Si-wan as an A-list dramatic actor." },
                { cat: "Soloist & Actress", q: "IU delivered a career-defining performance as Lee Ji-an in which healing masterpiece?", o: ["My Mister", "Hotel Del Luna", "Moon Lovers", "Producer"], a: 0, note: "My Mister is widely praised as one of Korean television's finest dramas." },
                { cat: "Idol Actress", q: "Former Gugudan vocalist Kim Se-jeong won Best Couple awards for which Netflix hit?", o: ["Business Proposal", "The Uncanny Counter", "School 2017", "Today's Webtoon"], a: 0, note: "Kim Se-jeong charmed fans as Shin Ha-ri in Business Proposal." },
                { cat: "K-Pop Records", q: "BTS's milestone comeback album 'ARIRANG' shattered first-week sales records in which year?", o: ["2026", "2023", "2021", "2019"], a: 0, note: "Read full chart details in our ARIRANG comeback spotlight.", link: "/article/BTS-Smashes-First-Week-Sales-Record-With-ARIRANG-Comeback" }
            ],
            hard: [
                { cat: "Director Lore", q: "Which acclaimed screenwriter penned 'Goblin', 'Descendants of the Sun', AND 'The Glory'?", o: ["Kim Eun-sook", "Park Ji-eun", "Noh Hee-kyung", "Hong Sisters"], a: 0, note: "Kim Eun-sook is behind some of the biggest hits of the past two decades." },
                { cat: "2020 Classic", q: "In 'Flower of Evil', what is Baek Hee-sung's (Lee Joon-gi) hidden birth identity?", o: ["Do Hyun-soo", "Kim Moo-jin", "Jung Mi-sook", "Cha Ji-won"], a: 0, note: "Flower of Evil ranked #1 on our Best K-Dramas of 2020 list.", link: "/top-10-best-korean-dramas-of-2020" },
                { cat: "Time & Mystery", q: "In 'Signal', Lee Jae-han and Park Hae-young communicate across decades using what object?", o: ["A battery-less walkie-talkie", "An old cassette player", "A rotary payphone", "A vintage Polaroid camera"], a: 0, note: "Signal's mysterious radio transmissions at 11:23 PM sparked a crime-thriller benchmark." },
                { cat: "Medical Drama", q: "What is the name of the band formed by the five doctor friends in 'Hospital Playlist'?", o: ["Mido and Falasol", "Yulje Five", "99z Band", "Bong Salon"], a: 0, note: "The actors actually learned and recorded their own band tracks as Mido and Falasol!" },
                { cat: "Cast Reunion", q: "Lee Dong-wook and Yoo In-na reunited after 'Goblin' to play lawyer and actress leads in which rom-com?", o: ["Touch Your Heart", "Tale of the Nine Tailed", "Bad and Crazy", "Bubblegum"], a: 0, note: "Fans loved seeing their Goblin chemistry carry into Touch Your Heart." },
                { cat: "Webtoon Lore", q: "Which thriller starred Im Si-wan and Lee Dong-wook in the eerie Eden Residence boarding house?", o: ["Strangers from Hell", "Sweet Home", "All of Us Are Dead", "Hellbound"], a: 0, note: "Strangers from Hell (Hell Is Other People) adapted Kim Yong-ki's iconic Naver webtoon." },
                { cat: "OST Deep Cut", q: "Gaho's energizing anthem 'Start Over' became synonymous with which 2020 underdog drama?", o: ["Itaewon Class", "Start-Up", "Vincenzo", "Record of Youth"], a: 0, note: "Park Sae-ro-yi's DanBam journey made 'Start Over' an instant K-drama workout classic." },
                { cat: "2026 Thriller", q: "Kim Ji-won plays genius surgeon Gye Soo-jung in 'Doctor X: Age of the White Mafia' on which Korean network?", o: ["SBS", "JTBC", "KBS2", "MBC"], a: 0, note: "Doctor X aired on SBS alongside Netflix streaming.", link: "/article/best-korean-dramas-of-2026" }
            ]
        };

        var LABELS = ['A', 'B', 'C', 'D'];
        var BEST_KEY = 't2t_quiz_best_pct_v1';
        var PLAYED_KEY = 't2t_quiz_played_v1';

        var currentDeck = 'mixed';
        var qIndex = 0;
        var score = 0;
        var streak = 0;
        var bestStreak = 0;
        var answered = false;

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
        var restartBtn   = document.getElementById('quiz-restart-btn');
        var playAgainBtn = document.getElementById('quiz-play-again-btn');
        var shareBtn     = document.getElementById('quiz-share-btn');

        function trackEvent(name, label) {
            if (typeof window.gtag === 'function') {
                window.gtag('event', name, { event_category: 'quiz', event_label: label });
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

        function buildRandomRound(deckName) {
            var pool = [];
            if (deckName === 'mixed') {
                pool = [].concat(DECKS.kdrama2026, DECKS.classics, DECKS.kpop, DECKS.hard);
                pool = fisherYates(pool).slice(0, 10);
            } else {
                var raw = DECKS[deckName] || DECKS.kdrama2026;
                var take = Math.min(8, raw.length);
                pool = fisherYates(raw).slice(0, take);
            }
            return pool.map(function(item) {
                var pairs = item.o.map(function(txt, i) { return { txt: txt, correct: i === item.a }; });
                return {
                    cat: item.cat || 'K-Drama',
                    q: item.q,
                    o: fisherYates(pairs),
                    note: item.note,
                    link: item.link || ''
                };
            });
        }

        var deckQuestions = [];

        function startDeck(name) {
            currentDeck = name;
            deckQuestions = buildRandomRound(name);
            qIndex = 0;
            score = 0;
            streak = 0;
            bestStreak = 0;
            answered = false;
            stageEl.hidden = false;
            resultEl.hidden = true;
            streakEl.hidden = true;
            if (shareBtn) shareBtn.textContent = 'Copy Shareable Score';
            trackEvent('quiz_start', name);
            renderQuestion();
        }

        function showResults() {
            stageEl.hidden = true;
            resultEl.hidden = false;
            nextBtn.hidden = true;
            meterEl.style.width = '100%';
            progressEl.textContent = 'Completed ' + deckQuestions.length + ' Questions';

            var total = deckQuestions.length || 1;
            var pct = Math.round((score / total) * 100);
            var rank = 'Hallyu Rookie — Time for a K-Drama Binge!';
            var summary = 'Every great fan starts somewhere—check out our Top 10 watchlists below and try another random set!';
            if (pct >= 90) {
                rank = 'Baeksang Grand Daesang Winner!';
                summary = 'Flawless instincts! Your K-Drama & K-Pop radar is unstoppable.';
            } else if (pct >= 70) {
                rank = 'Main Lead Energy!';
                summary = 'Impressive knowledge—you know both timeless hits and upcoming schedules.';
            } else if (pct >= 50) {
                rank = 'Certified Binge-Watcher!';
                summary = 'Solid run! Play another randomized deck to push for a clean sweep.';
            }

            var prevBest = 0, played = 0;
            try {
                prevBest = parseInt(localStorage.getItem(BEST_KEY) || '0', 10) || 0;
                played = (parseInt(localStorage.getItem(PLAYED_KEY) || '0', 10) || 0) + 1;
                if (pct > prevBest) {
                    prevBest = pct;
                    localStorage.setItem(BEST_KEY, String(prevBest));
                }
                localStorage.setItem(PLAYED_KEY, String(played));
            } catch (e) {}

            document.getElementById('quiz-final-score').textContent = score + '/' + total;
            document.getElementById('quiz-final-pct').textContent = pct + '%';
            document.getElementById('quiz-final-rank').textContent = rank;
            document.getElementById('quiz-final-summary').textContent = summary;
            document.getElementById('quiz-res-streak').textContent = String(bestStreak);
            document.getElementById('quiz-res-best').textContent = prevBest + '%';
            document.getElementById('quiz-res-played').textContent = String(played);
            topicTagEl.textContent = 'Final Result';

            trackEvent('quiz_complete', currentDeck + ':' + score + '/' + total);
        }

        function renderQuestion() {
            answered = false;
            fbEl.hidden = true;
            fbEl.innerHTML = '';
            nextBtn.hidden = true;
            optsEl.innerHTML = '';

            if (qIndex >= deckQuestions.length) {
                showResults();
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
                    var allBtns = optsEl.querySelectorAll('button');
                    allBtns.forEach(function(b, bi) {
                        b.disabled = true;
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

                    if (streak >= 2) {
                        streakEl.textContent = streak + ' Streak';
                        streakEl.hidden = false;
                    } else {
                        streakEl.hidden = true;
                    }

                    scoreEl.textContent = 'Score: ' + score + ' / ' + total;
                    meterEl.style.width = Math.round(((qIndex + 1) / total) * 100) + '%';

                    var extra = item.link ? ' <a href="' + bp + item.link + '">Read guide &rarr;</a>' : '';
                    fbEl.innerHTML = (opt.correct ? '<strong>Correct!</strong> ' : '<strong>Not quite!</strong> ') + item.note + extra;
                    fbEl.hidden = false;
                    nextBtn.textContent = (qIndex + 1 < total) ? 'Next Question →' : 'See Final Score →';
                    nextBtn.hidden = false;
                });
                optsEl.appendChild(btn);
            });
        }

        nextBtn.addEventListener('click', function() {
            qIndex++;
            renderQuestion();
        });
        restartBtn.addEventListener('click', function() {
            startDeck(currentDeck);
        });
        if (playAgainBtn) {
            playAgainBtn.addEventListener('click', function() {
                startDeck(currentDeck);
            });
        }
        if (shareBtn) {
            shareBtn.addEventListener('click', function() {
                var total = deckQuestions.length || 1;
                var pct = Math.round((score / total) * 100);
                var msg = 'I scored ' + score + '/' + total + ' (' + pct + '%) on the Top2Ten Asia K-Drama & K-Pop Quiz! Try a random set: https://www.top2tenasia.xyz/quiz';
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(msg).then(function() {
                        shareBtn.textContent = 'Copied! ✓';
                        setTimeout(function() { shareBtn.textContent = 'Copy Shareable Score'; }, 2400);
                    });
                } else {
                    window.prompt('Copy your score to share:', msg);
                }
            });
        }
        startDeck(INITIAL_DECK);
    })();
    </script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/jquery.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/browser.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/breakpoints.min.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/util.js" defer></script>
    <script src="<?php echo htmlspecialchars($bp); ?>/article/assets/js/main.js" defer></script>
</body>
</html>
