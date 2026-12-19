<?php
/**
 * Dynamic RSS 2.0 feed for Top2Ten Asia (connectable to Hostinger Reach / MailerLite / RSS readers).
 */
require_once __DIR__ . '/includes/content-index.php';

header('Content-Type: application/rss+xml; charset=utf-8');
header('Cache-Control: public, max-age=300');

$items = array_slice(t2t_load_articles_index(), 0, 30);
$siteUrl = site_url('/');
$feedUrl = site_url('/rss.xml');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title>Top2Ten Asia — K-Drama &amp; K-Pop News, Rankings &amp; Watchlists</title>
    <link><?php echo htmlspecialchars($siteUrl, ENT_XML1, 'UTF-8'); ?></link>
    <description>Latest Korean drama news, Top 10 watchlists, 2026–2027 release calendars, actor profiles, and K-pop spotlights.</description>
    <language>en-us</language>
    <lastBuildDate><?php echo date(DATE_RSS); ?></lastBuildDate>
    <atom:link href="<?php echo htmlspecialchars($feedUrl, ENT_XML1, 'UTF-8'); ?>" rel="self" type="application/rss+xml" />
<?php foreach ($items as $item) :
    $title = trim((string) ($item['title'] ?? ''));
    $rawLink = trim((string) ($item['link'] ?? ''));
    if ($title === '' || $rawLink === '') continue;
    $absLink = preg_match('#^https?://#i', $rawLink) ? $rawLink : site_url('/' . ltrim($rawLink, '/'));
    $desc = trim((string) ($item['excerpt'] ?? $title));
    $cat  = trim((string) ($item['category'] ?? 'K-Drama'));
    $ts   = @strtotime((string) ($item['date'] ?? ''));
    $pub  = $ts ? date(DATE_RSS, $ts) : date(DATE_RSS);
?>
    <item>
        <title><?php echo htmlspecialchars($title, ENT_XML1, 'UTF-8'); ?></title>
        <link><?php echo htmlspecialchars($absLink, ENT_XML1, 'UTF-8'); ?></link>
        <guid isPermaLink="true"><?php echo htmlspecialchars($absLink, ENT_XML1, 'UTF-8'); ?></guid>
        <pubDate><?php echo $pub; ?></pubDate>
        <category><?php echo htmlspecialchars($cat, ENT_XML1, 'UTF-8'); ?></category>
        <description><?php echo htmlspecialchars($desc, ENT_XML1, 'UTF-8'); ?></description>
    </item>
<?php endforeach; ?>
</channel>
</rss>
