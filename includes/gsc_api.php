<?php
/**
 * KRISHNA TOOLS — Google Search Console (read-only), for Admin → Full Report.
 *
 * Connect once with a Google Cloud service-account key (JSON) whose e-mail has been added as a user of the
 * Search Console property. The key is kept server-side in settings (gsc_sa_key); it is never printed on a page,
 * written to a log or sent anywhere except Google's token server. Access is read-only (webmasters.readonly).
 *
 * The daily job "gsc_sync" (includes/cron_jobs.php) copies Google's numbers per day into gsc_daily:
 *   kind t = whole-site totals, q = search words, p = pages, d = devices, c = countries
 * so the report can show any period. Google's data arrives 2–3 days late, so each run re-reads the last
 * 5 days and fills older months step by step (Google keeps 16 months).
 */
require_once __DIR__ . '/functions.php';

if (!defined('KT_GSC_TOKEN_URL')) define('KT_GSC_TOKEN_URL', 'https://oauth2.googleapis.com/token');
if (!defined('KT_GSC_API')) define('KT_GSC_API', 'https://searchconsole.googleapis.com/webmasters/v3');
const KT_GSC_SCOPE = 'https://www.googleapis.com/auth/webmasters.readonly';
const KT_GSC_KEEP_DAYS = 480;          // how far back to fill (Google keeps about 16 months)
const KT_GSC_KINDS = ['t' => [], 'q' => ['query'], 'p' => ['page'], 'd' => ['device'], 'c' => ['country']];

function kt_gsc_api_ensure(): void {
    static $done = false;
    if ($done || kt_gsc_setting('gsc_schema') === '1') { $done = true; return; }
    q("CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "gsc_daily` (
        `day` DATE NOT NULL,
        `kind` CHAR(1) NOT NULL,
        `kh` CHAR(32) NOT NULL,
        `k` VARCHAR(600) NOT NULL DEFAULT '',
        `clicks` INT UNSIGNED NOT NULL DEFAULT 0,
        `impr` INT UNSIGNED NOT NULL DEFAULT 0,
        `posw` DOUBLE NOT NULL DEFAULT 0,
        PRIMARY KEY (`day`, `kind`, `kh`),
        INDEX `gsc_kind_day` (`kind`, `day`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    set_setting('gsc_schema', '1');
    $done = true;
}

/* ---------------------------------------------------------------- key and connection */

/** Read one of this module's settings straight from the database (setting() keeps a per-request copy, and these change mid-request). */
function kt_gsc_setting(string $k): string {
    try { return (string) (scalar("SELECT v FROM " . tbl('settings') . " WHERE k = :k", [':k' => $k]) ?? ''); } catch (Throwable $e) { return ''; }
}

/** The stored service-account key, or null. */
function kt_gsc_key(): ?array {
    $k = json_decode((string) kt_gsc_setting('gsc_sa_key'), true);
    return is_array($k) && !empty($k['client_email']) && !empty($k['private_key']) ? $k : null;
}
function kt_gsc_connected(): bool { return kt_gsc_key() !== null; }
/** The service account's e-mail (safe to show; it is not the secret). */
function kt_gsc_email(): string { return (string) (kt_gsc_key()['client_email'] ?? ''); }

/** Check and store a pasted key. Returns '' on success, else what is wrong. */
function kt_gsc_save_key(string $json): string {
    $k = json_decode(trim($json), true);
    if (!is_array($k)) return 'That is not a JSON key file. Paste the whole content of the .json file you downloaded.';
    if (($k['type'] ?? '') !== 'service_account' || empty($k['client_email']) || empty($k['private_key']))
        return 'This JSON is not a service-account key (it needs "type": "service_account", "client_email" and "private_key").';
    if (!function_exists('openssl_pkey_get_private') || !openssl_pkey_get_private($k['private_key']))
        return 'The private key in this file could not be read. Download a new JSON key and paste it again.';
    $keep = array_intersect_key($k, array_flip(['type', 'project_id', 'private_key_id', 'private_key', 'client_email', 'client_id']));
    set_setting('gsc_sa_key', json_encode($keep));
    set_setting('gsc_token', '');
    set_setting('gsc_last_error', '');
    return '';
}

function kt_gsc_disconnect(): void {
    foreach (['gsc_sa_key', 'gsc_token', 'gsc_site', 'gsc_sites', 'gsc_last_error', 'gsc_last_sync', 'gsc_filled_from'] as $s) set_setting($s, '');
}

/** One HTTPS request. Returns [status, body]; status 0 = no connection. */
function kt_gsc_http(string $method, string $url, string $body = '', array $headers = []): array {
    if (!function_exists('curl_init')) return [0, 'cURL is not available on this server'];
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $method, CURLOPT_TIMEOUT => 40,
        CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_HTTPHEADER => $headers, CURLOPT_USERAGENT => 'KrishnaTools-Report/1.0']);
    if ($body !== '') curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    $r = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    return $r === false ? [0, $err ?: 'no response'] : [$code, (string) $r];
}

/** Google's error text from a response body, without anything secret. */
function kt_gsc_err(int $code, string $body): string {
    $j = json_decode($body, true);
    $m = $j['error']['message'] ?? ($j['error_description'] ?? (is_string($j['error'] ?? null) ? $j['error'] : ''));
    return trim(($code ? "HTTP $code" : 'No connection') . ($m !== '' ? ': ' . mb_substr((string) $m, 0, 300) : ($code ? '' : ': ' . mb_substr($body, 0, 200))));
}

/** A short-lived access token (cached until a minute before it expires). */
function kt_gsc_token(): string {
    $c = json_decode((string) kt_gsc_setting('gsc_token'), true);
    if (is_array($c) && ($c['exp'] ?? 0) > time() + 60 && !empty($c['t'])) return (string) $c['t'];
    $k = kt_gsc_key();
    if (!$k) throw new RuntimeException('Search Console is not connected.');
    $b64 = fn(string $s) => rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
    $now = time();
    $unsigned = $b64(json_encode(['alg' => 'RS256', 'typ' => 'JWT'])) . '.'
        . $b64(json_encode(['iss' => $k['client_email'], 'scope' => KT_GSC_SCOPE, 'aud' => KT_GSC_TOKEN_URL, 'iat' => $now, 'exp' => $now + 3600]));
    if (!openssl_sign($unsigned, $sig, $k['private_key'], OPENSSL_ALGO_SHA256)) throw new RuntimeException('Could not sign the token request with this key.');
    [$code, $body] = kt_gsc_http('POST', KT_GSC_TOKEN_URL,
        http_build_query(['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $unsigned . '.' . $b64($sig)]),
        ['Content-Type: application/x-www-form-urlencoded']);
    $j = json_decode($body, true);
    if ($code !== 200 || empty($j['access_token'])) throw new RuntimeException('Google sign-in failed — ' . kt_gsc_err($code, $body));
    set_setting('gsc_token', json_encode(['t' => $j['access_token'], 'exp' => $now + (int) ($j['expires_in'] ?? 3600)]));
    return (string) $j['access_token'];
}

/** Call the Search Console API. */
function kt_gsc_call(string $method, string $path, ?array $json = null): array {
    $tok = kt_gsc_token();
    [$code, $body] = kt_gsc_http($method, KT_GSC_API . $path, $json === null ? '' : json_encode($json),
        ['Authorization: Bearer ' . $tok, 'Content-Type: application/json']);
    if ($code === 401) { set_setting('gsc_token', ''); }
    if ($code < 200 || $code >= 300) throw new RuntimeException(kt_gsc_err($code, $body));
    $j = json_decode($body, true);
    return is_array($j) ? $j : [];
}

/** Properties this key can read: [siteUrl => permissionLevel]. */
function kt_gsc_sites(): array {
    $out = [];
    foreach (kt_gsc_call('GET', '/sites')['siteEntry'] ?? [] as $s) if (($s['permissionLevel'] ?? '') !== 'siteUnverifiedUser') $out[$s['siteUrl']] = $s['permissionLevel'] ?? '';
    return $out;
}

/** The property to read: the saved one, else the one that matches this site (domain property first). */
function kt_gsc_pick_site(array $sites): string {
    $host = (string) parse_url(SITE_URL, PHP_URL_HOST);
    $base = preg_replace('/^www\./', '', $host);
    foreach (["sc-domain:$host", "sc-domain:$base", "https://$host/", "http://$host/", 'https://www.' . $base . '/'] as $c) if (isset($sites[$c])) return $c;
    foreach (array_keys($sites) as $s) if (str_contains($s, $base)) return $s;
    return '';
}

/** Connect test: sign in, list properties, choose one. Returns [ok, message]. */
function kt_gsc_test(): array {
    try {
        $sites = kt_gsc_sites();
        set_setting('gsc_sites', json_encode(array_keys($sites)));
        $site = (string) kt_gsc_setting('gsc_site');
        if ($site === '' || !isset($sites[$site])) $site = kt_gsc_pick_site($sites);
        if ($site === '') {
            return [false, $sites ? 'Signed in, but this key cannot read ' . parse_url(SITE_URL, PHP_URL_HOST) . '. It can read: ' . implode(', ', array_keys($sites)) . '. Add ' . kt_gsc_email() . ' as a user of the right property in Search Console.'
                                  : 'Signed in, but the key has no Search Console property yet. In Search Console → Settings → Users and permissions → Add user, add ' . kt_gsc_email() . ' (permission: Restricted).'];
        }
        set_setting('gsc_site', $site);
        set_setting('gsc_last_error', '');
        return [true, "Connected to $site."];
    } catch (Throwable $e) {
        set_setting('gsc_last_error', date('d M H:i') . ' — ' . $e->getMessage());
        return [false, $e->getMessage()];
    }
}

/* ---------------------------------------------------------------- copying the numbers */

/** All rows for $a..$b with the given dimensions (date first), page by page. */
function kt_gsc_fetch(string $site, string $a, string $b, array $dims): array {
    $rows = []; $start = 0; $limit = 25000;
    do {
        $j = kt_gsc_call('POST', '/sites/' . rawurlencode($site) . '/searchAnalytics/query',
            ['startDate' => $a, 'endDate' => $b, 'dimensions' => array_merge(['date'], $dims), 'rowLimit' => $limit, 'startRow' => $start, 'dataState' => 'all']);
        $got = $j['rows'] ?? [];
        foreach ($got as $r) $rows[] = $r;
        $start += $limit;
    } while (count($got) === $limit && $start < 500000);
    return $rows;
}

/** Copy $a..$b from Google into gsc_daily (replacing those days). Returns the number of rows stored. */
function kt_gsc_store(string $site, string $a, string $b): int {
    kt_gsc_api_ensure();
    $data = [];
    foreach (KT_GSC_KINDS as $kind => $dims) $data[$kind] = kt_gsc_fetch($site, $a, $b, $dims);   // fetch everything first, then replace
    $T = tbl('gsc_daily'); $n = 0;
    db()->beginTransaction();
    try {
        q("DELETE FROM $T WHERE day BETWEEN :a AND :b", [':a' => $a, ':b' => $b]);
        foreach ($data as $kind => $rows) {
            foreach (array_chunk($rows, 400) as $chunk) {
                $ph = []; $p = [];
                foreach ($chunk as $r) {
                    $day = (string) ($r['keys'][0] ?? '');
                    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $day)) continue;
                    $k = $kind === 't' ? '' : mb_substr((string) ($r['keys'][1] ?? ''), 0, 600);
                    $impr = (int) ($r['impressions'] ?? 0);
                    $ph[] = '(?,?,?,?,?,?,?)';
                    array_push($p, $day, $kind, md5($k), $k, (int) ($r['clicks'] ?? 0), $impr, (float) ($r['position'] ?? 0) * $impr);
                }
                if ($ph) { q("INSERT INTO $T (day, kind, kh, k, clicks, impr, posw) VALUES " . implode(',', $ph)
                             . " ON DUPLICATE KEY UPDATE clicks = clicks + VALUES(clicks), impr = impr + VALUES(impr), posw = posw + VALUES(posw)", $p); $n += count($ph); }
            }
        }
        db()->commit();
    } catch (Throwable $e) { db()->rollBack(); throw $e; }
    return $n;
}

/**
 * Daily job: refresh the last 5 days, then fill older days (up to 60 days a run) until 16 months are in.
 * Also used by the "Update now" button. $budget = seconds to keep filling.
 */
function kt_job_gsc_sync($ctx = null, int $budget = 45): string {
    if (!kt_gsc_connected()) return 'Search Console not connected (Admin → Full Report → Google).';
    $t0 = time();
    try {
        $site = (string) kt_gsc_setting('gsc_site');
        if ($site === '') { [$ok, $msg] = kt_gsc_test(); if (!$ok) return $msg; $site = (string) kt_gsc_setting('gsc_site'); }
        $end = date('Y-m-d', strtotime('-1 day'));
        $recentFrom = date('Y-m-d', strtotime('-5 days'));
        $n = kt_gsc_store($site, $recentFrom, $end);
        $filled = (string) kt_gsc_setting('gsc_filled_from') ?: $recentFrom;
        $oldest = date('Y-m-d', strtotime('-' . KT_GSC_KEEP_DAYS . ' days'));
        while ($filled > $oldest && time() - $t0 < $budget) {
            $b = date('Y-m-d', strtotime($filled . ' -1 day'));
            $a = max($oldest, date('Y-m-d', strtotime($b . ' -59 days')));
            $n += kt_gsc_store($site, $a, $b);
            $filled = $a;
            set_setting('gsc_filled_from', $filled);
        }
        if ((string) kt_gsc_setting('gsc_filled_from') === '') set_setting('gsc_filled_from', $filled);
        q("DELETE FROM " . tbl('gsc_daily') . " WHERE day < :o", [':o' => $oldest]);
        set_setting('gsc_last_sync', date('Y-m-d H:i'));
        set_setting('gsc_last_error', '');
        return "Search Console: $n rows stored; data from $filled to $end.";
    } catch (Throwable $e) {
        set_setting('gsc_last_error', date('d M H:i') . ' — ' . $e->getMessage());
        if ($ctx !== null) throw $e;   // scheduler run: show it as failed in Cron / Scheduler
        return 'Search Console sync failed: ' . $e->getMessage();
    }
}

/* ---------------------------------------------------------------- reading it back for the report */

/** First and last day stored, or ['', '']. */
function kt_gsc_span(): array {
    try { kt_gsc_api_ensure(); $r = one("SELECT MIN(day) a, MAX(day) b FROM " . tbl('gsc_daily') . " WHERE kind = 't'"); return [(string) ($r['a'] ?? ''), (string) ($r['b'] ?? '')]; }
    catch (Throwable $e) { return ['', '']; }
}

/** Google numbers for $a..$b: totals, per day, and the top search words, pages, devices and countries. */
function kt_gsc_range(string $a, string $b, int $limit = 1000): array {
    kt_gsc_api_ensure();
    $T = tbl('gsc_daily'); $R = [':a' => $a, ':b' => $b];
    $fix = function (array $r): array {
        $i = (int) $r['impr']; $c = (int) $r['clicks'];
        return [(string) ($r['k'] ?? ''), $c, $i, $i ? round(100 * $c / $i, 2) : 0.0, $i ? round((float) $r['posw'] / $i, 1) : 0.0];
    };
    $tot = one("SELECT SUM(clicks) clicks, SUM(impr) impr, SUM(posw) posw FROM $T WHERE kind = 't' AND day BETWEEN :a AND :b", $R) ?: [];
    $out = ['total' => $fix($tot + ['k' => '', 'clicks' => 0, 'impr' => 0, 'posw' => 0]), 'daily' => []];
    foreach (all("SELECT day, clicks, impr FROM $T WHERE kind = 't' AND day BETWEEN :a AND :b ORDER BY day", $R) as $r) $out['daily'][$r['day']] = [(int) $r['clicks'], (int) $r['impr']];
    foreach (['q' => 'queries', 'p' => 'pages', 'd' => 'devices', 'c' => 'countries'] as $kind => $name)
        $out[$name] = array_map($fix, all("SELECT k, SUM(clicks) clicks, SUM(impr) impr, SUM(posw) posw FROM $T WHERE kind = '$kind' AND day BETWEEN :a AND :b
                                          GROUP BY kh, k ORDER BY clicks DESC, impr DESC LIMIT " . (int) $limit, $R));
    return $out;
}
