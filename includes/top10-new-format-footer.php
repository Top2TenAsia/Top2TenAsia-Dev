            <div class="content-ads">
                <ins class="adsbygoogle" style="display:block" data-ad-format="auto" data-ad-client="<?php echo htmlspecialchars(ADSENSE_CLIENT_ID); ?>" data-ad-slot="8842870052" data-full-width-responsive="true"></ins>
                <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
            </div>
            <?php
            if (!function_exists('t2t_related_articles')) {
                require_once __DIR__ . '/content-index.php';
            }
            $rn_bp = t2t_bp();
            $rn_items = t2t_related_articles($_SERVER['REQUEST_URI'] ?? ($top10_slug ?? ''), 'K-Drama List', [], 3);
            if (!empty($rn_items)) : ?>
            <section class="read-next-section" aria-label="Read next on Top2Ten Asia">
                <div class="read-next-header">
                    <h3>Related &amp; Read Next</h3>
                    <div class="read-next-quick-links">
                        <a href="<?php echo htmlspecialchars($rn_bp ?: '/'); ?>/">Latest</a>
                        <a href="<?php echo htmlspecialchars($rn_bp . '/trending'); ?>">Trending</a>
                        <a href="<?php echo htmlspecialchars($rn_bp . '/top-10-lists'); ?>">Top 10 Lists</a>
                    </div>
                </div>
                <div class="read-next-grid">
                <?php foreach ($rn_items as $rn) : ?>
                    <article class="read-next-card">
                        <a href="<?php echo htmlspecialchars(t2t_resolve_url($rn['link'] ?? '')); ?>" class="read-next-thumb">
                            <img src="<?php echo htmlspecialchars(t2t_resolve_url($rn['postImage'] ?? '')); ?>" alt="<?php echo htmlspecialchars($rn['title'] ?? ''); ?>" loading="lazy" decoding="async" />
                        </a>
                        <div class="read-next-body">
                            <span class="read-next-cat"><?php echo htmlspecialchars($rn['category'] ?? 'K-Drama'); ?></span>
                            <h4><a href="<?php echo htmlspecialchars(t2t_resolve_url($rn['link'] ?? '')); ?>"><?php echo htmlspecialchars($rn['title'] ?? ''); ?></a></h4>
                            <span class="read-next-date"><?php echo htmlspecialchars($rn['date'] ?? ''); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
            <?php include __DIR__ . '/newsletter-box.php'; ?>
            <footer>
                <?php
                $donation_location = 'top10_new_format_footer';
                $donation_article = isset($top10_slug) ? $top10_slug : donation_current_article_slug();
                include __DIR__ . '/donation-support-links.php';
                ?>
            </footer>
        </article>
    </div>
    <?php include __DIR__ . '/sidebar-editorial.php'; ?>
</div>
<script src="<?php echo base_path(); ?>/article/assets/js/jquery.min.js" defer></script>
<script src="<?php echo base_path(); ?>/article/assets/js/browser.min.js" defer></script>
<script src="<?php echo base_path(); ?>/article/assets/js/breakpoints.min.js" defer></script>
<script src="<?php echo base_path(); ?>/article/assets/js/util.js" defer></script>
<script src="<?php echo base_path(); ?>/article/assets/js/main.js" defer></script>
</body>
</html>
