<?php
$legacy_slug = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '.php');
if (!defined('T2T_ARTICLE_STATS_RENDERED') && $legacy_slug !== '' && $legacy_slug !== 'index' && is_file(__DIR__ . '/includes/article-views.php')) {
    $article_slug = $legacy_slug;
    include __DIR__ . '/includes/article-views.php';
    include __DIR__ . '/includes/article-stats-bar.php';
}
?>
        </article>
        <?php include __DIR__ . '/includes/read-next-box.php'; ?>
    </div>
    <?php include __DIR__ . '/includes/site-footer.php'; ?>
</div>
<?php
$legacy_bp = function_exists('base_path') ? rtrim(base_path(), '/') : '';
?>
<script src="<?php echo htmlspecialchars($legacy_bp); ?>/article/assets/js/jquery.min.js" defer></script>
<script src="<?php echo htmlspecialchars($legacy_bp); ?>/article/assets/js/browser.min.js" defer></script>
<script src="<?php echo htmlspecialchars($legacy_bp); ?>/article/assets/js/breakpoints.min.js" defer></script>
<script src="<?php echo htmlspecialchars($legacy_bp); ?>/article/assets/js/util.js" defer></script>
<script src="<?php echo htmlspecialchars($legacy_bp); ?>/article/assets/js/main.js" defer></script>
