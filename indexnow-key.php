<?php
/**
 * KRISHNA TOOLS — serves the IndexNow key file (/<key>.txt) from the saved setting, so it works
 * even when the web root is not writable. Bing / Yandex fetch it to verify our submissions.
 */
require_once __DIR__ . '/includes/functions.php';
$k = (string) setting('indexnow_key', '');
if ($k === '' || !hash_equals($k, (string) ($_GET['k'] ?? ''))) { http_response_code(404); exit; }
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=86400');
echo $k;
