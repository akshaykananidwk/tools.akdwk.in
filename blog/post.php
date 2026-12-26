<?php
/** KRISHNA TOOLS — single blog post (clean URL /blog/<slug> via .htaccess). */
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/blog_articles.php';

$en  = current_lang() === 'en';
$slug = trim($_GET['slug'] ?? '');

// Articles written in code (includes/blog_articles.php) first, then posts saved in the database.
$article = $slug !== '' ? kt_blog_article($slug) : null;
$post = $article
    ? ['id' => 0, 'slug' => $slug, 'title_en' => $article['title'], 'title_gu' => $article['title'], 'content_en' => $article['html'], 'content_gu' => $article['html'],
       'meta_desc' => $article['desc'], 'image' => null, 'created_at' => $article['date']]
    : ($slug !== '' ? one("SELECT * FROM " . tbl('blog_posts') . " WHERE slug = :s AND is_published = 1", [':s' => $slug]) : null);

if (!$post) {
    http_response_code(404);
    $page_title = 'Guide not found — ' . brand_name();
    $page_robots = 'noindex, follow';
    require __DIR__ . '/../includes/header.php';
    echo '<div class="max-w-2xl mx-auto my-16 text-center">'
       . '<div class="text-5xl mb-3">🦚</div>'
       . '<h1 class="section-title text-2xl mb-2">' . 'Post not found' . '</h1>'
       . '<a href="' . SITE_URL . '/blog/" class="btn btn-primary mt-4">' . t('blog') . '</a></div>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$title   = $article ? $article['title'] : loc($post, 'title');
$content = $article ? $article['html'] : loc($post, 'content');
$url     = SITE_URL . '/blog/' . $post['slug'];

// Related: up to 3 other published posts.
$related = [];
foreach (kt_blog_articles() as $rs => $ra) if ($rs !== $slug) $related[] = ['slug' => $rs, 'title_en' => $ra['title'], 'title_gu' => $ra['title']];
$related = array_slice($related, 0, 3);

$page_title = $article ? ($article['seo'] ?? $title) : $title . ' — ' . brand_name();
if (mb_strlen($page_title) > 60) $page_title = rtrim(mb_substr($page_title, 0, 58), ' ,:;–—') . '…';
// Description: the post's own meta description, else its first sentences — always 70 to 160 characters.
$__plain = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace(['</p>', '</h2>', '</h3>', '</li>', '<br>'], ['. ', '. ', '. ', '. ', ' '], (string) $content)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
$__plain = preg_replace('/(\.\s*){2,}/', '. ', $__plain);
$page_desc = trim((string) ($post['meta_desc'] ?? ''));
if (preg_match('/[\x{0900}-\x{097F}\x{0A80}-\x{0AFF}]/u', $page_desc)) $page_desc = '';   // old Gujarati meta text: not used on the English site
if (mb_strlen($page_desc) < 70) {
    $page_desc = mb_strlen($__plain) > 155 ? rtrim(mb_substr($__plain, 0, mb_strrpos(mb_substr($__plain, 0, 155), ' ') ?: 155), ' ,.;:') . '…' : $__plain;
}
if (mb_strlen($page_desc) < 70) $page_desc = rtrim($title, '.') . ' — a short guide from Krishna Tools, with a link to the free online tool.';
if (mb_strlen($page_desc) > 160) $page_desc = rtrim(mb_substr($page_desc, 0, 157), ' ,.;:') . '…';
if (!empty($post['image'])) $page_og = $post['image'];
// Very short posts (old one-line stubs) stay readable but out of Google until they are written in full.
if (str_word_count($__plain) < 300) $page_robots = 'noindex, follow';
$breadcrumb = [
    ['label' => t('home'), 'url' => SITE_URL . '/'],
    ['label' => t('blog'), 'url' => SITE_URL . '/blog/'],
    ['label' => $title],
];

// Structured data: Article + BreadcrumbList JSON-LD.
$hero = '/assets/img/guides/' . $post['slug'] . '.png';       // 1200×630 diagram, made by build/build-images.cjs
$hasHero = is_file(__DIR__ . '/..' . $hero);
$heroUrl = $hasHero ? SITE_URL . $hero : (!empty($post['image']) ? $post['image'] : SITE_URL . '/assets/img/logo/og.png');
if ($hasHero) { $page_og = $heroUrl; $page_og_std = true; }
$page_og_type = 'article';
// The guide's author: a real name from Admin → Settings, else the shop.
$authorName = trim((string) setting('guide_author', '')); $authorRole = trim((string) setting('guide_author_role', ''));
$published = $post['created_at'] ? date('c', strtotime($post['created_at'])) : date('c');
$jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BlogPosting',
            '@id' => $url . '#article',
            'headline' => mb_substr($title, 0, 110),
            'description' => $page_desc,
            'image' => [$heroUrl],
            'datePublished' => $published,
            'dateModified' => $published,
            'inLanguage' => 'en',
            'mainEntityOfPage' => $url,
            'isPartOf' => ['@id' => SITE_URL . '/#website'],
            'author' => $authorName !== '' ? array_filter(['@type' => 'Person', 'name' => $authorName, 'jobTitle' => $authorRole, 'url' => SITE_URL . '/about.php', 'worksFor' => ['@id' => SITE_URL . '/#org']]) : kt_org_ref(),
            'publisher' => kt_org_ref(),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => t('home'), 'item' => SITE_URL . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => t('blog'), 'item' => SITE_URL . '/blog/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $title, 'item' => $url],
            ],
        ],
    ],
];
$extra_head = '<script type="application/ld+json">' . json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';

require __DIR__ . '/../includes/header.php';
?>
<article class="max-w-3xl mx-auto my-6">
  <div class="text-xs opacity-60 mb-2"><?= $post['created_at'] ? e(date('d M Y', strtotime($post['created_at']))) : '' ?></div>
  <h1 class="section-title text-3xl leading-tight mb-2"><?= e($title) ?></h1>
  <div class="divider-gold mb-5"></div>

  <?php if ($hasHero): ?>
    <img src="<?= e($heroUrl) ?>" alt="<?= e($article['alt'] ?? $title) ?>" width="1200" height="630" class="w-full h-auto rounded-xl mb-5 border" style="border-color:var(--border)" fetchpriority="high">
  <?php elseif (!empty($post['image'])): ?>
    <img src="<?= e($post['image']) ?>" alt="<?= e($title) ?>" class="w-full rounded-xl mb-5" loading="lazy" onerror="this.style.display='none'">
  <?php endif; ?>

  <?php if ($article): // trusted HTML written in includes/blog_articles.php ?>
  <?php $__links = []; foreach ($article['tools'] as $tu) { if (preg_match('#^/tool/([a-z0-9-]+)$#', $tu, $m) && ($tt = kt_tool($m[1]))) $__links[] = [$tu, $tt['name_en']]; elseif (str_starts_with($tu, '/convert/')) $__links[] = [$tu, ucwords(str_replace(['-to-', '-'], [' to ', ' '], substr($tu, 9))) . ' converter']; } ?>
  <?php if ($__links): ?><div class="kt-card p-4 mb-5 text-sm" style="background:rgba(5,150,105,.07)">🛠️ <b>Free tools for this guide:</b> <?php foreach ($__links as $i => [$u, $l]): ?><?= $i ? ' · ' : '' ?><a class="underline font-semibold" href="<?= SITE_URL . e($u) ?>"><?= e($l) ?></a><?php endforeach; ?></div><?php endif; ?>
  <div class="kt-card p-6 leading-relaxed text-[15px] kt-prose"><?= $content ?></div>
  <p class="text-xs opacity-60 mt-3">Written by <?= $authorName !== '' ? e($authorName . ($authorRole !== '' ? ', ' . $authorRole : '')) . ', <a class="underline" href="' . SITE_URL . '/about.php">' . e(kt_business_name()) . '</a>' : 'the team at <a class="underline" href="' . SITE_URL . '/about.php">' . e(kt_business_name()) . '</a>' ?>, Dwarka. Last updated <?= e(date('j F Y', strtotime($article['date']))) ?>. Found a mistake? <a class="underline" href="<?= SITE_URL ?>/contact.php">Tell us</a>.</p>
  <?php else: ?>
  <?php // Content is plain text — escape then preserve line breaks. ?>
  <div class="kt-card p-6 leading-relaxed text-[15px] opacity-90">
    <?= nl2br(e($content)) ?>
  </div>
  <?php endif; ?>

  <div class="mt-6">
    <a href="<?= SITE_URL ?>/blog/" class="btn btn-ghost text-sm"><i data-lucide="arrow-left" class="w-4 h-4"></i> <?= t('blog') ?></a>
  </div>

  <?php if ($related): ?>
    <div class="mt-10">
      <h2 class="font-bold text-lg mb-3">Related guides</h2>
      <div class="grid sm:grid-cols-3 gap-4">
        <?php foreach ($related as $r): ?>
          <a href="<?= SITE_URL ?>/blog/<?= e($r['slug']) ?>" class="kt-card p-4 block hover:shadow-lg transition-shadow">
            <h3 class="font-semibold text-sm leading-snug"><?= e(loc($r, 'title')) ?></h3>
            <p class="text-xs opacity-60 mt-1 line-clamp-2"><?= e(mb_substr(trim(strip_tags(loc($r, 'content'))), 0, 120)) ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</article>
<?php require __DIR__ . '/../includes/footer.php'; ?>
