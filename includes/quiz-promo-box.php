<?php
if (!defined('BASE_PATH')) {
    require_once __DIR__ . '/config.php';
}
$quiz_promo_rendered = true;
$quiz_bp = defined('BASE_PATH') ? BASE_PATH : '';
$quiz_deck = isset($quiz_promo_deck) ? preg_replace('/[^a-z0-9_-]/i', '', (string) $quiz_promo_deck) : '';
$quiz_href = $quiz_bp . '/quiz' . ($quiz_deck !== '' ? '?deck=' . urlencode($quiz_deck) : '?deck=quick');
$quiz_title = isset($quiz_promo_title) ? (string) $quiz_promo_title : 'Christmas K-Drama &amp; K-Pop Quiz Challenge';
$quiz_desc = isset($quiz_promo_desc) ? (string) $quiz_promo_desc : 'Start with Quick Quiz (5 Qs) and climb the Top 10 Christmas Leaderboard for a Top2Ten Asia social shoutout!';
?>
<section class="t2t-quiz-promo" aria-label="Interactive K-Drama and K-Pop Quiz">
    <div class="t2t-quiz-promo-badge">Christmas Ranking Quiz &bull; 55 Questions</div>
    <div class="t2t-quiz-promo-body">
        <div class="t2t-quiz-promo-copy">
            <h3><?php echo $quiz_title; ?></h3>
            <p><?php echo htmlspecialchars($quiz_desc, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <a href="<?php echo htmlspecialchars($quiz_href, ENT_QUOTES, 'UTF-8'); ?>" class="t2t-quiz-promo-btn">Play Quick Quiz &rarr;</a>
    </div>
    <div class="t2t-quiz-deck-pills" aria-label="Pick a quiz theme">
        <a href="<?php echo htmlspecialchars($quiz_bp . '/quiz?deck=quick', ENT_QUOTES, 'UTF-8'); ?>">Quick Quiz (5 Qs)</a>
        <a href="<?php echo htmlspecialchars($quiz_bp . '/quiz?deck=kdrama2026', ENT_QUOTES, 'UTF-8'); ?>">2026&ndash;2027 Hits</a>
        <a href="<?php echo htmlspecialchars($quiz_bp . '/quiz?deck=revenge', ENT_QUOTES, 'UTF-8'); ?>">Revenge Thrillers</a>
        <a href="<?php echo htmlspecialchars($quiz_bp . '/quiz?deck=classics', ENT_QUOTES, 'UTF-8'); ?>">Classics &amp; OSTs</a>
        <a href="<?php echo htmlspecialchars($quiz_bp . '/quiz?deck=kpop', ENT_QUOTES, 'UTF-8'); ?>">K-Pop Idols</a>
    </div>
</section>
