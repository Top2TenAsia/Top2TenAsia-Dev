<?php
/**
 * Shared Google Fonts, Brand Theme Meta, Google AdSense + Funding Choices CMP (EEA/UK GDPR) head snippet.
 * Ensures typography, resource preconnects, adsbygoogle.js, and CMP load cleanly once per page.
 */
if (!function_exists('is_production_host')) {
    require_once __DIR__ . '/config.php';
}

$adsense_client = defined('ADSENSE_CLIENT_ID') ? ADSENSE_CLIENT_ID : 'ca-pub-2272028859368526';
$adsense_pub    = defined('ADSENSE_PUB_ID') ? ADSENSE_PUB_ID : 'pub-2272028859368526';
?>
    <meta name="theme-color" content="#ff4b5c" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
    <link rel="preconnect" href="https://pagead2.googlesyndication.com" crossorigin />
    <link rel="preconnect" href="https://fundingchoicesmessages.google.com" crossorigin />
    <link rel="preconnect" href="https://cdn-reach.hostinger.com" crossorigin />
    <!-- Google AdSense & Funding Choices CMP -->
    <script async src="https://fundingchoicesmessages.google.com/i/<?php echo htmlspecialchars($adsense_pub, ENT_QUOTES, 'UTF-8'); ?>?ers=1"></script>
    <script>
    (function() {
        function signalGooglefcPresent() {
            if (!window.frames['googlefcPresent']) {
                if (document.body) {
                    const iframe = document.createElement('iframe');
                    iframe.style = 'width: 0; height: 0; border: none; z-index: -1000; left: -1000px; top: -1000px;';
                    iframe.style.display = 'none';
                    iframe.name = 'googlefcPresent';
                    document.body.appendChild(iframe);
                } else {
                    setTimeout(signalGooglefcPresent, 0);
                }
            }
        }
        signalGooglefcPresent();
    })();
    </script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?php echo htmlspecialchars($adsense_client, ENT_QUOTES, 'UTF-8'); ?>" crossorigin="anonymous"></script>
