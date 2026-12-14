<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'en'; $NAV = 'about';
$LANG_SWITCH = ['fa' => 'about.php', 'en' => 'about-en.php'];
$testimonials = testimonials_all();
$stats = about_stats();
$posts = posts_latest(4);
$footer_cats = footer_categories($LANG);
$SEO = [
    'title' => $LANG === 'en' ? s('seo_title_about_en', 'About Us | Iranian Pistachio Store') : s('seo_title_about_fa', 'درباره ما | فروشگاه پسته ایرانی'),
    'desc'  => $LANG === 'en' ? s('seo_desc_about_en', 'More than two decades of experience in producing and supplying premium Iranian pistachios.') : s('seo_desc_about_fa', 'فروشگاه پسته ایرانی با بیش از دو دهه تجربه در تولید، فرآوری و عرضه انواع پسته از باغ‌های رفسنجان و کرمان.'),
    'path'  => 'about-en.php',
    'fa_path' => 'about.php',
    'en_path' => 'about-en.php',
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
</head>

<body>

<?php require __DIR__ . '/includes/layout/header-en.php'; ?>

<div class="container">
  <section class="about-intro">
    <div class="ai-media"><img src="images/about-jar.jpg" alt="pistachios"></div>
    <div class="ai-text">
      <h2 class="ai-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Know more about us<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
      <p>With more than two decades of experience in growing, processing and supplying pistachios, Iranian Pistachio Store ships fresh, healthy and premium nuts from the well-known orchards of Rafsanjan and Kerman all across the country. Our path from tree to package is short and transparent, so the pistachios you receive come from this season’s harvest.</p><p>By removing middlemen and working directly with growers, we can offer fairer prices without lowering quality. Every consignment is checked by our experts for size, flavor, shell integrity and freshness before packing, and only grade-A products make it into the bags.</p><p>Customer satisfaction is our main asset. Our support team is available every day of the week, and if you are not happy with your order you can return the product within seven days. Your trust is our choice.</p>
      <div class="ai-note"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.5 L9.5 18 L20 6"/></svg><span>Quality and freshness of products are guaranteed here!</span></div>
      <div class="ai-actions">
        <a class="btn btn-dark" href="#">About the store</a>
        <a class="btn btn-outline" href="shop-en.php">View products</a>
      </div>
    </div>
    <span class="ai-badge"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></span>
  </section>

  <div class="feat-strip"><div class="fs-item"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 14 a8 8 0 0 1 16 0"/><rect x="2.5" y="13" width="4" height="6" rx="1.6"/><rect x="17.5" y="13" width="4" height="6" rx="1.6"/><path d="M19.5 19 a4 4 0 0 1-4 3 H13"/></svg></span><span>Daily response</span></div><div class="fs-item"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.6 13.4 L13.4 20.6 a2 2 0 0 1-2.8 0 L3 13 V3 H13 L20.6 10.6 a2 2 0 0 1 0 2.8 Z"/><circle cx="7.5" cy="7.5" r="1.4"/></svg></span><span>Reasonable prices</span></div><div class="fs-item"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M1.5 7 H14 V16 H1.5 Z"/><path d="M14 10 H18.5 L22 13.5 V16 H14 Z"/><circle cx="6" cy="18.5" r="1.8"/><circle cx="17.5" cy="18.5" r="1.8"/></svg></span><span>Nationwide delivery</span></div><div class="fs-item"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 L20 6 V12 C20 17 16.5 20 12 21.5 C7.5 20 4 17 4 12 V6 Z"/><path d="M9 12 L11.2 14.3 L15.5 9.8"/></svg></span><span>Quality guarantee</span></div></div>

  <div class="sack-banner">
    <img class="sack-img" src="images/sack-pistachios.jpg" alt="sack of pistachios">
    <div class="sb-inner">
      <div class="sb-body">
        <h2>Buy the finest and most trusted pistachio varieties with total peace of mind</h2>
        <p>Direct cooperation with growers in Rafsanjan and Kerman means fresher, tastier pistachios at a fairer price. For over twenty years, customer satisfaction has been the secret of our longevity.</p>
        <a class="btn btn-white" href="#">About the store</a>
      </div>
    </div>
  </div>

  <section class="sec">
    <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Customer and user reviews<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
    <div class="testi-grid"><?php foreach ($testimonials as $t): ?><?php echo card_testimonial($t, $LANG); ?><?php endforeach; ?></div>
    <div class="testi-arrows">
      <button aria-label="prev"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6 L16 12 L10 18"/></svg></button>
      <button aria-label="next"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6 L16 12 L10 18"/></svg></button>
    </div>
  </section>

  <section class="sec">
    <div class="stats-wrap">
      <div class="stats-body">
        <h2><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Pistachio sales statistics<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
        <p>These figures come from a survey of more than 2,500 customers and quality checks on shipments over the past year — a number that makes keeping this level of quality an even bigger responsibility for us.</p>
        <?php foreach ($stats as $st): ?><?php echo card_bar_row($st, $LANG); ?><?php endforeach; ?>
      </div>
      <div class="stats-media">
        <img src="images/bowl-pistachios.jpg" alt="pistachios bowl">
        <span class="quality-tag">99% premium quality</span>
      </div>
    </div>
  </section>

  <section class="sec">
    <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>Latest site articles<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
    <div class="b-grid"><?php foreach ($posts as $bp): ?><?php echo card_blog_home($bp, $LANG); ?><?php endforeach; ?></div></section>
</div>


<?php require __DIR__ . '/includes/layout/footer-en.php'; ?><script src="js/main.js?v=12" defer></script>
</body>
</html>
