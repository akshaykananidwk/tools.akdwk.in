<?php
/** KRISHNA TOOLS — image captcha (/captcha.php?f=login|register|forgot|contact). See includes/captcha.php. */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/captcha.php';
require_once __DIR__ . '/includes/ratelimit.php';

header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Robots-Tag: noindex');
if (!function_exists('imagecreatetruecolor')) { http_response_code(503); exit; }
if (!rate_limit('captcha_img', 40, 300)) { http_response_code(429); exit; }
$code = kt_captcha_new((string) ($_GET['f'] ?? 'login'));
header('Content-Type: image/png');
echo kt_captcha_png($code);
