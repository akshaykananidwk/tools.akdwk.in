<?php
/**
 * KRISHNA TOOLS — House Ads: the small "our product" card below each tool (includes/house_ads.php).
 * Add / edit / switch off cards, choose where they show, and see impressions, clicks and CTR.
 */
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/house_ads.php';
require_admin();
require_once __DIR__ . '/layout.php';

kt_hads_ensure();
$T = tbl('house_ads'); $S = tbl('house_ad_stats');
$flash = '';
$catSlugs = array_map(fn($c) => $c['slug'], kt_categories());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_csrf_check();
    $act = (string) ($_POST['act'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    try {
        if ($act === 'master') {
            set_setting('house_ads_on', !empty($_POST['on']) ? '1' : '0');
            $flash = !empty($_POST['on']) ? 'House ads are on.' : 'House ads are off on every page.';
        } elseif ($act === 'toggle' && $id) {
            q("UPDATE $T SET is_active = 1 - is_active, updated_at = NOW() WHERE id = :i", [':i' => $id]);
            $flash = 'Card switched.';
        } elseif ($act === 'delete' && $id) {
            q("DELETE FROM $T WHERE id = :i", [':i' => $id]);
            q("DELETE FROM $S WHERE ad_id = :i", [':i' => $id]);
            $flash = 'Card deleted.';
        } elseif ($act === 'save') {
            $url = trim((string) ($_POST['url'] ?? ''));
            $title = trim((string) ($_POST['title'] ?? ''));
            $cats = implode(',', array_intersect(kt_hads_list(implode(',', array_map('strval', (array) ($_POST['cats'] ?? [])))), $catSlugs));
            $kw = implode(',', array_unique(array_filter(array_map(fn($k) => trim(preg_replace('/[^a-z0-9-]+/', '', preg_replace('/\s+/', '-', $k)), '-'), kt_hads_list((string) ($_POST['keywords'] ?? ''))))));
            if ($title === '' || !preg_match('#^https?://[^\s"<>]+$#i', $url)) {
                $flash = 'A title and a full link (starting with https://) are needed.';
            } elseif ($cats === '' && $kw === '') {
                $flash = 'Choose at least one category or keyword, or the card will never show.';
            } else {
                $row = ['title' => mb_substr($title, 0, 120), 'body' => mb_substr(trim((string) ($_POST['body'] ?? '')), 0, 255),
                        'cta' => mb_substr(trim((string) ($_POST['cta'] ?? '')) ?: 'Learn more', 0, 40), 'url' => mb_substr($url, 0, 255),
                        'cats' => $cats, 'keywords' => mb_substr($kw, 0, 500), 'priority' => (int) ($_POST['priority'] ?? 0),
                        'is_active' => !empty($_POST['is_active']) ? 1 : 0, 'updated_at' => date('Y-m-d H:i:s')];
                if ($id) update('house_ads', $row, ['id' => $id]);
                else insert('house_ads', $row + ['created_at' => date('Y-m-d H:i:s')]);
                $flash = 'Card saved.';
            }
        }
        if ($act) activity_log((int) current_user()['id'], 'admin_house_ads', $act . ($id ? " #$id" : ''));
    } catch (Throwable $e) {
        kt_error_log('admin house ads: ' . $e->getMessage());
        $flash = 'Could not save. Please try again.';
    }
}

$days = in_array((int) ($_GET['days'] ?? 30), [7, 30, 90, 3650], true) ? (int) ($_GET['days'] ?? 30) : 30;
$since = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
$ads = all("SELECT * FROM $T ORDER BY is_active DESC, priority DESC, id");
$tot = [];
foreach (all("SELECT ad_id, SUM(imps) i, SUM(clicks) c FROM $S WHERE day >= :d GROUP BY ad_id", [':d' => $since]) as $r) $tot[(int) $r['ad_id']] = $r;
$topTools = all("SELECT s.slug, s.ad_id, SUM(s.imps) i, SUM(s.clicks) c FROM $S s WHERE s.day >= :d GROUP BY s.slug, s.ad_id ORDER BY c DESC, i DESC LIMIT 25", [':d' => $since]);
$daily = all("SELECT day, SUM(imps) i, SUM(clicks) c FROM $S WHERE day >= :d GROUP BY day ORDER BY day DESC LIMIT 14", [':d' => date('Y-m-d', strtotime('-13 days'))]);
$adTitle = []; foreach ($ads as $a) $adTitle[(int) $a['id']] = $a['title'];
$edit = null;
if (isset($_GET['edit'])) foreach ($ads as $a) if ((int) $a['id'] === (int) $_GET['edit']) $edit = $a;
$ctr = fn($i, $c) => $i ? number_format(100 * $c / $i, 2) . '%' : '–';
$on = setting('house_ads_on', '1') === '1';

admin_head('House Ads');
?>
<?php if ($flash): ?><div class="kt-card p-3 mb-4 text-sm" style="border-color:var(--gold)"><?= e($flash) ?></div><?php endif; ?>

<div class="kt-card p-5 mb-4">
  <div class="flex flex-wrap items-center gap-3">
    <p class="text-sm opacity-80 flex-1 min-w-[16rem]">One small card labelled <b>"Ad · from AK Computer"</b> below the tool on each tool page, for our own products only. A keyword found in the tool's address (e.g. <code>whatsapp</code> → /tool/whatsapp-direct-message-link) wins over a category; when several cards match equally, the higher priority wins and equal ones take turns. Links get <code>utm_source=tools&amp;utm_medium=housead&amp;utm_campaign=&lt;tool slug&gt;</code>. A view is counted when at least half the card is on screen.</p>
    <form method="post" class="flex items-center gap-2"><?= csrf_field() ?><input type="hidden" name="act" value="master">
      <?php if ($on): ?><button class="btn btn-ghost text-sm">Turn all off</button><?php else: ?><input type="hidden" name="on" value="1"><button class="btn btn-primary text-sm">Turn house ads on</button><?php endif; ?>
      <span class="text-sm font-bold" style="color:<?= $on ? '#059669' : '#b91c1c' ?>"><?= $on ? 'ON' : 'OFF' ?></span>
    </form>
  </div>
</div>

<div class="flex gap-2 mb-3 text-sm">
  <?php foreach ([7 => '7 days', 30 => '30 days', 90 => '90 days', 3650 => 'All time'] as $d => $l): ?>
    <a href="?days=<?= $d ?>" class="px-3 py-1 rounded-full border <?= $d === $days ? 'font-bold' : 'opacity-70' ?>" style="border-color:var(--border)"><?= $l ?></a>
  <?php endforeach; ?>
</div>

<div class="kt-card p-0 mb-6 overflow-x-auto">
  <table class="w-full text-sm">
    <thead><tr class="text-left opacity-70"><th class="p-3">Card</th><th class="p-3">Shows on</th><th class="p-3 text-right">Views</th><th class="p-3 text-right">Clicks</th><th class="p-3 text-right">CTR</th><th class="p-3"></th></tr></thead>
    <tbody>
    <?php foreach ($ads as $a): $i = (int) ($tot[(int) $a['id']]['i'] ?? 0); $c = (int) ($tot[(int) $a['id']]['c'] ?? 0); ?>
      <tr class="border-t <?= $a['is_active'] ? '' : 'opacity-50' ?>" style="border-color:var(--border)">
        <td class="p-3"><b><?= e($a['title']) ?></b><div class="text-xs opacity-70"><?= e(parse_url($a['url'], PHP_URL_HOST)) ?> · priority <?= (int) $a['priority'] ?><?= $a['is_active'] ? '' : ' · <b>off</b>' ?></div></td>
        <td class="p-3 text-xs"><?= $a['cats'] !== '' ? 'Categories: ' . e(str_replace(',', ', ', $a['cats'])) . '<br>' : '' ?><?= $a['keywords'] !== '' ? 'Keywords: ' . e(str_replace(',', ', ', $a['keywords'])) : '' ?></td>
        <td class="p-3 text-right"><?= number_format($i) ?></td>
        <td class="p-3 text-right"><?= number_format($c) ?></td>
        <td class="p-3 text-right"><?= $ctr($i, $c) ?></td>
        <td class="p-3 whitespace-nowrap">
          <a class="btn btn-ghost text-xs" href="?days=<?= $days ?>&edit=<?= (int) $a['id'] ?>#form">Edit</a>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="act" value="toggle"><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><button class="btn btn-ghost text-xs"><?= $a['is_active'] ? 'Turn off' : 'Turn on' ?></button></form>
          <form method="post" class="inline" onsubmit="return confirm('Delete this card and its numbers?')"><?= csrf_field() ?><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><button class="btn btn-ghost text-xs" style="color:#b91c1c">Delete</button></form>
        </td>
      </tr>
    <?php endforeach; if (!$ads): ?><tr><td colspan="6" class="p-6 text-center opacity-60">No cards yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<div class="grid gap-4 lg:grid-cols-2 mb-6">
  <div class="kt-card p-0 overflow-x-auto">
    <h2 class="font-bold p-3 pb-0">Top tool pages (by clicks)</h2>
    <table class="w-full text-sm"><thead><tr class="text-left opacity-70"><th class="p-3">Tool (utm_campaign)</th><th class="p-3">Card</th><th class="p-3 text-right">Views</th><th class="p-3 text-right">Clicks</th><th class="p-3 text-right">CTR</th></tr></thead><tbody>
    <?php foreach ($topTools as $r): ?>
      <tr class="border-t" style="border-color:var(--border)"><td class="p-3"><a class="underline" href="<?= SITE_URL ?>/tool/<?= e($r['slug']) ?>" target="_blank"><?= e($r['slug']) ?></a></td>
        <td class="p-3 text-xs"><?= e($adTitle[(int) $r['ad_id']] ?? '#' . $r['ad_id']) ?></td>
        <td class="p-3 text-right"><?= number_format((int) $r['i']) ?></td><td class="p-3 text-right"><?= number_format((int) $r['c']) ?></td><td class="p-3 text-right"><?= $ctr((int) $r['i'], (int) $r['c']) ?></td></tr>
    <?php endforeach; if (!$topTools): ?><tr><td colspan="5" class="p-6 text-center opacity-60">No views counted yet.</td></tr><?php endif; ?>
    </tbody></table>
  </div>
  <div class="kt-card p-0 overflow-x-auto">
    <h2 class="font-bold p-3 pb-0">Last 14 days (all cards)</h2>
    <table class="w-full text-sm"><thead><tr class="text-left opacity-70"><th class="p-3">Day</th><th class="p-3 text-right">Views</th><th class="p-3 text-right">Clicks</th><th class="p-3 text-right">CTR</th></tr></thead><tbody>
    <?php foreach ($daily as $r): ?>
      <tr class="border-t" style="border-color:var(--border)"><td class="p-3"><?= e($r['day']) ?></td><td class="p-3 text-right"><?= number_format((int) $r['i']) ?></td><td class="p-3 text-right"><?= number_format((int) $r['c']) ?></td><td class="p-3 text-right"><?= $ctr((int) $r['i'], (int) $r['c']) ?></td></tr>
    <?php endforeach; if (!$daily): ?><tr><td colspan="4" class="p-6 text-center opacity-60">No views counted yet.</td></tr><?php endif; ?>
    </tbody></table>
  </div>
</div>

<?php $f = $edit ?? ['id' => 0, 'title' => '', 'body' => '', 'cta' => 'Learn more', 'url' => 'https://', 'cats' => '', 'keywords' => '', 'priority' => 0, 'is_active' => 1];
      $fc = kt_hads_list($f['cats']); ?>
<form method="post" id="form" class="kt-card p-5 space-y-3">
  <?= csrf_field() ?><input type="hidden" name="act" value="save"><input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
  <h2 class="section-title text-lg"><?= $f['id'] ? 'Edit card #' . (int) $f['id'] : 'Add a card' ?></h2>
  <div class="grid gap-3 md:grid-cols-2">
    <div><label class="kt-label text-xs">Title (short, up to 120 characters)</label><input name="title" maxlength="120" required class="kt-input" value="<?= e($f['title']) ?>"></div>
    <div><label class="kt-label text-xs">Link (https://…) — the utm_ part is added by itself</label><input name="url" maxlength="255" required class="kt-input" value="<?= e($f['url']) ?>"></div>
  </div>
  <div><label class="kt-label text-xs">One line of text (up to 255 characters)</label><input name="body" maxlength="255" class="kt-input" value="<?= e($f['body']) ?>"></div>
  <div class="grid gap-3 md:grid-cols-3">
    <div><label class="kt-label text-xs">Button text</label><input name="cta" maxlength="40" class="kt-input" value="<?= e($f['cta']) ?>"></div>
    <div><label class="kt-label text-xs">Priority (higher wins)</label><input name="priority" type="number" class="kt-input" value="<?= (int) $f['priority'] ?>"></div>
    <label class="flex items-center gap-2 mt-6 text-sm"><input type="checkbox" name="is_active" value="1" <?= $f['is_active'] ? 'checked' : '' ?>> On</label>
  </div>
  <div>
    <label class="kt-label text-xs">Show on these categories</label>
    <div class="flex flex-wrap gap-2">
      <?php foreach (kt_categories() as $c): ?>
        <label class="text-xs px-2 py-1 rounded-full border flex items-center gap-1" style="border-color:var(--border)"><input type="checkbox" name="cats[]" value="<?= e($c['slug']) ?>" <?= in_array($c['slug'], $fc, true) ? 'checked' : '' ?>> <?= e($c['name_en'] ?? $c['slug']) ?></label>
      <?php endforeach; ?>
    </div>
  </div>
  <div><label class="kt-label text-xs">…and on tools whose address contains any of these words (comma separated, e.g. whatsapp, qr, cctv)</label><input name="keywords" maxlength="500" class="kt-input" value="<?= e(str_replace(',', ', ', $f['keywords'])) ?>"></div>
  <div class="flex gap-2"><button class="btn btn-primary"><i data-lucide="save" class="w-4 h-4"></i> Save card</button><?php if ($f['id']): ?><a class="btn btn-ghost" href="?days=<?= $days ?>">Cancel</a><?php endif; ?></div>
</form>
<?php admin_foot(); ?>
