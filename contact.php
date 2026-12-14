<?php
/**
 * contact.php — صفحه تماس با ما + ثبت پیام در دیتابیس (CSRF + محدودسازی نرخ)
 * Contact page: message form saved to DB.
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'fa'; $NAV = 'contact';
$LANG_SWITCH = ['fa' => 'contact.php', 'en' => 'contact-en.php'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'contact') {
    csrf_require();
    $name = req_str($_POST, 'name', 100);
    $phone = latin_num(req_str($_POST, 'phone', 20));
    $subject = req_str($_POST, 'subject', 120);
    $message = req_str($_POST, 'message', 2000);

    $subjects = ['پیگیری سفارش', 'شکایت و انتقاد', 'پیشنهاد همکاری', 'سایر'];
    if (mb_strlen($name) < 2) $errors[] = 'نام را کامل وارد کنید.';
    if (!preg_match('/^0\d{9,10}$/', $phone)) $errors[] = 'شماره تماس معتبر نیست (مثال: ۰۹۱۲۳۴۵۶۷۸۹).';
    if (!in_array($subject, $subjects, true)) $errors[] = 'موضوع پیام را انتخاب کنید.';
    if (mb_strlen($message) < 5) $errors[] = 'متن پیام حداقل ۵ کاراکتر است.';

    if (!$errors && rate_limit(rate_key('contact'), 3, 600)) {
        q('INSERT INTO `' . T('contact_messages') . '` (`name`, `phone`, `subject`, `message`, `ip`, `is_read`, `created_at`)
           VALUES (?, ?, ?, ?, ?, 0, ?)',
          [$name, $phone, $subject, $message, $_SERVER['REMOTE_ADDR'] ?? '', date('Y-m-d H:i:s')]);
        header('Location: contact.php?sent=1');
        exit;
    }
    if (!$errors) {
        $errors[] = 'تلاش‌های ارسال زیاد است؛ کمی بعد دوباره تلاش کنید.';
    }
}
$sent = isset($_GET['sent']) && $_GET['sent'] === '1';

$footer_cats = footer_categories($LANG);
$SEO = [
    'title' => s('seo_title_contact_fa', 'تماس با ما | فروشگاه پسته ایرانی'),
    'desc'  => s('seo_desc_contact_fa', 'شماره تماس، آدرس و فرم ارتباط با پشتیبانی فروشگاه پسته ایرانی؛ پاسخگویی در روزهای کاری از ۸ صبح تا ۸ شب.'),
    'path'  => 'contact.php',
    'fa_path' => 'contact.php',
    'en_path' => 'contact-en.php',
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
<link rel="stylesheet" href="css/extra.css?v=12">
</head>
<body>


<?php require __DIR__ . '/includes/layout/header-fa.php'; ?>

<div class="container">
  <div class="contact-top">
    <div class="cf-card">
      <h3>انتقادات و پیشنهادات خود را در هر زمان با ما در میان بگذارید</h3>
      <?php if ($sent): ?><p class="form-note ok">پیام شما با موفقیت ثبت شد؛ در سریع‌ترین زمان پاسخ داده می‌شود.</p><?php endif; ?>
      <?php foreach ($errors as $er): ?><p class="form-note err"><?php echo e($er); ?></p><?php endforeach; ?>
      <form method="post" action="contact.php">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="mode" value="contact">
        <div class="cf-grid">
          <div class="cf-field"><input class="cf-input" type="text" name="name" placeholder="نام" required maxlength="100" value="<?php echo e($_POST['name'] ?? ''); ?>"></div>
          <div class="cf-field"><input class="cf-input" type="tel" name="phone" placeholder="شماره تماس" required maxlength="20"></div>
          <div class="cf-field full"><select class="cf-select" name="subject" required>
            <option>انتخاب موضوع</option>
            <option<?php echo ($_POST['subject'] ?? '') === 'پیگیری سفارش' ? ' selected' : ''; ?>>پیگیری سفارش</option>
            <option<?php echo ($_POST['subject'] ?? '') === 'شکایت و انتقاد' ? ' selected' : ''; ?>>شکایت و انتقاد</option>
            <option<?php echo ($_POST['subject'] ?? '') === 'پیشنهاد همکاری' ? ' selected' : ''; ?>>پیشنهاد همکاری</option>
            <option<?php echo ($_POST['subject'] ?? '') === 'سایر' ? ' selected' : ''; ?>>سایر</option>
          </select></div>
          <div class="cf-field full"><textarea class="cf-textarea" name="message" placeholder="متن پیام" required maxlength="2000"><?php echo e($_POST['message'] ?? ''); ?></textarea></div>
        </div>
        <div class="cf-send"><button class="btn btn-dark" type="submit">ارسال</button></div>
      </form>
    </div>
    <div class="contact-hero">
      <img class="ch-img" src="images/sack-pistachios.jpg" alt="sack of pistachios">
      <h2>در سریع‌ترین زمان ممکن پاسخگوی شما خواهیم بود...</h2>
      <p>تیم پشتیبانی فروشگاه پسته ایرانی در روزهای کاری از ساعت ۸ صبح تا ۸ شب آماده پاسخگویی به سوالات شما درباره محصولات، قیمت‌ها و ارسال است. برای پاسخ سریع‌تر، فرم روبه‌رو را کامل کنید.</p>
      <div class="ch-actions"><svg class="ch-arrow" viewBox="0 0 64 44" fill="none" aria-hidden="true">
<path d="M5 7 C 21 4, 45 10, 52 29" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
<path d="M43.5 23.5 L52.5 30.5 L55.5 19.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg><a class="btn btn-dark" href="about.php">درباره فروشگاه</a></div>
    </div>
  </div>

  <section class="sec">
    <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>با ما تماس بگیرید<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
    <div class="contact-panel">
      <div class="map-box">
        <img src="images/map.jpg" alt="store location map">
        <div class="branch-note"><b>دارای شعبه هستیم:</b>شعبه یک: <?php echo e(s('address_fa', 'یزد، خیابان طراحان')); ?>؛ ۸ صبح تا ۸ شب پاسخگوی شما هستیم.</div>
      </div>
      <ul class="cp-list"><li><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 14 a8 8 0 0 1 16 0"/><rect x="2.5" y="13" width="4" height="6" rx="1.6"/><rect x="17.5" y="13" width="4" height="6" rx="1.6"/><path d="M19.5 19 a4 4 0 0 1-4 3 H13"/></svg></span><span>با ما تماس بگیرید</span></li><li><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7 L12 13 L21 7"/></svg></span><span>به ما ایمیل بزنید</span></li><li><span class="fi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7 V12 L15 14"/></svg></span><span>منتظر تماس شما هستیم</span></li></ul>
      <div class="cp-info"><div class="row"><span>پشتیبانی فنی: <bdi><?php echo e(s('phone_fa')); ?></bdi></span><span>گارانتی فنی: <bdi><?php echo e(s('phone_fa')); ?></bdi></span></div><div class="row"><span><bdi dir="ltr"><?php echo e(s('contact_email')); ?></bdi></span><span><bdi dir="ltr"><?php echo e(s('contact_email')); ?></bdi></span></div><div class="row"><span><?php echo e(s('address_fa')); ?></span></div></div>
    </div>
  </section>
</div>


<?php require __DIR__ . '/includes/layout/footer-fa.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>
