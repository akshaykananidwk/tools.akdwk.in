<?php
/**
 * KRISHNA TOOLS — Search Console data in Admin → SEO.
 *
 * Upload the Performance export (the ZIP from "Export → Download CSV", or its Queries.csv / Pages.csv)
 * and get the click opportunities: pages that rank well but are rarely clicked, pages close to page 1,
 * converter number pages that should stay indexed, and queries with no matching page.
 * Per-page title / description overrides (setting seo_overrides) are applied in includes/header.php.
 */
require_once __DIR__ . '/functions.php';

const KT_GSC_FILE = __DIR__ . '/../logs/gsc.json';

/** Typical CTR (%) for a position. Positions 1–3: SE Ranking 2026 medians (9.0, 4.0, 3.0); beyond that an estimate. */
function kt_expected_ctr(float $pos): float {
    $r = (int) round($pos);
    return match (true) {
        $r <= 1 => 9.0, $r === 2 => 4.0, $r === 3 => 3.0, $r === 4 => 2.2, $r === 5 => 1.8, $r === 6 => 1.4,
        $r === 7 => 1.2, $r === 8 => 1.0, $r === 9 => 0.9, $r === 10 => 0.8, $r <= 20 => 0.4, $r <= 30 => 0.2, default => 0.05,
    };
}

/** Parse one Search Console CSV into rows [key, clicks, impressions, ctr%, position] and say which kind it is. */
function kt_gsc_parse_csv(string $csv): array {
    $csv = preg_replace('/^\xEF\xBB\xBF/', '', $csv);
    $lines = preg_split('/\r\n|\n|\r/', trim($csv));
    if (!$lines) return ['kind' => '', 'rows' => []];
    $head = str_getcsv(array_shift($lines));
    $first = strtolower(trim($head[0] ?? ''));
    $kind = str_contains($first, 'quer') ? 'queries' : (str_contains($first, 'page') ? 'pages' : '');
    $rows = [];
    foreach ($lines as $l) {
        $c = str_getcsv($l);
        if (count($c) < 5 || $c[0] === '') continue;
        $rows[] = [trim($c[0]), (int) str_replace(',', '', $c[1]), (int) str_replace(',', '', $c[2]), (float) str_replace(['%', ','], '', $c[3]), (float) $c[4]];
    }
    return ['kind' => $kind, 'rows' => $rows];
}

/** Import an uploaded ZIP or CSV. Returns a short message. */
function kt_gsc_import(string $tmpPath, string $origName): string {
    $files = [];
    if (preg_match('/\.zip$/i', $origName) && class_exists('ZipArchive')) {
        $z = new ZipArchive();
        if ($z->open($tmpPath) !== true) return 'Could not open the ZIP file.';
        for ($i = 0; $i < $z->numFiles; $i++) {
            $n = $z->getNameIndex($i);
            if (preg_match('/(Queries|Pages)\.csv$/i', $n)) $files[] = (string) $z->getFromIndex($i);
        }
        $z->close();
    } else {
        $files[] = (string) file_get_contents($tmpPath);
    }
    $data = kt_gsc_load() ?? ['queries' => [], 'pages' => []];
    $got = [];
    foreach ($files as $f) {
        $p = kt_gsc_parse_csv($f);
        if ($p['kind'] && $p['rows']) { $data[$p['kind']] = $p['rows']; $got[] = count($p['rows']) . ' ' . $p['kind']; }
    }
    if (!$got) return 'No Queries.csv or Pages.csv found. In Search Console open Performance → Export → Download CSV and upload that file.';
    $data['imported_at'] = date('Y-m-d H:i');
    @mkdir(dirname(KT_GSC_FILE), 0755, true);
    file_put_contents(KT_GSC_FILE, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    return 'Imported ' . implode(' and ', $got) . '.';
}

function kt_gsc_load(): ?array {
    $j = is_file(KT_GSC_FILE) ? json_decode((string) file_get_contents(KT_GSC_FILE), true) : null;
    return is_array($j) ? $j : null;
}

/** Page type from a URL, for the summary. */
function kt_gsc_type(string $url): string {
    $p = (string) parse_url($url, PHP_URL_PATH);
    if (preg_match('#^/convert/\d#', $p)) return 'Converter number pages';
    if (str_starts_with($p, '/convert/')) return 'Converter pair pages';
    if (str_starts_with($p, '/tool/')) return 'Tool pages';
    if (str_starts_with($p, '/category/')) return 'Category pages';
    if (str_starts_with($p, '/blog')) return 'Blog';
    return $p === '/' || $p === '' ? 'Home page' : 'Other pages';
}

/** All the analysis tables for the admin page. */
function kt_gsc_analysis(array $d): array {
    $pages = $d['pages'] ?? []; $queries = $d['queries'] ?? [];
    $types = [];
    foreach ($pages as [$u, $c, $i, , $pos]) {
        $t = kt_gsc_type($u);
        $types[$t] ??= ['clicks' => 0, 'impr' => 0, 'posw' => 0];
        $types[$t]['clicks'] += $c; $types[$t]['impr'] += $i; $types[$t]['posw'] += $pos * $i;
    }
    // Rank well (top 10) but clicked far less than usual → the title/description is not convincing.
    $lowCtr = [];
    foreach ($pages as [$u, $c, $i, $ctr, $pos]) {
        if ($pos <= 10.5 && $i >= 50 && $ctr < 0.6 * kt_expected_ctr($pos)) $lowCtr[] = [$u, $c, $i, $ctr, $pos, (int) round($i * kt_expected_ctr($pos) / 100) - $c];
    }
    usort($lowCtr, fn($a, $b) => $b[5] <=> $a[5]);
    // Positions 8–20: a little more content / links lifts them to page 1, where clicks happen.
    $striking = array_values(array_filter($pages, fn($r) => $r[4] >= 8 && $r[4] <= 20 && $r[2] >= 100));
    usort($striking, fn($a, $b) => $b[2] <=> $a[2]);
    // Converter number pages that already get impressions but are not in the keep list / sitemap.
    require_once __DIR__ . '/convert_content.php';
    $keep = [];
    foreach ($pages as [$u, , $i]) {
        if ($i < 10 || !preg_match('#/convert/([a-z0-9.\-]+)$#', (string) parse_url($u, PHP_URL_PATH), $m)) continue;
        $p = gen_parse_slug($m[1]);
        if ($p && $p['value'] !== null && !gen_value_indexable($p['from'], $p['to'], (float) $p['value'])) $keep[] = $p['canonical_slug'];
    }
    // Queries seen often but ranking past page 2 → probably no page answers them well.
    $gaps = array_values(array_filter($queries, fn($r) => $r[2] >= 50 && $r[4] > 20));
    usort($gaps, fn($a, $b) => $b[2] <=> $a[2]);
    $tot = ['clicks' => array_sum(array_column($pages ?: $queries, 1)), 'impr' => array_sum(array_column($pages ?: $queries, 2))];
    return ['types' => $types, 'low_ctr' => array_slice($lowCtr, 0, 100), 'striking' => array_slice($striking, 0, 100),
            'keep' => array_unique($keep), 'gaps' => array_slice($gaps, 0, 100), 'total' => $tot];
}

/* ---------- Per-page title / description overrides ---------- */

function kt_seo_overrides(): array {
    $j = json_decode((string) setting('seo_overrides', ''), true);
    return is_array($j) ? $j : [];
}

/** Override for a path ("/tool/pdf-merge"), or null. */
function kt_seo_override(string $path): ?array {
    $o = kt_seo_overrides();
    return $o[$path] ?? null;
}

function kt_seo_override_save(string $path, string $title, string $desc): void {
    $o = kt_seo_overrides();
    $path = '/' . ltrim((string) parse_url(trim($path), PHP_URL_PATH), '/');
    if ($title === '' && $desc === '') unset($o[$path]);
    else $o[$path] = ['t' => mb_substr($title, 0, 90), 'd' => mb_substr($desc, 0, 200)];
    set_setting('seo_overrides', json_encode($o, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}
