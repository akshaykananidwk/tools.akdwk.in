<?php
/**
 * KRISHNA TOOLS — site settings editor (grouped) + logo upload.
 */
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_admin();
require_once __DIR__ . '/layout.php';

// Text keys we persist verbatim.
$textKeys = [
    'site_name', 'site_url', 'shop_name', 'shop_address', 'shop_phone', 'shop_whatsapp',
    'gstin', 'wa_base_url', 'wa_api_key', 'wa_session_id', 'wa_sender', 'wa_inbound_url',
    'rzp_webhook_secret', 'ga_id', 'gsc_verify', 'bing_verify', 'shop_email', 'shop_hours', 'turnstile_site',
    'shop_sameas', 'guide_author', 'guide_author_role',
];
$boolKeys = ['wa_ivr_enabled', 'maintenance_mode'];

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_csrf_check();
    try {
        if (($_POST['form'] ?? '') === 'logo') {
            $flash = admin_save_logo();
        } else {
            $gaErr = '';
            if (array_key_exists('ga_id', $_POST)) {
                $_POST['ga_id'] = strtoupper(trim((string) $_POST['ga_id']));
                if ($_POST['ga_id'] !== '' && !preg_match('/^G-[A-Z0-9]{4,20}$/', $_POST['ga_id'])) {
                    $gaErr = ' GA4 Measurement ID not saved: it must look like G-XXXXXXXXXX (Admin → Data streams in Google Analytics).';
                    unset($_POST['ga_id']);
                }
            }
            foreach ($textKeys as $k) {
                if (array_key_exists($k, $_POST)) set_setting($k, trim((string) $_POST[$k]));
            }
            // Turnstile secret: write-only (never printed back into the page); empty keeps the saved one.
            if (trim((string) ($_POST['turnstile_secret'] ?? '')) !== '') set_setting('turnstile_secret', trim((string) $_POST['turnstile_secret']));
            if (!empty($_POST['turnstile_clear'])) { set_setting('turnstile_site', ''); set_setting('turnstile_secret', ''); }
            foreach ($boolKeys as $k) {
                set_setting($k, isset($_POST[$k]) ? '1' : '0');
            }
            $lang = ($_POST['default_lang'] ?? 'gu') === 'en' ? 'en' : 'gu';
            set_setting('default_lang', $lang);
            activity_log((int) current_user()['id'], 'admin_settings_update', '');
            $flash = 'Settings saved.' . $gaErr;
        }
    } catch (Throwable $e) {
        kt_error_log('admin settings: ' . $e->getMessage());
        $flash = 'Error while saving.';
    }
    // Refresh the cached settings for the render below by re-reading via a fresh request would be ideal;
    // settings() is statically cached, so we just reflect POSTed values in $_POST for the form.
}

/** Validate + store an uploaded logo as assets/img/logo/logo.png. */
function admin_save_logo(): string {
    if (empty($_FILES['logo']['tmp_name']) || !is_uploaded_file($_FILES['logo']['tmp_name'])) {
        return 'No file selected.';
    }
    if (($_FILES['logo']['error'] ?? 1) !== UPLOAD_ERR_OK) {
        return 'Upload failed.';
    }
    if (($_FILES['logo']['size'] ?? 0) > 3 * 1024 * 1024) {
        return 'File must be smaller than 3 MB.';
    }
    $tmp = $_FILES['logo']['tmp_name'];
    $allowed = ['image/png', 'image/jpeg', 'image/webp', 'image/gif'];
    $mime = '';
    if (function_exists('finfo_open')) {
        $fi = finfo_open(FILEINFO_MIME_TYPE);
        $mime = (string) finfo_file($fi, $tmp);
        finfo_close($fi);
    }
    // Double-check it is a real raster image.
    $info = @getimagesize($tmp);
    if (!in_array($mime, $allowed, true) || $info === false) {
        return 'Not a valid image file (PNG/JPG/WEBP/GIF).';
    }
    $dir = (defined('KT_ROOT') ? KT_ROOT : dirname(__DIR__)) . '/assets/img/logo';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $dest = $dir . '/logo.png';
    if (!@move_uploaded_file($tmp, $dest)) {
        return 'Could not save the logo (check permissions).';
    }
    @chmod($dest, 0644);
    activity_log((int) current_user()['id'], 'admin_logo_upload', '');
    return 'Logo uploaded.';
}

/** Current value (POSTed value wins so the form is sticky after save). */
function sv(string $key, string $default = ''): string {
    if (isset($_POST[$key]) && ($_POST['form'] ?? '') !== 'logo') return (string) $_POST[$key];
    return (string) setting($key, $default);
}
function sb(string $key): bool {
    if (($_POST['form'] ?? '') !== 'logo' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        return isset($_POST[$key]);
    }
    return setting($key, '0') === '1';
}

admin_head('Settings');
?>
<?php if ($flash): ?>
  <div class="kt-card p-3 mb-4 text-sm" style="border-color:var(--gold)"><?= e($flash) ?></div>
<?php endif; ?>

<form method="post" class="space-y-5">
  <?= csrf_field() ?>

  <div class="kt-card p-5">
    <h2 class="section-title text-base mb-3">Site</h2>
    <div class="grid sm:grid-cols-2 gap-3">
      <div><label class="kt-label text-xs">Site name</label><input name="site_name" class="kt-input !py-1.5" value="<?= e(sv('site_name', 'Krishna Tools')) ?>"></div>
      <div><label class="kt-label text-xs">Site URL</label><input name="site_url" class="kt-input !py-1.5" value="<?= e(sv('site_url', defined('SITE_URL') ? SITE_URL : '')) ?>"></div>
      <div><label class="kt-label text-xs">GA4 Measurement ID (Google Analytics loads only after a visitor clicks “Allow”)</label><input name="ga_id" class="kt-input !py-1.5" value="<?= e(sv('ga_id')) ?>" placeholder="G-XXXXXXXXXX" pattern="[Gg]-[A-Za-z0-9]{4,20}" title="Looks like G-XXXXXXXXXX">
        <p class="text-[11px] opacity-70 mt-1">Sends only: page views (address without ?query), “tool used” (tool name) and house-ad clicks (tool + card name). In Google Analytics → Admin → Data streams → Enhanced measurement, switch off Outbound clicks, Site search, Form interactions, Video and File downloads.</p></div>
      <div><label class="kt-label text-xs">Search Console verification code (content of the google-site-verification meta tag)</label><input name="gsc_verify" class="kt-input !py-1.5" value="<?= e(sv('gsc_verify')) ?>" placeholder="abc123…"></div>
      <div class="md:col-span-2 p-3 rounded-lg border" style="border-color:var(--border)">
        <div class="font-semibold text-sm mb-1">Captcha on login, registration, forgot password / OTP and contact forms</div>
        <p class="text-xs opacity-70 mb-2">Without keys the site uses its own image captcha (works now). For Cloudflare Turnstile (easier for people, harder for bots), create a free widget for tools.akdwk.in at dash.cloudflare.com → Turnstile and paste both keys. Staff login never shows a captcha.
          Now active: <b><?= setting('turnstile_site', '') !== '' && setting('turnstile_secret', '') !== '' ? 'Cloudflare Turnstile' : 'built-in image captcha' ?></b>.</p>
        <div class="grid md:grid-cols-2 gap-2">
          <div><label class="kt-label text-xs">Turnstile site key</label><input name="turnstile_site" class="kt-input !py-1.5" value="<?= e(sv('turnstile_site')) ?>" placeholder="0x4AAAA…"></div>
          <div><label class="kt-label text-xs">Turnstile secret key <?= setting('turnstile_secret', '') !== '' ? '(saved — leave empty to keep)' : '' ?></label><input type="password" name="turnstile_secret" class="kt-input !py-1.5" value="" autocomplete="new-password" placeholder="<?= setting('turnstile_secret', '') !== '' ? '••••••••' : '0x4AAAA…' ?>"></div>
        </div>
        <label class="text-xs mt-2 inline-flex items-center gap-1"><input type="checkbox" name="turnstile_clear" value="1"> Remove both Turnstile keys (go back to the image captcha)</label>
      </div>
      <div><label class="kt-label text-xs">Bing Webmaster verification code (content of the msvalidate.01 meta tag)</label><input name="bing_verify" class="kt-input !py-1.5" value="<?= e(sv('bing_verify')) ?>" placeholder="ABC123…"></div>
      <div><label class="kt-label text-xs">Shop email (About / Contact pages)</label><input name="shop_email" class="kt-input !py-1.5" value="<?= e(sv('shop_email')) ?>" placeholder="name@example.com"></div>
      <div><label class="kt-label text-xs">Shop hours (About / Contact pages)</label><input name="shop_hours" class="kt-input !py-1.5" value="<?= e(sv('shop_hours')) ?>" placeholder="Mon–Sat 9:30 am – 8:30 pm"></div>
      <div><label class="kt-label text-xs">Guide author (real name, shown under every guide and sent to Google)</label><input name="guide_author" class="kt-input !py-1.5" value="<?= e(sv('guide_author')) ?>" placeholder="Leave empty to show the shop name"></div>
      <div><label class="kt-label text-xs">Guide author's work (for example: CCTV and computer technician)</label><input name="guide_author_role" class="kt-input !py-1.5" value="<?= e(sv('guide_author_role')) ?>"></div>
      <div class="sm:col-span-2"><label class="kt-label text-xs">Your other pages: website, Facebook, Instagram, YouTube, Google Business Profile (one link per line). Empty = akdwk.in, shop.akdwk.in and the Facebook and Instagram pages linked there.</label><textarea name="shop_sameas" rows="4" class="kt-input text-xs" placeholder="https://akdwk.in/"><?= e(sv('shop_sameas')) ?></textarea></div>
      <div>
        <label class="kt-label text-xs">Default language</label>
        <select name="default_lang" class="kt-select !py-1.5">
          <?php $dl = sv('default_lang', 'gu'); ?>
          <option value="gu" <?= $dl === 'gu' ? 'selected' : '' ?>>Gujarati</option>
          <option value="en" <?= $dl === 'en' ? 'selected' : '' ?>>English</option>
        </select>
      </div>
    </div>
  </div>

  <div class="kt-card p-5">
    <h2 class="section-title text-base mb-3">Shop</h2>
    <div class="grid sm:grid-cols-2 gap-3">
      <div><label class="kt-label text-xs">Shop name</label><input name="shop_name" class="kt-input !py-1.5" value="<?= e(sv('shop_name')) ?>"></div>
      <div><label class="kt-label text-xs">GSTIN</label><input name="gstin" class="kt-input !py-1.5" value="<?= e(sv('gstin')) ?>"></div>
      <div class="sm:col-span-2"><label class="kt-label text-xs">Address</label><input name="shop_address" class="kt-input !py-1.5" value="<?= e(sv('shop_address')) ?>"></div>
      <div><label class="kt-label text-xs">Phone</label><input name="shop_phone" class="kt-input !py-1.5" value="<?= e(sv('shop_phone')) ?>"></div>
      <div><label class="kt-label text-xs">WhatsApp number</label><input name="shop_whatsapp" class="kt-input !py-1.5" value="<?= e(sv('shop_whatsapp')) ?>"></div>
    </div>
  </div>

  <div class="kt-card p-5">
    <h2 class="section-title text-base mb-3">WhatsApp API</h2>
    <div class="grid sm:grid-cols-2 gap-3">
      <div><label class="kt-label text-xs">Base URL</label><input name="wa_base_url" class="kt-input !py-1.5" value="<?= e(sv('wa_base_url', 'https://bulk.akdwk.in/api.php')) ?>"></div>
      <div><label class="kt-label text-xs">API Key</label><input name="wa_api_key" class="kt-input !py-1.5" value="<?= e(sv('wa_api_key')) ?>"></div>
      <div><label class="kt-label text-xs">Session ID</label><input name="wa_session_id" class="kt-input !py-1.5" value="<?= e(sv('wa_session_id')) ?>"></div>
      <div><label class="kt-label text-xs">Sender</label><input name="wa_sender" class="kt-input !py-1.5" value="<?= e(sv('wa_sender')) ?>"></div>
      <div><label class="kt-label text-xs">Inbound URL</label><input name="wa_inbound_url" class="kt-input !py-1.5" value="<?= e(sv('wa_inbound_url')) ?>"></div>
      <label class="flex items-center gap-2 text-sm mt-6"><input type="checkbox" name="wa_ivr_enabled" <?= sb('wa_ivr_enabled') ? 'checked' : '' ?>> Enable IVR</label>
    </div>
  </div>

  <div class="kt-card p-5">
    <h2 class="section-title text-base mb-3">Payment</h2>
    <div class="grid sm:grid-cols-2 gap-3">
      <div><label class="kt-label text-xs">Razorpay Webhook Secret</label><input name="rzp_webhook_secret" class="kt-input !py-1.5" value="<?= e(sv('rzp_webhook_secret')) ?>"></div>
    </div>
  </div>

  <div class="kt-card p-5">
    <h2 class="section-title text-base mb-3">Maintenance</h2>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="maintenance_mode" <?= sb('maintenance_mode') ? 'checked' : '' ?>> Enable maintenance mode (site offline)</label>
  </div>

  <button class="btn btn-primary"><i data-lucide="save" class="w-4 h-4"></i> Save All</button>
</form>

<div class="kt-card p-5 mt-5">
  <h2 class="section-title text-base mb-3">Logo</h2>
  <div class="flex items-center gap-4 mb-3">
    <img src="<?= SITE_URL ?>/assets/img/logo/logo.png?v=<?= time() ?>" alt="Logo" class="w-16 h-16 rounded-xl border" style="border-color:var(--border);object-fit:contain" onerror="this.style.opacity=.2">
    <p class="text-xs opacity-70">PNG/JPG/WEBP/GIF, max 3 MB. Saved as <code>assets/img/logo/logo.png</code>.</p>
  </div>
  <form method="post" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
    <?= csrf_field() ?>
    <input type="hidden" name="form" value="logo">
    <input type="file" name="logo" accept="image/*" class="kt-input !py-1.5 max-w-xs" required>
    <button class="btn btn-gold"><i data-lucide="upload" class="w-4 h-4"></i> Upload</button>
  </form>
</div>
<?php admin_foot(); ?>
