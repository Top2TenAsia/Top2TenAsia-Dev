<?php
/**
 * Shared SSR editorial sidebar for Top 10 and long-form guide templates.
 */
if (!function_exists('t2t_read_json_articles')) {
    require_once __DIR__ . '/content-index.php';
}
$sb_bp = t2t_bp();
$sb_trending = t2t_get_trending_articles(6);
$sb_top10    = array_slice(t2t_read_json_articles('article/JSON/Top10List.json'), 0, 6);
$sb_req_norm = strtolower(preg_replace('#\.php$#i', '', trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/')));
?>
<section id="sidebar">
    <section class="ed-sidebar-section">
        <div class="ed-sidebar-hdr">
            <h2 class="sidebar-heading">Trending Now</h2>
            <a href="<?php echo htmlspecialchars($sb_bp . '/trending'); ?>" class="ed-sidebar-more">All &rarr;</a>
        </div>
        <ol class="ed-trending-list">
            <?php $rank = 0; foreach ($sb_trending as $tr) :
                $tHref = t2t_resolve_url($tr['link'] ?? '');
                $tNorm = strtolower(preg_replace('#\.php$#i', '', trim((string) parse_url($tHref, PHP_URL_PATH), '/')));
                if ($sb_req_norm !== '' && $tNorm === $sb_req_norm) continue;
                $rank++;
                $tImg  = t2t_resolve_url($tr['postImage'] ?? '');
            ?>
            <li class="ed-trending-row">
                <span class="ed-trending-num"><?php echo $rank; ?></span>
                <div class="ed-trending-text">
                    <span class="ed-trending-cat"><?php echo htmlspecialchars($tr['category'] ?? 'Trending'); ?></span>
                    <a href="<?php echo htmlspecialchars($tHref); ?>" class="ed-trending-title"><?php echo htmlspecialchars($tr['title'] ?? ''); ?></a>
                </div>
                <a href="<?php echo htmlspecialchars($tHref); ?>" class="ed-trending-thumb">
                    <img src="<?php echo htmlspecialchars($tImg); ?>" alt="<?php echo htmlspecialchars($tr['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                </a>
            </li>
            <?php if ($rank >= 5) break; endforeach; ?>
        </ol>
    </section>

    <section class="ed-sidebar-section">
        <div class="ed-sidebar-hdr">
            <h2 class="sidebar-heading">Must-Watch Top 10</h2>
            <a href="<?php echo htmlspecialchars($sb_bp . '/top-10-lists'); ?>" class="ed-sidebar-more">All &rarr;</a>
        </div>
        <ul class="posts">
            <?php foreach ($sb_top10 as $t10) :
                $pHref = t2t_resolve_url($t10['link'] ?? '');
                $pNorm = strtolower(preg_replace('#\.php$#i', '', trim((string) parse_url($pHref, PHP_URL_PATH), '/')));
                if ($sb_req_norm !== '' && $pNorm === $sb_req_norm) continue;
                $pImg  = t2t_resolve_url($t10['postImage'] ?? '');
                $pIso  = t2t_iso_date($t10['date'] ?? '');
            ?>
            <li>
                <article>
                    <header>
                        <h3><a href="<?php echo htmlspecialchars($pHref); ?>"><?php echo htmlspecialchars($t10['title'] ?? ''); ?></a></h3>
                        <time class="published"<?php echo $pIso ? ' datetime="' . htmlspecialchars($pIso) . '"' : ''; ?>><?php echo htmlspecialchars($t10['date'] ?? ''); ?></time>
                    </header>
                    <a href="<?php echo htmlspecialchars($pHref); ?>" class="image"><img src="<?php echo htmlspecialchars($pImg); ?>" alt="<?php echo htmlspecialchars($t10['title'] ?? ''); ?>" loading="lazy" decoding="async" /></a>
                </article>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="ed-sidebar-quiz">
        <span class="ed-eyebrow">60-Second Fan Challenge</span>
        <h3>Daily K-Drama Quiz</h3>
        <p>5 fresh questions today + 64-question archive across 2026 hits, The Glory &amp; K-pop idols.</p>
        <a href="<?php echo htmlspecialchars($sb_bp . '/quiz?deck=daily'); ?>" class="t2t-quiz-promo-btn ed-sidebar-quiz-btn">Play Daily Sprint &rarr;</a>
    </section>

    <section class="ed-sidebar-about">
        <div class="ed-sidebar-about-top">
            <img src="<?php echo htmlspecialchars($sb_bp); ?>/assets/top2ten-cat-icon.png" alt="Top2Ten Asia" width="38" height="38" />
            <div>
                <strong>Top2Ten Asia</strong>
                <span>Korean Drama &amp; K-Pop Coverage</span>
            </div>
        </div>
        <p>Independent Korean drama rankings, cast guides, and pop culture stories since March 2020. <a href="<?php echo htmlspecialchars($sb_bp . '/about-us'); ?>">About us</a></p>
    </section>

    <?php include __DIR__ . '/site-footer.php'; ?>
</section>
