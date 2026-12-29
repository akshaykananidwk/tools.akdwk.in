<?php
/**
 * KRISHNA TOOLS — numbers for Admin → Full Report (admin/report.php).
 *
 * Sources: first-party visits (page_views, see includes/analytics.php), sign-ups, payments,
 * house-ad counts, words typed into the site search (search_log) and Google Search Console
 * (includes/gsc_api.php). A day that is over never changes, so finished days are computed
 * once and cached in logs/report_cache/ (denied to the web by logs/.htaccess); only today is
 * counted live. Nothing here is shown to visitors.
 *
 * Words used in the report:
 *   visitor  = one browser (random id kept in the browser), counted once per period
 *   visit    = a visitor's first page on a day (so a visitor who comes on 3 days = 3 visits)
 *   view     = one page opened;  use = a tool actually used (calculation run, file made …)
 */
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/analytics.php';

const KT_REP_CACHE_DIR = __DIR__ . '/../logs/report_cache';
const KT_REP_VER = 2;                  // bump to ignore old cache files after a change here
const KT_REP_GOOGLE = "ref_host LIKE '%google%'";

/** Run $fn once per $ttl seconds for $key; the result is kept as JSON in logs/report_cache/. */
function kt_rep_cache(string $key, int $ttl, callable $fn, bool $fresh = false) {
    $f = KT_REP_CACHE_DIR . '/' . md5(KT_REP_VER . '|' . DB_PREFIX . '|' . $key) . '.json';
    if (!$fresh && is_file($f) && filemtime($f) > time() - $ttl) {
        $d = json_decode((string) @file_get_contents($f), true);
        if (is_array($d) && array_key_exists('v', $d)) return $d['v'];
    }
    $v = $fn();
    if (is_dir(KT_REP_CACHE_DIR) || @mkdir(KT_REP_CACHE_DIR, 0755, true)) {
        $tmp = $f . '.' . getmypid() . '.tmp';
        if (@file_put_contents($tmp, json_encode(['v' => $v], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !== false) @rename($tmp, $f);
        if (mt_rand(1, 25) === 1) foreach (glob(KT_REP_CACHE_DIR . '/*.json') ?: [] as $old) if (filemtime($old) < time() - 3 * 86400) @unlink($old);
    }
    return $v;
}

/** Add two nested arrays of numbers key by key (used to join cached days with today). */
function kt_rep_add($x, $y) {
    if (!is_array($y)) return (is_array($x) ? 0 : ($x ?? 0)) + $y;
    if (!is_array($x)) $x = [];
    foreach ($y as $k => $v) $x[$k] = kt_rep_add($x[$k] ?? null, $v);
    return $x;
}

/** Friendly source name for a referrer host ('' = typed address, bookmark or an app that hides the referrer). */
function kt_rep_source(string $h): string {
    $h = strtolower($h);
    if ($h === '') return 'Direct / bookmark / app';
    if (preg_match('/(^|\.)google\.|googlequicksearchbox|^google$/', $h)) return 'Google';
    if (preg_match('/(^|\.)bing\./', $h)) return 'Bing';
    if (preg_match('/(^|\.)(facebook|fb)\.(com|me)$|^m\.facebook|^l\.facebook|^lm\.facebook/', $h)) return 'Facebook';
    if (str_contains($h, 'instagram')) return 'Instagram';
    if (preg_match('/whatsapp|^wa\.me$/', $h)) return 'WhatsApp';
    if (str_contains($h, 'youtube')) return 'YouTube';
    if (preg_match('/^t\.co$|twitter\.com$|(^|\.)x\.com$/', $h)) return 'X / Twitter';
    if (str_contains($h, 'duckduckgo')) return 'DuckDuckGo';
    if (str_contains($h, 'yahoo')) return 'Yahoo';
    if (preg_match('/(^|\.)yandex\./', $h)) return 'Yandex';
    if (preg_match('/chatgpt\.com|openai\.com|perplexity\.ai|claude\.ai|gemini\.google|copilot\.microsoft/', $h)) return 'AI assistants';
    if (preg_match('/(^|\.)akdwk\.in$/', $h)) return 'Our other sites (akdwk.in)';
    return preg_replace('/^(www\.|m\.)/', '', $h);
}
function kt_rep_is_search(string $src): bool { return in_array($src, ['Google', 'Bing', 'DuckDuckGo', 'Yahoo', 'Yandex'], true); }

/** First day with tracked data ('' when there is none). */
function kt_rep_first_day(): string {
    static $d = null;
    if ($d === null) { $m = scalar("SELECT MIN(created_at) FROM " . tbl('page_views')); $d = $m ? substr((string) $m, 0, 10) : ''; }
    return $d;
}

/** The fixed periods: key => [label, from, to]. Weeks start on Monday. */
function kt_rep_periods(): array {
    $t = date('Y-m-d'); $y = date('Y-m-d', strtotime('-1 day'));
    $first = kt_rep_first_day() ?: $t;
    return [
        'today'     => ['Today', $t, $t],
        'yesterday' => ['Yesterday', $y, $y],
        'week'      => ['This week', date('Y-m-d', strtotime('monday this week')), $t],
        '7d'        => ['Last 7 days', date('Y-m-d', strtotime('-6 days')), $t],
        '30d'       => ['Last 30 days', date('Y-m-d', strtotime('-29 days')), $t],
        'month'     => ['This month', date('Y-m-01'), $t],
        'lastmonth' => ['Last month', date('Y-m-01', strtotime('first day of last month')), date('Y-m-t', strtotime('last day of last month'))],
        'year'      => ['This year', date('Y-01-01'), $t],
        'all'       => ['All time', min($first, $t), $t],
    ];
}

/* ---------------------------------------------------------------- per-day totals */

/** Per-day numbers for $a..$b (no cache): day => [visitors (= visits), views, uses, google visits, new visitors, sign-ups, paid orders, revenue]. */
function kt_rep_days_calc(string $a, string $b): array {
    $PV = tbl('page_views');
    $R = [':a' => "$a 00:00:00", ':b' => "$b 23:59:59"];
    $out = [];
    foreach (all("SELECT DATE(created_at) d, COUNT(DISTINCT vid) vis, SUM(kind='view') v, SUM(kind='use') u, SUM(kind='view' AND " . KT_REP_GOOGLE . ") g
                  FROM $PV WHERE created_at BETWEEN :a AND :b GROUP BY DATE(created_at)", $R) as $r)
        $out[$r['d']] = [(int) $r['vis'], (int) $r['v'], (int) $r['u'], (int) $r['g'], 0, 0, 0, 0.0];
    // New visitors: the day of each browser's first-ever visit.
    if ($a === $b) {
        $n = (int) scalar("SELECT COUNT(DISTINCT t.vid) FROM $PV t WHERE t.created_at BETWEEN :a AND :b
                           AND NOT EXISTS (SELECT 1 FROM $PV o WHERE o.vid = t.vid AND o.created_at < :c)", $R + [':c' => "$a 00:00:00"]);
        if ($n) { $out[$a] ??= [0, 0, 0, 0, 0, 0, 0, 0.0]; $out[$a][4] = $n; }
    } else {
        foreach (all("SELECT DATE(f) d, COUNT(*) n FROM (SELECT MIN(created_at) f FROM $PV GROUP BY vid) x WHERE f BETWEEN :a AND :b GROUP BY DATE(f)", $R) as $r) {
            $out[$r['d']] ??= [0, 0, 0, 0, 0, 0, 0, 0.0]; $out[$r['d']][4] = (int) $r['n'];
        }
    }
    try {
        foreach (all("SELECT DATE(created_at) d, COUNT(*) n FROM " . tbl('users') . " WHERE created_at BETWEEN :a AND :b AND role <> 'admin' GROUP BY DATE(created_at)", $R) as $r) {
            $out[$r['d']] ??= [0, 0, 0, 0, 0, 0, 0, 0.0]; $out[$r['d']][5] = (int) $r['n'];
        }
        foreach (all("SELECT DATE(created_at) d, COUNT(*) n, SUM(amount) s FROM " . tbl('payments') . " WHERE status = 'paid' AND created_at BETWEEN :a AND :b GROUP BY DATE(created_at)", $R) as $r) {
            $out[$r['d']] ??= [0, 0, 0, 0, 0, 0, 0, 0.0]; $out[$r['d']][6] = (int) $r['n']; $out[$r['d']][7] = round((float) $r['s'], 2);
        }
    } catch (Throwable $e) { /* users / payments tables are optional for the report */ }
    ksort($out);
    return $out;
}

/** Per-day numbers for every tracked day: finished days from the daily cache, today live. */
function kt_rep_days(bool $fresh = false): array {
    $t = date('Y-m-d'); $y = date('Y-m-d', strtotime('-1 day'));
    $first = kt_rep_first_day();
    if ($first === '') return [];
    $past = $first <= $y ? kt_rep_cache("days|$first|$y", 3 * 3600, fn() => kt_rep_days_calc($first, $y), $fresh) : [];
    return $past + kt_rep_days_calc($t, $t);
}

/** Sum the per-day rows for $a..$b. Index 0 becomes "visits" (visitors summed day by day). */
function kt_rep_sum_days(array $days, string $a, string $b): array {
    $s = [0, 0, 0, 0, 0, 0, 0, 0.0];
    foreach ($days as $d => $r) if ($d >= $a && $d <= $b) foreach ($r as $i => $v) $s[$i] += $v;
    return ['visits' => $s[0], 'views' => $s[1], 'uses' => $s[2], 'google' => $s[3], 'new' => $s[4], 'signups' => $s[5], 'orders' => $s[6], 'revenue' => $s[7]];
}

/** Distinct visitors in each [from, to] range, in one pass over the table. $ranges: key => [from, to]. */
function kt_rep_visitors(array $ranges, bool $fresh = false): array {
    if (!$ranges) return [];
    $key = 'vis|' . md5(json_encode($ranges));
    $live = max(array_column($ranges, 1)) >= date('Y-m-d');
    return kt_rep_cache($key, $live ? 600 : 86400, function () use ($ranges) {
        $sel = []; $p = []; $i = 0; $min = '9999';
        foreach ($ranges as $k => [$a, $b]) {
            $sel[] = "COUNT(DISTINCT CASE WHEN created_at BETWEEN :a$i AND :b$i THEN vid END) AS c$i";
            $p[":a$i"] = "$a 00:00:00"; $p[":b$i"] = "$b 23:59:59"; $min = min($min, $a); $i++;
        }
        $p[':m'] = "$min 00:00:00";
        $r = one("SELECT " . implode(', ', $sel) . " FROM " . tbl('page_views') . " WHERE created_at >= :m", $p) ?: [];
        $out = []; $i = 0;
        foreach (array_keys($ranges) as $k) { $out[$k] = (int) ($r["c$i"] ?? 0); $i++; }
        return $out;
    }, $fresh);
}

/* ---------------------------------------------------------------- breakdowns for a period */

/** Pages, sources, devices, places, hours for $a..$b (no cache). All numbers add up across ranges. */
function kt_rep_breakdown_calc(string $a, string $b): array {
    $PV = tbl('page_views'); $GEO = tbl('ip_geo');
    $R = [':a' => "$a 00:00:00", ':b' => "$b 23:59:59"];
    $o = ['paths' => [], 'land' => [], 'src' => [], 'dev' => [], 'geo' => [], 'hours' => array_fill(0, 24, 0), 'wd' => array_fill(0, 7, 0)];
    // Views and tool uses per page.
    foreach (all("SELECT path, SUM(kind='view') v, SUM(kind='use') u FROM $PV WHERE created_at BETWEEN :a AND :b GROUP BY path", $R) as $r)
        $o['paths'][$r['path']] = [(int) $r['v'], (int) $r['u']];
    // Views by hour and by weekday (0 = Monday).
    foreach (all("SELECT HOUR(created_at) h, WEEKDAY(created_at) w, COUNT(*) n FROM $PV WHERE created_at BETWEEN :a AND :b AND kind = 'view' GROUP BY HOUR(created_at), WEEKDAY(created_at)", $R) as $r) {
        $o['hours'][(int) $r['h']] += (int) $r['n']; $o['wd'][(int) $r['w']] += (int) $r['n'];
    }
    // Visits: each visitor's first page of the day, with where it came from and the device.
    $first = "SELECT MIN(id) fid FROM $PV WHERE created_at BETWEEN :a AND :b AND kind = 'view' GROUP BY vid, DATE(created_at)";
    foreach (all("SELECT p.path, COALESCE(p.ref_host, '') r, COALESCE(p.device, '') d, COUNT(*) n FROM $PV p JOIN ($first) f ON f.fid = p.id GROUP BY p.path, r, d", $R) as $r) {
        $n = (int) $r['n']; $src = kt_rep_source($r['r']);
        $o['land'][$r['path']] ??= [0, 0, 0];
        $o['land'][$r['path']][0] += $n;
        if ($src === 'Google') $o['land'][$r['path']][1] += $n;
        if (kt_rep_is_search($src)) $o['land'][$r['path']][2] += $n;
        $o['src'][$r['r']] = ($o['src'][$r['r']] ?? 0) + $n;
        $o['dev'][$r['d']] = ($o['dev'][$r['d']] ?? 0) + $n;
    }
    foreach (all("SELECT COALESCE(g.city, '') c, COALESCE(g.region, '') rg, COALESCE(g.country, '') co, COUNT(*) n
                  FROM $PV p JOIN ($first) f ON f.fid = p.id LEFT JOIN $GEO g ON g.ip = p.ip GROUP BY c, rg, co", $R) as $r)
        $o['geo'][$r['c'] . '|' . $r['rg'] . '|' . $r['co']] = (int) $r['n'];
    return $o;
}

/** Breakdown for $a..$b: finished days cached, today live. */
function kt_rep_breakdown(string $a, string $b, bool $fresh = false): array {
    $t = date('Y-m-d'); $y = date('Y-m-d', strtotime('-1 day'));
    $out = [];
    $pastEnd = min($b, $y);
    // Cities are looked up a few minutes after a visit, so a range that ends yesterday is refreshed every 3 hours.
    if ($a <= $pastEnd) $out = kt_rep_cache("bd|$a|$pastEnd", $pastEnd === $y ? 3 * 3600 : 86400, fn() => kt_rep_breakdown_calc($a, $pastEnd), $fresh);
    if ($a <= $t && $b >= $t) $out = kt_rep_add($out, kt_rep_breakdown_calc($t, $t));
    return $out + ['paths' => [], 'land' => [], 'src' => [], 'dev' => [], 'geo' => [], 'hours' => array_fill(0, 24, 0), 'wd' => array_fill(0, 7, 0)];
}

/** Hour by hour for $a..$b (every hour is listed, also the empty ones, up to now): [[day, hour, visitors, views, views from Google, converter views, tool views, tool uses], …] */
function kt_rep_hourly(string $a, string $b): array {
    $a = max($a, kt_rep_first_day() ?: $a);
    $got = [];
    foreach (all("SELECT DATE(created_at) d, HOUR(created_at) h, COUNT(DISTINCT vid) vis, SUM(kind='view') v, SUM(kind='view' AND " . KT_REP_GOOGLE . ") g,
                         SUM(kind='view' AND path LIKE '/convert/%') c, SUM(kind='view' AND path LIKE '/tool/%') t, SUM(kind='use') u
                  FROM " . tbl('page_views') . " WHERE created_at BETWEEN :a AND :b GROUP BY DATE(created_at), HOUR(created_at)", [':a' => "$a 00:00:00", ':b' => "$b 23:59:59"]) as $r)
        $got[$r['d']][(int) $r['h']] = [(int) $r['vis'], (int) $r['v'], (int) $r['g'], (int) $r['c'], (int) $r['t'], (int) $r['u']];
    $out = []; $now = date('Y-m-d H');
    for ($d = $a; $d <= $b; $d = date('Y-m-d', strtotime("$d +1 day")))
        for ($h = 0; $h < 24; $h++) {
            if (sprintf('%s %02d', $d, $h) > $now) break 2;
            $out[] = array_merge([$d, sprintf('%02d:00', $h)], $got[$d][$h] ?? [0, 0, 0, 0, 0, 0]);
        }
    return $out;
}

/** One CSV file as text (with a BOM, so Excel shows Gujarati and ₹ correctly). */
function kt_rep_csv(array $head, array $rows): string {
    $o = fopen('php://temp', 'w+'); fwrite($o, "\xEF\xBB\xBF"); fputcsv($o, $head, ',', '"', '\\');
    // A cell that starts with = + - @ would run as a formula in Excel (search words are typed by visitors): keep it as text.
    foreach ($rows as $r) { unset($r['slug']); fputcsv($o, array_map(fn($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v, array_values($r)), ',', '"', '\\'); }
    rewind($o); $s = (string) stream_get_contents($o); fclose($o);
    return $s;
}

/** Send [file name => content] as one ZIP download. Returns an error text when it cannot be made; does not return on success. */
function kt_rep_send_zip(string $name, array $files): string {
    if (!class_exists('ZipArchive')) return 'The PHP "zip" extension is off on this server, so the ZIP could not be made. Turn it on in cPanel → Select PHP Version → Extensions.';
    $tmp = tempnam(sys_get_temp_dir(), 'ktrep');
    $z = new ZipArchive();
    if (!$tmp || $z->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) return 'The ZIP file could not be made. Please try again.';
    foreach ($files as $f => $c) $z->addFromString($f, $c);
    if (!$z->close()) { @unlink($tmp); return 'The ZIP file could not be made. Please try again.'; }
    while (ob_get_level()) ob_end_clean();
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $name . '"');
    header('Content-Length: ' . filesize($tmp));
    header('Cache-Control: no-store');
    readfile($tmp); @unlink($tmp);
    exit;
}

/* ---------------------------------------------------------------- tables built from a breakdown */

/** What kind of page a path is, and the key to group it under. */
function kt_rep_page_kind(string $path): array {
    if (preg_match('#^/tool/([a-z0-9-]+)/?$#', $path, $m)) return ['tool', $m[1]];
    if (preg_match('#^/(?:embed)/([a-z0-9-]+)/?$#', $path, $m)) return ['embed', $m[1]];
    if (preg_match('#^/convert/([a-z0-9.\-]+)/?$#', $path, $m)) return ['convert', $m[1]];
    if (preg_match('#^/category/([a-z0-9-]+)/?$#', $path, $m)) return ['category', $m[1]];
    if (preg_match('#^/blog(?:/([a-z0-9-]+))?/?$#', $path, $m)) return ['blog', $m[1] ?? ''];
    if ($path === '/' || $path === '/index.php') return ['home', ''];
    return ['page', $path];
}

/** Tools, converters, categories, blog and other pages with views, uses, visits and Google visits. */
function kt_rep_tables(array $bd): array {
    $cats = []; foreach (kt_categories() as $c) $cats[$c['slug']] = $c['name_en'];
    $t = ['tools' => [], 'convert' => [], 'cats' => [], 'blog' => [], 'pages' => [], 'kinds' => []];
    $kindLabel = ['tool' => 'Tool pages', 'embed' => 'Tools embedded on other sites', 'convert' => 'Converter pages', 'category' => 'Category pages', 'blog' => 'Blog', 'home' => 'Home page', 'page' => 'Other pages'];
    foreach ($bd['paths'] + array_fill_keys(array_keys($bd['land']), [0, 0]) as $path => [$v, $u]) {
        [$kind, $key] = kt_rep_page_kind((string) $path);
        [$in, $g, $s] = $bd['land'][$path] ?? [0, 0, 0];
        $t['kinds'][$kindLabel[$kind]] = kt_rep_add($t['kinds'][$kindLabel[$kind]] ?? null, [$v, $u, $in, $g]);
        $t['pages'][$path] = [$v, $u, $in, $g];
        if ($kind === 'tool' || $kind === 'embed') {
            $tool = kt_tool($key);
            $row = &$t['tools'][$key];
            $row = ($row ?? ['name' => $tool ? $tool['name_en'] : $key, 'cat' => $tool['cat'] ?? '', 'v' => 0, 'u' => 0, 'in' => 0, 'g' => 0, 'emb' => 0, 'known' => (bool) $tool]);
            if ($kind === 'embed') { $row['emb'] += $v; $row['u'] += $u; }
            else { $row['v'] += $v; $row['u'] += $u; $row['in'] += $in; $row['g'] += $g; }
            unset($row);
            if ($tool) { $c = $tool['cat']; $t['cats'][$c] ??= ['name' => $cats[$c] ?? $c, 'v' => 0, 'u' => 0, 'in' => 0, 'g' => 0, 'tools' => 0, 'catv' => 0]; $t['cats'][$c]['v'] += $v; $t['cats'][$c]['u'] += $u; $t['cats'][$c]['in'] += $in; $t['cats'][$c]['g'] += $g; }
        } elseif ($kind === 'convert') {
            // "100-quintal-to-kilogram" is a number page of the pair "quintal-to-kilogram".
            $pair = preg_replace('/^\d+(?:\.\d+)?-/', '', $key); $num = $pair !== $key;
            $row = &$t['convert'][$pair];
            $row = ($row ?? ['v' => 0, 'in' => 0, 'g' => 0, 'pages' => 0, 'numv' => 0]);
            $row['v'] += $v; $row['in'] += $in; $row['g'] += $g; $row['pages']++; if ($num) $row['numv'] += $v;
            unset($row);
        } elseif ($kind === 'category') {
            $t['cats'][$key] ??= ['name' => $cats[$key] ?? $key, 'v' => 0, 'u' => 0, 'in' => 0, 'g' => 0, 'tools' => 0, 'catv' => 0];
            $t['cats'][$key]['catv'] += $v; $t['cats'][$key]['in'] += $in; $t['cats'][$key]['g'] += $g;
        } elseif ($kind === 'blog') {
            $t['blog'][$path] = [$v, $in, $g];
        }
    }
    foreach ($t['tools'] as $slug => $r) if ($r['known'] && isset($t['cats'][$r['cat']]) && $r['v'] > 0) $t['cats'][$r['cat']]['tools']++;
    uasort($t['tools'], fn($x, $y) => [$y['v'] + $y['emb'], $y['u']] <=> [$x['v'] + $x['emb'], $x['u']]);
    uasort($t['convert'], fn($x, $y) => $y['v'] <=> $x['v']);
    uasort($t['cats'], fn($x, $y) => ($y['v'] + $y['catv']) <=> ($x['v'] + $x['catv']));
    uasort($t['pages'], fn($x, $y) => $y[0] <=> $x[0]);
    uasort($t['kinds'], fn($x, $y) => $y[0] <=> $x[0]);
    arsort($t['blog']);
    // Sources: grouped by friendly name, and the raw referring sites.
    $t['src'] = []; $t['hosts'] = [];
    foreach ($bd['src'] as $h => $n) { $s = kt_rep_source((string) $h); $t['src'][$s] = ($t['src'][$s] ?? 0) + $n; if ($h !== '') $t['hosts'][$h] = $n; }
    arsort($t['src']); arsort($t['hosts']);
    $t['dev'] = $bd['dev']; arsort($t['dev']);
    $t['countries'] = []; $t['cities'] = [];
    foreach ($bd['geo'] as $k => $n) {
        [$c, $rg, $co] = explode('|', $k . '||');
        $label = $co === '' ? 'Not located yet' : ($co === 'Local' ? 'Local network' : $co);
        $t['countries'][$label] = ($t['countries'][$label] ?? 0) + $n;
        if ($c !== '' && $c !== 'Local' && $c !== 'Unknown') $t['cities'][$c . ($rg && $rg !== $c ? ', ' . $rg : '') . ' · ' . $co] = $n;
    }
    arsort($t['countries']); arsort($t['cities']);
    return $t;
}

/* ---------------------------------------------------------------- other sources */

/** House-ad (our own product cards) views and clicks per card for $a..$b. */
function kt_rep_house_ads(string $a, string $b): array {
    try {
        return all("SELECT s.ad_id, COALESCE(h.title, CONCAT('Card #', s.ad_id)) title, SUM(s.imps) imps, SUM(s.clicks) clicks
                    FROM " . tbl('house_ad_stats') . " s LEFT JOIN " . tbl('house_ads') . " h ON h.id = s.ad_id
                    WHERE s.day BETWEEN :a AND :b GROUP BY s.ad_id, h.title ORDER BY clicks DESC, imps DESC", [':a' => $a, ':b' => $b]);
    } catch (Throwable $e) { return []; }
}

/** Accounts and money for the report header. */
function kt_rep_accounts(): array {
    try {
        return [
            'users'  => (int) scalar("SELECT COUNT(*) FROM " . tbl('users') . " WHERE role <> 'admin'"),
            'paid'   => (int) scalar("SELECT COUNT(*) FROM " . tbl('users') . " u JOIN " . tbl('plans') . " p ON p.id = u.plan_id WHERE u.plan_expiry > :n AND p.price > 0", [':n' => date('Y-m-d H:i:s')]),
        ];
    } catch (Throwable $e) { return ['users' => 0, 'paid' => 0]; }
}

/* ---------------------------------------------------------------- site search words */

/** Words typed into the site search: counted per day, without anything about who searched. */
function kt_search_log_ensure(): void {
    static $done = false;
    if ($done || setting('search_log_schema', '') === '1') { $done = true; return; }
    q("CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "search_log` (
        `day` DATE NOT NULL,
        `term` VARCHAR(80) NOT NULL,
        `n` INT UNSIGNED NOT NULL DEFAULT 0,
        `results` INT UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY (`day`, `term`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    set_setting('search_log_schema', '1');
    $done = true;
}

/** Normalise a search for counting: lower case, single spaces, long digit runs (phone numbers etc.) hidden. */
function kt_search_term(string $q): string {
    $q = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $q)));
    $q = preg_replace('/\d{5,}/', '#####', $q);
    $q = preg_replace('/\S+@\S+/', '(email)', $q);
    return mb_substr($q, 0, 80);
}

/** Count one search from search.php. Bots and the site owner are not counted; never breaks the page. */
function kt_search_log(string $q, int $results): void {
    try {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        if (kt_is_bot_ua($ua) || (function_exists('is_admin') && is_admin())) return;
        $term = kt_search_term($q);
        if (mb_strlen($term) < 2) return;
        kt_search_log_ensure();
        $t = tbl('search_log'); $day = date('Y-m-d');
        if ((int) scalar("SELECT COUNT(*) FROM $t WHERE day = :d", [':d' => $day]) >= 3000) {   // a spam bot cannot fill the table: past 3,000 different words a day only known words are counted
            q("UPDATE $t SET n = n + 1, results = :r WHERE day = :d AND term = :t", [':d' => $day, ':t' => $term, ':r' => $results]);
        } else {
            q("INSERT INTO $t (day, term, n, results) VALUES (:d, :t, 1, :r)
               ON DUPLICATE KEY UPDATE n = n + 1, results = VALUES(results)", [':d' => $day, ':t' => $term, ':r' => $results]);
        }
        if (mt_rand(1, 500) === 1) q("DELETE FROM $t WHERE day < :o", [':o' => date('Y-m-d', strtotime('-395 days'))]);   // keep 13 months, like visits
    } catch (Throwable $e) { error_log('[search_log] ' . $e->getMessage()); }
}

/** Top site searches for $a..$b: [term, searches, results (latest count)]. */
function kt_rep_searches(string $a, string $b): array {
    try {
        kt_search_log_ensure();
        return all("SELECT term, SUM(n) n, MIN(results) res FROM " . tbl('search_log') . " WHERE day BETWEEN :a AND :b GROUP BY term ORDER BY n DESC LIMIT 500", [':a' => $a, ':b' => $b]);
    } catch (Throwable $e) { return []; }
}
