<?php
/**
 * KRISHNA TOOLS — shared helpers: bootstrap, settings, i18n, escaping, logging.
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/tools_registry.php';
require_once __DIR__ . '/seed_data.php'; // shloks (daily_shlok), plans/templates/blog seeds
require_once __DIR__ . '/ak_earn.php';   // AK Earn partner tracking (no-op until configured)

if (defined('APP_TIMEZONE')) {
    date_default_timezone_set(APP_TIMEZONE);
}

// Production error posture: never print warnings/deprecations to visitors
// (PHP 8.5 deprecates several old cURL/date calls); log them to a file instead.
// (E_STRICT was removed in PHP 8.4 — referencing it would itself warn.)
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
@ini_set('display_errors', '0');
@ini_set('log_errors', '1');
if (defined('KT_LOGS')) @ini_set('error_log', KT_LOGS . '/php_error.log');

/* ── Session ─────────────────────────────────────────────── */
function kt_session_start(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    @ini_set('session.use_strict_mode', '1');      // never accept a session id the server did not create
    @ini_set('session.use_only_cookies', '1');
    session_start();
}

/* ── Settings (cached key/value table) ───────────────────── */
function settings(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $cache = [];
    try {
        foreach (all("SELECT k, v FROM " . tbl('settings')) as $r) {
            $cache[$r['k']] = $r['v'];
        }
    } catch (Throwable $e) { /* table may not exist pre-install */ }
    return $cache;
}

function setting(string $key, $default = null) {
    $s = settings();
    return array_key_exists($key, $s) ? $s[$key] : $default;
}

/** GA4 Measurement ID from Admin → Settings ('' when empty or not a valid G- ID). Loaded only after visitor consent. */
/** Notification.AKDWK.in site ID (visit counter). The browser loads its script only after the visitor clicks "Allow". */
function kt_akn_site(): string {
    $id = defined('AKN_SITE_ID') ? (string) AKN_SITE_ID : '01m502jvh51tdcjbd8ndhn2fsa';
    return preg_match('/^[0-9a-z]{26}$/', $id) ? $id : '';
}

function kt_ga_id(): string {
    $id = strtoupper(trim((string) setting('ga_id', defined('GA_ID') ? GA_ID : '')));
    return preg_match('/^G-[A-Z0-9]{4,20}$/', $id) ? $id : '';
}

function set_setting(string $key, $value): void {
    q("INSERT INTO " . tbl('settings') . " (k, v) VALUES (:k, :v)
       ON DUPLICATE KEY UPDATE v = :v2", [':k' => $key, ':v' => $value, ':v2' => $value]);
}

/* ── i18n ────────────────────────────────────────────────── */
function current_lang(): string {
    // The whole site (public pages and admin) runs in English only.
    return 'en';
}

function lang_pack(): array {
    static $pack = null;
    if ($pack !== null) return $pack;
    $lang = current_lang();
    $file = __DIR__ . '/lang/' . ($lang === 'en' ? 'en' : 'gu') . '.php';
    $pack = is_file($file) ? require $file : [];
    return $pack;
}

/** Translate a key; falls back to the key itself. Supports :placeholders. */
function t(string $key, array $vars = []): string {
    $pack = lang_pack();
    $str  = $pack[$key] ?? $key;
    foreach ($vars as $k => $v) $str = str_replace(':' . $k, (string) $v, $str);
    if (str_contains($str, ':tools') && function_exists('kt_tool_count_label')) $str = str_replace(':tools', kt_tool_count_label(), $str);
    return $str;
}

/**
 * Asset cache-busting version. Changes on every GitHub self-update (so browsers
 * fetch fresh CSS/JS instead of a stale 7-day-cached copy), falling back to the
 * app.js file modification time for manual installs.
 */
function asset_ver(): string {
    static $v = null;
    if ($v !== null) return $v;
    $gh = setting('gh_current_version', '');
    if ($gh !== '') return $v = substr($gh, 0, 8);
    return $v = (string) (@filemtime(KT_ROOT . '/assets/js/app.js') ?: '1');
}

/** The brand/site name in the current language (English default: "Krishna Tools"). */
function brand_name(): string {
    return setting('site_name_en', 'Krishna Tools');
}

/** English-only site: a stored value written in Gujarati script is replaced by $fallback. */
function kt_en_text(?string $value, string $fallback = ''): string {
    $value = (string) $value;
    return preg_match('/[\x{0A80}-\x{0AFF}]/u', $value) ? $fallback : $value;
}

/** Plan feature list ("a|b|c") in English; the installer seeded these in Gujarati. */
function kt_plan_features_en(string $features): array {
    static $map = ['કોઈપણ ટૂલ' => 'Any tool', 'દરરોજ 3 વખત' => '3 uses per day', 'મહત્તમ 5 MB ફાઇલ' => 'Files up to 5 MB',
        'આઉટપુટ પર વોટરમાર્ક' => 'Watermark on output', 'અમર્યાદિત ઉપયોગ' => 'Unlimited use', '100 MB ફાઇલ' => 'Files up to 100 MB',
        'બેચ મોડ' => 'Batch mode', 'વોટરમાર્ક વગર' => 'No watermark', 'ઈમેલ સપોર્ટ' => 'Email support',
        'માસિકના બધા લાભ' => 'Everything in Monthly', 'પ્રાયોરિટી ક્યૂ' => 'Priority queue', 'API કી' => 'API key',
        'બલ્ક ZIP' => 'Bulk ZIP download', 'સેવ્ડ ફાઇલ્સ' => 'Saved files'];
    return array_values(array_filter(array_map(fn($f) => kt_en_text($map[trim($f)] ?? trim($f), ''), explode('|', $features))));
}

/** Pick the language-appropriate field from a row with _gu/_en variants. */
function loc(array $row, string $base): string {
    $suffix = current_lang() === 'en' ? '_en' : '_gu';
    return $row[$base . $suffix] ?? $row[$base . '_gu'] ?? $row[$base . '_en'] ?? '';
}

/* ── Escaping / output ───────────────────────────────────── */
function e(?string $s): string {
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function json_out($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/* ── Client info ─────────────────────────────────────────── */
function client_ip(): string {
    // Only trust forwarding headers when the request really comes from a proxy we sit behind
    // (a private / loopback address, or Cloudflare when setting trust_cloudflare = 1).
    // Otherwise anyone could send a fake X-Forwarded-For and dodge every per-IP limit.
    static $ip = null;
    if ($ip !== null) return $ip;
    $remote = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $fromProxy = filter_var($remote, FILTER_VALIDATE_IP) && !filter_var($remote, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    if (!$fromProxy && function_exists('setting') && setting('trust_cloudflare', '') === '1' && !empty($_SERVER['HTTP_CF_CONNECTING_IP'])) $fromProxy = true;
    if ($fromProxy) {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP'] as $k) {
            if (!empty($_SERVER[$k])) { $c = trim(explode(',', $_SERVER[$k])[0]); if (filter_var($c, FILTER_VALIDATE_IP)) return $ip = $c; }
        }
    }
    return $ip = (filter_var($remote, FILTER_VALIDATE_IP) ? $remote : '0.0.0.0');
}

/* ── Logging ─────────────────────────────────────────────── */
function activity_log(?int $userId, string $action, string $details = ''): void {
    try {
        insert('activity_logs', [
            'user_id' => $userId,
            'action'  => $action,
            'details' => mb_substr($details, 0, 2000),
            'ip'      => client_ip(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    } catch (Throwable $e) { /* logging must never break flow */ }
}

function kt_error_log(string $msg): void {
    if (defined('KT_LOGS')) {
        @error_log('[' . date('c') . '] ' . $msg . "\n", 3, KT_LOGS . '/error.log');
    }
}

/* ── Misc ────────────────────────────────────────────────── */
function money(float $n): string {
    // Note: CURRENCY_SYMBOL is a predefined PHP constant, so we use KT_CURRENCY_SYMBOL.
    return (defined('KT_CURRENCY_SYMBOL') ? KT_CURRENCY_SYMBOL : '₹') . number_format($n, 2);
}

function rand_token(int $len = 24): string {
    return bin2hex(random_bytes(max(8, (int) ($len / 2))));
}

/** Normalise an Indian phone to 91XXXXXXXXXX. */
function normalize_phone(string $num): string {
    $d = preg_replace('/\D+/', '', $num);
    if (strlen($d) === 10) $d = '91' . $d;
    if (strlen($d) === 12 && str_starts_with($d, '91')) return $d;
    // strip leading zeros / country code variants best-effort
    if (strlen($d) > 12 && str_starts_with($d, '91')) return substr($d, 0, 12);
    return $d;
}

/** Is the current visitor on maintenance-exempt path? */
function maintenance_active(): bool {
    return setting('maintenance_mode', '0') === '1';
}

/**
 * Render the daily Bhagavad Gita shlok (rotates by day-of-year).
 * Returns ['sanskrit'=>..., 'gu'=>...].
 */
function daily_shlok(): array {
    $shloks = kt_shloks();
    $idx = ((int) date('z')) % count($shloks);
    return $shloks[$idx];
}

/** Is a festival theme currently active? Returns theme key or ''. */
function festival_theme(): string {
    $m = (int) date('n');
    if ($m === 8) return 'janmashtami'; // August
    return '';
}
