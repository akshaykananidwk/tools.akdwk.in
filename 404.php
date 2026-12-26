<?php
/** KRISHNA TOOLS — page for addresses that do not exist (ErrorDocument in .htaccess). */
require_once __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$page_title = 'Page not found — ' . brand_name();
$page_desc = 'This page does not exist. Search the free tools and unit converters of Krishna Tools.';
$page_robots = 'noindex, follow';
require __DIR__ . '/includes/header.php';
?>
<div class="kt-card p-8 md:p-10 text-center mt-10 max-w-xl mx-auto">
  <h1 class="text-2xl font-bold mb-2">Page not found</h1>
  <p class="opacity-80 mb-5">The address may be old or mistyped. Search for the tool you need, or open one of these.</p>
  <form action="<?= SITE_URL ?>/search.php" method="get" role="search" class="flex gap-2 mb-5">
    <input type="search" name="q" class="kt-input" aria-label="Search tools and converters" placeholder="For example: 25 quintal to kg">
    <button class="btn btn-primary">Search</button>
  </form>
  <div class="flex flex-wrap gap-2 justify-center">
    <a class="btn btn-ghost" href="<?= SITE_URL ?>/">All tools</a>
    <a class="btn btn-ghost" href="<?= SITE_URL ?>/converters.php">Unit converters</a>
    <a class="btn btn-ghost" href="<?= SITE_URL ?>/blog/">Guides</a>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
