<?php
/**
 * KRISHNA TOOLS — per-IP rate limiting and guest daily tool limits.
 */
require_once __DIR__ . '/functions.php';

/**
 * Fixed-window limiter stored in the database (table rate_limits), keyed by "action:ip".
 * Kept on the server so a bot cannot reset it by dropping its session cookie.
 * Falls back to the session if the database is unavailable. Returns true if the request is allowed.
 */
function rate_limit(string $action, int $max, int $windowSeconds = 60, ?string $subject = null): bool {
    $key = substr($action . ':' . ($subject ?? client_ip()), 0, 190);
    $now = time();
    try {
        kt_rate_table();
        $row = one("SELECT hits, reset_at FROM " . tbl('rate_limits') . " WHERE k = :k", [':k' => $key]);
        if (!$row || (int) $row['reset_at'] < $now) {
            q("REPLACE INTO " . tbl('rate_limits') . " (k, hits, reset_at) VALUES (:k, 1, :r)", [':k' => $key, ':r' => $now + $windowSeconds]);
            $hits = 1;
        } else {
            q("UPDATE " . tbl('rate_limits') . " SET hits = hits + 1 WHERE k = :k", [':k' => $key]);
            $hits = (int) $row['hits'] + 1;
        }
        if (random_int(1, 200) === 1) q("DELETE FROM " . tbl('rate_limits') . " WHERE reset_at < :n", [':n' => $now]);   // tidy up now and then
        return $hits <= $max;
    } catch (Throwable $e) {
        kt_session_start();
        $bucket = $_SESSION['rl'][$key] ?? ['count' => 0, 'reset' => $now + $windowSeconds];
        if ($now > $bucket['reset']) $bucket = ['count' => 0, 'reset' => $now + $windowSeconds];
        $bucket['count']++;
        $_SESSION['rl'][$key] = $bucket;
        return $bucket['count'] <= $max;
    }
}

/** How many hits a key has in its current window (without counting a new one). */
function rate_hits(string $action, ?string $subject = null): int {
    try {
        kt_rate_table();
        $row = one("SELECT hits, reset_at FROM " . tbl('rate_limits') . " WHERE k = :k", [':k' => substr($action . ':' . ($subject ?? client_ip()), 0, 190)]);
        return $row && (int) $row['reset_at'] >= time() ? (int) $row['hits'] : 0;
    } catch (Throwable $e) { return 0; }
}

/** Forget a key (e.g. failed logins after a successful one). */
function rate_clear(string $action, ?string $subject = null): void {
    try { q("DELETE FROM " . tbl('rate_limits') . " WHERE k = :k", [':k' => substr($action . ':' . ($subject ?? client_ip()), 0, 190)]); } catch (Throwable $e) {}
}

/** Create the rate_limits table on first use (also in sql/krishnatools.sql). */
function kt_rate_table(): void {
    static $done = false;
    if ($done) return;
    $done = true;
    if (setting('rate_limits_schema', '') === '1') return;
    q("CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "rate_limits` (
        `k` VARCHAR(190) NOT NULL PRIMARY KEY,
        `hits` INT UNSIGNED NOT NULL DEFAULT 0,
        `reset_at` INT UNSIGNED NOT NULL,
        KEY `reset_at` (`reset_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    set_setting('rate_limits_schema', '1');
}

/**
 * Guest daily usage for a specific tool (free tier = 3/day/IP).
 * Returns ['allowed'=>bool, 'used'=>int, 'limit'=>int].
 */
function guest_tool_usage(int $toolId, int $limit = 3): array {
    $ip  = client_ip();
    $day = date('Y-m-d');
    $row = one("SELECT id, uses FROM " . tbl('guest_limits') . "
                WHERE ip = :ip AND tool_id = :t AND day = :d",
               [':ip' => $ip, ':t' => $toolId, ':d' => $day]);
    $used = $row ? (int) $row['uses'] : 0;
    return ['allowed' => $used < $limit, 'used' => $used, 'limit' => $limit];
}

/** Increment guest tool usage for today. */
function guest_tool_increment(int $toolId): void {
    $ip  = client_ip();
    $day = date('Y-m-d');
    $row = one("SELECT id FROM " . tbl('guest_limits') . "
                WHERE ip = :ip AND tool_id = :t AND day = :d",
               [':ip' => $ip, ':t' => $toolId, ':d' => $day]);
    if ($row) {
        q("UPDATE " . tbl('guest_limits') . " SET uses = uses + 1 WHERE id = :id", [':id' => $row['id']]);
    } else {
        insert('guest_limits', ['ip' => $ip, 'tool_id' => $toolId, 'uses' => 1, 'day' => $day]);
    }
}
