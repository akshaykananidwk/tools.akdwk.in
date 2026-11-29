<?php
/**
 * KRISHNA TOOLS — admin login. Standalone (no require_admin).
 * Authenticates with attempt_login() then requires an admin role.
 */
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/ratelimit.php';

// Already an admin? Straight to the dashboard.
if (is_admin()) redirect(SITE_URL . '/admin/index.php');

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_login_csrf();
    if (!rate_limit('admin_login', 6, 300)) {
        $err = 'Too many attempts. Please try again in a little while.';
    } elseif (rate_hits('admin_login_fail', strtolower(trim((string) ($_POST['email'] ?? '')))) >= 8) {
        // Per-account lock (no captcha on staff login): 8 wrong passwords in 30 minutes, from any IP.
        $err = 'Too many wrong passwords for this account. Please wait 30 minutes.';
    } else {
        $mail = strtolower(trim((string) ($_POST['email'] ?? '')));
        $user = attempt_login($mail, $_POST['password'] ?? '');
        if ($user && is_admin()) {
            rate_clear('admin_login_fail', $mail);
            activity_log((int) $user['id'], 'admin_login', 'IP ' . client_ip());
            redirect(SITE_URL . '/admin/index.php');
        }
        if (!$user) rate_limit('admin_login_fail', 8, 1800, $mail);
        // Not an admin (or bad credentials): don't leave a half-session behind.
        if ($user && !is_admin()) {
            logout_user();
        }
        $err = 'Wrong email or password, or this account does not have admin access.';
    }
}

function admin_login_csrf(): void {
    kt_session_start();
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('CSRF');
    }
}
$siteName = brand_name();
?><!DOCTYPE html>
<html lang="en-IN" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login — <?= e($siteName) ?></title>
<meta name="robots" content="noindex,nofollow">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/fonts/fonts.css?v=<?= asset_ver() ?>">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/krishna.css">
<!-- Tailwind utilities after krishna.css, the same order the old CDN script used -->
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/tailwind.css?v=<?= asset_ver() ?>">
<link rel="icon" href="<?= SITE_URL ?>/assets/img/logo/favicon.svg" type="image/svg+xml">
<script src="<?= SITE_URL ?>/assets/js/icons.js?v=<?= asset_ver() ?>" defer></script>
</head>
<body class="morpankh-bg">
<div class="min-h-screen flex items-center justify-center px-4">
  <div class="w-full max-w-md">
    <div class="kt-card p-7">
      <div class="text-center mb-6">
        <div class="text-4xl">🦚</div>
        <h1 class="brand-title text-2xl mt-2"><?= e($siteName) ?></h1>
        <p class="text-sm opacity-70 mt-1">Admin panel login</p>
      </div>
      <?php if ($err): ?>
        <div class="p-3 rounded-lg mb-4 text-sm flex items-center gap-2" style="background:rgba(220,38,38,.1);color:#DC2626">
          <i data-lucide="alert-triangle" class="w-4 h-4"></i><span><?= e($err) ?></span>
        </div>
      <?php endif; ?>
      <form method="post" class="space-y-4">
        <?= csrf_field() ?>
        <div>
          <label class="kt-label">Email</label>
          <input type="email" name="email" class="kt-input" required autofocus autocomplete="username">
        </div>
        <div>
          <label class="kt-label">Password</label>
          <input type="password" name="password" class="kt-input" required autocomplete="current-password">
        </div>
        <button class="btn btn-primary w-full justify-center">
          <i data-lucide="shield-check" class="w-4 h-4"></i> Log in
        </button>
      </form>
      <div class="text-center mt-5 text-sm">
        <a href="<?= SITE_URL ?>/" class="text-[color:var(--peacock-teal)] hover:underline">← Back to site</a>
      </div>
    </div>
  </div>
</div>
<script>window.addEventListener('load',function(){if(window.lucide)lucide.createIcons();});</script>
</body>
</html>
