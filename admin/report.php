<?php
/**
 * KRISHNA TOOLS — Admin → Full Report.
 * One page that answers "what is happening on the site": totals for every period at a glance, a
 * chosen period compared with the one before, what to work on, where visitors come from, what people
 * search on Google and on the site, every tool / converter / page, devices and places, our product
 * cards, sign-ups and payments. Data: includes/report.php and includes/gsc_api.php.
 */
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/report.php';
require_once __DIR__ . '/../includes/gsc_api.php';
require_once __DIR__ . '/../includes/gsc_import.php';
require_admin();
@set_time_limit(120);
kt_analytics_ensure();

/* ---------- Search Console connection (POST) ---------- */
$flash = ''; $flashOk = true;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/layout.php';
    admin_csrf_check();
    $act = (string) ($_POST['gsc'] ?? '');
    if ($act === 'key') {
        $err = kt_gsc_save_key((string) ($_POST['gsc_key'] ?? ''));
        if ($err !== '') { $flash = $err; $flashOk = false; }
        else {
            [$flashOk, $flash] = kt_gsc_test();
            if ($flashOk) $flash .= ' ' . kt_job_gsc_sync(null, 25) . ' Older months are filled in by the daily job.';
            activity_log((int) current_user()['id'], 'admin_gsc_connect', kt_gsc_email());
        }
    } elseif ($act === 'site' && kt_gsc_connected() && in_array((string) ($_POST['gsc_site'] ?? ''), json_decode(kt_gsc_setting('gsc_sites'), true) ?: [], true)) {
        set_setting('gsc_site', (string) $_POST['gsc_site']); set_setting('gsc_filled_from', '');
        q("DELETE FROM " . tbl('gsc_daily'));
        $flash = kt_job_gsc_sync(null, 25);
    } elseif ($act === 'sync' && kt_gsc_connected()) {
        $flash = kt_job_gsc_sync(null, 50); $flashOk = !str_contains($flash, 'failed');
    } elseif ($act === 'off') {
        kt_gsc_disconnect(); try { q("DELETE FROM " . tbl('gsc_daily')); } catch (Throwable $e) {}
        activity_log((int) current_user()['id'], 'admin_gsc_disconnect', '');
        $flash = 'Search Console disconnected and its stored numbers deleted.';
    }
    $_SESSION['rep_flash'] = [$flash, $flashOk];
    header('Location: ' . SITE_URL . '/admin/report.php?' . http_build_query(array_intersect_key($_GET, ['range' => 1, 'from' => 1, 'to' => 1])) . '#google');
    exit;
}
if (!empty($_SESSION['rep_flash'])) { [$flash, $flashOk] = $_SESSION['rep_flash']; unset($_SESSION['rep_flash']); }

/* ---------- Period ---------- */
$fresh = isset($_GET['fresh']);
$P = kt_rep_periods();
$today = date('Y-m-d');
$preset = (string) ($_GET['range'] ?? (isset($_GET['from']) ? 'custom' : '30d'));
if (isset($P[$preset])) { [$label, $from, $to] = $P[$preset]; }
else {
    $okDate = function ($x): bool { $d = is_string($x) ? DateTime::createFromFormat('!Y-m-d', $x) : false; return $d && $d->format('Y-m-d') === $x; };
    $from = $okDate($_GET['from'] ?? '') ? $_GET['from'] : $P['30d'][1];
    $to = $okDate($_GET['to'] ?? '') ? $_GET['to'] : $today;
    if ($from > $to) [$from, $to] = [$to, $from];
    $to = min($to, $today); $preset = 'custom';
    $label = date('d M Y', strtotime($from)) . ' – ' . date('d M Y', strtotime($to));
}
$len = (int) round((strtotime($to) - strtotime($from)) / 86400) + 1;
$pt = date('Y-m-d', strtotime("$from -1 day"));
$pf = date('Y-m-d', strtotime("$from -$len days"));
// For "This month / week / year" compare with the same number of days of the previous month / week / year.
if ($preset === 'month') { $pf = date('Y-m-01', strtotime('first day of last month')); $pt = min(date('Y-m-t', strtotime($pf)), date('Y-m-d', strtotime($pf . ' +' . ($len - 1) . ' days'))); }
if ($preset === 'year') { $pf = (date('Y') - 1) . '-01-01'; $pt = date('Y-m-d', strtotime($pf . ' +' . ($len - 1) . ' days')); }
if ($preset === 'lastmonth') { $pf = date('Y-m-01', strtotime($from . ' -1 month')); $pt = date('Y-m-t', strtotime($pf)); }
$prevLabel = date('d M', strtotime($pf)) . ($pf !== $pt ? ' – ' . date('d M Y', strtotime($pt)) : date(' Y', strtotime($pt)));

/* ---------- Numbers ---------- */
$days = kt_rep_days($fresh);
$ranges = array_map(fn($p) => [$p[1], $p[2]], $P) + ['_sel' => [$from, $to], '_prev' => [$pf, $pt]];
$vis = kt_rep_visitors($ranges, $fresh);
$sum = fn($a, $b, $vk) => kt_rep_sum_days($days, $a, $b) + ['visitors' => $vis[$vk] ?? 0];
$cur = $sum($from, $to, '_sel'); $prev = $sum($pf, $pt, '_prev');
$glance = []; foreach ($P as $k => [$l, $a, $b]) $glance[$k] = ['label' => $l, 'from' => $a, 'to' => $b] + $sum($a, $b, $k);

$bd = kt_rep_breakdown($from, $to, $fresh); $tb = kt_rep_tables($bd);
$tbp = kt_rep_tables(kt_rep_breakdown($pf, $pt));
$ads = kt_rep_house_ads($from, $to);
$searches = kt_rep_searches($from, $to);
$acc = kt_rep_accounts();
$firstDay = kt_rep_first_day();

// Google: numbers from the API when connected, else the last uploaded Search Console export.
$gConnected = kt_gsc_connected();
[$gA, $gB] = $gConnected ? kt_gsc_span() : ['', ''];
$g = $gp = null; $gFrom = $gTo = '';
if ($gA !== '') {
    $gFrom = max($from, $gA); $gTo = min($to, $gB);
    if ($gFrom > $gTo) { $gTo = $gB; $gFrom = max($gA, date('Y-m-d', strtotime($gB . ' -' . ($len - 1) . ' days'))); } // period newer than Google's data: show the latest days instead
    $gLen = (int) round((strtotime($gTo) - strtotime($gFrom)) / 86400) + 1;
    $gkey = 'gsc|' . kt_gsc_setting('gsc_last_sync');
    $g = kt_rep_cache("$gkey|$gFrom|$gTo", 3600, fn() => kt_gsc_range($gFrom, $gTo), $fresh);
    $gp = kt_rep_cache("$gkey|p|$gFrom", 3600, fn() => kt_gsc_range(date('Y-m-d', strtotime("$gFrom -$gLen days")), date('Y-m-d', strtotime("$gFrom -1 day")), 5000), $fresh);
}
$gFile = $g ? null : kt_gsc_load();

/* ---------- Helpers ---------- */
$pct = fn($a, $b) => $b > 0 ? (int) round(($a - $b) / $b * 100) : null;
$chg = function ($a, $b, bool $lowerIsBetter = false) use ($pct): string {
    if ($b <= 0) return $a > 0 ? '<span class="rp-up" title="None in the previous period">new</span>' : '<span class="opacity-40">—</span>';
    $p = $pct($a, $b); $up = $lowerIsBetter ? $p < 0 : $p > 0;
    return '<span class="' . ($p === 0 ? 'opacity-60' : ($up ? 'rp-up' : 'rp-down')) . '" title="Previous period: ' . number_format($b) . '">' . ($p > 0 ? '▲ +' : ($p < 0 ? '▼ ' : '')) . $p . '%</span>';
};
$rate = fn($a, $b) => $b > 0 ? round($a / $b * 100) . '%' : '—';
$link = fn(string $path, string $text = '') => '<a class="hover:underline" target="_blank" rel="noopener" href="' . e(SITE_URL . $path) . '">' . e($text !== '' ? $text : $path) . '</a>';
$base = ['range' => $preset] + ($preset === 'custom' ? ['from' => $from, 'to' => $to] : []);
$url = fn(array $extra = []) => '?' . http_build_query($base + $extra);

/* ---------- Tables (same rows for the page and the CSV download) ---------- */
$T = [];
$T['glance'] = ['Period', 'From', 'To', 'Visitors', 'Visits', 'Page views', 'Tool uses', 'Visits from Google', 'New visitors', 'Sign-ups', 'Paid orders', 'Revenue (₹)'];
$rows = [];
foreach ($glance as $r) $rows[] = [$r['label'], $r['from'], $r['to'], $r['visitors'], $r['visits'], $r['views'], $r['uses'], $r['google'], $r['new'], $r['signups'], $r['orders'], $r['revenue']];
$T['glance'] = [$T['glance'], $rows];
$catNames = []; foreach (kt_categories() as $c) $catNames[$c['slug']] = $c['name_en'];
$rows = [];
foreach ($tb['tools'] as $slug => $r) {
    $rows[] = ['slug' => $slug, $r['name'], $catNames[$r['cat']] ?? ($r['cat'] ?: '—'), $r['v'], $r['u'], $r['v'] ? round($r['u'] / $r['v'] * 100) : 0, $r['in'], $r['g'], $r['emb'], $tbp['tools'][$slug]['v'] ?? 0];
}
$T['tools'] = [['Tool', 'Category', 'Views', 'Uses', 'Use rate %', 'Visits starting here', 'From Google', 'Views on other sites (embed)', 'Views in previous period'], $rows];
$rows = []; foreach ($tb['convert'] as $pair => $r) $rows[] = ['slug' => $pair, str_replace('-', ' ', $pair), $r['v'], $r['numv'], $r['pages'], $r['in'], $r['g'], $tbp['convert'][$pair]['v'] ?? 0];
$T['convert'] = [['Converter', 'Views', 'of which number pages', 'Different pages opened', 'Visits starting here', 'From Google', 'Views in previous period'], $rows];
$rows = []; foreach ($tb['cats'] as $slug => $r) $rows[] = ['slug' => $slug, $r['name'], $r['v'], $r['u'], $r['tools'], $r['catv'], $r['in'], $r['g'], ($tbp['cats'][$slug]['v'] ?? 0) + ($tbp['cats'][$slug]['catv'] ?? 0)];
$T['cats'] = [['Category', 'Tool views', 'Tool uses', 'Tools opened', 'Category page views', 'Visits starting here', 'From Google', 'Views in previous period'], $rows];
$rows = []; foreach ($tb['pages'] as $path => [$v, $u, $in, $gg]) $rows[] = [$path, $v, $in, $gg, $tbp['pages'][$path][0] ?? 0];
$T['pages'] = [['Page', 'Views', 'Visits starting here', 'From Google', 'Views in previous period'], $rows];
$rows = []; $visitsTotal = max(1, array_sum($tb['src']));
foreach ($tb['src'] as $s => $n) $rows[] = [$s, $n, round($n / $visitsTotal * 100, 1), $tbp['src'][$s] ?? 0];
$T['sources'] = [['Source', 'Visits', 'Share %', 'Visits in previous period'], $rows];
$rows = []; foreach ($tb['hosts'] as $h => $n) $rows[] = [$h, kt_rep_source((string) $h), $n];
$T['sites'] = [['Referring site', 'Group', 'Visits'], $rows];
$rows = []; foreach ($searches as $s) $rows[] = [$s['term'], (int) $s['n'], (int) $s['res']];
$T['search'] = [['Searched on this site', 'Times', 'Tools found'], $rows];
$gPrevQ = []; if ($gp) foreach ($gp['queries'] as $q) $gPrevQ[$q[0]] = $q;
$gq = $g ? $g['queries'] : array_map(fn($r) => [$r[0], $r[1], $r[2], $r[3], $r[4]], $gFile['queries'] ?? []);
$rows = []; foreach ($gq as $q) $rows[] = [$q[0], $q[1], $q[2], $q[3], $q[4], $gPrevQ[$q[0]][1] ?? ''];
$T['google'] = [['Searched on Google', 'Clicks', 'Impressions', 'CTR %', 'Avg position', 'Clicks in previous period'], $rows];
$gpages = $g ? $g['pages'] : ($gFile['pages'] ?? []);
$rows = []; foreach ($gpages as $q) $rows[] = [(string) parse_url($q[0], PHP_URL_PATH) ?: '/', $q[1], $q[2], $q[3], $q[4]];
$T['gpages'] = [['Page in Google', 'Clicks', 'Impressions', 'CTR %', 'Avg position'], $rows];
$rows = []; foreach ($days as $d => $r) if ($d >= $from && $d <= $to) $rows[] = [$d, $r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6], $r[7]];
$T['daily'] = [['Day', 'Visits (visitors that day)', 'Page views', 'Tool uses', 'Visits from Google', 'New visitors', 'Sign-ups', 'Paid orders', 'Revenue (₹)'], $rows];

if (isset($_GET['csv'], $T[$_GET['csv']])) {
    [$h, $rows] = $T[$_GET['csv']];
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="krishna-tools-' . $_GET['csv'] . '-' . $from . '-to-' . $to . '.csv"');
    echo kt_rep_csv($h, $rows);
    exit;
}

/* ---------- Export: everything on this page for the chosen dates, in one ZIP ---------- */
if (($_GET['export'] ?? '') === 'zip') {
    $two = fn(array $now, array $before) => array_map(fn($k, $v) => [$k === '' ? 'Unknown' : (string) $k, $v, $before[$k] ?? 0], array_keys($now), $now);
    $sumRows = [];
    foreach (['visitors' => 'Visitors', 'visits' => 'Visits', 'views' => 'Page views', 'uses' => 'Tool uses', 'google' => 'Visits from Google', 'new' => 'New visitors', 'signups' => 'Sign-ups', 'orders' => 'Paid orders', 'revenue' => 'Revenue (₹)'] as $k => $l)
        $sumRows[] = [$l, $cur[$k], $prev[$k], $prev[$k] > 0 ? $pct($cur[$k], $prev[$k]) : ''];
    $kinds = []; foreach ($tb['kinds'] as $k => $r) $kinds[] = [$k, $r[0], $r[1], $r[2], $r[3], $tbp['kinds'][$k][0] ?? 0];
    $hourHead = ['Day', 'Hour', 'Visitors', 'Page views', 'Page views from Google', 'Converter page views', 'Tool page views', 'Tool uses'];
    $csv = [
        '01-summary' => [['Number', "$from to $to", "$pf to $pt (before)", 'Change %'], $sumRows],
        '02-day-by-day' => $T['daily'],
        '03-hour-by-hour' => [$hourHead, kt_rep_hourly($from, $to)],
        '04-hour-by-hour-period-before' => [$hourHead, kt_rep_hourly($pf, $pt)],
        '05-sources' => $T['sources'],
        '06-referring-sites' => $T['sites'],
        '07-kinds-of-page' => [['Kind of page', 'Views', 'Uses', 'Visits starting here', 'From Google', 'Views in previous period'], $kinds],
        '08-tools' => $T['tools'],
        '09-converters' => $T['convert'],
        '10-categories' => $T['cats'],
        '11-every-page' => $T['pages'],
        '12-searched-on-this-site' => $T['search'],
        '13-devices' => [['Device', 'Visits', 'Visits in previous period'], $two($tb['dev'], $tbp['dev'])],
        '14-countries' => [['Country', 'Visits', 'Visits in previous period'], $two($tb['countries'], $tbp['countries'])],
        '15-cities' => [['City', 'Visits', 'Visits in previous period'], $two($tb['cities'], $tbp['cities'])],
        '16-our-product-cards' => [['Card', 'Shown', 'Clicks'], array_map(fn($r) => [$r['title'], (int) $r['imps'], (int) $r['clicks']], $ads)],
        '17-all-periods' => $T['glance'],
    ];
    if ($T['google'][1]) $csv['18-google-searches'] = $T['google'];
    if ($T['gpages'][1]) $csv['19-google-pages'] = $T['gpages'];
    $gNote = $g ? "18 and 19 are from Search Console, for $gFrom to $gTo." : ($gFile ? '18 and 19 are from the last Search Console file uploaded in Admin → SEO, not for the dates above.' : 'Search Console is not connected, so there are no Google search files.');
    $files = ['README.txt' => "Krishna Tools - Full Report\r\n\r\nPeriod: $from to $to\r\nCompared with: $pf to $pt\r\nMade on: " . date('Y-m-d H:i') . ' (' . date_default_timezone_get() . ")\r\nSite: " . SITE_URL
        . "\r\n\r\nThe .csv files open in Excel and Google Sheets. All times are the time zone above.\r\n$gNote\r\nThis file has totals only: no names, emails, phone numbers of accounts or internet addresses.\r\n"];
    $ups = array_filter(json_decode((string) setting('gh_update_history', '[]'), true) ?: [], 'is_array');
    if ($ups) $files['20-site-updates.csv'] = kt_rep_csv(['When the site was updated (Admin → Update)', 'Version'], array_map(fn($x) => [(string) ($x['at'] ?? $x['date'] ?? $x['time'] ?? ''), substr((string) ($x['sha'] ?? $x['version'] ?? ''), 0, 7)], array_values($ups)));
    foreach ($csv as $f => [$h, $r]) $files["$f.csv"] = kt_rep_csv($h, $r);
    [$flash, $flashOk] = [kt_rep_send_zip("krishna-tools-report-$from-to-$to.zip", $files), false];
}

/* ---------- What to work on ---------- */
$todo = [];
$vp = $pct($cur['visitors'], $prev['visitors']);
if ($vp !== null) $todo[] = [$vp >= 0 ? '📈' : '📉', 'Visitors are ' . ($vp >= 0 ? 'up' : 'down') . ' <b>' . abs($vp) . '%</b> compared with ' . e($prevLabel) . ' (' . number_format($cur['visitors']) . ' vs ' . number_format($prev['visitors']) . ').', ''];
if ($tb['src']) {
    $gShare = round(($tb['src']['Google'] ?? 0) / $visitsTotal * 100);
    $top = array_key_first($tb['src']);
    $todo[] = ['🧭', "<b>$gShare%</b> of visits come from Google" . ($top !== 'Google' ? ', but the biggest source is <b>' . e($top) . '</b> (' . round($tb['src'][$top] / $visitsTotal * 100) . '%)' : '') . '. '
        . ($gShare >= 50 ? 'Search is the main channel: keep improving titles and pages that Google already shows (see the Google section).' : 'Google is still small: add pages for the searches below and share tools on WhatsApp groups where your users are.'), '#sources'];
}
// Rising and falling pages (tools and converters together).
$moves = [];
foreach ($tb['pages'] as $path => [$v]) { $pv = $tbp['pages'][$path][0] ?? 0; if (str_starts_with($path, '/tool/') || str_starts_with($path, '/convert/') || str_starts_with($path, '/blog/')) $moves[$path] = [$v - $pv, $v, $pv]; }
foreach ($tbp['pages'] as $path => [$pv]) if (!isset($moves[$path]) && (str_starts_with($path, '/tool/') || str_starts_with($path, '/convert/'))) $moves[$path] = [-$pv, 0, $pv];
uasort($moves, fn($a, $b) => $b[0] <=> $a[0]);
$up = array_filter(array_slice($moves, 0, 3, true), fn($m) => $m[0] >= 10);
if ($up) $todo[] = ['🚀', 'Growing fastest: ' . implode(', ', array_map(fn($p, $m) => $link($p) . ' (+' . number_format($m[0]) . ' views)', array_keys($up), $up)) . '. Link to these from the home page and related tools, and share them.', '#pages'];
$down = array_filter(array_slice(array_reverse($moves, true), 0, 3, true), fn($m) => $m[2] >= 20 && $m[1] <= $m[2] * 0.7);
if ($down) $todo[] = ['⚠️', 'Falling: ' . implode(', ', array_map(fn($p, $m) => $link($p) . ' (' . number_format($m[2]) . ' → ' . number_format($m[1]) . ')', array_keys($down), $down)) . '. Check that these pages work and still rank in Google.', '#pages'];
$low = array_filter($tb['tools'], fn($r) => $r['v'] >= 30 && $r['u'] / max(1, $r['v']) < 0.10);
uasort($low, fn($a, $b) => $b['v'] <=> $a['v']);
if ($low) { $l3 = array_slice($low, 0, 3, true); $todo[] = ['🛠️', 'Opened often but rarely used: ' . implode(', ', array_map(fn($s, $r) => $link("/tool/$s", $r['name']) . ' (' . $rate($r['u'], $r['v']) . ' use it)', array_keys($l3), $l3)) . '. Open them on a phone: is it clear what to type and where the answer is?', '#tools']; }
$best = array_filter($tb['tools'], fn($r) => $r['u'] >= 20);
uasort($best, fn($a, $b) => $b['u'] <=> $a['u']);
if ($best) { $b3 = array_slice($best, 0, 3, true); $todo[] = ['⭐', 'Most used tools: ' . implode(', ', array_map(fn($s, $r) => $link("/tool/$s", $r['name']) . ' (' . number_format($r['u']) . ' uses)', array_keys($b3), $b3)) . '. These deserve a blog post, a WhatsApp share and links from similar tools.', '#tools']; }
if ($g) {
    $near = array_filter($g['queries'], fn($q) => $q[2] >= 50 && $q[4] >= 3.5 && $q[4] <= 20);
    $lowCtr = array_filter($g['queries'], fn($q) => $q[2] >= 100 && $q[4] <= 10 && $q[3] < 0.6 * kt_expected_ctr($q[4]));
    if ($lowCtr) $todo[] = ['✍️', count($lowCtr) . ' Google searches show your page in the top 10 but get few clicks, e.g. ' . implode(', ', array_map(fn($q) => '“' . e($q[0]) . '”', array_slice($lowCtr, 0, 3))) . '. Make the page title answer that search (Admin → SEO → Custom title).', '#google'];
    if ($near) $todo[] = ['🎯', count($near) . ' Google searches rank between position 4 and 20, e.g. ' . implode(', ', array_map(fn($q) => '“' . e($q[0]) . '” (#' . $q[4] . ')', array_slice($near, 0, 3))) . '. A little more help text, examples and links on those pages can move them to the top 3.', '#google'];
} elseif (!$gFile) {
    $todo[] = ['🔌', 'Connect Google Search Console below to see what people search on Google every day.', '#google'];
}
$zero = array_filter($searches, fn($s) => (int) $s['res'] === 0 && (int) $s['n'] >= 1);
if ($zero) $todo[] = ['💡', 'Searched on this site with no result: ' . implode(', ', array_map(fn($s) => '“' . e($s['term']) . '” (' . (int) $s['n'] . '×)', array_slice($zero, 0, 5))) . '. These are tools or keywords to add.', '#search'];
$mob = ($tb['dev']['mobile'] ?? 0) + ($tb['dev']['tablet'] ?? 0);
if ($tb['dev'] && $mob / max(1, array_sum($tb['dev'])) >= 0.5) $todo[] = ['📱', '<b>' . round($mob / max(1, array_sum($tb['dev'])) * 100) . '%</b> of visits are on phones and tablets: check every new tool on a phone first.', '#audience'];
if ($cur['visits'] > 0) $todo[] = ['👤', number_format($cur['signups']) . ' sign-ups (' . round($cur['signups'] / $cur['visits'] * 1000, 1) . ' per 1,000 visits) and ' . number_format($cur['orders']) . ' paid orders (₹' . number_format($cur['revenue']) . ') in this period.', '#money'];

/* ---------- Page ---------- */
require_once __DIR__ . '/layout.php';
admin_head('Full Report');

/** Ranked table: first 25 rows shown, a filter box and "Show all". $cells(row) → [first cell html, …]; $num = index of the column used for the bar. */
function rp_table(string $id, string $title, string $note, array $heads, array $rows, callable $cells, string $csvUrl = '', int $barCol = 1): void {
    $data = array_map($cells, $rows);
    $max = 1; foreach ($data as $c) $max = max($max, (float) preg_replace('/[^\d.]/', '', strip_tags((string) ($c[$barCol] ?? 0))));
    echo '<div class="kt-card p-4 rp-pad min-w-0 rp-box" id="t-' . e($id) . '"><div class="flex flex-wrap items-center gap-2 mb-1"><h3 class="section-title text-base m-0">' . e($title) . '</h3>';
    echo '<span class="text-xs opacity-60">' . number_format(count($rows)) . ' rows</span><span class="ml-auto flex gap-2 rp-noprint">';
    if (count($rows) > 8) echo '<input type="search" class="kt-input rp-sm text-xs rp-w36" placeholder="Filter…" data-rp-filter="' . e($id) . '">';
    if ($csvUrl) echo '<a class="btn btn-ghost rp-sm text-xs" href="' . e($csvUrl) . '" title="Download as CSV (opens in Excel / Google Sheets)">CSV</a>';
    echo '</span></div>';
    if ($note) echo '<p class="text-xs opacity-60 mb-2">' . $note . '</p>';
    echo '<div class="overflow-x-auto rp-scroll"><table class="kt-table rp-t" data-rp="' . e($id) . '"><thead><tr>';
    foreach ($heads as $i => $h) echo '<th class="' . ($i ? 'num' : '') . '">' . e($h) . '</th>';
    echo '</tr></thead><tbody>';
    if (!$data) echo '<tr><td colspan="' . count($heads) . '" class="opacity-60">No data for this period.</td></tr>';
    foreach ($data as $i => $c) {
        $w = max(2, (int) round((float) preg_replace('/[^\d.]/', '', strip_tags((string) ($c[$barCol] ?? 0))) / $max * 100));
        echo '<tr' . ($i >= 25 ? ' class="rp-more"' : '') . '><td><div>' . $c[0] . '</div><div class="rp-bar" style="width:' . $w . '%"></div></td>';
        for ($j = 1; $j < count($c); $j++) echo '<td class="num">' . $c[$j] . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
    if (count($data) > 25) echo '<button type="button" class="btn btn-ghost rp-sm text-xs mt-2 rp-noprint" data-rp-all="' . e($id) . '">Show all ' . number_format(count($data)) . '</button>';
    echo '</div>';
}
$n = fn($x) => number_format((float) $x);
?>
<style>
  .rp-kpi b { font-size: 1.7rem; line-height: 1.15; font-variant-numeric: tabular-nums; display: block; }
  .rp-up { color: #059669; font-weight: 600; } .rp-down { color: #dc2626; font-weight: 600; }
  .rp-bar { height: .3rem; border-radius: 9px; background: linear-gradient(90deg, var(--peacock-teal), var(--saffron)); margin-top: .2rem; opacity: .8; }
  .rp-scroll { max-height: 520px; overflow: auto; }
  .rp-pad { padding: 1rem; } @media (min-width: 640px) { .rp-pad { padding: 1.25rem; } }
  @media (min-width: 1024px) { .rp-span3 { grid-column: 1 / -1; } }
  .btn.rp-sm { padding: .2rem .55rem; font-size: .75rem; } .btn.rp-mid { padding: .35rem .8rem; } .btn.rp-chip { padding: .35rem .75rem; }
  .kt-input.rp-sm, .kt-input.rp-mid { padding: .3rem .55rem; } .rp-w36 { width: 9rem; } .rp-ml5 { margin-left: 1.25rem; }
  .rp-t th, .rp-t td, .rp-glance th, .rp-glance td { padding: .45rem .55rem; }
  .rp-t th { position: sticky; top: 0; background: var(--card, #fff); z-index: 1; }
  .rp-t .num, .rp-glance .num { text-align: end; font-variant-numeric: tabular-nums; white-space: nowrap; }
  .rp-t tr.rp-more { display: none; } .rp-t.rp-open tr.rp-more, .rp-t.rp-filtering tr.rp-more { display: table-row; }
  .rp-t.rp-filtering tr.rp-hide { display: none; }
  .rp-nav { background: var(--card, #fff); }
  main [id] { scroll-margin-top: 76px; }
  .rp-nav a { white-space: nowrap; }
  .rp-glance tr.rp-sel td { background: rgba(14,116,144,.09); font-weight: 600; }
  .rp-glance td a { display: block; }
  .rp-todo li { padding: .55rem 0; border-top: 1px solid var(--border); display: flex; gap: .6rem; }
  .rp-todo li:first-child { border-top: 0; }
  @media print { .admin-side, .rp-noprint, .rp-nav, form.rp-filter { display: none !important; } .rp-scroll { max-height: none; } main { margin: 0 !important; } .kt-card { break-inside: avoid; } }
</style>

<?php if ($flash): ?><div class="kt-card p-3 mb-4 text-sm" style="border-color:<?= $flashOk ? '#059669' : '#dc2626' ?>"><?= e($flash) ?></div><?php endif; ?>

<div class="flex flex-wrap items-end gap-3 mb-3">
  <div>
    <h1 class="text-2xl font-extrabold m-0">Full Report</h1>
    <p class="text-sm opacity-70 m-0"><b><?= e($label) ?></b> (<?= e(date('d M Y', strtotime($from))) ?><?= $from !== $to ? ' – ' . e(date('d M Y', strtotime($to))) : '' ?>) compared with <?= e($prevLabel) ?></p>
  </div>
  <div class="ml-auto flex gap-2 rp-noprint">
    <a class="btn btn-ghost rp-mid text-sm" href="<?= e($url(['fresh' => 1])) ?>" title="Count everything again now">↻ Refresh</a>
    <button type="button" class="btn btn-ghost rp-mid text-sm" onclick="window.print()">🖨 Print / PDF</button>
  </div>
</div>

<form method="get" class="kt-card p-3 mb-3 flex flex-wrap items-end gap-2 rp-filter">
  <?php foreach ($P as $k => [$l]): ?>
    <a href="?range=<?= $k ?>" class="btn <?= $preset === $k ? 'btn-primary' : 'btn-ghost' ?> rp-chip text-sm"><?= e($l) ?></a>
  <?php endforeach; ?>
  <div class="flex items-end gap-2 ml-auto flex-wrap">
    <label class="text-xs">From<input type="date" name="from" value="<?= e($from) ?>" min="<?= e($firstDay) ?>" max="<?= e($today) ?>" class="kt-input rp-mid"></label>
    <label class="text-xs">To<input type="date" name="to" value="<?= e($to) ?>" max="<?= e($today) ?>" class="kt-input rp-mid"></label>
    <button class="btn btn-cta rp-mid text-sm">Show</button>
    <button class="btn btn-primary rp-mid text-sm" name="export" value="zip" title="Download everything for these dates as one ZIP file">⬇ Export ZIP</button>
  </div>
</form>

<nav class="rp-nav kt-card p-2 mb-4 flex gap-3 overflow-x-auto text-sm">
  <?php foreach (['glance' => 'All periods', 'summary' => 'Summary', 'todo' => 'What to work on', 'trend' => 'Trend', 'sources' => 'Where from', 'google' => 'Google searches', 'tools' => 'Tools', 'converters' => 'Converters', 'pages' => 'Pages', 'search' => 'Site search', 'audience' => 'Devices & places', 'ads' => 'Our product cards', 'money' => 'Sign-ups & money', 'notes' => 'Notes'] as $k => $l): ?>
    <a class="hover:underline" href="#<?= $k ?>"><?= e($l) ?></a>
  <?php endforeach; ?>
</nav>

<?php if ($firstDay === ''): ?>
  <div class="kt-card p-5 mb-5">No visits have been recorded yet. Numbers appear here as soon as people open the site (your own visits as admin are not counted).</div>
<?php endif; ?>

<!-- All periods at a glance -->
<div class="kt-card p-4 rp-pad mb-5" id="glance">
  <div class="flex flex-wrap items-center gap-2 mb-2"><h2 class="section-title text-lg m-0">Every period at a glance</h2>
    <span class="text-xs opacity-60">Click a row to open that period.</span><a class="btn btn-ghost rp-sm text-xs ml-auto rp-noprint" href="<?= e($url(['csv' => 'glance'])) ?>">CSV</a></div>
  <div class="overflow-x-auto"><table class="kt-table rp-glance"><thead><tr><th>Period</th><th class="num">Visitors</th><th class="num">Visits</th><th class="num">Page views</th><th class="num">Tool uses</th><th class="num">From Google</th><th class="num">New visitors</th><th class="num">Sign-ups</th><th class="num">Paid orders</th><th class="num">Revenue</th></tr></thead><tbody>
  <?php foreach ($glance as $k => $r): $h = '?range=' . $k; ?>
    <tr class="<?= $preset === $k ? 'rp-sel' : '' ?>"><td><a href="<?= $h ?>"><?= e($r['label']) ?> <span class="text-xs opacity-50"><?php $yy = substr($r['from'], 0, 4) !== substr($r['to'], 0, 4) ? ' Y' : ''; ?><?= e(date('d M' . $yy, strtotime($r['from']))) ?><?= $r['from'] !== $r['to'] ? '–' . e(date('d M' . $yy, strtotime($r['to']))) : '' ?></span></a></td>
      <td class="num"><b><?= $n($r['visitors']) ?></b></td><td class="num"><?= $n($r['visits']) ?></td><td class="num"><?= $n($r['views']) ?></td><td class="num"><?= $n($r['uses']) ?></td><td class="num"><?= $n($r['google']) ?></td><td class="num"><?= $n($r['new']) ?></td><td class="num"><?= $n($r['signups']) ?></td><td class="num"><?= $n($r['orders']) ?></td><td class="num">₹<?= $n($r['revenue']) ?></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
</div>

<!-- Summary for the chosen period -->
<div id="summary" class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
  <?php foreach ([['Visitors', 'visitors', 'Different people (browsers)'], ['Visits', 'visits', 'A visitor counts once per day'], ['Page views', 'views', 'Pages opened'], ['Tool uses', 'uses', 'Calculations run, files made …'],
                  ['Visits from Google', 'google', 'Arrived from a Google search'], ['New visitors', 'new', 'First time on the site'], ['Sign-ups', 'signups', 'New accounts'], ['Revenue', 'revenue', number_format($cur['orders']) . ' paid orders']] as [$l, $k, $sub]): ?>
    <div class="kt-card p-4 rp-kpi"><div class="text-sm opacity-70"><?= e($l) ?></div><b><?= $k === 'revenue' ? '₹' : '' ?><?= $n($cur[$k]) ?></b>
      <div class="text-xs"><?= $chg($cur[$k], $prev[$k]) ?> <span class="opacity-60"><?= e($sub) ?></span></div></div>
  <?php endforeach; ?>
</div>

<!-- What to work on -->
<div class="kt-card p-4 rp-pad mb-5" id="todo">
  <h2 class="section-title text-lg mb-1">What the numbers say — and what to work on</h2>
  <p class="text-xs opacity-60 mb-2">Worked out from this period compared with <?= e($prevLabel) ?>.</p>
  <ul class="rp-todo text-sm">
    <?php foreach ($todo as [$icon, $html, $anchor]): ?><li><span><?= $icon ?></span><span><?= $html ?><?php if ($anchor): ?> <a class="underline opacity-70 text-xs rp-noprint" href="<?= $anchor ?>">details</a><?php endif; ?></span></li><?php endforeach; ?>
    <?php if (!$todo): ?><li><span>⏳</span><span>Not enough data yet for this period.</span></li><?php endif; ?>
  </ul>
</div>

<!-- Trend -->
<div id="trend" class="grid lg:grid-cols-3 gap-4 mb-5">
  <div class="kt-card p-4 rp-pad rp-span3 min-w-0">
    <div class="flex items-center gap-2 mb-2"><h2 class="section-title text-lg m-0"><?= $len === 1 ? 'Page views by hour' : 'Visits, page views and tool uses by day' ?></h2><a class="btn btn-ghost rp-sm text-xs ml-auto rp-noprint" href="<?= e($url(['csv' => 'daily'])) ?>">CSV</a></div>
    <canvas id="rpDaily" height="90"></canvas>
  </div>
  <div class="kt-card p-4 rp-pad min-w-0"><h3 class="section-title text-base mb-2">By day of the week</h3><canvas id="rpWd" height="170"></canvas></div>
  <div class="kt-card p-4 rp-pad lg:col-span-2 min-w-0"><h3 class="section-title text-base mb-2">By hour of the day (page views)</h3><canvas id="rpHour" height="85"></canvas></div>
</div>

<!-- Where from -->
<h2 class="section-title text-lg mb-2" id="sources">Where visitors come from</h2>
<div class="grid lg:grid-cols-2 gap-4 mb-3">
  <?php rp_table('sources', 'Sources', 'A visit counts where the visitor’s first page of the day came from. “Direct” = typed address, bookmark, or an app that hides the link (WhatsApp often does).',
      ['Source', 'Visits', 'Share', 'Change'], $T['sources'][1], fn($r) => [e($r[0]), $n($r[1]), $r[2] . '%', $chg($r[1], $r[3])], $url(['csv' => 'sources'])); ?>
  <?php rp_table('sites', 'Referring websites', 'Exact sites that sent visitors.', ['Website', 'Visits'], $T['sites'][1], fn($r) => [e($r[0]) . (strcasecmp(preg_replace('/^(www|m|l|lm)\./', '', $r[0]), $r[1]) ? ' <span class="text-xs opacity-50">· ' . e($r[1]) . '</span>' : ''), $n($r[2])], $url(['csv' => 'sites'])); ?>
</div>
<div class="grid lg:grid-cols-2 gap-4 mb-5">
  <?php $kinds = []; foreach ($tb['kinds'] as $k => $v) $kinds[] = array_merge([$k], array_values($v), [$tbp['kinds'][$k][0] ?? 0]);   // [name, views, uses, visits, google, previous views]
  rp_table('kinds', 'Kind of page', 'Which part of the site gets the views.', ['Pages', 'Views', 'Visits start', 'Google', 'Change'], $kinds, fn($r) => [e($r[0]), $n($r[1]), $n($r[3]), $n($r[4]), $chg($r[1], $r[5])]); ?>
  <?php $land = []; foreach ($tb['pages'] as $p => [$v, $u, $in, $gg]) if ($in > 0) $land[] = [$p, $in, $gg, $v]; usort($land, fn($a, $b) => $b[1] <=> $a[1]);
  rp_table('land', 'Pages where visits start', 'The first page people see: improve these first.', ['Page', 'Visits', 'From Google', 'Views'], $land, fn($r) => [$link($r[0]), $n($r[1]), $n($r[2]), $n($r[3])]); ?>
</div>

<!-- Google -->
<h2 class="section-title text-lg mb-2" id="google">What people search on Google</h2>
<?php if ($g): $GT = $g['total']; $GP = $gp['total'] ?? ['', 0, 0, 0, 0]; ?>
  <p class="text-sm opacity-70 mb-2">From Google Search Console, <b><?= e(date('d M Y', strtotime($gFrom))) ?><?= $gFrom !== $gTo ? ' – ' . e(date('d M Y', strtotime($gTo))) : '' ?></b>. Google’s numbers arrive 2–3 days late, so the last days of a period are not there yet. Updated <?= e(kt_gsc_setting('gsc_last_sync')) ?>.</p>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-3">
    <div class="kt-card p-4 rp-kpi"><div class="text-sm opacity-70">Clicks from Google</div><b><?= $n($GT[1]) ?></b><div class="text-xs"><?= $chg($GT[1], $GP[1]) ?></div></div>
    <div class="kt-card p-4 rp-kpi"><div class="text-sm opacity-70">Shown in Google (impressions)</div><b><?= $n($GT[2]) ?></b><div class="text-xs"><?= $chg($GT[2], $GP[2]) ?></div></div>
    <div class="kt-card p-4 rp-kpi"><div class="text-sm opacity-70">Click rate (CTR)</div><b><?= $GT[3] ?>%</b><div class="text-xs opacity-60">previous <?= $GP[3] ?>%</div></div>
    <div class="kt-card p-4 rp-kpi"><div class="text-sm opacity-70">Average position</div><b><?= $GT[4] ?: '—' ?></b><div class="text-xs opacity-60">previous <?= $GP[4] ?: '—' ?> (lower is better)</div></div>
  </div>
  <div class="kt-card p-4 rp-pad mb-3 min-w-0"><h3 class="section-title text-base mb-2">Google clicks and impressions by day</h3><canvas id="rpGsc" height="80"></canvas></div>
<?php elseif ($gFile): ?>
  <p class="text-sm mb-2 p-3 rounded" style="background:rgba(217,119,6,.1)">These Google searches come from the Search Console file uploaded on <b><?= e($gFile['imported_at'] ?? '?') ?></b> (Admin → SEO), so they cover the period you exported, not the period chosen above. Connect Search Console below to get them every day for any period.</p>
<?php endif; ?>
<?php if ($g || $gFile): ?>
<div class="grid lg:grid-cols-2 gap-4 mb-3">
  <?php rp_table('google', 'Search words on Google', 'Clicks = people who came to the site; impressions = times the site was shown; position 1 = top of Google.', ['Search', 'Clicks', 'Shown', 'CTR', 'Position', $g ? 'Change' : ''],
      $T['google'][1], fn($r) => [e($r[0]), $n($r[1]), $n($r[2]), $r[3] . '%', $r[4], $g ? $chg($r[1], (int) $r[5]) : ''], $url(['csv' => 'google'])); ?>
  <?php rp_table('gpages', 'Pages in Google', '', ['Page', 'Clicks', 'Shown', 'CTR', 'Position'], $T['gpages'][1], fn($r) => [$link($r[0]), $n($r[1]), $n($r[2]), $r[3] . '%', $r[4]], $url(['csv' => 'gpages'])); ?>
</div>
<?php $opp = array_values(array_filter($gq, fn($q) => $q[2] >= 30 && $q[4] >= 3.5 && $q[4] <= 20)); usort($opp, fn($a, $b) => $b[2] <=> $a[2]);
      $miss = array_values(array_filter($gq, fn($q) => $q[2] >= 30 && $q[4] > 20)); usort($miss, fn($a, $b) => $b[2] <=> $a[2]); ?>
<div class="grid lg:grid-cols-2 gap-4 mb-3">
  <?php rp_table('gnear', 'Close to the top (position 4–20)', 'Improve the page that ranks for these: they can bring many more clicks.', ['Search', 'Shown', 'Clicks', 'Position'], $opp, fn($r) => [e($r[0]), $n($r[2]), $n($r[1]), $r[4]]); ?>
  <?php rp_table('gmiss', 'Searched a lot, but you rank after position 20', 'Probably no page answers these well yet: a new page or blog post can.', ['Search', 'Shown', 'Clicks', 'Position'], $miss, fn($r) => [e($r[0]), $n($r[2]), $n($r[1]), $r[4]]); ?>
</div>
<?php if ($g): ?>
<div class="grid lg:grid-cols-2 gap-4 mb-3">
  <?php rp_table('gdev', 'Google: devices', '', ['Device', 'Clicks', 'Shown', 'CTR', 'Position'], $g['devices'], fn($r) => [e(ucfirst(strtolower($r[0]))), $n($r[1]), $n($r[2]), $r[3] . '%', $r[4]]); ?>
  <?php rp_table('gctry', 'Google: countries', '', ['Country', 'Clicks', 'Shown', 'CTR', 'Position'], $g['countries'], fn($r) => [e(strtoupper($r[0])), $n($r[1]), $n($r[2]), $r[3] . '%', $r[4]]); ?>
</div>
<?php endif; endif; ?>

<details class="kt-card p-4 rp-pad mb-5 rp-noprint" <?= !$gConnected || kt_gsc_setting('gsc_last_error') !== '' ? 'open' : '' ?>>
  <summary class="font-semibold cursor-pointer"><?= $gConnected ? '🔗 Search Console is connected as ' . e(kt_gsc_email()) . ' (' . e(kt_gsc_setting('gsc_site') ?: 'no property yet') . ')' : '🔌 Connect Google Search Console (once, about 10 minutes)' ?></summary>
  <?php if ($err = kt_gsc_setting('gsc_last_error')): ?><p class="text-sm mt-2" style="color:#dc2626">Last problem: <?= e($err) ?></p><?php endif; ?>
  <?php if ($gConnected): ?>
    <p class="text-sm mt-2">Numbers stored: <?= $gA ? e(date('d M Y', strtotime($gA))) . ' – ' . e(date('d M Y', strtotime($gB))) : 'none yet' ?>. The scheduler updates them every morning (job “Google Search Console: copy daily numbers”).</p>
    <div class="flex flex-wrap gap-2 mt-2">
      <form method="post"><?= csrf_field() ?><input type="hidden" name="gsc" value="sync"><button class="btn btn-primary text-sm">Update now</button></form>
      <form method="post" onsubmit="return confirm('Disconnect Search Console and delete the stored Google numbers?')"><?= csrf_field() ?><input type="hidden" name="gsc" value="off"><button class="btn btn-ghost text-sm">Disconnect</button></form>
    </div>
  <?php endif; ?>
  <ol class="text-sm list-decimal rp-ml5 mt-3 space-y-1">
    <li>Open <a class="underline" target="_blank" rel="noopener" href="https://console.cloud.google.com/projectcreate">Google Cloud → New project</a> (free), name it e.g. “Krishna Tools report”.</li>
    <li>Turn on the API: <a class="underline" target="_blank" rel="noopener" href="https://console.cloud.google.com/apis/library/searchconsole.googleapis.com">Google Search Console API → Enable</a>.</li>
    <li><a class="underline" target="_blank" rel="noopener" href="https://console.cloud.google.com/iam-admin/serviceaccounts/create">Create a service account</a> (any name, no roles needed) → open it → <b>Keys → Add key → Create new key → JSON</b>. A .json file downloads.</li>
    <li>In <a class="underline" target="_blank" rel="noopener" href="https://search.google.com/search-console/users">Search Console → Settings → Users and permissions</a> click <b>Add user</b>, paste the service account’s e-mail (ends in <code>.iam.gserviceaccount.com</code>), permission <b>Restricted</b> (read only).</li>
    <li>Open the .json file in Notepad, copy everything and paste it below. The key stays on your server only; this page never shows it again.</li>
  </ol>
  <form method="post" class="mt-3 grid gap-2"><?= csrf_field() ?><input type="hidden" name="gsc" value="key">
    <textarea name="gsc_key" rows="4" class="kt-input font-mono text-xs" placeholder='{ "type": "service_account", "project_id": "…", "private_key": "-----BEGIN PRIVATE KEY-----…", "client_email": "…@….iam.gserviceaccount.com", … }' autocomplete="off" spellcheck="false" required></textarea>
    <div><button class="btn btn-cta text-sm"><?= $gConnected ? 'Replace key and test' : 'Save and test' ?></button></div>
  </form>
  <?php $sites = $gConnected ? (json_decode(kt_gsc_setting('gsc_sites'), true) ?: []) : []; if (count($sites) > 1): ?>
    <form method="post" class="mt-3 flex flex-wrap gap-2 items-center text-sm"><?= csrf_field() ?><input type="hidden" name="gsc" value="site">Property:
      <select name="gsc_site" class="kt-input rp-mid max-w-xs"><?php foreach ($sites as $s): ?><option value="<?= e($s) ?>" <?= $s === kt_gsc_setting('gsc_site') ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select>
      <button class="btn btn-ghost text-sm">Use this property</button></form>
  <?php endif; ?>
</details>

<!-- Tools -->
<h2 class="section-title text-lg mb-2" id="tools">Tools</h2>
<div class="grid gap-4 mb-3">
  <?php rp_table('tools', 'Every tool that was opened', 'Use rate = uses ÷ views. A low use rate on a busy tool means people leave without using it.', ['Tool', 'Views', 'Uses', 'Use rate', 'Visits start here', 'From Google', 'Change', 'Category'],
      $T['tools'][1], fn($r) => [$link('/tool/' . $r['slug'], $r[0]), $n($r[2]), $n($r[3]), $r[2] ? $r[4] . '%' : '—', $n($r[5]), $n($r[6]), $chg($r[2], $r[8]), e($r[1])], $url(['csv' => 'tools'])); ?>
</div>
<div class="grid gap-4 mb-5">
  <?php rp_table('cats', 'Categories', 'Tool views and uses grouped by category, plus views of the category page itself.', ['Category', 'Tool views', 'Uses', 'Tools used', 'Category page', 'Change'],
      $T['cats'][1], fn($r) => [$link('/category/' . $r['slug'], $r[0]), $n($r[1]), $n($r[2]), $n($r[3]), $n($r[4]), $chg($r[1] + $r[4], $r[7])], $url(['csv' => 'cats'])); ?>
</div>

<!-- Converters -->
<h2 class="section-title text-lg mb-2" id="converters">Converters and blog</h2>
<div class="grid gap-4 mb-3">
  <?php rp_table('convert', 'Unit converters', 'Number pages such as “100 quintal to kg” are counted under their converter.', ['Converter', 'Views', 'Number pages', 'Pages opened', 'From Google', 'Change'],
      $T['convert'][1], fn($r) => [$link('/convert/' . $r['slug'], $r[0]), $n($r[1]), $n($r[2]), $n($r[3]), $n($r[5]), $chg($r[1], $r[6])], $url(['csv' => 'convert'])); ?>
</div>
<div class="grid lg:grid-cols-2 gap-4 mb-5">
  <?php $blog = []; foreach ($tb['blog'] as $p => [$v, $in, $gg]) $blog[] = [$p, $v, $in, $gg];
  rp_table('blog', 'Blog', '', ['Article', 'Views', 'Visits start here', 'From Google'], $blog, fn($r) => [$link($r[0]), $n($r[1]), $n($r[2]), $n($r[3])]); ?>
  <?php $emb = array_values(array_filter($T['tools'][1], fn($r) => $r[7] > 0)); usort($emb, fn($a, $b) => $b[7] <=> $a[7]);
  rp_table('embed', 'Tools used on other websites (embed)', 'Views of tools that other sites placed on their pages with “Embed this tool”.', ['Tool', 'Views there'], $emb, fn($r) => [$link('/tool/' . $r['slug'], $r[0]), $n($r[7])]); ?>
</div>

<!-- Pages -->
<h2 class="section-title text-lg mb-2" id="pages">Every page</h2>
<div class="grid gap-4 mb-5">
  <?php rp_table('pages', 'All pages', '', ['Page', 'Views', 'Visits start here', 'From Google', 'Change'], $T['pages'][1], fn($r) => [$link($r[0]), $n($r[1]), $n($r[2]), $n($r[3]), $chg($r[1], $r[4])], $url(['csv' => 'pages'])); ?>
</div>

<!-- Site search -->
<h2 class="section-title text-lg mb-2" id="search">What people search on this site</h2>
<div class="grid lg:grid-cols-2 gap-4 mb-5">
  <?php rp_table('search', 'Site search', 'Counted when someone presses Enter in the search box (picking a suggestion is not counted). Only the words are kept, not who searched; long numbers are hidden.', ['Search', 'Times', 'Tools found'],
      $T['search'][1], fn($r) => [e($r[0]), $n($r[1]), $r[2] ? $n($r[2]) : '<b style="color:#dc2626">0</b>'], $url(['csv' => 'search'])); ?>
  <?php $z = array_values(array_filter($T['search'][1], fn($r) => $r[2] === 0));
  rp_table('zero', 'Searched, but nothing found', 'Ideas for new tools or keywords to add to existing ones.', ['Search', 'Times'], $z, fn($r) => [e($r[0]), $n($r[1])]); ?>
</div>

<!-- Devices and places -->
<h2 class="section-title text-lg mb-2" id="audience">Devices and places</h2>
<div class="grid lg:grid-cols-3 gap-4 mb-5">
  <?php $dl = ['mobile' => '📱 Mobile', 'desktop' => '💻 Desktop', 'tablet' => '📲 Tablet', '' => 'Unknown']; $dev = []; foreach ($tb['dev'] as $d => $v) $dev[] = [$dl[$d] ?? $d, $v, $tbp['dev'][$d] ?? 0];
  rp_table('dev', 'Devices', '', ['Device', 'Visits', 'Change'], $dev, fn($r) => [e($r[0]), $n($r[1]), $chg($r[1], $r[2])]); ?>
  <?php $co = []; foreach ($tb['countries'] as $c => $v) $co[] = [$c, $v]; rp_table('countries', 'Countries', '', ['Country', 'Visits'], $co, fn($r) => [e($r[0]), $n($r[1])]); ?>
  <?php $ci = []; foreach ($tb['cities'] as $c => $v) $ci[] = [$c, $v]; rp_table('cities', 'Cities', 'Cities are looked up from the visitor’s internet address a few minutes after the visit.', ['City', 'Visits'], $ci, fn($r) => [e($r[0]), $n($r[1])]); ?>
</div>

<!-- House ads -->
<h2 class="section-title text-lg mb-2" id="ads">Our product cards on tool pages</h2>
<div class="grid lg:grid-cols-2 gap-4 mb-5">
  <?php rp_table('ads', 'House ads', 'Shown = the card was half on screen; clicks went to our product.', ['Card', 'Shown', 'Clicks', 'Click rate'], $ads,
      fn($r) => ['<a class="hover:underline" href="' . SITE_URL . '/admin/house_ads.php">' . e($r['title']) . '</a>', $n($r['imps']), $n($r['clicks']), $rate((int) $r['clicks'], (int) $r['imps'])]); ?>
</div>

<!-- Accounts and money -->
<h2 class="section-title text-lg mb-2" id="money">Sign-ups and money</h2>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
  <div class="kt-card p-4 rp-kpi"><div class="text-sm opacity-70">Sign-ups in this period</div><b><?= $n($cur['signups']) ?></b><div class="text-xs"><?= $chg($cur['signups'], $prev['signups']) ?></div></div>
  <div class="kt-card p-4 rp-kpi"><div class="text-sm opacity-70">Paid orders</div><b><?= $n($cur['orders']) ?></b><div class="text-xs"><?= $chg($cur['orders'], $prev['orders']) ?></div></div>
  <div class="kt-card p-4 rp-kpi"><div class="text-sm opacity-70">Revenue</div><b>₹<?= $n($cur['revenue']) ?></b><div class="text-xs"><?= $chg($cur['revenue'], $prev['revenue']) ?></div></div>
  <div class="kt-card p-4 rp-kpi"><div class="text-sm opacity-70">All accounts / paid now</div><b><?= $n($acc['users']) ?></b><div class="text-xs opacity-60"><?= $n($acc['paid']) ?> on a paid plan today · <a class="underline" href="<?= SITE_URL ?>/admin/payments.php">payments</a></div></div>
</div>

<div class="kt-card p-4 text-xs opacity-80 mb-8" id="notes">
  <b>How these numbers are counted.</b> Visits are counted by the site itself (no Google Analytics needed): a page view is sent from the visitor’s browser, so search-engine bots are not counted, and neither are you while logged in as admin.
  A <b>visitor</b> is one browser (the same person on phone and laptop counts twice); a <b>visit</b> counts a visitor once per day; <b>tool uses</b> are counted when a calculation is run, a file is made or a message is created.
  Data is kept for 13 months<?= $firstDay ? ', and counting started on ' . e(date('d M Y', strtotime($firstDay))) : '' ?>. Finished days are worked out once and kept; today is counted live. Google numbers come from Search Console and arrive 2–3 days late.
  QR codes made with the QR tools are ordinary QR codes: scanning them opens the link inside the code and never comes back to this site, so scans cannot be counted here — the report shows how often the QR tools themselves are opened and used.
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  // Tables: filter box and "Show all"
  document.querySelectorAll('[data-rp-filter]').forEach(function (inp) {
    var t = document.querySelector('table[data-rp="' + inp.dataset.rpFilter + '"]');
    inp.addEventListener('input', function () {
      var q = inp.value.trim().toLowerCase();
      t.classList.toggle('rp-filtering', q !== '');
      t.querySelectorAll('tbody tr').forEach(function (tr) { tr.classList.toggle('rp-hide', q !== '' && tr.textContent.toLowerCase().indexOf(q) < 0); });
    });
  });
  document.querySelectorAll('[data-rp-all]').forEach(function (b) {
    b.addEventListener('click', function () { var t = document.querySelector('table[data-rp="' + b.dataset.rpAll + '"]'); var open = t.classList.toggle('rp-open'); b.textContent = open ? 'Show fewer' : b.dataset.label; });
    b.dataset.label = b.textContent;
  });
  if (!window.Chart) return;
  var teal = '#0E7490', saffron = '#EA580C', purple = '#7C3AED';
  var daily = <?= json_encode(array_map(fn($r) => [$r[1], $r[2], $r[3]], array_column($T['daily'][1], null, 0))) ?>;
  var oneDay = <?= $len === 1 ? 'true' : 'false' ?>, hours = <?= json_encode($bd['hours']) ?>, wd = <?= json_encode($bd['wd']) ?>;
  var opt = { responsive: true, interaction: { mode: 'index', intersect: false }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } };
  if (oneDay) {
    new Chart(document.getElementById('rpDaily'), { type: 'bar', data: { labels: hours.map(function (_, h) { return h + ':00'; }), datasets: [{ label: 'Page views', data: hours, backgroundColor: 'rgba(14,116,144,.7)', borderRadius: 4 }] }, options: opt });
  } else {
    var labels = Object.keys(daily).map(function (d) { var p = d.split('-'); return p[2] + '/' + p[1]; }), vals = Object.values(daily);
    new Chart(document.getElementById('rpDaily'), { type: 'line', data: { labels: labels, datasets: [
      { label: 'Visits', data: vals.map(function (x) { return x[0]; }), borderColor: teal, backgroundColor: 'rgba(14,116,144,.12)', fill: true, cubicInterpolationMode: 'monotone', borderWidth: 2, pointRadius: vals.length > 60 ? 0 : 2 },
      { label: 'Page views', data: vals.map(function (x) { return x[1]; }), borderColor: saffron, cubicInterpolationMode: 'monotone', borderWidth: 2, pointRadius: vals.length > 60 ? 0 : 2 },
      { label: 'Tool uses', data: vals.map(function (x) { return x[2]; }), borderColor: purple, borderDash: [4, 4], cubicInterpolationMode: 'monotone', borderWidth: 2, pointRadius: 0 } ] }, options: opt });
  }
  new Chart(document.getElementById('rpWd'), { type: 'bar', data: { labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], datasets: [{ label: 'Page views', data: wd, backgroundColor: 'rgba(234,88,12,.7)', borderRadius: 4 }] }, options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
  new Chart(document.getElementById('rpHour'), { type: 'bar', data: { labels: hours.map(function (_, h) { return h; }), datasets: [{ label: 'Page views', data: hours, backgroundColor: 'rgba(14,116,144,.7)', borderRadius: 4 }] }, options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
  <?php if ($g): ?>
  var gd = <?= json_encode($g['daily']) ?>;
  new Chart(document.getElementById('rpGsc'), { type: 'line', data: { labels: Object.keys(gd).map(function (d) { var p = d.split('-'); return p[2] + '/' + p[1]; }), datasets: [
    { label: 'Clicks', data: Object.values(gd).map(function (x) { return x[0]; }), borderColor: teal, yAxisID: 'y', borderWidth: 2, pointRadius: 0, cubicInterpolationMode: 'monotone' },
    { label: 'Impressions', data: Object.values(gd).map(function (x) { return x[1]; }), borderColor: saffron, yAxisID: 'y1', borderWidth: 2, pointRadius: 0, cubicInterpolationMode: 'monotone' } ] },
    options: { responsive: true, interaction: { mode: 'index', intersect: false }, scales: { y: { beginAtZero: true, position: 'left', title: { display: true, text: 'Clicks' } }, y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Impressions' } } } } });
  <?php endif; ?>
})();
</script>
<?php admin_foot(); ?>
