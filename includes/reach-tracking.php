<?php
/**
 * Hostinger Reach global onsite tracking & form loader.
 * Printed at most once per page before </body>.
 */
if (!defined('T2T_REACH_SCRIPT_PRINTED')) {
    define('T2T_REACH_SCRIPT_PRINTED', true);
    echo '<script src="https://cdn-reach.hostinger.com/js/embed.js" defer></script>' . "\n";
}
