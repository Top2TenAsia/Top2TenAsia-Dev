<?php
if (!function_exists('base_path')) {
	require_once __DIR__ . '/../includes/config.php';
}

/**
 * Normalize path for comparison (strip base, trailing slash, .php).
 */
if (!function_exists('mini_post_normalize_path')) {
	function mini_post_normalize_path($path) {
		$path = rtrim((string) $path, '/');
		if ($path === '') {
			return '/';
		}
		$path = preg_replace('#\.php$#i', '', $path);
		return strtolower($path);
	}
}

/**
 * True if $href points to the page currently being viewed.
 */
if (!function_exists('mini_post_is_current_url')) {
	function mini_post_is_current_url($href) {
		$bp = rtrim(base_path(), '/');
		$req = $_SERVER['REQUEST_URI'] ?? '';
		$path = parse_url($req, PHP_URL_PATH);
		if ($path === null || $path === false) {
			$path = '';
		}
		if ($bp !== '' && strpos($path, $bp) === 0) {
			$path = substr($path, strlen($bp)) ?: '/';
		}
		$current = mini_post_normalize_path($path);

		$hpath = parse_url($href, PHP_URL_PATH);
		if ($hpath === null || $hpath === false || $hpath === '') {
			$hpath = $href;
		}
		if ($bp !== '' && strpos($hpath, $bp) === 0) {
			$hpath = substr($hpath, strlen($bp)) ?: '/';
		}
		$target = mini_post_normalize_path($hpath);

		return $current === $target;
	}
}

if (!function_exists('mini_post_resolve_url')) {
	function mini_post_resolve_url($raw, $bp) {
		$raw = trim((string) $raw);
		if ($raw === '') {
			return $bp . '/';
		}
		if (preg_match('#^https?://#i', $raw)) {
			return $raw;
		}
		return $bp . '/' . ltrim($raw, '/');
	}
}

$bp = rtrim(base_path(), '/');

$top10_items = array();
$top10_json_path = __DIR__ . '/JSON/Top10List.json';
if (is_file($top10_json_path)) {
	$decoded = json_decode((string) @file_get_contents($top10_json_path), true);
	if (isset($decoded['1']['articles']) && is_array($decoded['1']['articles'])) {
		$top10_items = $decoded['1']['articles'];
	}
}

$displayed_keys = array();
$sidebar_lists = array();
foreach ($top10_items as $item) {
	$link = isset($item['link']) ? $item['link'] : '';
	if ($link === '') {
		continue;
	}
	$href = mini_post_resolve_url($link, $bp);
	if (mini_post_is_current_url($href)) {
		continue;
	}
	$key = mini_post_normalize_path($link);
	if (isset($displayed_keys[$key])) {
		continue;
	}
	$displayed_keys[$key] = true;
	$sidebar_lists[] = array(
		'title' => $item['title'] ?? '',
		'date'  => $item['date'] ?? '',
		'href'  => $href,
		'img'   => mini_post_resolve_url($item['postImage'] ?? '', $bp),
	);
	if (count($sidebar_lists) >= 7) {
		break;
	}
}

$trending_items = array();
$trending_json_path = __DIR__ . '/JSON/Trending.json';
if (is_file($trending_json_path)) {
	$decoded_tr = json_decode((string) @file_get_contents($trending_json_path), true);
	if (isset($decoded_tr['1']['articles']) && is_array($decoded_tr['1']['articles'])) {
		$trending_items = $decoded_tr['1']['articles'];
	}
}

$sidebar_trending = array();
foreach ($trending_items as $item) {
	$link = isset($item['link']) ? $item['link'] : '';
	if ($link === '') {
		continue;
	}
	$href = mini_post_resolve_url($link, $bp);
	if (mini_post_is_current_url($href)) {
		continue;
	}
	$key = mini_post_normalize_path($link);
	if (isset($displayed_keys[$key])) {
		continue;
	}
	$displayed_keys[$key] = true;
	$sidebar_trending[] = array(
		'title' => $item['title'] ?? '',
		'date'  => $item['date'] ?? '',
		'href'  => $href,
		'img'   => mini_post_resolve_url($item['postImage'] ?? '', $bp),
	);
	if (count($sidebar_trending) >= 6) {
		break;
	}
}
?>
<!-- Mini Posts: Top 10 Lists & Trending Stories (current page excluded) -->
<?php if (!empty($sidebar_lists)) : ?>
							<section class="related-articles-section">
							    <h2 class="related-articles-heading">Top 10 Lists</h2>
								<div class="mini-posts">
<?php foreach ($sidebar_lists as $card) :
	$dt = @strtotime($card['date']);
	$dt_attr = $dt ? date('Y-m-d', $dt) : '';
?>
										<article class="mini-post">
											<header>
												<h3><a href="<?php echo htmlspecialchars($card['href']); ?>"><?php echo htmlspecialchars($card['title']); ?></a></h3>
												<time class="published"<?php echo $dt_attr ? ' datetime="' . htmlspecialchars($dt_attr) . '"' : ''; ?>><?php echo htmlspecialchars($card['date']); ?></time>
												<a href="https://www.instagram.com/top2ten.asia" class="author"><img src="<?php echo htmlspecialchars($bp); ?>/article/images/avatar.jpg" alt="" /></a>
											</header>
											<a href="<?php echo htmlspecialchars($card['href']); ?>" class="image"><img src="<?php echo htmlspecialchars($card['img']); ?>" alt="<?php echo htmlspecialchars($card['title']); ?>" loading="lazy" /></a>
										</article>
<?php endforeach; ?>
								</div>
								<div class="sidebar-all-lists-cta">
									<a href="<?php echo htmlspecialchars($bp . '/top-10-lists'); ?>" class="button small fit">Browse All Top 10 Lists</a>
								</div>
							</section>
<?php endif; ?>

<?php if (!empty($sidebar_trending)) : ?>
							<section class="related-articles-section related-trending-section">
								<h2 class="related-articles-heading">Trending &amp; More Reads</h2>
								<ul class="posts">
<?php foreach ($sidebar_trending as $tr) :
	$dt = @strtotime($tr['date']);
	$dt_attr = $dt ? date('Y-m-d', $dt) : '';
?>
									<li>
										<article>
											<header>
												<h3><a href="<?php echo htmlspecialchars($tr['href']); ?>"><?php echo htmlspecialchars($tr['title']); ?></a></h3>
												<time class="published"<?php echo $dt_attr ? ' datetime="' . htmlspecialchars($dt_attr) . '"' : ''; ?>><?php echo htmlspecialchars($tr['date']); ?></time>
											</header>
											<a href="<?php echo htmlspecialchars($tr['href']); ?>" class="image"><img src="<?php echo htmlspecialchars($tr['img']); ?>" alt="<?php echo htmlspecialchars($tr['title']); ?>" loading="lazy" /></a>
										</article>
									</li>
<?php endforeach; ?>
								</ul>
							</section>
<?php endif; ?>
