<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'fa'; $NAV = 'about';
$LANG_SWITCH = ['fa' => 'about.php', 'en' => 'about-en.php'];
$testimonials = testimonials_all();
$stats = about_stats();
$posts = posts_latest(4);
$footer_cats = footer_categories($LANG);
$SEO = [
    'title' => $LANG === 'en' ? s('seo_title_about_en', 'About Us | Iranian Pistachio Store') : s('seo_title_about_fa', 'درباره ما | فروشگاه پسته ایرانی'),
    'desc'  => $LANG === 'en' ? s('seo_desc_about_en', 'More than two decades of experience in producing and supplying premium Iranian pistachios.') : s('seo_desc_about_fa', 'فروشگاه پسته ایرانی با بیش از دو دهه تجربه در تولید، فرآوری و عرضه انواع پسته از باغ‌های رفسنجان و کرمان.'),
    'path'  => 'about.php',
    'fa_path' => 'about.php',
    'en_path' => 'about-en.php',
];
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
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

<?php require __DIR__ . '/includes/layout/header-fa.php'; ?>

<div class="container">
  <section class="about-intro">
    <div class="ai-media"><img src="images/about-jar.jpg" alt="pistachios"></div>
    <div class="ai-text">
      <h2 class="ai-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>درباره ما بهتر بدانید<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
      <p>فروشگاه پسته ایرانی با بیش از دو دهه تجربه در تولید، فرآوری و عرضه انواع پسته، از دل باغ‌های خوش‌نام رفسنجان و کرمان، محصولی تازه، سالم و مرغوب را به سراسر کشور ارسال می‌کند. مسیر ما از درخت تا بسته‌بندی کوتاه و شفاف است؛ به همین دلیل پسته‌ای که به دست شما می‌رسد، حاصل برداشت همان فصل است.</p><p>ما با حذف واسطه‌ها و همکاری مستقیم با باغداران، امکان عرضه قیمت مناسب‌تر را بدون کاهش کیفیت فراهم کرده‌ایم. هر محموله پیش از ارسال، توسط کارشناسان ما از نظر درشتی، طعم، سلامت پوسته و تازگی کنترل کیفیت می‌شود و تنها محصولات درجه یک اجازه ورود به بسته‌بندی را پیدا می‌کنند.</p><p>رضایت مشتریان، سرمایه اصلی ماست؛ از همین رو پشتیبانی ما در تمام روزهای هفته پاسخگوی شماست و اگر از سفارش خود راضی نبودید، تا هفت روز امکان بازگشت کالا را دارید. انتخاب ما، اعتماد شماست.</p>
      <div class="ai-note"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.5 L9.5 18 L20 6"/></svg><span>کیفیت و تازگی محصولات، نزد ما تضمین می‌شود!</span></div>
      <div class="ai-actions">
        <a class="btn btn-dark" href="about.php">درباره فروشگاه</a>
        <a class="btn btn-outline" href="shop.php">مشاهده محصولات</a>
      </div>
    </div>
    <span class="ai-badge"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></span>
  </section>

  <div class="feat-strip"><div class="fs-item"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 14 a8 8 0 0 1 16 0"/><rect x="2.5" y="13" width="4" height="6" rx="1.6"/><rect x="17.5" y="13" width="4" height="6" rx="1.6"/><path d="M19.5 19 a4 4 0 0 1-4 3 H13"/></svg></span><span>پاسخگویی روزانه</span></div><div class="fs-item"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.6 13.4 L13.4 20.6 a2 2 0 0 1-2.8 0 L3 13 V3 H13 L20.6 10.6 a2 2 0 0 1 0 2.8 Z"/><circle cx="7.5" cy="7.5" r="1.4"/></svg></span><span>قیمت مناسب محصولات</span></div><div class="fs-item"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M1.5 7 H14 V16 H1.5 Z"/><path d="M14 10 H18.5 L22 13.5 V16 H14 Z"/><circle cx="6" cy="18.5" r="1.8"/><circle cx="17.5" cy="18.5" r="1.8"/></svg></span><span>ارسال به سراسر کشور</span></div><div class="fs-item"><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 L20 6 V12 C20 17 16.5 20 12 21.5 C7.5 20 4 17 4 12 V6 Z"/><path d="M9 12 L11.2 14.3 L15.5 9.8"/></svg></span><span>تضمین کیفیت محصولات</span></div></div>

  <div class="sack-banner">
    <img class="sack-img" src="images/sack-pistachios.jpg" alt="sack of pistachios">
    <div class="sb-inner">
      <div class="sb-body">
        <h2>کیفیت‌ترین و مرغوب‌ترین انواع پسته را با خیال راحت از ما بخرید</h2>
        <p>همکاری مستقیم با باغداران رفسنجان و کرمان باعث می‌شود پسته‌ها تازه‌تر، خوش‌طعم‌تر و با قیمتی مناسب‌تر به دست شما برسند؛ بیش از بیست سال است که رضایت مشتریان، راز ماندگاری ماست.</p>
        <a class="btn btn-white" href="about.php">درباره فروشگاه</a>
      </div>
    </div>
  </div>

  <section class="sec">
    <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>نظرات کاربران و مشتریان<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
    <div class="testi-grid"><?php foreach ($testimonials as $t): ?><?php echo card_testimonial($t, $LANG); ?><?php endforeach; ?></div>
    <div class="testi-arrows">
      <button aria-label="prev"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 6 L8 12 L14 18"/></svg></button>
      <button aria-label="next"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 6 L8 12 L14 18"/></svg></button>
    </div>
  </section>

  <section class="sec">
    <div class="stats-wrap">
      <div class="stats-body">
        <h2><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>آمار فروش پسته<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
        <p>این آمار بر اساس نظرسنجی از بیش از ۲٬۵۰۰ مشتری و کنترل کیفی محموله‌های ارسالی در یک سال گذشته به دست آمده است؛ عددی که مسئولیت ما را برای حفظ این سطح از کیفیت سنگین‌تر می‌کند.</p>
        <?php foreach ($stats as $st): ?><?php echo card_bar_row($st, $LANG); ?><?php endforeach; ?>
      </div>
      <div class="stats-media">
        <img src="images/bowl-pistachios.jpg" alt="pistachios bowl">
        <span class="quality-tag">کیفیت مرغوب ۹۹ درصد</span>
      </div>
    </div>
  </section>

  <section class="sec">
    <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>آخرین مقالات سایت<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
    <div class="b-grid"><?php foreach ($posts as $bp): ?><?php echo card_blog_home($bp, $LANG); ?><?php endforeach; ?></div></section>
</div>


<?php require __DIR__ . '/includes/layout/footer-fa.php'; ?><script src="js/main.js?v=12" defer></script>
</body>
</html>
