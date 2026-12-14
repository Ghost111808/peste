<?php
/**
 * blog.php — صفحه وبلاگ (لیست مقالات، ویژه‌ها، دسته‌ها، سایدبار)
 * Blog listing page — data driven, markup identical to the original design.
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'fa'; $NAV = 'blog';
$LANG_SWITCH = ['fa' => 'blog.php', 'en' => 'blog-en.php'];

$catSlug = (isset($_GET['cat']) && is_string($_GET['cat']) && preg_match('/^[a-z0-9\-]{1,40}$/', $_GET['cat'])) ? $_GET['cat'] : null;
$page = max(1, req_int($_GET, 'page', 1));
$listing = posts_list($page, 4, $catSlug);
$featured = posts_featured(6);
$latest = posts_latest(4);
$popular = posts_popular(4);
$chips = post_categories_all();
$footer_cats = footer_categories($LANG);

$blogBase = blog_url($LANG, array_filter(['cat' => $catSlug]));
$fmtBase = $blogBase . (strpos($blogBase, '?') !== false ? '&' : '?') . 'page=%d';
$blog_pagination_html = pagination_html($listing['page'], $listing['pages'], $fmtBase, $LANG);

$SEO = [
    'title' => s('seo_title_blog_fa', 'وبلاگ | فروشگاه پسته ایرانی'),
    'desc'  => s('seo_desc_blog_fa', 'مقالات وبلاگ فروشگاه پسته ایرانی: خواص پسته، واریته‌ها، روش نگهداری و دستورهای پسته‌ای.'),
    'path'  => 'blog.php' . ($listing['page'] > 1 ? '?page=' . $listing['page'] : ''),
    'fa_path' => 'blog.php',
    'en_path' => 'blog-en.php',
    'noindex' => $listing['page'] > 1 || $catSlug !== null,
];
?><!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($SEO['title']); ?></title>
<?php seo_render($SEO); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css?v=12">
</head>
<body>


<?php require __DIR__ . '/includes/layout/header-fa.php'; ?>

<div class="container">
  <div class="breadcrumb"><a href="index.php">خانه</a><span class="sep">/</span>وبلاگ</div>

<?php if (count($featured) >= 6): ?>
  <div class="blog-featured"><?php echo card_blog_featured($featured[0], $LANG, true); ?><div class="bf-col"><?php foreach (array_slice($featured, 1, 4) as $fm): ?><?php echo card_blog_featured($fm, $LANG, false); ?><?php endforeach; ?></div><?php echo card_blog_featured($featured[5], $LANG, true); ?></div>
<?php else: ?>
  <div class="blog-featured"><div class="bf-col"><?php foreach ($featured as $fi => $fm): ?><?php echo card_blog_featured($fm, $LANG, $fi % 5 === 0); ?><?php endforeach; ?></div></div>
<?php endif; ?>

  <section class="sec">
    <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>دسته بندی های مقالات<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
    <div class="cat-chips"><?php foreach ($chips as $ch): ?><?php echo card_cat_chip($ch, $LANG); ?><?php endforeach; ?></div>
  </section>

  <div class="blog-layout">
    <aside class="pl-panel">
      <h3><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3 H14 L19 8 V21 H6 Z"/><path d="M14 3 V8 H19"/><path d="M9.5 13 H15.5 M9.5 17 H15.5"/></svg>جدیدترین مقالات</h3>
      <?php foreach ($latest as $lp): ?><?php echo card_blog_list($lp, $LANG); ?><?php endforeach; ?>
    </aside>
    <div class="wide-col"><?php foreach ($listing['rows'] as $wp): ?><?php echo card_blog_wide($wp, $LANG); ?><?php endforeach; ?></div>
    <aside class="blog-side">
      <div class="pl-panel">
        <h3><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="9" r="5.5"/><path d="M8.8 13.5 L7 21 l5-2.8 L17 21 l-1.8-7.5"/></svg>پست ترین ها</h3>
        <?php foreach ($popular as $pp): ?><?php echo card_blog_popular($pp, $LANG); ?><?php endforeach; ?>
      </div>
      <div class="pl-panel">
        <h3><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.5 2.5 L2.5 10.2 c-.8.3-.8 1.4 0 1.7 L9 14 l2.6 7.2 c.3.8 1.4.8 1.7 0 L21.5 2.5 Z"/><path d="M21.5 2.5 L9 14"/></svg>ما را دنبال کنید</h3>
        <div class="follow-btns"><a class="f-btn f-btn--tg" href="<?php echo e(s('telegram_url', '#')); ?>"><svg class="ic ic--fill" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.5 3.5 L2.8 10.7 c-.8.3-.8 1.4 0 1.7 l4.6 1.5 1.8 5.5 c.25.75 1.2.9 1.7.3 l2.6-2.9 4.7 3.4 c.6.4 1.4.1 1.6-.6 L22.9 4.7 c.2-.8-.6-1.5-1.4-1.2 Z"/></svg><span>تلگرام</span><small>۲۴٫۵K+</small></a><a class="f-btn f-btn--wa" href="<?php echo e(s('whatsapp_url', '#')); ?>"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 a9 9 0 0 0-7.8 13.5 L3 21 l4.7-1.2 A9 9 0 1 0 12 3 Z"/><path d="M9 8.5 c.2 4 2.5 6.3 6.3 6.3 l.9-2.1 -2-1 -1 .9 c-1-.5-1.8-1.3-2.2-2.3 l.9-1 -1-2 Z" fill="currentColor" stroke-width="0"/></svg><span>واتساپ</span><small>۱۱٫۲K+</small></a><a class="f-btn f-btn--ig" href="<?php echo e(s('instagram_url', '#')); ?>"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1.1"/></svg><span>اینستاگرام</span><small>۷۹٫۸K+</small></a></div>
      </div>
    </aside>
  </div>

  <?php echo $blog_pagination_html; ?>
</div>


<?php require __DIR__ . '/includes/layout/footer-fa.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>
