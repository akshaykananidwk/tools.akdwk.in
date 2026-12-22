<?php
/**
 * KRISHNA TOOLS — quality gate for tool packs (run before every batch of new tools).
 *   php build/check-tools.php includes/tools_more/zz-daily-finance.php [more pack files…]
 * Checks the pack data (slugs, names, titles, categories, descriptions, keywords, no Gujarati/Hindi
 * script), then runs every formula in Node with the default inputs and with each tool's 'tests'
 * (known correct answers). Exit code 0 = all good.
 */
chdir(dirname(__DIR__));
require 'includes/bootstrap.php';
require_once 'includes/seo.php';
$files = array_slice($argv, 1);
if (!$files) { fwrite(STDERR, "usage: php build/check-tools.php <pack.php>…\n"); exit(2); }
$cats = array_column(kt_categories(), 'slug');
$all = kt_tools();
$bySlug = []; foreach ($all as $t) $bySlug[$t['slug']][] = $t;
$titles = []; foreach ($all as $t) $titles[kt_seo_title($t)][] = $t['slug'];
$names = []; foreach ($all as $t) $names[strtolower($t['name_en'])][] = $t['slug'];
$err = []; $jobs = [];
$rx = '/[\x{0900}-\x{097F}\x{0A80}-\x{0AFF}]/u';
foreach ($files as $f) {
    $p = (static fn($__f) => require $__f)($f);
    foreach ($p['tools'] ?? [] as $t) {
        $s = $t['slug'] ?? '?'; $e = function ($m) use (&$err, $s) { $err[] = "$s: $m"; };
        if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $s)) $e('bad slug');
        if (count($bySlug[$s] ?? []) > 1) $e('slug used twice');
        if (!in_array($t['cat'] ?? '', $cats, true)) $e('unknown category ' . ($t['cat'] ?? ''));
        $n = $t['en'] ?? ''; if (mb_strlen($n) < 8 || mb_strlen($n) > 90) $e('name length');
        if (count($names[strtolower($n)] ?? []) > 1) $e('name used twice: ' . $n);
        $d = $t['de'] ?? ''; if (mb_strlen($d) < 70 || mb_strlen($d) > 220) $e('description must be 70–220 characters (' . mb_strlen($d) . ')');
        if (count($t['kw'] ?? []) < 4) $e('needs 4+ keywords');
        if (preg_match($rx, json_encode($t, JSON_UNESCAPED_UNICODE))) $e('Gujarati/Hindi script found');
        $full = $bySlug[$s][0] ?? null;
        if ($full) { $ti = kt_seo_title($full); if (count($titles[$ti] ?? []) > 1) $e("title used twice: $ti"); if (mb_strlen($ti) > 70) $e('title over 70'); }
        if (($t['type'] ?? 'calc') === 'calc') {
            if (empty($t['in']) || empty($t['out'])) { $e('calc needs in and out'); continue; }
            if (count($t['tests'] ?? []) < 1) $e('calc needs at least 1 test with a known answer');
            $jobs[] = ['slug' => $s, 'in' => $t['in'], 'out' => $t['out'], 'tests' => $t['tests'] ?? []];
        }
    }
}
$tmp = tempnam(sys_get_temp_dir(), 'ktchk');
file_put_contents($tmp, json_encode($jobs, JSON_UNESCAPED_UNICODE));
exec('node ' . escapeshellarg(__DIR__ . '/check-tools.mjs') . ' ' . escapeshellarg($tmp) . ' 2>&1', $o, $rc);
@unlink($tmp);
foreach ($o as $l) if (trim($l) !== '') $err[] = $l;
echo count($jobs) . " calculators run, " . count($err) . " problem(s)\n" . implode("\n", array_slice($err, 0, 200)) . "\n";
exit($err ? 1 : 0);
