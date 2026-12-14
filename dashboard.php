<?php
/**
 * dashboard.php — پنل کاربری مشتری (سفارش‌ها، اطلاعات حساب، خروج)
 * Customer dashboard (new page, same theme).
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';

$LANG = (($_GET['lang'] ?? '') === 'en') ? 'en' : 'fa';
$NAV = '';
$LANG_SWITCH = ['fa' => 'dashboard.php', 'en' => 'dashboard.php?lang=en'];

if (!user_logged_in()) {
    header('Location: ' . ($LANG === 'en' ? 'account-en.php' : 'account.php'));
    exit;
}

// خروج / logout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'logout') {
    csrf_require();
    auth_logout();
    header('Location: ' . ($LANG === 'en' ? 'index-en.php' : 'index.php'));
    exit;
}

$user = current_user();
$orders = q_all('SELECT `code`, `total`, `status`, `created_at` FROM `' . T('orders') . '`
    WHERE `user_id` = ? ORDER BY `created_at` DESC LIMIT 20', [(int)$user['id']]);

$isEn = $LANG === 'en';
$footer_cats = footer_categories($LANG);
$SEO = [
    'title' => $isEn ? 'My Account | ' . s('site_title_en', 'Iranian Pistachio Store') : 'حساب کاربری | ' . s('site_title', 'فروشگاه پسته ایرانی'),
    'desc'  => $isEn ? 'Manage your orders and account details.' : 'مشاهده سفارش‌ها و مدیریت حساب کاربری.',
    'path'  => 'dashboard.php',
    'noindex' => true,
];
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
  <div class="breadcrumb"><a href="<?php echo $isEn ? 'index-en.php' : 'index.php'; ?>"><?php echo $isEn ? 'Home' : 'خانه'; ?></a><span class="sep">/</span><?php echo $isEn ? 'My account' : 'حساب کاربری'; ?></div>

  <div class="cart-layout">
    <div class="cart-main">
      <div class="side-widget">
        <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20 C5.5 16.5 8.5 15 12 15 s6.5 1.5 7.5 5"/></svg><span><?php echo $isEn ? 'Account info' : 'اطلاعات حساب'; ?></span></h4>
        <ul class="cart-items-mini">
          <li><span><?php echo $isEn ? 'Username' : 'نام کاربری'; ?></span><b><?php echo e($user['username']); ?></b></li>
          <li><span><?php echo $isEn ? 'Email' : 'ایمیل'; ?></span><b dir="ltr"><?php echo e($user['email']); ?></b></li>
          <li><span><?php echo $isEn ? 'Registered at' : 'تاریخ عضویت'; ?></span><b><?php echo e(display_date(substr((string)$user['created_at'], 0, 10), $LANG, 'long')); ?></b></li>
        </ul>
        <form method="post" action="dashboard.php<?php echo $isEn ? '?lang=en' : ''; ?>" style="margin-top:14px">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="mode" value="logout">
          <button class="btn btn-outline" type="submit"><?php echo $isEn ? 'Log out' : 'خروج از حساب'; ?></button>
        </form>
      </div>
    </div>

    <aside class="cart-side side-widget">
      <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7 L12 13 L21 7"/></svg><span><?php echo $isEn ? 'My orders' : 'سفارش‌های من'; ?></span></h4>
      <?php if ($orders): ?>
      <ul class="cart-items-mini">
        <?php foreach ($orders as $od): ?>
        <li>
          <span dir="ltr"><?php echo e($od['code']); ?></span>
          <b><?php echo $isEn ? e(price_label((int)$od['total'], 'en')) . ' USD' : (e(fa_price((int)$od['total'])) . ' <small>تومان</small>'); ?></b>
          <span class="order-status st-<?php echo e($od['status']); ?>"><?php echo e(order_status_label((string)$od['status'])); ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php else: ?>
      <p class="cart-note"><?php echo $isEn ? 'No orders yet.' : 'هنوز سفارشی ثبت نکرده‌اید.'; ?></p>
      <?php endif; ?>
      <a class="btn btn-dark" href="<?php echo $isEn ? 'shop-en.php' : 'shop.php'; ?>"><?php echo $isEn ? 'Browse products' : 'مشاهده محصولات'; ?></a>
    </aside>
  </div>
</div>


<?php require __DIR__ . '/includes/layout/footer-' . ($isEn ? 'en' : 'fa') . '.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>
