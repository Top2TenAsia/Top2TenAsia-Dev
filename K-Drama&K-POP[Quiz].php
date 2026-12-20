<?php
require_once __DIR__ . '/includes/content-index.php';

$bp = t2t_bp();
$allowed_decks = array('daily', 'mixed', 'kdrama2026', 'revenge', 'classics', 'kpop', 'hard');
$req_deck = isset($_GET['deck']) ? strtolower(trim((string) $_GET['deck'])) : 'mixed';
$initial_deck = in_array($req_deck, $allowed_decks, true) ? $req_deck : 'mixed';
$canonical_url = site_url('/quiz');
$page_title    = 'K-Drama & K-Pop Interactive Quiz Hub | Top2Ten Asia';
$page_desc     = 'Play 64+ randomized K-Drama and K-Pop quiz questions across Today\'s 5-Q Daily Sprint, 2026–2027 hits, Revenge Thrillers, Classics, OSTs, and K-Pop Idols.';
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
    <link rel="stylesheet" href="<?php echo htmlspecialchars($bp); ?>/article/assets/css/main.css?v=20261232" />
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
                    <span class="ed-eyebrow">64+ Question Bank &bull; Unseen-First Smart Shuffle</span>
                    <span class="quiz-day-streak-badge" id="quiz-day-streak" hidden>0-Day Streak</span>
                </div>
                <h1>K-Drama &amp; K-Pop Quiz Arena</h1>
                <p class="home-masthead-sub">Take today&rsquo;s 60-second Daily Sprint or challenge yourself across 2026&ndash;2027 hits, revenge thrillers, classic OSTs, and K-pop idols turned top actors.</p>
                <div class="quiz-hub-tabs" role="navigation" aria-label="Choose a quiz category">
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=daily" class="home-pill<?php echo $initial_deck === 'daily' ? ' is-active' : ''; ?>">Daily Sprint (5 Qs)</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=mixed" class="home-pill<?php echo $initial_deck === 'mixed' ? ' is-active' : ''; ?>">Random Mix (10 Qs)</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=kdrama2026" class="home-pill<?php echo $initial_deck === 'kdrama2026' ? ' is-active' : ''; ?>">2026&ndash;2027 Hits</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=revenge" class="home-pill<?php echo $initial_deck === 'revenge' ? ' is-active' : ''; ?>">Revenge Thrillers</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=classics" class="home-pill<?php echo $initial_deck === 'classics' ? ' is-active' : ''; ?>">Classics &amp; OSTs</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=kpop" class="home-pill<?php echo $initial_deck === 'kpop' ? ' is-active' : ''; ?>">K-Pop Idols</a>
                    <a href="<?php echo htmlspecialchars($bp); ?>/quiz?deck=hard" class="home-pill<?php echo $initial_deck === 'hard' ? ' is-active' : ''; ?>">Superfan Mode</a>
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
                            <button type="button" class="ed-btn-outline" id="quiz-restart-btn">New Unseen Questions</button>
                        </div>
                    </div>

                    <div class="quiz-complete-card" id="quiz-result-card" hidden>
                        <div class="quiz-result-ring">
                            <strong id="quiz-final-score">10/10</strong>
                            <span id="quiz-final-pct">100%</span>
                        </div>
                        <span class="ed-eyebrow" id="quiz-complete-eyebrow">Quiz Complete</span>
                        <h2 id="quiz-final-rank">Baeksang Grand Daesang!</h2>
                        <p id="quiz-final-summary" class="quiz-final-summary"></p>
                        <div class="quiz-result-stats">
                            <div><strong id="quiz-res-streak">0</strong><span>Best Streak</span></div>
                            <div><strong id="quiz-res-best">0%</strong><span>Personal Best</span></div>
                            <div><strong id="quiz-res-played">1</strong><span>Quizzes Played</span></div>
                        </div>
                        <div class="quiz-result-actions">
                            <button type="button" class="ed-btn-primary" id="quiz-play-again-btn">Play New Unseen Set</button>
                            <button type="button" class="ed-btn-outline" id="quiz-share-btn">Copy Shareable Score</button>
                        </div>

                        <div class="quiz-next-decks-wrap" id="quiz-next-decks">
                            <h3 class="quiz-next-decks-title">Keep Playing &mdash; Try Another Category</h3>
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

    <script>
    (function() {
        var bp = <?php echo json_encode($bp); ?>;
        var INITIAL_DECK = <?php echo json_encode($initial_deck); ?>;

        var DECK_META = [
            { id: 'daily',      title: 'Today\'s Daily Sprint',   sub: '5 quick questions refreshed daily' },
            { id: 'kdrama2026', title: '2026–2027 Hits',          sub: 'Doctor X, Agent Kim, Solo Leveling' },
            { id: 'revenge',    title: 'Revenge & Thrillers',     sub: 'The Glory, Taxi Driver, Vincenzo' },
            { id: 'classics',   title: 'Classics & OSTs',         sub: 'Queen of Tears, Goblin, Reply 1988' },
            { id: 'kpop',       title: 'K-Pop Idols & Actors',    sub: 'BTS ARIRANG, Rosé, Cha Eun-woo' },
            { id: 'hard',       title: 'Superfan Challenge',      sub: 'Deep trivia for hardcore fans' }
        ];

        var DECKS = {
            kdrama2026: [
                { id: "k26_1", cat: "2026 K-Drama", q: "Which actress headlines 'Doctor X: Age of the White Mafia' as genius surgeon Gye Soo-jung?", o: ["Kim Ji-won", "Han So-hee", "Park Bo-young", "Shin Min-a"], a: 0, note: "Kim Ji-won leads Doctor X alongside Lee Jung-eun.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "k26_2", cat: "2026 K-Drama", q: "IU and Byeon Woo-seok star together in which 2026 modern constitutional-monarchy romance?", o: ["Perfect Crown", "The Wonderfools", "Between Steps", "Merry Berry Love"], a: 0, note: "Perfect Crown pairs IU and Byeon Woo-seok on Disney+ and MBC." },
                { id: "k26_3", cat: "2027 Webtoon", q: "Who portrays Sung Jin-woo in Netflix's live-action webtoon adaptation 'Solo Leveling'?", o: ["Byeon Woo-seok", "Song Kang", "Lee Jae-wook", "Cha Eun-woo"], a: 0, note: "Byeon Woo-seok leads the 2027 Solo Leveling live-action series.", link: "/article/Upcoming-Webtoon-Based-K-Dramas-2027" },
                { id: "k26_4", cat: "2026 Action", q: "So Ji-sub leads which gritty 2026 adaptation also known as 'Agent Kim Reactivated' / 'Manager Kim'?", o: ["Manager Kim", "Weak Hero 3", "Vagabond 2", "The Fiery Priest 3"], a: 0, note: "So Ji-sub stars as former North Korean black-ops operative Manager Kim.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_5", cat: "2026 K-Drama", q: "Which 2026 period espionage romance pairs Kim Yoo-jung with GOT7's Park Jin-young?", o: ["100 Days of Deception", "The Remarried Empress", "kiDnap GAME", "The Perfect Lie"], a: 0, note: "100 Days of Deception leads our Best Korean Dramas of 2026 list.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_6", cat: "2026 Action", q: "Woo Do-hwan and Lee Sang-yi return in which hit Netflix action crime sequel?", o: ["Bloodhounds Season 2", "Vagabond 2", "Taxi Driver 4", "Weak Hero 3"], a: 0, note: "Bloodhounds Season 2 premiered on Netflix in 2026." },
                { id: "k26_7", cat: "2026 Thriller", q: "Which pan-Asian thriller stars Lee Joon-gi alongside Japanese actor Sakaguchi Kentaro?", o: ["kiDnap GAME", "Dead-End Job", "The Perfect Lie", "Final Table"], a: 0, note: "kiDnap GAME brings Lee Joon-gi into a high-tension cross-border thriller.", link: "/article/Lee-Joon-Gi-New-Drama-Kidnap-Game" },
                { id: "k26_8", cat: "2026 Comedy", q: "Park Eun-bin and Cha Eun-woo headline which superhero comedy action drama?", o: ["The Wonderfools", "The Remarried Empress", "Love in Disguise", "Your Personal Taxi"], a: 0, note: "The Wonderfools follows quirky small-town neighbors who suddenly gain powers." },
                { id: "k26_9", cat: "2027 Webtoon", q: "Which beloved Naver romance webtoon adaptation pairs Kim So-hyun with Song Kang again?", o: ["White Scandal", "Love Alarm 3", "Romance 101", "High School Queen"], a: 0, note: "Keep track of all 9 upcoming 2027 webtoon K-dramas in our calendar.", link: "/article/Upcoming-Webtoon-Based-K-Dramas-2027" },
                { id: "k26_10", cat: "2026 Fantasy", q: "Shin Min-a, Joo Ji-hoon, Lee Jong-suk, and Lee Se-young star in which lavish fantasy webtoon adaptation?", o: ["The Remarried Empress", "Iseop's Romance", "Flowers Are Bait", "Perfect Crown"], a: 0, note: "The Remarried Empress boasts one of the most stacked fantasy casts in K-drama." },
                { id: "k26_11", cat: "2026 Rom-Com", q: "Kim Seon-ho and Go Youn-jung pair up in which Hong Sisters Netflix rom-com about an interpreter and a star?", o: ["Can This Love Be Translated?", "Boyfriend on Demand", "No Tail to Tell", "The Art of Sarah"], a: 0, note: "Kim Seon-ho plays multilingual interpreter Joo Ho-jin opposite Go Youn-jung.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_12", cat: "2026 Rom-Com", q: "BLACKPINK's Jisoo and Seo In-guk star together in which virtual-dating Netflix series?", o: ["Boyfriend on Demand", "Undercover Miss Hong", "Siren's Kiss", "The Judge Returns"], a: 0, note: "Boyfriend on Demand mixes webtoon producer burnouts with virtual romance.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_13", cat: "2026 Mystery", q: "Shin Hye-sun headlines which Netflix luxury-fraud mystery thriller as enigmatic brand director Sarah Kim?", o: ["The Art of Sarah", "Honor", "Bloody Flower", "Phantom Lawyer"], a: 0, note: "The Art of Sarah topped Netflix charts with sharp identity-fraud twists.", link: "/article/best-korean-dramas-of-2026" },
                { id: "k26_14", cat: "2026 Comedy", q: "Park Shin-hye goes undercover as a 20-year-old rookie employee to expose fraud in which 2026 hit?", o: ["Undercover Miss Hong", "Miss Night and Day", "Law and the City", "Cashero"], a: 0, note: "Undercover Miss Hong blended sharp retro comedy with corporate mystery.", link: "/article/best-korean-dramas-of-2026" }
            ],
            revenge: [
                { id: "rev_1", cat: "Revenge Classic", q: "In 'The Glory', what hobby does Moon Dong-eun master to get close to her bully's husband?", o: ["Go (Baduk)", "Chess", "Fencing", "Kendo"], a: 0, note: "Moon Dong-eun uses quiet games of Baduk to enter Ha Do-yeong's orbit.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_2", cat: "Vigilante Action", q: "What is the name of the secret vigilante company run by Kim Do-gi (Lee Je-hoon) in 'Taxi Driver'?", o: ["Rainbow Taxi", "Gold Star Cabs", "Midnight Drivers", "Blackbird Dispatch"], a: 0, note: "Rainbow Taxi takes cases where the law fails victims.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_3", cat: "Time-Slip Karma", q: "How many years back in time does Kang Ji-won travel in 'Marry My Husband'?", o: ["10 years", "3 years", "5 years", "20 years"], a: 0, note: "Park Min-young wakes up in 2013 with full memories of the betrayal ahead.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_4", cat: "Dark Anti-Hero", q: "What was Vincenzo Cassano's (Song Joong-ki) profession in Italy before arriving in Seoul?", o: ["Mafia Consigliere Lawyer", "Interpol Agent", "Opera Conductor", "Luxury Wine Broker"], a: 0, note: "Vincenzo returns to retrieve hidden gold beneath Geumga Plaza.", link: "/top-10-best-korean-dramas-on-netflix" },
                { id: "rev_5", cat: "Noir Payback", q: "In Netflix's 'My Name', Han So-hee's Yoon Ji-woo goes undercover inside which police unit?", o: ["Narcotics Unit", "Cyber Crimes", "Traffic Patrol", "Internal Affairs"], a: 0, note: "Using the alias Oh Hye-jin, Ji-woo hunts her father's killer from inside the station.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_6", cat: "Chaebol Takeover", q: "In 'Reborn Rich', Song Joong-ki's character is reborn as the youngest grandson of which conglomerate?", o: ["Soonyang Group", "Babel Group", "Queens Group", "Jangga Co."], a: 0, note: "Armed with future market knowledge, Jin Do-joon buys out Soonyang step by step.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_7", cat: "Makjang Thriller", q: "What is the name of the ultra-luxury 100-story apartment building in 'The Penthouse'?", o: ["Hera Palace", "Sky Castle", "Cheongdam Tower", "Royal Crown"], a: 0, note: "Hera Palace hosts three wild seasons of high-society secrets and payback.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_8", cat: "Psychological Thriller", q: "In 'Dear X', Kim Yoo-jung plays toxic A-list actress Baek Ah-jin hiding sociopathic manipulation beneath what?", o: ["A dazzling angel smile", "A twin sister's passport", "A disguise agency", "A mask in court"], a: 0, note: "Dear X showcased Kim Yoo-jung's chilling anti-heroine transformation.", link: "/article/Must-Watch-K-Dramas-Starring-Kim-Yoo-Jung" },
                { id: "rev_9", cat: "Legal Action", q: "Lee Joon-gi plays ex-gangster turned courtroom brawler Bong Sang-pil in which 2018 tvN hit?", o: ["Lawless Lawyer", "Again My Life", "Why Her?", "Doctor Lawyer"], a: 0, note: "Bong Sang-pil pairs street fights with crisp legal traps.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "rev_10", cat: "Underdog Comeback", q: "What is the name of Park Sae-ro-yi's pub in 'Itaewon Class'?", o: ["DanBam", "Honey Night", "Seoul Tavern", "Red Lantern"], a: 0, note: "DanBam grows from a struggling street pub into an industry powerhouse.", link: "/article/best-webtoon-based-k-dramas-of-all-time" }
            ],
            classics: [
                { id: "cls_1", cat: "Revenge Drama", q: "Which revenge thriller starring Song Hye-kyo follows Moon Dong-eun's years-long plan against her bullies?", o: ["The Glory", "My Name", "Reborn Rich", "Taxi Driver"], a: 0, note: "The Glory became a global Netflix phenomenon.", link: "/article/best-revenge-kdramas-like-the-glory" },
                { id: "cls_2", cat: "Classic Romance", q: "In 'Crash Landing on You', Captain Ri Jeong-hyeok is played by which actor?", o: ["Hyun Bin", "Gong Yoo", "Lee Min-ho", "Park Seo-joon"], a: 0, note: "Hyun Bin and co-star Son Ye-jin later married in real life in 2022!" },
                { id: "cls_3", cat: "Webtoon Rom-Com", q: "Which office rom-com starring Ahn Hyo-seop and Kim Se-jeong began as a hit Kakao webtoon?", o: ["Business Proposal", "What's Wrong with Secretary Kim", "Her Private Life", "King the Land"], a: 0, note: "A Business Proposal became one of Netflix's most rewatched rom-coms.", link: "/article/best-webtoon-based-k-dramas-of-all-time" },
                { id: "cls_4", cat: "Iconic OST", q: "Chanyeol and Punch's massive duet 'Stay With Me' belongs to which 2016 fantasy drama?", o: ["Goblin (Guardian)", "Moon Lovers", "Legend of the Blue Sea", "Signal"], a: 0, note: "'Stay With Me' leads our Top 10 Most Viewed K-Drama OSTs on YouTube.", link: "/Top-10-Most-Viewed-K-Drama-OSTs-On-Youtube" },
                { id: "cls_5", cat: "Historical Hit", q: "Park Bo-gum and Kim Yoo-jung starred together in which 2016 palace romance?", o: ["Love in the Moonlight", "Hwarang", "Mr. Queen", "The Red Sleeve"], a: 0, note: "Love in the Moonlight ranked near the top of our Best K-Dramas of 2016.", link: "/top-10-best-korean-drama-of-2016" },
                { id: "cls_6", cat: "Slice of Life", q: "Which warm 1988 Seoul neighborhood series won fans' hearts with Duk-sun and her four friends?", o: ["Reply 1988", "Hospital Playlist", "Twenty Five Twenty One", "Our Blues"], a: 0, note: "Reply 1988 remains the gold standard for heartwarming slice-of-life K-dramas." },
                { id: "cls_7", cat: "2024 Hit", q: "Kim Ji-won and Kim Soo-hyun played estranged married chaebol couple Hong Hae-in & Baek Hyun-woo in which smash hit?", o: ["Queen of Tears", "My Liberation Notes", "Lovestruck in the City", "Arthdal Chronicles"], a: 0, note: "Queen of Tears became tvN's highest-rated drama of all time.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "cls_8", cat: "Time-Slip Romance", q: "Which 2024 sleeper-hit time-travel romance starred Byeon Woo-seok as idol Ryu Sun-jae and Kim Hye-yoon as Im Sol?", o: ["Lovely Runner", "Twinkling Watermelon", "A Time Called You", "18 Again"], a: 0, note: "Lovely Runner sparked a global Eclipse / Sudden Shower soundtrack craze." },
                { id: "cls_9", cat: "Action Classic", q: "Ji Chang-wook plays stealth night courier Seo Jung-hoo alongside Park Min-young in which beloved action thriller?", o: ["Healer", "The K2", "City Hunter", "Vagabond"], a: 0, note: "Healer tops our Best Action K-Dramas ranking for romance + choreography.", link: "/top-10-best-action-korean-dramas" },
                { id: "cls_10", cat: "Classic OST", q: "Which hit drama featured Ailee's emotional ballad 'I Will Go to You Like the First Snow'?", o: ["Goblin", "Descendants of the Sun", "My Love from the Star", "Hotel Del Luna"], a: 0, note: "Ailee's Goblin OST topped Gaon yearly charts and remains iconic." },
                { id: "cls_11", cat: "Kim Ji-won", q: "In 'My Liberation Notes', Kim Ji-won's exhausted character Yeom Mi-jeong famously asks Son Suk-ku's Mr. Gu to do what?", o: ["Worship me", "Drive me to Seoul", "Never speak again", "Find my sister"], a: 0, note: "My Liberation Notes ranks #2 in our Kim Ji-won K-drama ranking.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "cls_12", cat: "Military Romance", q: "Kim Ji-won and Jin Goo played star-crossed army doctors/soldiers Yoon Myung-ju and Seo Dae-young in which 2016 hit?", o: ["Descendants of the Sun", "Fight for My Way", "The King: Eternal Monarch", "Mr. Sunshine"], a: 0, note: "The Goo-Won couple sparked global Second Lead Syndrome.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "cls_13", cat: "Friends to Lovers", q: "Park Seo-joon plays MMA hopeful Ko Dong-man opposite Kim Ji-won's aspiring announcer Choi Ae-ra in which rom-com?", o: ["Fight for My Way", "She Was Pretty", "Hwarang", "Record of Youth"], a: 0, note: "Choi Ae-ra's 'aegyo' rant remains one of K-drama's funniest scenes.", link: "/top-10-best-rom-com-k-dramas" },
                { id: "cls_14", cat: "Fantasy Classic", q: "In 'Hotel Del Luna', who plays the sharp-tongued, lavishly dressed ghostly hotel owner Jang Man-wol?", o: ["IU", "Bae Suzy", "Park Shin-hye", "Seo Yea-ji"], a: 0, note: "IU rocked dozens of unforgettable couture looks as Jang Man-wol." }
            ],
            kpop: [
                { id: "kp_1", cat: "Idol Actor", q: "Which GOT7 member earned Baeksang acclaim and headlines '100 Days of Deception'?", o: ["Park Jin-young", "BamBam", "Jackson Wang", "Yugyeom"], a: 0, note: "Park Jin-young is one of Korea's most respected idol-turned-actors.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" },
                { id: "kp_2", cat: "Instagram King", q: "ASTRO member Cha Eun-woo starred as Lee Su-ho in which webtoon adaptation?", o: ["True Beauty", "Weak Hero Class 1", "Reborn Rich", "Mouse"], a: 0, note: "Cha Eun-woo also leads our Most Followed K-Drama Actors ranking.", link: "/top-10-most-followed-kdrama-actors-on-instagram" },
                { id: "kp_3", cat: "K-Pop Records", q: "Which BLACKPINK member made Billboard Hot 100 history alongside Bruno Mars with 'APT.'?", o: ["Rosé", "Jisoo", "Lisa", "Jennie"], a: 0, note: "Rosé's 'APT.' shattered records for female K-pop soloists.", link: "/article/BLACKPINK-Ros%C3%A9-History-Billboard-Top-3" },
                { id: "kp_4", cat: "Idol Actress", q: "Former Miss A idol Bae Suzy starred as aspiring CEO Seo Dal-mi in which tech drama?", o: ["Start-Up", "Doona!", "Vagabond", "Anna"], a: 0, note: "Start-Up teamed Bae Suzy with Nam Joo-hyuk and Kim Seon-ho." },
                { id: "kp_5", cat: "Baeksang Winner", q: "2PM's Lee Jun-ho made history winning Baeksang Best Actor for which historical drama?", o: ["The Red Sleeve", "King the Land", "Good Manager", "Rain or Shine"], a: 0, note: "Lee Jun-ho became the first idol-actor to win the Baeksang TV Best Actor trophy." },
                { id: "kp_6", cat: "BTS History", q: "Which massive 2021 English single saw BTS break multiple Guinness World Records on YouTube?", o: ["Butter", "Dynamite", "Permission to Dance", "Boy With Luv"], a: 0, note: "Butter smashed premiere and 24-hour YouTube music video records.", link: "/BTS-ROCKS-AGAIN-BY-BREAKING-5-GUINESS-WORLD-RECORDS" },
                { id: "kp_7", cat: "Idol Actor", q: "ZE:A member Im Si-wan received rave reviews for which tense office survival classic?", o: ["Misaeng (Incomplete Life)", "My Mister", "Strangers from Hell", "Tracer"], a: 0, note: "Misaeng launched Im Si-wan as an A-list dramatic actor." },
                { id: "kp_8", cat: "Soloist & Actress", q: "IU delivered a career-defining performance as Lee Ji-an in which healing masterpiece?", o: ["My Mister", "Hotel Del Luna", "Moon Lovers", "Producer"], a: 0, note: "My Mister is widely praised as one of Korean television's finest dramas." },
                { id: "kp_9", cat: "Idol Actress", q: "Former Gugudan vocalist Kim Se-jeong won Best Couple awards for which Netflix hit?", o: ["Business Proposal", "The Uncanny Counter", "School 2017", "Today's Webtoon"], a: 0, note: "Kim Se-jeong charmed fans as Shin Ha-ri in Business Proposal." },
                { id: "kp_10", cat: "K-Pop Records", q: "BTS's milestone comeback album 'ARIRANG' shattered first-week sales records in which year?", o: ["2026", "2023", "2021", "2019"], a: 0, note: "Read full chart details in our ARIRANG comeback spotlight.", link: "/article/BTS-Smashes-First-Week-Sales-Record-With-ARIRANG-Comeback" },
                { id: "kp_11", cat: "Idol Actor", q: "EXO's Do Kyung-soo (D.O.) famously stunned audiences in the historical rom-com '100 Days My Prince' opposite whom?", o: ["Nam Ji-hyun", "Kim So-hyun", "Park Eun-bin", "Moon Ga-young"], a: 0, note: "100 Days My Prince became a massive cable tvN hit.", link: "/article/K-Pop-Idols-Who-Became-Top-K-Drama-Actors" },
                { id: "kp_12", cat: "Idol Actress", q: "Girls' Generation's Im Yoon-ah starred opposite 2PM's Lee Jun-ho in which charming 2023 hotel rom-com?", o: ["King the Land", "Big Mouth", "Hush", "The K2"], a: 0, note: "Two second-gen K-pop legends sparked global Netflix chart dominance." },
                { id: "kp_13", cat: "Idol Actor", q: "Former Wanna One star Park Ji-hoon won critical acclaim as quiet fighter Yeon Si-eun in which webtoon hit?", o: ["Weak Hero Class 1", "All of Us Are Dead", "Extracurricular", "D.P."], a: 0, note: "Weak Hero Class ranks among our Top Webtoon-Based K-Dramas Ever Made.", link: "/article/best-webtoon-based-k-dramas-of-all-time" },
                { id: "kp_14", cat: "Idol Actor", q: "ZE:A member Park Hyung-sik stole hearts as lovable gaming CEO Ahn Min-hyuk in which classic rom-com?", o: ["Strong Woman Do Bong-soon", "Doctor Slump", "Happiness", "Soundtrack #1"], a: 0, note: "Park Hyung-sik and Park Bo-young remain the ultimate 'Min-Min & Bong-Bong' couple." }
            ],
            hard: [
                { id: "hd_1", cat: "Director Lore", q: "Which acclaimed screenwriter penned 'Goblin', 'Descendants of the Sun', AND 'The Glory'?", o: ["Kim Eun-sook", "Park Ji-eun", "Noh Hee-kyung", "Hong Sisters"], a: 0, note: "Kim Eun-sook is behind some of the biggest hits of the past two decades." },
                { id: "hd_2", cat: "2020 Classic", q: "In 'Flower of Evil', what is Baek Hee-sung's (Lee Joon-gi) hidden birth identity?", o: ["Do Hyun-soo", "Kim Moo-jin", "Jung Mi-sook", "Cha Ji-won"], a: 0, note: "Flower of Evil ranked #1 on our Best K-Dramas of 2020 list.", link: "/top-10-best-korean-dramas-of-2020" },
                { id: "hd_3", cat: "Time & Mystery", q: "In 'Signal', Lee Jae-han and Park Hae-young communicate across decades using what object?", o: ["A battery-less walkie-talkie", "An old cassette player", "A rotary payphone", "A vintage Polaroid camera"], a: 0, note: "Signal's mysterious radio transmissions at 11:23 PM sparked a crime-thriller benchmark." },
                { id: "hd_4", cat: "Medical Drama", q: "What is the name of the band formed by the five doctor friends in 'Hospital Playlist'?", o: ["Mido and Falasol", "Yulje Five", "99z Band", "Bong Salon"], a: 0, note: "The actors actually learned and recorded their own band tracks as Mido and Falasol!" },
                { id: "hd_5", cat: "Cast Reunion", q: "Lee Dong-wook and Yoo In-na reunited after 'Goblin' to play lawyer and actress leads in which rom-com?", o: ["Touch Your Heart", "Tale of the Nine Tailed", "Bad and Crazy", "Bubblegum"], a: 0, note: "Fans loved seeing their Goblin chemistry carry into Touch Your Heart." },
                { id: "hd_6", cat: "Webtoon Lore", q: "Which thriller starred Im Si-wan and Lee Dong-wook in the eerie Eden Residence boarding house?", o: ["Strangers from Hell", "Sweet Home", "All of Us Are Dead", "Hellbound"], a: 0, note: "Strangers from Hell (Hell Is Other People) adapted Kim Yong-ki's iconic Naver webtoon." },
                { id: "hd_7", cat: "OST Deep Cut", q: "Gaho's energizing anthem 'Start Over' became synonymous with which 2020 underdog drama?", o: ["Itaewon Class", "Start-Up", "Vincenzo", "Record of Youth"], a: 0, note: "Park Sae-ro-yi's DanBam journey made 'Start Over' an instant K-drama workout classic." },
                { id: "hd_8", cat: "2026 Thriller", q: "Kim Ji-won plays genius surgeon Gye Soo-jung in 'Doctor X: Age of the White Mafia' on which Korean network?", o: ["SBS", "JTBC", "KBS2", "MBC"], a: 0, note: "Doctor X aired on SBS alongside Netflix streaming.", link: "/article/best-korean-dramas-of-2026" },
                { id: "hd_9", cat: "Writer Lore", q: "Which hit writer wrote 'Crash Landing on You', 'My Love from the Star', AND 'Queen of Tears'?", o: ["Park Ji-eun", "Kim Eun-hee", "Lee Woo-jung", "Park Hae-young"], a: 0, note: "Park Ji-eun owns multiple all-time Korean cable ratings records." },
                { id: "hd_10", cat: "Genre Mashup", q: "In 'Kingdom' (Netflix), what triggers the zombie outbreak in Joseon-era Korea?", o: ["The resurrection plant", "A cursed royal seal", "Tainted well water", "A meteorite"], a: 0, note: "Written by Signal's Kim Eun-hee, Kingdom fused zombie horror with palace politics." },
                { id: "hd_11", cat: "Early Kim Ji-won", q: "Kim Ji-won played Jeju traveler Kim Ji-ho opposite 'Agent Kim' star So Ji-sub in which 2014 web drama?", o: ["One Sunny Day", "Gap-dong", "Hidden Identity", "To the Beautiful You"], a: 0, note: "One Sunny Day ranks #11 in our complete 12-drama Kim Ji-won guide.", link: "/article/best-kim-ji-won-kdramas-ranked" },
                { id: "hd_12", cat: "Iconic Quote", q: "In 'Twenty-Five Twenty-One', what sport is Na Hee-do obsessed with mastering?", o: ["Fencing", "Swimming", "Archery", "Speed Skating"], a: 0, note: "Kim Tae-ri trained months in sabre fencing for her Baeksang-winning role." }
            ]
        };

        var LABELS = ['A', 'B', 'C', 'D'];
        var BEST_KEY = 't2t_quiz_best_pct_v1';
        var PLAYED_KEY = 't2t_quiz_played_v1';
        var SEEN_KEY = 't2t_quiz_seen_v2';
        var DAY_STREAK_KEY = 't2t_quiz_day_streak_v1';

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
        var dayStreakEl  = document.getElementById('quiz-day-streak');
        var stageEl      = document.getElementById('quiz-stage');
        var resultEl     = document.getElementById('quiz-result-card');
        var qEl          = document.getElementById('quiz-question');
        var optsEl       = document.getElementById('quiz-options');
        var fbEl         = document.getElementById('quiz-feedback');
        var nextBtn      = document.getElementById('quiz-next-btn');
        var restartBtn   = document.getElementById('quiz-restart-btn');
        var playAgainBtn = document.getElementById('quiz-play-again-btn');
        var shareBtn     = document.getElementById('quiz-share-btn');
        var nextDecksEl  = document.getElementById('quiz-next-decks-grid');
        var completeEyeEl= document.getElementById('quiz-complete-eyebrow');

        function trackEvent(name, label) {
            if (typeof window.gtag === 'function') {
                window.gtag('event', name, { event_category: 'quiz', event_label: label });
            }
        }

        function todayKey() {
            var d = new Date();
            var m = String(d.getMonth() + 1).padStart(2, '0');
            var day = String(d.getDate()).padStart(2, '0');
            return d.getFullYear() + '-' + m + '-' + day;
        }

        function updateDayStreakDisplay(completedToday) {
            if (!dayStreakEl) return;
            try {
                var raw = localStorage.getItem(DAY_STREAK_KEY);
                var data = raw ? JSON.parse(raw) : { count: 0, last: '' };
                var t = todayKey();
                if (completedToday && data.last !== t) {
                    var y = new Date();
                    y.setDate(y.getDate() - 1);
                    var yKey = y.getFullYear() + '-' + String(y.getMonth() + 1).padStart(2, '0') + '-' + String(y.getDate()).padStart(2, '0');
                    data.count = (data.last === yKey) ? (data.count + 1) : 1;
                    data.last = t;
                    localStorage.setItem(DAY_STREAK_KEY, JSON.stringify(data));
                }
                if (data.count >= 1) {
                    dayStreakEl.textContent = data.count + '-Day Streak';
                    dayStreakEl.hidden = false;
                }
            } catch (e) {}
        }

        function getSeenIds() {
            try {
                var raw = localStorage.getItem(SEEN_KEY);
                var arr = raw ? JSON.parse(raw) : [];
                return Array.isArray(arr) ? arr : [];
            } catch (e) { return []; }
        }

        function markSeen(id) {
            if (!id) return;
            try {
                var seen = getSeenIds();
                if (seen.indexOf(id) === -1) {
                    seen.push(id);
                    if (seen.length > 52) seen = seen.slice(seen.length - 52);
                    localStorage.setItem(SEEN_KEY, JSON.stringify(seen));
                }
            } catch (e) {}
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

        function seededRandom(seedStr) {
            var h = 2166136261;
            for (var i = 0; i < seedStr.length; i++) {
                h ^= seedStr.charCodeAt(i);
                h = Math.imul(h, 16777619);
            }
            return function() {
                h += 0x6D2B79F5;
                var t = Math.imul(h ^ (h >>> 15), 1 | h);
                t ^= t + Math.imul(t ^ (t >>> 7), 61 | t);
                return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
            };
        }

        function pickUnseenFirst(pool, take) {
            var seen = getSeenIds();
            var unseen = [];
            var old = [];
            pool.forEach(function(item) {
                if (seen.indexOf(item.id) === -1) unseen.push(item);
                else old.push(item);
            });
            var combined = fisherYates(unseen).concat(fisherYates(old));
            return combined.slice(0, take);
        }

        function buildRandomRound(deckName) {
            var allPool = [].concat(DECKS.kdrama2026, DECKS.revenge, DECKS.classics, DECKS.kpop, DECKS.hard);
            var selected = [];
            if (deckName === 'daily') {
                var rng = seededRandom('t2t-' + todayKey());
                var copy = allPool.slice();
                for (var i = copy.length - 1; i > 0; i--) {
                    var j = Math.floor(rng() * (i + 1));
                    var tmp = copy[i];
                    copy[i] = copy[j];
                    copy[j] = tmp;
                }
                selected = copy.slice(0, 5);
            } else if (deckName === 'mixed') {
                selected = pickUnseenFirst(allPool, 10);
            } else {
                var raw = DECKS[deckName] || DECKS.kdrama2026;
                selected = pickUnseenFirst(raw, Math.min(8, raw.length));
            }
            return selected.map(function(item) {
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
        }

        function renderNextDeckCards() {
            if (!nextDecksEl) return;
            nextDecksEl.innerHTML = '';
            var candidates = DECK_META.filter(function(d) { return d.id !== currentDeck; });
            var picks = fisherYates(candidates).slice(0, 3);
            picks.forEach(function(d) {
                var a = document.createElement('a');
                a.href = bp + '/quiz?deck=' + encodeURIComponent(d.id);
                a.className = 'quiz-next-deck-card';
                var st = document.createElement('strong');
                st.textContent = d.title;
                var sp = document.createElement('span');
                sp.textContent = d.sub;
                var go = document.createElement('em');
                go.textContent = 'Play Now →';
                a.appendChild(st);
                a.appendChild(sp);
                a.appendChild(go);
                a.addEventListener('click', function() {
                    trackEvent('quiz_next_deck_click', d.id);
                });
                nextDecksEl.appendChild(a);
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
            updateDayStreakDisplay(false);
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
            var summary = 'Every great fan starts somewhere—pick another category below or explore our Top 10 guides!';
            if (pct >= 90) {
                rank = 'Baeksang Grand Daesang Winner!';
                summary = 'Flawless instincts! Try another theme below to defend your streak.';
            } else if (pct >= 70) {
                rank = 'Main Lead Energy!';
                summary = 'Impressive knowledge—one more category round could push your record to 100%.';
            } else if (pct >= 50) {
                rank = 'Certified Binge-Watcher!';
                summary = 'Solid run! Play another category deck below—you get unseen questions first.';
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

            updateDayStreakDisplay(true);
            if (completeEyeEl) {
                completeEyeEl.textContent = (currentDeck === 'daily') ? ('Daily Sprint Complete • ' + todayKey()) : 'Quiz Complete';
            }

            document.getElementById('quiz-final-score').textContent = score + '/' + total;
            document.getElementById('quiz-final-pct').textContent = pct + '%';
            document.getElementById('quiz-final-rank').textContent = rank;
            document.getElementById('quiz-final-summary').textContent = summary;
            document.getElementById('quiz-res-streak').textContent = String(bestStreak);
            document.getElementById('quiz-res-best').textContent = prevBest + '%';
            document.getElementById('quiz-res-played').textContent = String(played);
            topicTagEl.textContent = 'Final Result';
            renderNextDeckCards();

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
                    markSeen(item.id);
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
                var msg = 'I scored ' + score + '/' + total + ' (' + pct + '%) on the Top2Ten Asia K-Drama & K-Pop Quiz! Try today\'s sprint: https://www.top2tenasia.xyz/quiz?deck=daily';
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
