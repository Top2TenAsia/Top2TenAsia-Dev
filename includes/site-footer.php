<?php
/**
 * Unified editorial footer for Top2Ten Asia.
 */
if (!function_exists('base_path')) {
    require_once __DIR__ . '/config.php';
}
$bp = rtrim(base_path(), '/');
?>
        <footer id="footer" class="site-editorial-footer">
            <nav class="footer-nav-links" aria-label="Footer navigation">
                <a href="<?php echo htmlspecialchars($bp ?: '/'); ?>/">Home</a>
                <a href="<?php echo htmlspecialchars($bp . '/trending'); ?>">Trending</a>
                <a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>">Top 10 Lists</a>
                <a href="<?php echo htmlspecialchars($bp . '/category-kdrama'); ?>">K-Drama</a>
                <a href="<?php echo htmlspecialchars($bp . '/quiz'); ?>">Quiz</a>
                <a href="<?php echo htmlspecialchars($bp . '/watchlist'); ?>">My Watchlist</a>
                <a href="<?php echo htmlspecialchars($bp . '/about-us'); ?>">About Us</a>
                <a href="<?php echo htmlspecialchars($bp . '/contact-us'); ?>">Contact Us</a>
                <a href="<?php echo htmlspecialchars($bp . '/privacy'); ?>">Privacy Policy</a>
                <a href="<?php echo htmlspecialchars($bp . '/support-us'); ?>">Support Us</a>
            </nav>
            <ul class="icons">
                <li><a href="https://twitter.com/top2tenasia" target="_blank" rel="noopener noreferrer" class="icon brands fa-twitter"><span class="label">Twitter</span></a></li>
                <li><a href="https://www.facebook.com/top2ten.asia/" target="_blank" rel="noopener noreferrer" class="icon brands fa-facebook-f"><span class="label">Facebook</span></a></li>
                <li><a href="https://www.instagram.com/top2ten.asia/" target="_blank" rel="noopener noreferrer" class="icon brands fa-instagram"><span class="label">Instagram</span></a></li>
                <li><a href="https://in.pinterest.com/Top2Ten_Asia/" target="_blank" rel="noopener noreferrer" class="icon brands fa-pinterest"><span class="label">Pinterest</span></a></li>
                <li><a href="mailto:contact@top2tenasia.xyz" class="icon solid fa-envelope"><span class="label">Email</span></a></li>
            </ul>
            <p class="copyright">&copy; <?php echo date('Y'); ?> <a href="<?php echo htmlspecialchars($bp ?: '/'); ?>/">Top2Ten Asia</a> &mdash; 24x7 K-Drama &amp; K-Pop News &amp; Rankings. &bull; <a href="<?php echo htmlspecialchars($bp . '/rss.xml'); ?>">RSS</a></p>
        </footer>
<?php include __DIR__ . '/reach-tracking.php'; ?>
<?php include __DIR__ . '/seasonal-effects.php'; ?>
