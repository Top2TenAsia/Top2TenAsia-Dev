<?php
if (!defined('BASE_PATH')) {
    require_once __DIR__ . '/config.php';
}
$quiz_promo_rendered = true;
$quiz_bp = defined('BASE_PATH') ? BASE_PATH : '';
$quiz_deck = isset($quiz_promo_deck) ? preg_replace('/[^a-z0-9_-]/i', '', (string) $quiz_promo_deck) : '';
$quiz_href = $quiz_bp . '/quiz' . ($quiz_deck !== '' ? '?deck=' . urlencode($quiz_deck) : '');
$quiz_title = isset($quiz_promo_title) ? (string) $quiz_promo_title : 'How Well Do You Know K-Dramas &amp; K-Pop?';
$quiz_desc = isset($quiz_promo_desc) ? (string) $quiz_promo_desc : 'Take our interactive 10-question randomized challenge covering 2026 hits, iconic OSTs, actor trivia, and idol debuts.';
?>
<section class="t2t-quiz-promo" aria-label="Interactive K-Drama and K-Pop Quiz">
    <div class="t2t-quiz-promo-badge">Interactive Challenge</div>
    <div class="t2t-quiz-promo-body">
        <div class="t2t-quiz-promo-copy">
            <h3><?php echo $quiz_title; ?></h3>
            <p><?php echo htmlspecialchars($quiz_desc, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <a href="<?php echo htmlspecialchars($quiz_href, ENT_QUOTES, 'UTF-8'); ?>" class="t2t-quiz-promo-btn">Play K-Drama Quiz &rarr;</a>
    </div>
</section>
