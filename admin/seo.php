<?php
/**
 * KRISHNA TOOLS — SEO controls.
 * Converter number pages: which ones Google should index beyond the built-in rule
 * (popular pairs × 1–100, 150, 200, 250, 500, 1000). Paste pages that already get
 * impressions in Search Console; they stay indexed and are added to the sitemap.
 */
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/convert_content.php';
require_once __DIR__ . '/../includes/seo_report.php';
require_once __DIR__ . '/../includes/gsc_import.php';
require_admin();
require_once __DIR__ . '/layout.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gsc_upload'])) {
    admin_csrf_check();
    $f = $_FILES['gsc'] ?? null;
    $flash = ($f && is_uploaded_file($f['tmp_name']) && $f['size'] < 20 * 1024 * 1024) ? kt_gsc_import($f['tmp_name'], (string) $f['name']) : 'Choose the ZIP or CSV exported from Search Console.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ov_path'])) {
    admin_csrf_check();
    kt_seo_override_save((string) $_POST['ov_path'], trim((string) ($_POST['ov_title'] ?? '')), trim((string) ($_POST['ov_desc'] ?? '')));
    activity_log((int) current_user()['id'], 'admin_seo_override', (string) $_POST['ov_path']);
    $flash = 'Saved the title / description for ' . e((string) $_POST['ov_path']) . '. Google shows it after it re-crawls the page (use URL Inspection → Request indexing to speed this up).';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['keep_add'])) {
    admin_csrf_check();
    $cur = array_filter(explode("\n", (string) setting('seo_keep_convert', '')));
    $add = array_filter(explode("\n", (string) $_POST['keep_add']));
    set_setting('seo_keep_convert', implode("\n", array_values(array_unique(array_merge($cur, $add)))));
    $flash = count($add) . ' converter number pages added to the keep list (indexed + in the sitemap).';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['indexnow'])) {
    admin_csrf_check();
    require_once __DIR__ . '/../includes/indexnow.php';
    $flash = 'IndexNow: ' . kt_indexnow_submit_all();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run_report'])) {
    admin_csrf_check();
    $r = kt_seo_report_run(false, 240);
    activity_log((int) current_user()['id'], 'admin_seo_report', $r['checked'] . ' pages');
    $flash = "SEO check finished: {$r['checked']} of {$r['planned']} tool, category and site pages in {$r['seconds']} s. Converter pages are checked by the nightly job.";
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_csrf_check();
    $raw = (string) ($_POST['keep'] ?? '');
    $ok = []; $bad = 0;
    foreach (preg_split('/[\s,]+/', $raw) as $line) {
        $line = strtolower(trim($line));
        if ($line === '' || str_starts_with($line, 'top') || str_starts_with($line, 'url')) continue;
        if (preg_match('#/convert/([a-z0-9.\-]+)#', $line, $m)) $line = $m[1];
        $p = gen_parse_slug($line);
        if ($p && $p['value'] !== null) $ok[$p['canonical_slug']] = true; else $bad++;
    }
    set_setting('seo_keep_convert', implode("\n", array_keys($ok)));
    activity_log((int) current_user()['id'], 'admin_seo_keep', count($ok) . ' converter pages');
    $flash = count($ok) . ' number pages saved' . ($bad ? " · $bad lines skipped (not a converter number page)" : '') . '.';
}

$keep = (string) setting('seo_keep_convert', '');
$keepCount = $keep === '' ? 0 : count(array_filter(explode("\n", $keep)));
$promotedPairs = 0;
foreach (gen_all_pairs() as $pr) if (gen_is_promoted_pair($pr['from'], $pr['to'])) $promotedPairs++;
$inSitemap = count(gen_sitemap_convert_urls());
$all = gen_total_count();

admin_head('SEO');
?>
<?php if ($flash): ?><div class="kt-card p-3 mb-4 text-sm" style="border-color:var(--gold)"><?= e($flash) ?></div><?php endif; ?>

<div class="grid gap-4 md:grid-cols-4 mb-4">
  <div class="kt-card p-4"><div class="text-xs opacity-60">Unit pairs (converter tools)</div><div class="text-2xl font-extrabold"><?= number_format($all['pairs']) ?></div></div>
  <div class="kt-card p-4"><div class="text-xs opacity-60">Converter URLs in sitemap (pairs + number pages)</div><div class="text-2xl font-extrabold" style="color:#059669"><?= number_format($inSitemap) ?></div></div>
  <div class="kt-card p-4"><div class="text-xs opacity-60">Pairs with number pages</div><div class="text-2xl font-extrabold"><?= $promotedPairs ?></div></div>
  <div class="kt-card p-4"><div class="text-xs opacity-60">Kept from Search Console</div><div class="text-2xl font-extrabold"><?= $keepCount ?></div></div>
</div>

<?php $gsc = kt_gsc_load(); $an = $gsc ? kt_gsc_analysis($gsc) : null; $ovs = kt_seo_overrides();
$editPath = (string) ($_GET['edit'] ?? ''); $editOv = $ovs[$editPath] ?? ['t' => '', 'd' => '']; ?>
<div class="kt-card p-5 mb-4">
  <h2 class="section-title text-lg">Search Console: more clicks from the impressions you already have</h2>
  <p class="text-sm opacity-70 mb-3">In Search Console open <b>Performance</b>, choose <b>Last 28 days</b> (or 3 months), then <b>Export → Download CSV</b> and upload the ZIP here. Upload again every few weeks to see what changed.<?php if ($gsc): ?> Last import: <b><?= e($gsc['imported_at'] ?? '') ?></b> (<?= count($gsc['queries'] ?? []) ?> queries, <?= count($gsc['pages'] ?? []) ?> pages).<?php endif; ?></p>
  <form method="post" enctype="multipart/form-data" class="flex flex-wrap gap-2 items-center"><?= csrf_field() ?><input type="hidden" name="gsc_upload" value="1">
    <input type="file" name="gsc" accept=".zip,.csv" class="kt-input !py-1.5 max-w-xs" required><button class="btn btn-primary text-sm"><i data-lucide="upload" class="w-4 h-4"></i> Import</button></form>
  <?php if ($an): $T = $an['total']; ?>
  <div class="grid gap-2 md:grid-cols-4 mt-4 text-sm">
    <div class="kt-card p-3"><div class="text-xs opacity-60">Clicks / impressions</div><b><?= number_format($T['clicks']) ?> / <?= number_format($T['impr']) ?></b> · CTR <?= $T['impr'] ? round(100 * $T['clicks'] / $T['impr'], 2) : 0 ?>%</div>
    <div class="kt-card p-3"><div class="text-xs opacity-60">Rank well, rarely clicked</div><b style="color:#DC2626"><?= count($an['low_ctr']) ?></b> pages — rewrite title</div>
    <div class="kt-card p-3"><div class="text-xs opacity-60">Close to page 1 (position 8–20)</div><b style="color:#D97706"><?= count($an['striking']) ?></b> pages — strengthen</div>
    <div class="kt-card p-3"><div class="text-xs opacity-60">Queries without a good page</div><b><?= count($an['gaps']) ?></b> — new page / blog</div>
  </div>
  <h3 class="font-semibold mt-4 mb-1 text-sm">Where the impressions come from</h3>
  <div class="overflow-x-auto"><table class="w-full text-xs"><tr class="opacity-60 text-left"><th class="py-1">Page type</th><th>Clicks</th><th>Impressions</th><th>CTR</th><th>Avg position</th></tr>
  <?php uasort($an['types'], fn($a, $b) => $b['impr'] <=> $a['impr']); foreach ($an['types'] as $t => $v): ?>
    <tr class="border-t" style="border-color:var(--border)"><td class="py-1"><?= e($t) ?></td><td><?= number_format($v['clicks']) ?></td><td><?= number_format($v['impr']) ?></td><td><?= $v['impr'] ? round(100 * $v['clicks'] / $v['impr'], 2) : 0 ?>%</td><td><?= $v['impr'] ? round($v['posw'] / $v['impr'], 1) : '-' ?></td></tr>
  <?php endforeach; ?></table></div>
  <p class="text-xs opacity-60 mt-1">Converter pages often show in Google next to Google's own calculator, which answers the question on the results page — those impressions rarely become clicks. Tool pages and Indian units (bigha, maund, tola, gaj) are where clicks can grow most.</p>

  <?php $tables = [
    'low_ctr' => ['Rank in the top 10 but get far fewer clicks than usual — rewrite the title and description', ['Page', 'Clicks', 'Impr.', 'CTR', 'Pos.', 'Missed clicks']],
    'striking' => ['Position 8–20 — add content, examples and internal links to reach the top 5', ['Page', 'Clicks', 'Impr.', 'CTR', 'Pos.']],
    'gaps' => ['Queries seen often but ranking after position 20 — make a page or blog post that answers them', ['Query', 'Clicks', 'Impr.', 'CTR', 'Pos.']],
  ];
  foreach ($tables as $k => [$label, $cols]): if (!$an[$k]) continue; ?>
    <details class="mt-3" <?= $k === 'low_ctr' ? 'open' : '' ?>><summary class="font-semibold cursor-pointer text-sm"><?= e($label) ?> (<?= count($an[$k]) ?>)</summary>
    <div class="overflow-x-auto"><table class="w-full text-xs mt-2"><tr class="opacity-60 text-left"><?php foreach ($cols as $c): ?><th class="py-1 pr-2"><?= $c ?></th><?php endforeach; ?><?php if ($k !== 'gaps'): ?><th></th><?php endif; ?></tr>
    <?php foreach ($an[$k] as $r): $path = $k === 'gaps' ? '' : ((string) parse_url($r[0], PHP_URL_PATH) ?: '/'); ?>
      <tr class="border-t" style="border-color:var(--border)"><td class="py-1 pr-2"><?= $k === 'gaps' ? e($r[0]) : '<a class="underline" target="_blank" href="' . e($r[0]) . '">' . e($path) . '</a>' ?></td>
        <td><?= number_format($r[1]) ?></td><td><?= number_format($r[2]) ?></td><td><?= $r[3] ?>%</td><td><?= round($r[4], 1) ?></td><?php if ($k === 'low_ctr'): ?><td><?= number_format(max(0, $r[5])) ?></td><?php endif; ?>
        <?php if ($k !== 'gaps'): ?><td><a class="underline" href="?edit=<?= urlencode($path) ?>#ov">Edit title</a></td><?php endif; ?></tr>
    <?php endforeach; ?></table></div></details>
  <?php endforeach; ?>
  <?php if ($an['keep']): ?>
    <form method="post" class="mt-3 text-sm"><?= csrf_field() ?><textarea name="keep_add" class="hidden"><?= e(implode("\n", $an['keep'])) ?></textarea>
      <?= count($an['keep']) ?> converter number pages get impressions but are not indexed yet. <button class="btn btn-ghost text-sm">Keep them in Google</button></form>
  <?php endif; ?>
  <?php endif; ?>
</div>

<div class="kt-card p-5 mb-4">
  <h2 class="section-title text-lg">Bing, Yahoo and DuckDuckGo (IndexNow)</h2>
  <p class="text-sm opacity-70 mb-2">Google reads the sitemap by itself. The other search engines accept a direct list of pages; this is sent automatically every Monday. Last result: <b><?= e((string) setting('indexnow_last', 'not sent yet')) ?></b>. For reports of Bing traffic, also add the site once at bing.com/webmasters (it can import from Search Console).</p>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="indexnow" value="1"><button class="btn btn-ghost text-sm"><i data-lucide="send" class="w-4 h-4"></i> Send all pages now</button></form>
</div>

<div class="kt-card p-5 mb-4" id="ov">
  <h2 class="section-title text-lg">Custom title &amp; description for a page</h2>
  <p class="text-sm opacity-70 mb-3">For pages that rank but are not clicked: write a title (up to ~60 characters) that matches what people search, says the answer or benefit, and gives a reason to click — and a description (up to ~155 characters). Leave both empty and save to go back to the automatic text.</p>
  <form method="post" class="grid gap-2"><?= csrf_field() ?>
    <input name="ov_path" class="kt-input !py-1.5 font-mono text-xs" placeholder="/tool/pdf-merge" value="<?= e($editPath) ?>" required>
    <input name="ov_title" class="kt-input !py-1.5" maxlength="90" placeholder="Title" value="<?= e($editOv['t']) ?>" oninput="this.nextElementSibling.textContent=this.value.length+' characters'"><span class="text-xs opacity-60"><?= mb_strlen($editOv['t']) ?> characters</span>
    <textarea name="ov_desc" class="kt-input !py-1.5" rows="2" maxlength="200" placeholder="Description"><?= e($editOv['d']) ?></textarea>
    <div><button class="btn btn-primary text-sm"><i data-lucide="save" class="w-4 h-4"></i> Save</button></div></form>
  <?php if ($ovs): ?><table class="w-full text-xs mt-3"><?php foreach ($ovs as $pth => $o): ?><tr class="border-t" style="border-color:var(--border)"><td class="py-1 pr-2 font-mono"><a class="underline" href="?edit=<?= urlencode($pth) ?>#ov"><?= e($pth) ?></a></td><td><?= e($o['t']) ?></td></tr><?php endforeach; ?></table><?php endif; ?>
</div>

<?php $report = kt_seo_report_load(); $issues = $report ? kt_seo_issues($report) : []; ?>
<div class="kt-card p-5 mb-4">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <h2 class="section-title text-lg">SEO report</h2>
      <p class="text-sm opacity-70"><?php if ($report): ?>Last check: <b><?= e($report['at']) ?></b> — <?= number_format($report['checked']) ?> of <?= number_format($report['planned']) ?> pages<?= $report['full'] ? ' (full: every sitemap URL)' : ' (tools, categories and site pages)' ?>, <?= (int) $report['seconds'] ?> s.<?php else: ?>No check has run yet.<?php endif; ?> The full check runs every night (Admin → Cron jobs → "SEO Report").</p>
      <?php $__lm = (string) setting('cron_last_master_run', ''); if ($__lm === '' || strtotime($__lm) < time() - 3 * 3600): ?>
        <p class="text-sm mt-2 p-2 rounded" style="background:rgba(220,38,38,.08);color:#b91c1c">⚠ The scheduler has not run <?= $__lm === '' ? 'yet' : 'since ' . e($__lm) ?>, so the nightly SEO check and the Monday IndexNow submission do not happen by themselves. Add the cron command shown in Admin → Cron / Scheduler to cPanel → Cron Jobs (every minute).</p>
      <?php endif; ?>
    </div>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="run_report" value="1"><button class="btn btn-primary text-sm"><i data-lucide="search-check" class="w-4 h-4"></i> Check tools &amp; pages now</button></form>
  </div>
  <?php if ($report): ?>
  <div class="grid gap-2 md:grid-cols-4 mt-4 text-sm">
    <?php foreach ($issues as $k => [$label, $list]): ?>
      <a href="#iss-<?= e($k) ?>" class="kt-card p-3 block"><div class="text-xs opacity-60"><?= e($label) ?></div><div class="text-xl font-extrabold" style="color:<?= $list ? '#DC2626' : '#059669' ?>"><?= number_format(count($list)) ?></div></a>
    <?php endforeach; ?>
  </div>
  <?php foreach ($issues as $k => [$label, $list]): if (!$list) continue; ?>
    <details class="mt-3" id="iss-<?= e($k) ?>"><summary class="font-semibold cursor-pointer"><?= e($label) ?> (<?= count($list) ?>)</summary>
      <div class="overflow-x-auto"><table class="w-full text-xs mt-2"><?php foreach (array_slice($list, 0, 300, true) as $u => $d): ?>
        <tr class="border-t" style="border-color:var(--border)"><td class="py-1 pr-2"><a class="underline" href="<?= e($u) ?>" target="_blank"><?= e(str_replace(SITE_URL, '', $u)) ?></a></td><td class="opacity-70"><?= e($d) ?></td></tr>
      <?php endforeach; ?></table><?php if (count($list) > 300): ?><p class="text-xs opacity-60 mt-1">… and <?= count($list) - 300 ?> more.</p><?php endif; ?></div>
    </details>
  <?php endforeach; ?>
  <p class="text-xs opacity-60 mt-3">Converter number pages outside the popular list (any number typed into a URL) are <code>noindex</code> on purpose and are not in the sitemap, so they are not listed here.</p>
  <?php endif; ?>
</div>

<form method="post" class="kt-card p-5 space-y-3">
  <?= csrf_field() ?>
  <h2 class="section-title text-lg">Converter number pages to keep in Google</h2>
  <p class="text-sm opacity-70">Number pages are indexed automatically for popular pairs (quintal, tola, mg, mm, kg, gram, Mbps, ton → their usual partner units) for 1–100, 150, 200, 250, 500 and 1000. Every other number page still works for visitors but has <code>noindex</code> and is not in the sitemap.</p>
  <p class="text-sm opacity-70">To keep more: Search Console → Performance → <b>Pages</b> → Export, then paste the page URLs below (one per line, full URLs or just the part after <code>/convert/</code>). These stay indexed and are added to the sitemap.</p>
  <textarea name="keep" class="kt-input font-mono text-xs" rows="12" placeholder="https://tools.akdwk.in/convert/45-quintal-to-kilogram&#10;2.5-kilogram-to-pound"><?= e($keep) ?></textarea>
  <button class="btn btn-primary"><i data-lucide="save" class="w-4 h-4"></i> Save</button>
</form>
<?php admin_foot(); ?>
