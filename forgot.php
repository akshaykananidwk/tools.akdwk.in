<?php
/** KRISHNA TOOLS — password reset via WhatsApp OTP (two steps, one page). */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/ratelimit.php';
require_once __DIR__ . '/includes/whatsapp.php';
require_once __DIR__ . '/includes/captcha.php';

if (is_logged_in()) redirect(SITE_URL . '/dashboard.php');

kt_session_start();
$err = '';
$msg = '';
$step = 1;                       // 1 = enter email, 2 = enter OTP + new password
$sent = false;                   // whether an OTP was actually dispatched to WhatsApp

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF (contract-defined inline check).
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('CSRF'); }

    $action = $_POST['action'] ?? '';

    if ($action === 'request') {
        // Step 1 — look up the user and generate an OTP.
        if (!rate_limit('forgot', 4, 600)) {
            $err = 'Too many attempts. Try again later.';
        } elseif (!honeypot_ok()) {
            $err = 'Spam detected.';
        } elseif (!kt_captcha_verify('forgot')) {
            $err = kt_captcha_error();
        } else {
            $email = strtolower(trim($_POST['email'] ?? ''));
            $user = one("SELECT * FROM " . tbl('users') . " WHERE email = :e", [':e' => $email]);
            // At most 3 OTPs per account per hour, so nobody can flood a customer's WhatsApp.
            if ($user && !rate_limit('otp_send', 3, 3600, 'u' . $user['id'])) $user = null;
            if ($user) {
                $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $_SESSION['pwreset'] = [
                    'uid'     => (int) $user['id'],
                    'otp'     => $otp,
                    'expires' => time() + 300,   // 5-minute validity
                    'tries'   => 0,              // wrong OTPs so far (5 allowed)
                ];
                // Send OTP over WhatsApp if a phone is on file (best-effort).
                if (!empty($user['phone'])) {
                    try {
                        $res = wa()->sendTemplate($user['phone'], 'reset_otp', ['otp' => $otp], (int) $user['id']);
                        $sent = !empty($res['ok']);
                    } catch (Throwable $e) { $sent = false; }
                }
                activity_log((int) $user['id'], 'password_reset_request', $sent ? 'otp_sent' : 'otp_no_phone');
            }
            // Always advance to step 2 and show a neutral message (no user enumeration).
            $step = 2;
            $msg = $sent
                ? ('An OTP has been sent to your WhatsApp number.')
                : ('If the account exists, an OTP has been issued. Check WhatsApp.');
        }
    } elseif ($action === 'verify') {
        // Step 2 — verify OTP and set a new password.
        $step = 2;
        $otpIn = trim($_POST['otp'] ?? '');
        $new   = $_POST['new_password'] ?? '';
        $conf  = $_POST['confirm_password'] ?? '';
        $data  = $_SESSION['pwreset'] ?? null;

        if (!$data || time() > ($data['expires'] ?? 0)) {
            $err = 'OTP expired. Please request a new one.';
            $step = 1;
            unset($_SESSION['pwreset']);
        } elseif (!hash_equals((string) $data['otp'], $otpIn)) {
            $_SESSION['pwreset']['tries'] = ($data['tries'] ?? 0) + 1;
            if ($_SESSION['pwreset']['tries'] >= 5) {
                unset($_SESSION['pwreset']);
                $step = 1;
                $err = 'Too many wrong OTPs. Please request a new one.';
            } else {
                $err = 'Incorrect OTP. ' . (5 - $_SESSION['pwreset']['tries']) . ' tries left.';
            }
        } elseif (strlen($new) < 8) {
            $err = 'Password must be at least 8 characters.';
        } elseif ($new !== $conf) {
            $err = 'Passwords do not match.';
        } else {
            update('users', ['password_hash' => password_hash($new, PASSWORD_DEFAULT)], ['id' => $data['uid']]);
            if ($u = one("SELECT email FROM " . tbl('users') . " WHERE id = :id", [':id' => $data['uid']])) rate_clear('login_fail', strtolower($u['email']));
            activity_log((int) $data['uid'], 'password_reset', 'via otp');
            unset($_SESSION['pwreset']);
            $msg = 'Password reset. You can now log in.';
            $step = 3;   // done
        }
    }
}

$page_title = t('forgot_password') . ' — ' . brand_name();
$page_robots = 'noindex, follow';
require __DIR__ . '/includes/header.php';
?>
<div class="max-w-md mx-auto mt-8">
  <div class="kt-card p-6">
    <div class="text-center mb-5"><div class="text-4xl">🔑</div>
      <h1 class="brand-title text-2xl mt-2"><?= t('forgot_password') ?></h1></div>

    <?php if ($msg): ?><div class="p-3 rounded-lg mb-4 text-sm" style="background:rgba(5,150,105,.1);color:#059669"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="p-3 rounded-lg mb-4 text-sm" style="background:rgba(220,38,38,.1);color:#DC2626"><?= e($err) ?></div><?php endif; ?>

    <?php if ($step === 3): ?>
      <a href="<?= SITE_URL ?>/login.php" class="btn btn-primary w-full justify-center"><?= t('login') ?></a>

    <?php elseif ($step === 2): ?>
      <form method="post" class="space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="verify">
        <p class="text-sm opacity-70"><?= 'Enter the 6-digit OTP and choose a new password.' ?></p>
        <div><label class="kt-label">OTP</label><input name="otp" class="kt-input font-mono tracking-widest text-center" inputmode="numeric" maxlength="6" required></div>
        <div><label class="kt-label"><?= 'New password' ?></label><input type="password" name="new_password" class="kt-input" minlength="8" required></div>
        <div><label class="kt-label"><?= t('confirm_password') ?></label><input type="password" name="confirm_password" class="kt-input" minlength="8" required></div>
        <button class="btn btn-primary w-full justify-center"><?= 'Reset Password' ?></button>
      </form>
      <div class="text-center mt-4 text-sm">
        <a href="<?= SITE_URL ?>/forgot.php" class="text-[color:var(--peacock-teal)] hover:underline"><?= 'Start over' ?></a>
      </div>

    <?php else: ?>
      <form method="post" class="space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="request">
        <p class="text-sm opacity-70"><?= 'Enter your account email. We will send an OTP to your registered WhatsApp number.' ?></p>
        <div><label class="kt-label"><?= t('email') ?></label><input type="email" name="email" class="kt-input" required></div>
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
        <?= kt_captcha_html('forgot') ?>
        <button class="btn btn-primary w-full justify-center"><?= 'Send OTP' ?></button>
      </form>
      <div class="text-center mt-4 text-sm">
        <a href="<?= SITE_URL ?>/login.php" class="text-[color:var(--peacock-teal)] hover:underline"><?= t('login') ?></a>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
