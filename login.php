<?php
/** KRISHNA TOOLS — login page. */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/ratelimit.php';
require_once __DIR__ . '/includes/captcha.php';
kt_session_start();   // the form needs a CSRF token

if (is_logged_in()) redirect(SITE_URL . '/dashboard.php');
$err = '';
$next = $_GET['next'] ?? ($_POST['next'] ?? '/dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_page();
    if (!rate_limit('login', 6, 300)) {
        $err = 'Too many attempts. Please try again in a few minutes.';
    } elseif (!honeypot_ok()) {
        $err = 'Spam detected.';
    } elseif (!kt_captcha_verify('login')) {
        $err = kt_captcha_error();
    } else {
        $mail = strtolower(trim((string) ($_POST['email'] ?? '')));
        // Per-account lock: 10 wrong passwords in 15 minutes (from any IP) pauses this account's logins.
        if (rate_hits('login_fail', $mail) >= 10) {
            $err = 'Too many wrong passwords for this account. Please wait 15 minutes or reset your password.';
        } else {
            $user = attempt_login($mail, $_POST['password'] ?? '');
            if ($user) { rate_clear('login_fail', $mail); redirect(kt_safe_next($next)); }
            rate_limit('login_fail', 10, 900, $mail);
            $err = 'Incorrect email or password.';
        }
    }
}
/** Only local paths ("/dashboard.php"), never "//evil.com" or "/\\evil.com" (open redirect). */
function kt_safe_next(string $next): string {
    return (preg_match('#^/(?![/\\\\])[^\s]*$#', $next) ? SITE_URL . $next : SITE_URL . '/dashboard.php');
}
function csrf_verify_page() { kt_session_start(); if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('CSRF'); } }

$page_title = 'Log In to Your Krishna Tools Account';
$page_desc = 'Log in to your Krishna Tools account. Every tool also works free without logging in.';
$page_robots = 'noindex, follow';
require __DIR__ . '/includes/header.php';
?>
<div class="max-w-md mx-auto mt-8">
  <div class="kt-card p-6">
    <div class="text-center mb-5"><div class="text-4xl">🦚</div>
      <h1 class="brand-title text-2xl mt-2"><?= t('login') ?></h1></div>
    <?php if ($err): ?><div class="p-3 rounded-lg mb-4 text-sm" style="background:rgba(220,38,38,.1);color:#DC2626"><?= e($err) ?></div><?php endif; ?>
    <form method="post" class="space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="next" value="<?= e($next) ?>">
      <div><label class="kt-label"><?= t('email') ?></label><input type="email" name="email" class="kt-input" required value="<?= e((string) ($_POST['email'] ?? '')) ?>" autocomplete="username"></div>
      <div><label class="kt-label"><?= t('password') ?></label><input type="password" name="password" class="kt-input" required></div>
      <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
      <?= kt_captcha_html('login') ?>
      <button class="btn btn-primary w-full justify-center"><?= t('login') ?></button>
    </form>
    <div class="flex justify-between mt-4 text-sm">
      <a href="<?= SITE_URL ?>/forgot.php" class="text-[color:var(--peacock-teal)] hover:underline"><?= t('forgot_password') ?></a>
      <a href="<?= SITE_URL ?>/register.php" class="text-[color:var(--peacock-teal)] hover:underline"><?= t('no_account') ?> <?= t('register') ?></a>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
