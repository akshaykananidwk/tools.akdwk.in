<?php
/** KRISHNA TOOLS — blog index: published posts, newest first. */
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/blog_articles.php';

$en = true;
// Full articles (code) first, then database posts that are long enough to be worth reading.
$posts = [];
foreach (kt_blog_articles() as $s => $a) $posts[] = ['slug' => $s, 'title_en' => $a['title'], 'title_gu' => $a['title'], 'content_en' => $a['desc'], 'content_gu' => $a['desc'], 'image' => null, 'created_at' => $a['date']];
try {
    foreach (all("SELECT * FROM " . tbl('blog_posts') . " WHERE is_published = 1 ORDER BY created_at DESC, id DESC") as $p) {
        if (!kt_blog_article($p['slug']) && str_word_count(strip_tags((string) $p['content_en'])) >= 300) $posts[] = $p;
    }
} catch (Throwable $e) {}

$page_title = t('blog') . ' — ' . brand_name();
$page_desc  = 'Practical guides from AK Computer, Dwarka: CCTV planning, PDF and image tips, Indian units like quintal and bigha, GST and everyday calculations.';
$breadcrumb = [
    ['label' => t('home'), 'url' => SITE_URL . '/'],
    ['label' => t('blog')],
];
require __DIR__ . '/../includes/header.php';
?>
<div class="max-w-5xl mx-auto my-6">
  <h1 class="section-title text-2xl mb-1">Guides &amp; how-tos</h1>
  <div class="divider-gold mb-3"></div>
  <p class="opacity-80 mb-5">Practical guides from our computer and CCTV shop in Dwarka — mandi rates and Indian units, gold and tola, government exam age limits, land measurement, CCTV planning and documents for online forms. Each guide links to the free tool that does the calculation.</p>

  <?php if ($posts): ?>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($posts as $post): ?>
        <a href="<?= SITE_URL ?>/blog/<?= e($post['slug']) ?>" class="kt-card p-5 block hover:shadow-lg transition-shadow">
          <?php if (!empty($post['image'])): ?>
            <img src="<?= e($post['image']) ?>" alt="" class="w-full h-36 object-cover rounded-lg mb-3" loading="lazy" onerror="this.style.display='none'">
          <?php endif; ?>
          <div class="text-xs opacity-60 mb-1"><?= $post['created_at'] ? e(date('d M Y', strtotime($post['created_at']))) : '' ?></div>
          <h2 class="font-bold text-lg leading-snug mb-2"><?= e(loc($post, 'title')) ?></h2>
          <p class="text-sm opacity-70 line-clamp-3"><?= e(mb_substr(trim(strip_tags(loc($post, 'content'))), 0, 180)) ?></p>
          <span class="text-sm text-[color:var(--peacock-teal)] mt-3 inline-flex items-center gap-1">
            <?= 'Read more' ?> <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="kt-card p-8 text-center">
      <div class="text-4xl mb-2">📝</div>
      <p class="opacity-60"><?= 'No posts yet. Check back soon.' ?></p>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
