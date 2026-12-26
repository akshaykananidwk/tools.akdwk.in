<?php
/** KRISHNA TOOLS — global footer + mobile bottom nav + shared scripts. */
require_once __DIR__ . '/functions.php';
$waShop = normalize_phone(setting('shop_whatsapp', setting('wa_sender', '919978123146')));
?>
</main>

<footer class="mt-10 border-t" style="border-color:var(--border)">
  <div class="max-w-7xl mx-auto px-4 py-10 grid md:grid-cols-4 gap-8 text-sm">
    <div>
      <div class="brand-title text-lg mb-2"><?= e(brand_name()) ?></div>
      <p class="opacity-70"><?= t('tagline') ?></p>
      <p class="opacity-70 mt-2"><?= t('footer_note') ?></p>
    </div>
    <div>
      <div class="font-semibold mb-2"><?= t('all_tools') ?></div>
      <ul class="space-y-1 opacity-70">
        <?php foreach (array_slice(kt_categories(), 0, 6) as $c): ?>
          <li><a class="hover:text-[color:var(--saffron)]" href="<?= SITE_URL ?>/category/<?= e($c['slug']) ?>"><?= e(loc($c, 'name')) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <div class="font-semibold mb-2"><?= t('contact') ?></div>
      <ul class="space-y-1 opacity-70">
        <?php if (!kt_all_free()): ?><li><a class="hover:text-[color:var(--saffron)]" href="<?= SITE_URL ?>/pricing.php"><?= t('pricing') ?></a></li><?php endif; ?>
        <li><a class="hover:text-[color:var(--saffron)]" href="<?= SITE_URL ?>/blog/"><?= t('blog') ?></a></li>
        <li><a class="hover:text-[color:var(--saffron)]" href="<?= SITE_URL ?>/contact.php"><?= t('contact') ?></a></li>
        <li><a class="hover:text-[color:var(--saffron)]" href="<?= SITE_URL ?>/about.php"><?= t('about') ?></a></li>
        <li><a class="hover:text-[color:var(--saffron)]" href="<?= SITE_URL ?>/privacy.php">Privacy policy</a></li>
        <?php if (kt_ga_id() !== ''): ?><li><button type="button" class="hover:text-[color:var(--saffron)]" data-cookie-settings>Cookie settings</button></li><?php endif; ?>
        <li><a class="hover:text-[color:var(--saffron)]" href="<?= SITE_URL ?>/terms.php">Terms of use</a></li>
        <li><a class="hover:text-[color:var(--saffron)]" href="<?= SITE_URL ?>/disclaimer.php">Disclaimer</a></li>
      </ul>
    </div>
    <div>
      <div class="font-semibold mb-2"><a class="hover:text-[color:var(--saffron)]" href="https://akdwk.in/"><?= e(kt_business_name()) ?></a></div>
      <p class="opacity-70"><?= e(kt_en_text(setting('shop_address', 'Dwarka, Gujarat'), 'Dwarka, Gujarat')) ?></p>
      <p class="opacity-70 mt-1">📞 <a href="tel:<?= e(kt_phone_e164((string) setting('shop_phone', '9978123146'))) ?>"><?= e(kt_phone_show((string) setting('shop_phone', '9978123146'))) ?></a></p>
      <p class="opacity-70 mt-1">WhatsApp: <a href="https://wa.me/<?= e($waShop) ?>"><?= e(kt_phone_show((string) $waShop)) ?></a></p>
      <p class="opacity-70 mt-1"><a class="hover:underline" href="https://akdwk.in/">akdwk.in</a> · <a class="hover:underline" href="https://shop.akdwk.in/">shop.akdwk.in</a></p>
      <a href="https://maps.google.com/?q=<?= urlencode(kt_business_name() . ', ' . kt_en_text(setting('shop_address', 'Dwarka, Gujarat'), 'Dwarka, Gujarat')) ?>"
         target="_blank" rel="noopener" class="text-[color:var(--peacock-teal)] hover:underline mt-1 inline-block">Google Maps 📍</a>
    </div>
  </div>
  <?php if ($__ft = kt_season_tools(4)): ?>
  <div class="max-w-7xl mx-auto px-4 pb-4 text-sm text-center">
    <span class="font-semibold">🎉 Coming up:</span>
    <?php foreach ($__ft as [$__t, $__s]): ?>
      <a class="inline-block mx-2 opacity-80 hover:text-[color:var(--saffron)]" href="<?= SITE_URL ?>/tool/<?= e($__t['slug']) ?>"><?= e(kt_season_name($__t, $__s)) ?></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="text-center py-4 hare-krishna-mark text-[color:var(--gold)]">Hare Krishna Hare Krishna, Krishna Krishna Hare Hare</div>
  <div class="text-center pb-6 text-xs opacity-60">© <?= date('Y') ?> <?= e(brand_name()) ?> by <?= e(kt_business_name()) ?>, Dwarka</div>
</footer>

<!-- Floating WhatsApp -->
<a href="https://wa.me/<?= e($waShop) ?>" target="_blank" rel="noopener"
   class="fixed z-40 bottom-20 md:bottom-6 right-4 btn-wa btn rounded-full !p-3 shadow-lg" aria-label="WhatsApp">
  <i data-lucide="message-circle" class="w-6 h-6"></i>
</a>

<!-- Mobile bottom nav -->
<nav class="bottom-nav md:hidden" aria-label="Quick links">
  <a href="<?= SITE_URL ?>/"><i data-lucide="home" class="w-5 h-5"></i><?= t('home') ?></a>
  <a href="<?= SITE_URL ?>/#categories"><i data-lucide="grid-3x3" class="w-5 h-5"></i><?= t('all_tools') ?></a>
  <?php if (kt_all_free()): ?>
  <a href="<?= SITE_URL ?>/converters.php"><i data-lucide="arrow-left-right" class="w-5 h-5"></i>Converters</a>
  <?php else: ?>
  <a href="<?= SITE_URL ?>/pricing.php"><i data-lucide="gem" class="w-5 h-5"></i><?= t('pricing') ?></a>
  <?php endif; ?>
  <a href="<?= SITE_URL ?>/<?= is_logged_in() ? 'dashboard.php' : 'login.php' ?>"><i data-lucide="user" class="w-5 h-5"></i><?= is_logged_in() ? t('dashboard') : t('login') ?></a>
</nav>

<button type="button" data-install class="hidden fixed bottom-20 md:bottom-6 left-4 z-40 btn btn-primary text-sm shadow-lg">📲 Add to Home Screen</button>
<div id="ktToast" class="kt-toast"></div>
<script src="<?= SITE_URL ?>/assets/js/app.js?v=<?= asset_ver() ?>" defer></script>
<script>document.addEventListener('DOMContentLoaded',()=>{if(window.lucide)lucide.createIcons();});</script>
<?php if (function_exists('ak_public_key') && ak_public_key() !== ''): ?><script src="<?= e(rtrim(AK_MASTER_URL, '/')) ?>/connector/ak-connect.js" data-site-key="<?= e(ak_public_key()) ?>" defer></script><?php endif; ?>
</body>
</html>
