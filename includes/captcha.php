<?php
/**
 * KRISHNA TOOLS — captcha for public login, registration, forgot password / OTP and contact forms.
 * (Staff login at /admin/login.php does not use it.)
 *
 * Provider:
 *   - Cloudflare Turnstile when Admin → Settings has both the site key and the secret key.
 *     The secret stays on the server (settings table); it is never printed into a page.
 *   - Otherwise the built-in image captcha: 5 characters drawn by /captcha.php with GD,
 *     kept only as a hash in the session, valid 10 minutes, single use, 5 tries.
 */
require_once __DIR__ . '/functions.php';

const KT_CAPTCHA_CHARS = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';   // no 0/O, 1/I/L
const KT_CAPTCHA_TTL = 600;

function kt_captcha_provider(): string {
    return (trim((string) setting('turnstile_site', '')) !== '' && trim((string) setting('turnstile_secret', '')) !== '') ? 'turnstile' : 'image';
}

/** Allowed form names (each form has its own challenge, so two open tabs do not clash). */
function kt_captcha_form(string $form): string {
    return in_array($form, ['login', 'register', 'forgot', 'contact'], true) ? $form : 'login';
}

/** The captcha block to print inside a <form>. */
function kt_captcha_html(string $form): string {
    $form = kt_captcha_form($form);
    if (kt_captcha_provider() === 'turnstile') {
        return '<div class="cf-turnstile" data-sitekey="' . e(setting('turnstile_site', '')) . '" data-action="' . e($form) . '" data-theme="auto"></div>'
             . '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>';
    }
    $src = SITE_URL . '/captcha.php?f=' . $form;
    return '<div><label class="kt-label" for="captcha_' . $form . '">Type the characters you see</label>'
         . '<div class="flex items-center gap-2">'
         . '<img src="' . e($src) . '&amp;t=' . time() . '" width="160" height="50" alt="Security code image" class="rounded-lg border" style="border-color:var(--border);background:#fff" data-captcha-img>'
         . '<button type="button" class="btn btn-ghost text-sm" aria-label="Show a new code" title="New code" '
         . 'onclick="var i=this.parentNode.querySelector(\'[data-captcha-img]\');i.src=\'' . e($src) . '&t=\'+Date.now();var f=document.getElementById(\'captcha_' . $form . '\');if(f){f.value=\'\';f.focus();}">↻</button></div>'
         . '<input id="captcha_' . $form . '" name="captcha" class="kt-input mt-2" required autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="8" inputmode="text" placeholder="e.g. K7P2M"></div>';
}

/** Make a new code for a form and return it (called by /captcha.php). */
function kt_captcha_new(string $form): string {
    kt_session_start();
    $code = '';
    for ($i = 0; $i < 5; $i++) $code .= KT_CAPTCHA_CHARS[random_int(0, strlen(KT_CAPTCHA_CHARS) - 1)];
    $_SESSION['kt_captcha'][kt_captcha_form($form)] = ['h' => hash_hmac('sha256', $code, session_id()), 'exp' => time() + KT_CAPTCHA_TTL, 'tries' => 0];
    return $code;
}

/**
 * Check the captcha sent with a form. True only once per challenge.
 * Image captcha: the stored code is removed after a success, after 5 wrong tries, or when it expires.
 */
function kt_captcha_verify(string $form): bool {
    $form = kt_captcha_form($form);
    if (kt_captcha_provider() === 'turnstile') {
        $token = (string) ($_POST['cf-turnstile-response'] ?? '');
        if ($token === '' || strlen($token) > 2048) return false;
        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8,
            CURLOPT_POSTFIELDS => http_build_query(['secret' => trim((string) setting('turnstile_secret', '')), 'response' => $token, 'remoteip' => client_ip()])]);
        $res = json_decode((string) curl_exec($ch), true);
        curl_close($ch);
        if (!is_array($res)) { kt_error_log('turnstile: no answer from siteverify'); return false; }
        return !empty($res['success']) && (empty($res['action']) || $res['action'] === $form);
    }
    kt_session_start();
    $c = $_SESSION['kt_captcha'][$form] ?? null;
    $in = strtoupper(preg_replace('/\s+/', '', (string) ($_POST['captcha'] ?? '')));
    if (!$c || time() > $c['exp']) { unset($_SESSION['kt_captcha'][$form]); return false; }
    if ($in !== '' && hash_equals($c['h'], hash_hmac('sha256', $in, session_id()))) { unset($_SESSION['kt_captcha'][$form]); return true; }
    $_SESSION['kt_captcha'][$form]['tries'] = ($c['tries'] ?? 0) + 1;
    if ($_SESSION['kt_captcha'][$form]['tries'] >= 5) unset($_SESSION['kt_captcha'][$form]);
    return false;
}

/** The message shown when the captcha is wrong. */
function kt_captcha_error(): string {
    return kt_captcha_provider() === 'turnstile'
        ? 'Please complete the security check and try again.'
        : 'The security code did not match. A new code is shown — please type it again.';
}

/** Draw a code as a distorted PNG (GD). */
function kt_captcha_png(string $code): string {
    $w = 160; $h = 50;
    $im = imagecreatetruecolor($w, $h);
    imagefill($im, 0, 0, imagecolorallocate($im, 250, 250, 247));
    for ($i = 0; $i < 6; $i++) {   // background lines
        $col = imagecolorallocate($im, random_int(150, 210), random_int(150, 210), random_int(150, 210));
        imagesetthickness($im, random_int(1, 2));
        imageline($im, random_int(0, $w), random_int(0, $h), random_int(0, $w), random_int(0, $h), $col);
    }
    $x = 10;
    foreach (str_split($code) as $ch) {   // each letter: drawn small, scaled up, rotated, pasted
        $g = imagecreatetruecolor(12, 16);
        $bg = imagecolorallocate($g, 250, 250, 247); imagefill($g, 0, 0, $bg); imagecolortransparent($g, $bg);
        imagestring($g, 5, 2, 0, $ch, imagecolorallocate($g, random_int(10, 90), random_int(20, 80), random_int(60, 140)));
        $big = imagecreatetruecolor(24, 34);
        imagefill($big, 0, 0, $bg); imagecolortransparent($big, $bg);
        imagecopyresized($big, $g, 0, 0, 0, 0, 24, 34, 12, 16);
        $rot = imagerotate($big, random_int(-25, 25), $bg);
        imagecolortransparent($rot, $bg);
        imagecopymerge($im, $rot, $x, random_int(2, 12), 0, 0, imagesx($rot), imagesy($rot), 100);
        imagedestroy($g); imagedestroy($big); imagedestroy($rot);
        $x += random_int(26, 30);
    }
    for ($i = 0; $i < 220; $i++) imagesetpixel($im, random_int(0, $w - 1), random_int(0, $h - 1), imagecolorallocate($im, random_int(80, 200), random_int(80, 200), random_int(80, 200)));
    imagesetthickness($im, 2);   // one wavy line over the text
    $col = imagecolorallocate($im, 60, 70, 120); $py = random_int(15, 35); $amp = random_int(4, 8);
    for ($px = 0; $px < $w; $px += 4) { $ny = (int) ($py + $amp * sin($px / 14)); imageline($im, $px, $py, $px + 4, $ny, $col); $py = $ny; }
    ob_start(); imagepng($im); imagedestroy($im);
    return (string) ob_get_clean();
}
