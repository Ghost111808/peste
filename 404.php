<?php
/**
 * 404.php — صفحه پیدا نشد (هم‌تم سایت)
 * 404 page matching the theme.
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = $LANG ?? 'fa'; $NAV = '';
$LANG_SWITCH = ['fa' => '404.php', 'en' => '404.php'];
$isEn = $LANG === 'en';
$footer_cats = footer_categories($LANG);
$SEO = ['title' => $isEn ? 'Page Not Found | ' . s('site_title_en', 'Iranian Pistachio Store') : 'صفحه پیدا نشد | ' . s('site_title', 'فروشگاه پسته ایرانی'), 'desc' => '', 'path' => '404.php', 'noindex' => true];
?><!DOCTYPE html>
<html lang="<?php echo $isEn ? 'en' : 'fa'; ?>" dir="<?php echo $isEn ? 'ltr' : 'rtl'; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($SEO['title']); ?></title>
<?php seo_render($SEO); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css?v=12">
<link rel="stylesheet" href="css/extra.css?v=12">
</head>
<body>


<?php require __DIR__ . '/includes/layout/header-' . ($isEn ? 'en' : 'fa') . '.php'; ?>

<div class="container">
  <div class="auth-wrap">
    <div class="auth-col" style="width:100%">
      <div class="auth-head"><?php echo $isEn ? '404 — Page not found' : '۴۰۴ — صفحه پیدا نشد'; ?></div>
      <div class="auth-card">
        <p style="margin-bottom:16px"><?php echo $isEn
            ? 'The page you are looking for does not exist or has been moved.'
            : 'صفحه‌ای که به دنبال آن هستید وجود ندارد یا جابه‌جا شده است.'; ?></p>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
          <a class="btn btn-dark" href="<?php echo $isEn ? 'index-en.php' : 'index.php'; ?>"><?php echo $isEn ? 'Home page' : 'صفحه اصلی'; ?></a>
          <a class="btn btn-outline" href="<?php echo $isEn ? 'shop-en.php' : 'shop.php'; ?>"><?php echo $isEn ? 'Browse products' : 'مشاهده محصولات'; ?></a>
        </div>
      </div>
    </div>
  </div>
</div>


<?php require __DIR__ . '/includes/layout/footer-' . ($isEn ? 'en' : 'fa') . '.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>
