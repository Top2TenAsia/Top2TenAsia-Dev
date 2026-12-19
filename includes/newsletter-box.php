<?php
/**
 * Hostinger Reach embedded newsletter form container.
 * Renders at most once per page to avoid duplicate form IDs.
 */
if (!defined('T2T_NEWSLETTER_RENDERED')) {
    define('T2T_NEWSLETTER_RENDERED', true);
?>
<section class="t2t-newsletter-wrap" aria-label="Newsletter signup">
    <div data-reach-form="efdebd2f-dddd-4605-9c84-428fd96f125b"></div>
</section>
<?php
}
