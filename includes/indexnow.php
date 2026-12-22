<?php
/**
 * KRISHNA TOOLS — IndexNow: tell Bing, Yahoo, DuckDuckGo, Yandex and Naver about our pages
 * (Google does not use IndexNow; it reads the sitemap). The key is public by design: it lives in a
 * text file at the site root so the search engines can check that the request really comes from us.
 */
require_once __DIR__ . '/functions.php';

/** The site's IndexNow key (created on first use) and its key file at the web root. */
function kt_indexnow_key(): string {
    $k = (string) setting('indexnow_key', '');
    if (!preg_match('/^[a-f0-9]{32}$/', $k)) { $k = bin2hex(random_bytes(16)); set_setting('indexnow_key', $k); }
    return $k;   // served at /<key>.txt by indexnow-key.php (.htaccess rule)
}

/** Submit URLs (10,000 per request). Returns [sent, http codes]. */
function kt_indexnow_submit(array $urls): array {
    $key = kt_indexnow_key();
    $host = (string) parse_url(SITE_URL, PHP_URL_HOST);
    $codes = []; $sent = 0;
    foreach (array_chunk(array_values(array_unique($urls)), 10000) as $chunk) {
        $ch = curl_init('https://api.indexnow.org/indexnow');
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json; charset=utf-8'],
            CURLOPT_POSTFIELDS => json_encode(['host' => $host, 'key' => $key, 'keyLocation' => rtrim(SITE_URL, '/') . '/' . $key . '.txt', 'urlList' => $chunk], JSON_UNESCAPED_SLASHES)]);
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        $codes[] = $code;
        if ($code === 200 || $code === 202) $sent += count($chunk);
    }
    return [$sent, $codes];
}

/** Is the key file reachable at /<key>.txt with the right content? Returns '' if yes, else the reason. */
function kt_indexnow_key_check(): string {
    $key = kt_indexnow_key();
    $ch = curl_init(rtrim(SITE_URL, '/') . '/' . $key . '.txt');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15, CURLOPT_FOLLOWLOCATION => false, CURLOPT_USERAGENT => 'KrishnaTools-IndexNow-Check']);
    $body = trim((string) curl_exec($ch)); $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE); curl_close($ch);
    if ($code !== 200) return "the key file /$key.txt answers HTTP $code (check that .htaccess from this update is on the server)";
    if ($body !== $key) return "the key file /$key.txt does not contain the key";
    return '';
}

/** Submit every sitemap URL. */
function kt_indexnow_submit_all(): string {
    require_once __DIR__ . '/seo_report.php';
    if (($why = kt_indexnow_key_check()) !== '') {
        set_setting('indexnow_last', date('Y-m-d H:i') . ' — not sent: ' . $why);
        return (string) setting('indexnow_last', '');
    }
    $urls = kt_seo_urls(true);
    [$sent, $codes] = kt_indexnow_submit($urls);
    $why = in_array(403, $codes, true) ? ' — 403 means the search engine could not verify the key file; try again in a few minutes' : (in_array(429, $codes, true) ? ' — 429 means too many submissions; it will retry next Monday' : '');
    set_setting('indexnow_last', date('Y-m-d H:i') . " — $sent of " . count($urls) . ' URLs accepted (HTTP ' . implode(', ', array_unique($codes)) . ')' . $why);
    return (string) setting('indexnow_last', '');
}
