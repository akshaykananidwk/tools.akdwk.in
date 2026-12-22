<?php
/**
 * KRISHNA TOOLS — house ads: one small, clearly labelled card per tool page that points to one of
 * AK Computer's own paid products (no third-party ad network).
 *
 *  - Cards are managed in Admin → House Ads (title, one line, link, categories, keywords, on/off).
 *  - The card is rendered on the server, below the tool (never inside the tool or its result), so
 *    nothing moves when the page loads and no extra file is downloaded.
 *  - Every link carries utm_source=tools, utm_medium=housead, utm_campaign=<tool slug>.
 *  - Impressions (card at least half visible) and clicks are sent by assets/js/app.js to
 *    api/housead.php and counted per card, per tool and per day in house_ad_stats.
 */
require_once __DIR__ . '/functions.php';

/** Create the tables on first use, then add any starting cards that are new in this version. */
function kt_hads_ensure(): void {
    static $done = false;
    if ($done) return;
    $done = true;
    if (setting('house_ads_schema', '') !== '1') {
        $p = DB_PREFIX;
        q("CREATE TABLE IF NOT EXISTS `{$p}house_ads` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(120) NOT NULL,
            `body` VARCHAR(255) NOT NULL DEFAULT '',
            `cta` VARCHAR(40) NOT NULL DEFAULT 'Learn more',
            `url` VARCHAR(255) NOT NULL,
            `cats` VARCHAR(500) NOT NULL DEFAULT '',
            `keywords` VARCHAR(500) NOT NULL DEFAULT '',
            `priority` INT NOT NULL DEFAULT 0,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` DATETIME NOT NULL,
            `updated_at` DATETIME DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        q("CREATE TABLE IF NOT EXISTS `{$p}house_ad_stats` (
            `ad_id` INT UNSIGNED NOT NULL,
            `day` DATE NOT NULL,
            `slug` VARCHAR(120) NOT NULL,
            `imps` INT UNSIGNED NOT NULL DEFAULT 0,
            `clicks` INT UNSIGNED NOT NULL DEFAULT 0,
            PRIMARY KEY (`ad_id`, `day`, `slug`),
            INDEX `has_day` (`day`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        set_setting('house_ads_schema', '1');
    }
    kt_hads_seed();
}

/**
 * Add the starting cards once each: a card with 'since' => N is added when the site first runs a
 * version that has it, so a card the owner later deletes or edits is never added back.
 */
function kt_hads_seed(): void {
    $defs = kt_hads_defaults();
    $latest = max(array_column($defs, 'since'));
    if ((int) setting('house_ads_seed', '0') >= $latest) return;
    // Two page views at the same moment must not add the same card twice: one request seeds, the others skip.
    $lock = DB_PREFIX . 'house_ads_seed';
    if (!(int) scalar("SELECT GET_LOCK(?, 0)", [$lock])) return;
    try {
        $have = scalar("SELECT v FROM " . tbl('settings') . " WHERE k = 'house_ads_seed'");
        if ($have === null) {   // sites from before seeding had versions already have the first 7 cards
            $have = (int) scalar("SELECT COUNT(*) FROM " . tbl('house_ads')) > 0 ? 1 : 0;
        }
        if ((int) $have >= $latest) return;
        $now = date('Y-m-d H:i:s');
        foreach ($defs as $a) {
            if ($a['since'] <= (int) $have) continue;
            unset($a['since']);
            insert('house_ads', $a + ['priority' => 0, 'is_active' => 1, 'created_at' => $now]);
        }
        set_setting('house_ads_seed', (string) $latest);
    } finally {
        q("SELECT RELEASE_LOCK(?)", [$lock]);
    }
}

/** The starting cards. Keywords match words in the tool's slug (e.g. "whatsapp" → whatsapp-direct-message-link). */
function kt_hads_defaults(): array {
    return [
        ['title' => 'Buy CCTV cameras & networking gear', 'body' => 'Today\'s prices for CCTV cameras, DVR/NVR, hard disks, switches and cables — order on WhatsApp from AK Computer, Dwarka.',
         'since' => 1, 'cta' => 'See price list', 'url' => 'https://shop.akdwk.in', 'cats' => 'cctv', 'keywords' => 'cctv,dvr,nvr,network-switch,ip-range,ip-subnet,poe'],
        ['title' => 'One QR code for all your business links', 'body' => 'WhatsApp, Instagram, Google Review, Maps and UPI in one scan, with a print-ready poster and live analytics — ₹99 a year.',
         'since' => 1, 'cta' => 'Get it for ₹99/year', 'url' => 'https://social.akdwk.in', 'cats' => 'media', 'keywords' => 'qr,instagram,youtube,hashtag,social,vcard,link-in-bio,url-shortener'],
        ['title' => 'QR code menu & online ordering for your restaurant', 'body' => 'Digital menu in minutes, online orders with WhatsApp alerts, and bills — made for Indian restaurants.',
         'since' => 1, 'cta' => 'Try Krishna Menu', 'url' => 'https://menu.akdwk.in', 'cats' => 'restaurant', 'keywords' => 'menu,restaurant,tiffin,cafe,gst-calculator,gst-number,invoice-generator,gst-bill'],
        ['title' => 'Get more 5-star Google reviews, automatically', 'body' => 'Review QR stand, AI review writer and daily WhatsApp reports for shops, hotels and services. Pay only for reviews you collect.',
         'since' => 1, 'cta' => 'See how it works', 'url' => 'https://review.akdwk.in', 'cats' => 'business', 'keywords' => 'review,marketing,customer-feedback'],
        ['title' => 'Run your WiFi hotspot from one cloud panel', 'body' => 'MikroTik hotspot & PPPoE: vouchers, staff logins, WhatsApp OTP, usage history and GST billing. 7 days free, then from ₹49/month.',
         'since' => 1, 'cta' => 'Start 7-day free trial', 'url' => 'https://wifi1.akdwk.in', 'cats' => '', 'keywords' => 'internet-speed,wifi,mikrotik,hotspot,my-ip,dns,office-internet,internet-plan'],
        ['title' => 'See your CCTV and office PC from anywhere', 'body' => 'AK VPN: private, encrypted WireGuard access to cameras, PCs and servers — no static IP needed.',
         'since' => 1, 'cta' => 'Learn about AK VPN', 'url' => 'https://vpn.akdwk.in', 'cats' => '', 'keywords' => 'internet-speed,wifi,mikrotik,my-ip,dns,vpn'],
        ['title' => 'Send WhatsApp messages to thousands at once', 'body' => 'Krishna AI: WhatsApp bulk messages, AI chatbot in Gujarati, Hindi and English, delivery reports and API.',
         'since' => 1, 'cta' => 'See plans', 'url' => 'https://bulk.akdwk.in', 'cats' => '', 'keywords' => 'whatsapp'],
        // Added on the owner's request (Dec 2026): every Hotel tool. Priority 1 so it also wins on hotel tools whose
        // address contains another card's keyword (hotel-room-tariff-gst-calculator, hotel-review-reply-generator).
        ['title' => 'Guest WiFi for your hotel, with login vouchers', 'body' => 'Give guests WiFi by voucher or WhatsApp OTP, keep usage history and bill with GST — a MikroTik cloud panel. 7 days free, then from ₹49/month.',
         'since' => 2, 'cta' => 'Start 7-day free trial', 'url' => 'https://wifi1.akdwk.in', 'cats' => 'hotel', 'keywords' => 'hotel,homestay,guest-house', 'priority' => 1],
    ];
}

/** Active cards, read once per request. */
function kt_hads_active(): array {
    static $rows = null;
    if ($rows !== null) return $rows;
    try { kt_hads_ensure(); $rows = all("SELECT * FROM " . tbl('house_ads') . " WHERE is_active = 1 ORDER BY priority DESC, id"); }
    catch (Throwable $e) { $rows = []; }
    return $rows;
}

function kt_hads_list(string $csv): array {
    return array_values(array_filter(array_map(fn($x) => strtolower(trim($x)), explode(',', $csv)), 'strlen'));
}

/**
 * The card for a tool, or null. A keyword found in the tool's slug beats a category match; among
 * equal matches the higher priority wins, and cards with the same priority take turns.
 */
function kt_hads_pick(array $tool): ?array {
    if (setting('house_ads_on', '1') !== '1') return null;
    $slug = (string) ($tool['slug'] ?? ''); $cat = (string) ($tool['cat'] ?? '');
    $best = []; $bestScore = 0;
    foreach (kt_hads_active() as $a) {
        $score = 0;
        foreach (kt_hads_list($a['keywords']) as $k) if (str_contains($slug, $k)) { $score = 2; break; }
        if (!$score && $cat !== '' && in_array($cat, kt_hads_list($a['cats']), true)) $score = 1;
        if (!$score) continue;
        $score = $score * 1000 + (int) $a['priority'];
        if ($score > $bestScore) { $best = [$a]; $bestScore = $score; }
        elseif ($score === $bestScore) $best[] = $a;
    }
    return $best ? $best[random_int(0, count($best) - 1)] : null;
}

/** The link with the tracking parameters (existing query and #fragment are kept). */
function kt_hads_url(string $url, string $slug): string {
    $frag = '';
    if (($h = strpos($url, '#')) !== false) { $frag = substr($url, $h); $url = substr($url, 0, $h); }
    $pu = parse_url($url);
    if ($pu && !empty($pu['host']) && !isset($pu['path']) && !isset($pu['query'])) $url .= '/';   // https://x.in → https://x.in/
    $qs = http_build_query(['utm_source' => 'tools', 'utm_medium' => 'housead', 'utm_campaign' => $slug]);
    return $url . (str_contains($url, '?') ? '&' : '?') . $qs . $frag;
}

/** HTML for the card below the tool ('' when no card matches). */
function kt_hads_html(array $tool): string {
    $a = kt_hads_pick($tool);
    if (!$a) return '';
    $slug = (string) $tool['slug'];
    $host = (string) parse_url($a['url'], PHP_URL_HOST);
    return '<aside class="kt-card hads mb-6" data-hads="' . (int) $a['id'] . '" data-hads-slug="' . e($slug) . '" data-hads-name="' . e($a['title']) . '" aria-label="Advertisement: our own product">'
        . '<span class="hads-label">Ad · from AK Computer</span>'
        . '<a class="hads-link" href="' . e(kt_hads_url($a['url'], $slug)) . '" target="_blank" rel="noopener sponsored">'
        . '<span class="hads-title">' . e($a['title']) . '</span>'
        . ($a['body'] !== '' ? '<span class="hads-body">' . e($a['body']) . '</span>' : '')
        . '<span class="hads-cta">' . e($a['cta'] ?: 'Learn more') . ' → <span class="hads-host">' . e($host) . '</span></span>'
        . '</a></aside>';
}

/** Add one impression or click (called by api/housead.php). */
function kt_hads_count(int $id, string $slug, string $event): bool {
    if (!in_array($event, ['imp', 'click'], true)) return false;
    kt_hads_ensure();
    if (!one("SELECT id FROM " . tbl('house_ads') . " WHERE id = :i", [':i' => $id])) return false;
    $col = $event === 'imp' ? 'imps' : 'clicks';
    q("INSERT INTO " . tbl('house_ad_stats') . " (ad_id, day, slug, imps, clicks) VALUES (:i, :d, :s, :a, :b)
       ON DUPLICATE KEY UPDATE `$col` = `$col` + 1",
      [':i' => $id, ':d' => date('Y-m-d'), ':s' => substr($slug, 0, 120), ':a' => (int) ($event === 'imp'), ':b' => (int) ($event === 'click')]);
    return true;
}
