
<?php
if (!function_exists('base_path')) {
    require_once __DIR__ . '/../includes/config.php';
}

require_once __DIR__ . '/../includes/theme-config.php';

$bp = rtrim(base_path(), '/');

$home_url = ($bp === '' || $bp === '/')
    ? '/'
    : $bp . '/';

$url = function ($path = '') use ($bp) {
    $path = ltrim($path, '/');
    return ($bp === '' ? '' : $bp) . '/' . $path;
};

$cur_path = strtolower(
    preg_replace(
        '#\.php$#i',
        '',
        trim(
            (string) parse_url(
                $_SERVER['REQUEST_URI'] ?? '',
                PHP_URL_PATH
            ),
            '/'
        )
    )
);

if ($bp !== '') {
    $bp_trim = strtolower(trim($bp, '/'));

    if (
        $bp_trim !== '' &&
        strpos($cur_path, $bp_trim) === 0
    ) {
        $cur_path = ltrim(
            substr($cur_path, strlen($bp_trim)),
            '/'
        );
    }
}

$e = function ($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};
?>

<?php if (t2t_is_season_active('christmas_newyear')) : ?>
<script>
document.body && document.body.classList.add('theme-winter-festive');
</script>
<?php endif; ?>

<?php include __DIR__ . '/../includes/site-loader.php'; ?>

<div id="t2t-read-progress" aria-hidden="true"></div>

<header id="header">

    <div class="site-brand">
        <a href="<?php echo $e($home_url); ?>" class="site-brand-link">
            <img
                src="<?php echo $e($url('assets/top2ten-cat-icon.png')); ?>"
                alt=""
                class="site-brand-badge"
                width="32"
                height="32"
            />
            <span class="site-brand-text">
                Top2Ten <em>Asia</em>
            </span>
        </a>
    </div>

    <nav class="links" aria-label="Primary navigation">
        <ul>
            <li>
                <a href="<?php echo $e($home_url); ?>"
                   class="<?php echo ($cur_path === '' || $cur_path === 'index') ? 'is-current' : ''; ?>">
                    Latest
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('trending')); ?>"
                   class="<?php echo $cur_path === 'trending' ? 'is-current' : ''; ?>">
                    Trending
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('top-10-lists')); ?>"
                   class="<?php echo ($cur_path === 'top-10-lists' || $cur_path === 'top10') ? 'is-current' : ''; ?>">
                    Top 10 Lists
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('category-kdrama')); ?>"
                   class="<?php echo $cur_path === 'category-kdrama' ? 'is-current' : ''; ?>">
                    K-Drama
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('quiz')); ?>"
                   class="<?php echo strpos($cur_path, 'quiz') !== false ? 'is-current' : ''; ?>">
                    Quiz
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('watchlist')); ?>"
                   class="<?php echo $cur_path === 'watchlist' ? 'is-current' : ''; ?>">
                    Watchlist
                </a>
            </li>
        </ul>
    </nav>

    <nav class="main" aria-label="Utility navigation">
        <ul>
            <li class="search">
                <a
                    class="header-search-btn"
                    href="#search"
                    aria-label="Search articles"
                    title="Search Top2Ten Asia"
                >
                    <svg
                        class="ui-svg-icon"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <circle cx="11" cy="11" r="7.5"/>
                        <line x1="20.5" y1="20.5" x2="16.4" y2="16.4"/>
                    </svg>
                </a>

                <form
                    id="search"
                    method="get"
                    action="<?php echo $e($url('search')); ?>"
                >
                    <input
                        type="text"
                        name="q"
                        placeholder="Search dramas, actors, K-pop..."
                        aria-label="Search Top2Ten Asia"
                        autocomplete="off"
                    />
                </form>
            </li>

            <?php include __DIR__ . '/../includes/dark-mode-toggle.php'; ?>

            <li class="menu">
                <a
                    class="header-menu-btn"
                    href="#menu"
                    aria-label="Open menu"
                    title="Menu"
                >
                    <svg
                        class="ui-svg-icon"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.2"
                        stroke-linecap="round"
                        aria-hidden="true"
                    >
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </a>
            </li>
        </ul>
    </nav>

    <?php include __DIR__ . '/../includes/seasonal-lights.php'; ?>

</header>

<nav class="mobile-topic-ribbon" aria-label="Quick topics">

    <a href="<?php echo $e($home_url); ?>"
       class="<?php echo ($cur_path === '' || $cur_path === 'index') ? 'is-current' : ''; ?>">
        Latest
    </a>

    <a href="<?php echo $e($url('trending')); ?>"
       class="<?php echo $cur_path === 'trending' ? 'is-current' : ''; ?>">
        Trending
    </a>

    <a href="<?php echo $e($url('category-kdrama')); ?>"
       class="<?php echo $cur_path === 'category-kdrama' ? 'is-current' : ''; ?>">
        K-Drama
    </a>

    <a href="<?php echo $e($url('top-10-lists')); ?>"
       class="<?php echo $cur_path === 'top-10-lists' ? 'is-current' : ''; ?>">
        Top 10
    </a>

    <a href="<?php echo $e($url('quiz')); ?>"
       class="<?php echo strpos($cur_path, 'quiz') !== false ? 'is-current' : ''; ?>">
        Quiz
    </a>

    <a href="<?php echo $e($url('watchlist')); ?>"
       class="<?php echo $cur_path === 'watchlist' ? 'is-current' : ''; ?>">
        Watchlist
    </a>

    <a href="<?php echo $e($url('search')); ?>"
       class="<?php echo $cur_path === 'search' ? 'is-current' : ''; ?>">
        Search
    </a>

</nav>

<!-- Mobile Menu -->

<section id="menu" aria-label="Mobile menu">

    <a href="#menu" class="menu-close" aria-label="Close menu">
        <svg
            class="ui-svg-icon"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.2"
            stroke-linecap="round"
            aria-hidden="true"
        >
            <line x1="18" y1="6" x2="6" y2="18"/>
            <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
    </a>

    <div class="menu-brand-header">

        <img
            src="<?php echo $e($url('assets/top2ten-cat-icon.png')); ?>"
            alt="Top2Ten Asia"
            width="44"
            height="44"
        />

        <div>
            <strong>Top2Ten Asia</strong>
            <span>K-Drama &bull; K-Pop &bull; Fun</span>
        </div>

    </div>

    <!-- Search -->

    <section>
        <form
            class="search header-drawer-search"
            method="get"
            action="<?php echo $e($url('search')); ?>"
        >
            <input
                type="text"
                name="q"
                placeholder="Search K-dramas, actors, K-pop..."
                aria-label="Search articles"
            />
        </form>
    </section>

    <!-- Links -->

    <section>
        <ul class="links">

            <li>
                <a href="<?php echo $e($home_url); ?>">
                    Latest Stories
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('trending')); ?>">
                    Trending
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('top-10-lists')); ?>">
                    Top 10 Lists
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('category-kdrama')); ?>">
                    K-Drama Hub
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('popular')); ?>">
                    Most Popular
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('quiz')); ?>">
                    K-Drama Quiz
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('watchlist')); ?>">
                    My Watchlist
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('about-us')); ?>">
                    About Us
                </a>
            </li>

            <li>
                <a href="<?php echo $e($url('contact-us')); ?>">
                    Contact Us
                </a>
            </li>

        </ul>
    </section>

</section>

<script>
(function () {

    'use strict';

    // Reading progress bar

    var bar = document.getElementById('t2t-read-progress');

    if (bar) {

        function sync() {

            var h = document.documentElement.scrollHeight - window.innerHeight;

            var pct = h > 100
                ? Math.min(
                    100,
                    Math.max(
                        0,
                        ((window.scrollY || window.pageYOffset || 0) / h) * 100
                    )
                )
                : 0;

            bar.style.width = pct.toFixed(1) + '%';
        }

        window.addEventListener('scroll', sync, {
            passive: true
        });

        window.addEventListener('resize', sync);

        sync();
    }

    // Search history

    window.t2tSaveSearchTerm = function (q) {

        var term = String(q || '').trim();

        if (!term || term.length > 60) {
            return;
        }

        try {

            var key = 't2t_search_history_v1';

            var list = JSON.parse(
                localStorage.getItem(key) || '[]'
            );

            if (!Array.isArray(list)) {
                list = [];
            }

            list = list.filter(function (x) {
                return String(x).toLowerCase() !== term.toLowerCase();
            });

            list.unshift(term);

            if (list.length > 8) {
                list = list.slice(0, 8);
            }

            localStorage.setItem(key, JSON.stringify(list));

        } catch (e) {
            // Local storage may be unavailable.
        }
    };

    document.addEventListener('submit', function (e) {

        var form = e.target;

        if (!form || !form.querySelector) {
            return;
        }

        var inp = form.querySelector('input[name="q"]');

        if (inp && inp.value) {
            window.t2tSaveSearchTerm(inp.value);
        }

    });

})();
</script>
