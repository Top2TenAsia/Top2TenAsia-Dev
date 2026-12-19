<?php
/**
 * Shared content index, URL resolution, date formatting, search, and topic-matched recommendations.
 */
if (!function_exists('base_path')) {
    require_once __DIR__ . '/config.php';
}

function t2t_bp() {
    return rtrim(base_path(), '/');
}

function t2t_resolve_url($raw) {
    $bp = t2t_bp();
    $raw = trim((string) $raw);
    if ($raw === '') {
        return ($bp ?: '') . '/';
    }
    if (preg_match('#^https?://#i', $raw)) {
        return $raw;
    }
    return ($bp ?: '') . '/' . ltrim($raw, '/');
}

function t2t_normalize_path($path) {
    $bp = t2t_bp();
    $p = parse_url((string) $path, PHP_URL_PATH);
    if ($p === null || $p === false || $p === '') {
        $p = (string) $path;
    }
    if ($bp !== '' && strpos($p, $bp) === 0) {
        $p = substr($p, strlen($bp)) ?: '/';
    }
    $p = rtrim($p, '/');
    if ($p === '') {
        return '/';
    }
    $p = preg_replace('#\.php$#i', '', $p);
    return strtolower($p);
}

function t2t_iso_date($raw) {
    $raw = trim((string) $raw);
    if ($raw === '') {
        return date('Y-m-d');
    }
    if (preg_match('/^\d{4}$/', $raw)) {
        return $raw . '-12-31';
    }
    $ts = @strtotime($raw);
    return $ts ? date('Y-m-d', $ts) : '';
}

function t2t_read_json_articles($relativePath) {
    $full = dirname(__DIR__) . '/' . ltrim($relativePath, '/');
    if (!is_file($full)) {
        return [];
    }
    $decoded = json_decode((string) @file_get_contents($full), true);
    if (!is_array($decoded)) {
        return [];
    }
    if (isset($decoded[0]) && is_array($decoded[0])) {
        return $decoded;
    }
    $merged = [];
    foreach ($decoded as $pageGroup) {
        if (isset($pageGroup['articles']) && is_array($pageGroup['articles'])) {
            foreach ($pageGroup['articles'] as $item) {
                $merged[] = $item;
            }
        }
    }
    return $merged;
}

function t2t_load_articles_index() {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $items = t2t_read_json_articles('article/JSON/articles-index.json');
    if (empty($items)) {
        $items = t2t_read_json_articles('article/JSON/Article.json');
    }
    $cache = $items;
    return $cache;
}

function t2t_related_articles($currentPath, $category = '', array $tags = [], $limit = 3) {
    $all = t2t_load_articles_index();
    $currentNorm = t2t_normalize_path($currentPath);
    $catLower = strtolower(trim((string) $category));
    $tagsLower = array_map('strtolower', $tags);

    // Derive implicit tags from current URL slug if explicit tags not passed
    if (empty($tagsLower)) {
        $slugTokens = preg_split('/[-_\/]+/', trim($currentNorm, '/'));
        $stop = ['article', 'top', '10', 'best', 'korean', 'drama', 'dramas', 'the', 'of', 'and', 'in', 'on', 'for', 'to', 'a', 'with', 'are', 'is', 'new', 'upcoming'];
        foreach ($slugTokens as $tok) {
            if (strlen($tok) >= 3 && !in_array($tok, $stop, true)) {
                $tagsLower[] = $tok;
            }
        }
    }

    $scored = [];
    foreach ($all as $idx => $item) {
        $link = $item['link'] ?? '';
        if ($link === '') {
            continue;
        }
        $norm = t2t_normalize_path($link);
        if ($norm === $currentNorm) {
            continue;
        }

        $score = 0;
        $itemCat = strtolower((string) ($item['category'] ?? ''));
        if ($catLower !== '' && $itemCat === $catLower) {
            $score += 3;
        } elseif ($catLower !== '' && strpos($itemCat, 'k-drama') !== false && strpos($catLower, 'k-drama') !== false) {
            $score += 1;
        }

        $itemTags = array_map('strtolower', (array) ($item['tags'] ?? []));
        $haystack = strtolower(($item['title'] ?? '') . ' ' . $norm . ' ' . implode(' ', $itemTags));
        foreach ($tagsLower as $t) {
            if ($t !== '' && strpos($haystack, $t) !== false) {
                $score += 4;
            }
        }

        // Slight recency bonus for earlier entries in articles-index.json
        $recency = max(0, 100 - $idx) * 0.05;
        $scored[] = [
            'score' => $score + $recency,
            'item'  => $item,
        ];
    }

    usort($scored, function ($a, $b) {
        return $b['score'] <=> $a['score'];
    });

    return array_slice(array_column($scored, 'item'), 0, $limit);
}

function t2t_search_articles($query) {
    $query = trim((string) $query);
    if ($query === '') {
        return [];
    }
    $tokens = preg_split('/\s+/', strtolower($query));
    $tokens = array_values(array_filter($tokens, function ($t) {
        return strlen($t) >= 2;
    }));
    if (empty($tokens)) {
        $tokens = [strtolower($query)];
    }

    $all = t2t_load_articles_index();
    $results = [];
    foreach ($all as $idx => $item) {
        $title = strtolower((string) ($item['title'] ?? ''));
        $cat   = strtolower((string) ($item['category'] ?? ''));
        $exc   = strtolower((string) ($item['excerpt'] ?? ''));
        $tags  = strtolower(implode(' ', (array) ($item['tags'] ?? [])));
        $full  = $title . ' ' . $cat . ' ' . $tags . ' ' . $exc;

        $matchedAll = true;
        $score = 0;
        foreach ($tokens as $tok) {
            if (strpos($full, $tok) === false) {
                $matchedAll = false;
                break;
            }
            if (strpos($title, $tok) !== false) {
                $score += 10;
            }
            if (strpos($tags, $tok) !== false || strpos($cat, $tok) !== false) {
                $score += 5;
            }
            if (strpos($exc, $tok) !== false) {
                $score += 2;
            }
        }
        if ($matchedAll) {
            $results[] = [
                'score' => $score + max(0, 50 - $idx) * 0.05,
                'item'  => $item,
            ];
        }
    }

    usort($results, function ($a, $b) {
        return $b['score'] <=> $a['score'];
    });

    return array_column($results, 'item');
}

function t2t_read_stats() {
    static $stats = null;
    if ($stats !== null) {
        return $stats;
    }
    $path = dirname(__DIR__) . '/article/JSON/Stats.json';
    if (!is_file($path)) {
        $stats = [];
        return $stats;
    }
    $decoded = json_decode((string) @file_get_contents($path), true);
    $stats = is_array($decoded) ? $decoded : [];
    return $stats;
}

function t2t_slug_from_link($link) {
    $p = parse_url((string) $link, PHP_URL_PATH) ?: (string) $link;
    $p = preg_replace('#\.php$#i', '', trim($p, '/'));
    $parts = explode('/', $p);
    return strtolower(end($parts) ?: '');
}

/**
 * Dynamic Trending engine combining real Stats.json views & reactions, recency, and curated Trending.json boosts.
 */
function t2t_get_trending_articles($limit = 6) {
    $all = t2t_load_articles_index();
    $stats = t2t_read_stats();
    $curated = t2t_read_json_articles('article/JSON/Trending.json');

    $statsBySlug = [];
    foreach ($stats as $k => $v) {
        if (is_array($v)) {
            $statsBySlug[strtolower(preg_replace('#\.php$#i', '', (string) $k))] = $v;
        }
    }

    $curatedBoost = [];
    foreach ($curated as $pos => $c) {
        $slug = t2t_slug_from_link($c['link'] ?? '');
        if ($slug !== '') {
            $curatedBoost[$slug] = max(250, 900 - ($pos * 100));
        }
    }

    $now = time();
    $scored = [];
    $seen = [];
    foreach ($all as $idx => $item) {
        $link = $item['link'] ?? '';
        $slug = t2t_slug_from_link($link);
        if ($slug === '' || isset($seen[$slug])) {
            continue;
        }
        $seen[$slug] = true;

        $st = $statsBySlug[$slug] ?? ['views' => 0, 'like' => 0, 'love' => 0];
        $views = (int) ($st['views'] ?? 0);
        $likes = (int) ($st['like'] ?? 0);
        $loves = (int) ($st['love'] ?? 0);

        $ts = @strtotime((string) ($item['date'] ?? ''));
        $ageDays = $ts ? max(0, ($now - $ts) / 86400) : 365;
        $recencyBoost = $ageDays <= 180 ? max(0, (180 - $ageDays) * 5) : 0;
        $pinBoost = $curatedBoost[$slug] ?? 0;

        $engagementScore = $views + ($likes * 12) + ($loves * 20);
        $item['views'] = $views;
        $item['likes'] = $likes;
        $item['loves'] = $loves;
        $item['_trend_score'] = $engagementScore + $recencyBoost + $pinBoost + max(0, 30 - $idx);

        $scored[] = $item;
    }

    usort($scored, function ($a, $b) {
        return $b['_trend_score'] <=> $a['_trend_score'];
    });

    return array_slice($scored, 0, $limit);
}
