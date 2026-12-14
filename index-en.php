<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'en'; $NAV = 'home';
$LANG_SWITCH = ['fa' => 'index.php', 'en' => 'index-en.php'];

// ---- خبرنامه / newsletter
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'newsletter') {
    csrf_require();
    $email = mb_strtolower(req_str($_POST, 'email', 200));
    $okUrl = $LANG === 'en' ? 'index-en.php?sub=1' : 'index.php?sub=1';
    $errUrl = $LANG === 'en' ? 'index-en.php?sub=0' : 'index.php?sub=0';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ' . $errUrl); exit;
    }
    if (!rate_limit(rate_key('news'), 5, 600)) {
        header('Location: ' . $errUrl); exit;
    }
    q('INSERT INTO `' . T('subscribers') . '` (`email`, `ip`, `created_at`) VALUES (?, ?, ?)
       ON DUPLICATE KEY UPDATE `email` = `email`',
      [$email, $_SERVER['REMOTE_ADDR'] ?? '', date('Y-m-d H:i:s')]);
    header('Location: ' . $okUrl); exit;
}
if (isset($_GET['sub'])) {
    $notice = $_GET['sub'] === '1'
        ? ['type' => 'ok', 'msg' => $LANG === 'en' ? 'Your subscription was registered.' : 'عضویت شما در خبرنامه با موفقیت ثبت شد.']
        : ['type' => 'err', 'msg' => $LANG === 'en' ? 'Invalid email or too many attempts.' : 'ایمیل معتبر نیست یا تلاش‌های شما زیاد است.'];
} else {
    $notice = null;
}

$special = products_special_slider(8);
$best = products_bestsellers(10);
$bulk = products_by_category_slug('bulk', 10);
$gazp = products_by_category_slug('gaz', 10);
$latest = products_latest(10);
$SLIDER_LBL = $LANG === 'fa'
    ? ['track' => 'اسلایدر محصولات', 'prev' => 'اسلاید قبلی', 'next' => 'اسلاید بعدی', 'dot' => 'اسلاید {i} از {n}']
    : ['track' => 'Products slider', 'prev' => 'Previous slide', 'next' => 'Next slide', 'dot' => 'Slide {i} of {n}'];
$homeCats = home_cards($LANG);
$posts = posts_latest(4);
$footer_cats = footer_categories($LANG);
$buy_label = $LANG === 'fa' ? 'خرید' : 'Shopping Cart';
$SEO = [
    'title' => s('seo_title_home_en', 'Iranian Pistachio Online Store | Home'),
    'desc'  => s('seo_desc_home_en', 'Buy premium Iranian pistachios: packaged, bulk, kernels and Gaz with nationwide delivery.'),
    'path'  => 'index-en.php',
    'fa_path' => 'index.php',
    'en_path' => 'index-en.php',
];
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php seo_render($SEO); ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css?v=12">
<link rel="stylesheet" href="css/slider.css?v=12">
</head>

<body>

<?php require __DIR__ . '/includes/layout/header-en.php'; ?>

<section class="hero"><div class="container"><div class="hero-inner">
  <div class="hero-text">
    <div class="hero-kicker">Ask us for high-quality Iranian pistachios...</div>
    <h1>Iranian <span class="hl">Pistachio</span> Online Store</h1>
    <p>Our pistachio store offers a wide range of fresh and high-quality pistachio varieties and is one of the best stores in this field. We deliver the finest Iranian pistachios straight to your door with fast and secure shipping.</p>
    <div class="hero-actions">
      <a class="btn btn-dark" href="about-en.php">About the Store</a>
      <a class="btn btn-outline" href="shop-en.php">View Products</a>
    </div>
  </div>
  <div class="hero-img"><img src="images/hero-pistachios.png" alt="Iranian pistachios"></div>
</div></div></section>

<section class="cats"><div class="container"><div class="cats-row"><?php foreach ($homeCats as $hc): ?><a class="cat-card" href="shop-en.php"><span class="cat-img"><img src="images/<?php echo e($hc['image']); ?>" alt="<?php echo e($hc['title']); ?>"></span><h3><?php echo e($hc['title']); ?></h3><span>View all</span></a><?php endforeach; ?></div></div></section>

<section class="sec"><div class="container">
  <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Amazing Products<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
  <?php echo slider_products($special, $LANG, $buy_label, array_merge($SLIDER_LBL, ['track' => 'Amazing products slider']), 'pslider--pv3', true); ?>
</div></section>

<section class="sec"><div class="container"><div class="about-banner">
  <div class="about-media"><img src="images/single-pistachio.png" alt="pistachio"></div>
  <div class="about-body">
    <h2>About Our Pistachio Store</h2>
    <p>With years of experience in the nut industry, we know that every pistachio that reaches you carries a unique story and flavor. By removing the middlemen, we deliver the finest Iranian pistachios at the best possible price — and make your online shopping truly enjoyable.</p>
    <div class="about-actions">
      <a class="btn btn-dark" href="about-en.php">About the Store</a>
      <a class="btn btn-white" href="shop-en.php">View Products</a>
    </div>
  </div>
  <svg class="about-leaf" viewBox="0 0 32 24" aria-hidden="true"><path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/><path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor"/></svg>
</div></div></section>

<section class="sec"><div class="container">
  <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Best-selling Products<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
  <?php echo slider_products($best, $LANG, $buy_label, array_merge($SLIDER_LBL, ['track' => 'Best-selling products slider'])); ?>
</div></section>

<section class="sec"><div class="container">
  <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Bulk Pistachios (per kg)<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
  <?php echo slider_products($bulk, $LANG, $buy_label, array_merge($SLIDER_LBL, ['track' => 'Bulk pistachios slider'])); ?>
</div></section>

<section class="sec"><div class="container"><div class="duo">
  <div class="newsletter">
    <h3>Subscribe to Our Newsletter</h3>
    <p>By subscribing to our newsletter you can receive all the news and special offers from us, after your email.</p>
    <form class="newsletter-form" method="post" action="index-en.php"><?php echo csrf_field(); ?>
      <input type="email" name="email" placeholder="Enter your email address" required>
      <button class="btn btn-dark" type="submit">Send</button><input type="hidden" name="mode" value="newsletter">
    </form><?php if ($notice): ?><p class="form-note <?php echo $notice['type']; ?>"><?php echo e($notice['msg']); ?></p><?php endif; ?>
  </div>
  <div class="promo">
    <div class="promo-img"><img src="images/icecream.jpg" alt="Pistachio Flavored Ice Cream"></div>
    <div class="promo-body">
      <h3>Pistachio Flavored Ice Cream</h3>
      <p>With a high concentration of pistachio kernels, it offers a rich flavor and attractive green color that is sure to excite you.</p>
      <a class="btn btn-dark" href="shop-en.php">View and Buy</a>
    </div>
  </div>
</div></div></section>

<section class="sec"><div class="container">
  <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Packaged Pistachio Gaz<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
  <?php echo slider_products($gazp, $LANG, $buy_label, array_merge($SLIDER_LBL, ['track' => 'Packaged gaz slider'])); ?>
</div></section>

<section class="sec"><div class="container">
  <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Latest Products<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
  <?php echo slider_products($latest, $LANG, $buy_label, array_merge($SLIDER_LBL, ['track' => 'Latest products slider'])); ?>
</div></section>

<section class="sec"><div class="container">
  <h2 class="sec-title sec-title--start"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Why choose us?<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
  <div class="why-grid">
    <div class="why-body">
      <p>We work directly with growers in Rafsanjan and Kerman to bring you the finest pistachios at a fair price. Freshness, hygienic packaging and responsive support are our promises to every customer.</p>
      <div class="why-feats"><div class="why-feat"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 14 a8 8 0 0 1 16 0"/><rect x="2.5" y="13" width="4" height="6" rx="1.6"/><rect x="17.5" y="13" width="4" height="6" rx="1.6"/><path d="M19.5 19 a4 4 0 0 1-4 3 H13"/></svg></span><span>Responsive every day of the week</span></div><div class="why-feat"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.6 13.4 L13.4 20.6 a2 2 0 0 1-2.8 0 L3 13 V3 H13 L20.6 10.6 a2 2 0 0 1 0 2.8 Z"/><circle cx="7.5" cy="7.5" r="1.4"/></svg></span><span>Reasonable product prices</span></div><div class="why-feat"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M1.5 7 H14 V16 H1.5 Z"/><path d="M14 10 H18.5 L22 13.5 V16 H14 Z"/><circle cx="6" cy="18.5" r="1.8"/><circle cx="17.5" cy="18.5" r="1.8"/></svg></span><span>Fast order delivery</span></div><div class="why-feat"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 L20 6 V12 C20 17 16.5 20 12 21.5 C7.5 20 4 17 4 12 V6 Z"/><path d="M9 12 L11.2 14.3 L15.5 9.8"/></svg></span><span>Product quality guarantee</span></div></div>
    </div>
    <div class="why-img"><img src="images/bowl-pistachios.jpg" alt="pistachios bowl"></div>
  </div>
</div></section>

<section class="sec"><div class="container">
  <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Latest site articles<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
  <div class="b-grid"><?php foreach ($posts as $bp): ?><?php echo card_blog_home($bp, $LANG); ?><?php endforeach; ?></div></div></section>


<?php require __DIR__ . '/includes/layout/footer-en.php'; ?><script src="js/main.js?v=12" defer></script><script src="js/slider.js?v=12" defer></script>
</body>
</html>
