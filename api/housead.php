<?php
/**
 * KRISHNA TOOLS — house ad beacon (see includes/house_ads.php).
 * Body (JSON): { e: "imp" | "click", id: <card id>, s: "<tool slug>" }
 * Always answers 204 so a counting problem never shows up for the visitor.
 */
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/analytics.php';
require_once __DIR__ . '/../includes/ratelimit.php';
require_once __DIR__ . '/../includes/house_ads.php';

header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !kt_is_bot_ua((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''))) {
    $in = json_decode((string) file_get_contents('php://input', false, null, 0, 1024), true);
    $slug = is_array($in) ? (string) ($in['s'] ?? '') : '';
    if (is_array($in) && preg_match('/^[a-z0-9-]{1,120}$/', $slug) && kt_tool($slug)) {
        try {
            if (rate_limit('housead', 600, 3600)) kt_hads_count((int) ($in['id'] ?? 0), $slug, (string) ($in['e'] ?? ''));
        } catch (Throwable $e) { /* never break the page */ }
    }
}
http_response_code(204);
