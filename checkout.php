<?php
/**
 * checkout.php — ثبت سفارش (فرم ارسال + خلاصه سفارش) — هم‌تم سایت
 * Checkout page: shipping form + order summary + order placement.
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'fa'; $NAV = '';
$LANG_SWITCH = ['fa' => 'checkout.php', 'en' => 'checkout-en.php'];

if (cart_count() === 0) {
    header('Location: cart.php');
    exit;
}

$errors = [];
$user = current_user();

// ---------- اعمال/حذف کد تخفیف / apply or remove coupon ----------
$couponFlash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'coupon') {
    csrf_require();
    $codeIn = coupon_normalize(req_str($_POST, 'coupon_code', 40));
    if ($codeIn === '') {
        coupon_session_set('');
        $couponFlash = ['ok', 'کد تخفیف حذف شد.'];
    } elseif (($couponRow = coupon_find($codeIn)) === null) {
        $couponFlash = ['err', 'این کد تخفیف معتبر نیست، منقضی شده یا سقف استفاده آن پر شده است.'];
    } else {
        [$okc, $errc] = coupon_apply_calc($couponRow, cart_subtotal(), 0);
        if (!$okc) {
            $couponFlash = ['err', $errc];
        } else {
            coupon_session_set((string)$couponRow['code']);
            $couponFlash = ['ok', 'کد تخفیف اعمال شد: ' . coupon_type_label((string)$couponRow['type'], (int)$couponRow['value'])];
        }
    }
}

// ---------- ثبت سفارش / place order ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'checkout') {
    csrf_require();
    if (!rate_limit(rate_key('checkout'), 10, 600)) {
        $errors[] = 'تلاش‌های شما زیاد است؛ کمی بعد تلاش کنید.';
    }
    $name = req_str($_POST, 'name', 100);
    $phone = latin_num(req_str($_POST, 'phone', 20));
    $email = mb_strtolower(req_str($_POST, 'email', 150));
    $city = req_str($_POST, 'city', 60);
    $address = req_str($_POST, 'address', 500);
    $postal = latin_num(req_str($_POST, 'postal_code', 15));
    $note = req_str($_POST, 'note', 500);

    if (mb_strlen($name) < 2) $errors[] = 'نام و نام خانوادگی را کامل وارد کنید.';
    if (!preg_match('/^0\d{9,10}$/', $phone)) $errors[] = 'شماره تماس معتبر نیست (مثال: ۰۹۱۲۳۴۵۶۷۸۹).';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'ایمیل معتبر نیست.';
    if (mb_strlen($city) < 2) $errors[] = 'نام شهر را وارد کنید.';
    if (mb_strlen($address) < 10) $errors[] = 'آدرس کامل پستی را وارد کنید.';
    if ($postal !== '' && !preg_match('/^\d{10}$/', $postal)) $errors[] = 'کد پستی باید ۱۰ رقم باشد.';

    if (!$errors) {
        $orderId = order_place([
            'name' => $name, 'phone' => $phone, 'email' => $email,
            'city' => $city, 'address' => $address, 'postal_code' => $postal, 'note' => $note,
        ]);
        if ($orderId) {
            cart_clear();
            coupon_session_set('');
            $code = q_val('SELECT `code` FROM `' . T('orders') . '` WHERE `id` = ?', [$orderId]);
            header('Location: checkout.php?success=' . rawurlencode((string)$code));
            exit;
        }
        $errors[] = 'ثبت سفارش ناموفق بود؛ دوباره تلاش کنید.';
    }
}

$successCode = (isset($_GET['success']) && is_string($_GET['success']) && preg_match('/^PS-\d{6}-[A-F0-9]{6}$/', $_GET['success'])) ? $_GET['success'] : null;

$rows = cart_rows();
$subtotal = cart_subtotal();
$shipping = cart_shipping($subtotal);
// محاسبه با کد تخفیف فعال سشن (اگر نامعتبر شده باشد بدون تخفیف ادامه می‌یابد)
[$activeCoupon, $discount, $shipping, $couponErr] = coupon_cart_calc($subtotal, $shipping);
$total = $subtotal - $discount + $shipping;
$footer_cats = footer_categories($LANG);

$SEO = [
    'title' => 'ثبت سفارش | ' . s('site_title', 'فروشگاه پسته ایرانی'),
    'desc'  => 'تکمیل اطلاعات ارسال و ثبت نهایی سفارش در فروشگاه پسته ایرانی.',
    'path'  => 'checkout.php',
    'noindex' => true,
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
  <div class="breadcrumb"><a href="index.php">خانه</a><span class="sep">/</span><a href="cart.php">سبد خرید</a><span class="sep">/</span>ثبت سفارش</div>

<?php if ($successCode): ?>
  <div class="auth-wrap">
    <div class="auth-col" style="width:100%">
      <div class="auth-head">سفارش با موفقیت ثبت شد</div>
      <div class="auth-card">
        <p style="margin-bottom:10px">کد پیگیری سفارش شما: <b dir="ltr"><?php echo e($successCode); ?></b></p>
        <p style="margin-bottom:16px">کارشناسان ما به‌زودی برای هماهنگی ارسال با شما تماس می‌گیرند. جزئیات سفارش در <a class="f-link" href="dashboard.php">حساب کاربری</a> قابل مشاهده است.</p>
        <a class="btn btn-dark" href="shop.php">ادامه خرید</a>
      </div>
    </div>
  </div>
<?php else: ?>

  <div class="checkout-layout">
    <div class="cf-card">
      <h3>اطلاعات ارسال سفارش را تکمیل کنید</h3>
      <?php if ($errors): ?>
        <div class="form-note err"><?php foreach ($errors as $er): ?><span><?php echo e($er); ?></span><?php endforeach; ?></div>
      <?php endif; ?>
      <form method="post" action="checkout.php">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="mode" value="checkout">
        <div class="cf-grid">
          <div class="cf-field"><input class="cf-input" type="text" name="name" placeholder="نام و نام خانوادگی *" required maxlength="100" value="<?php echo e($user['username'] ?? ''); ?>"></div>
          <div class="cf-field"><input class="cf-input" type="tel" name="phone" placeholder="شماره تماس *" required maxlength="20"></div>
          <div class="cf-field"><input class="cf-input" type="email" name="email" placeholder="ایمیل (اختیاری)" maxlength="150"></div>
          <div class="cf-field"><input class="cf-input" type="text" name="city" placeholder="شهر *" required maxlength="60"></div>
          <div class="cf-field full"><input class="cf-input" type="text" name="address" placeholder="آدرس کامل پستی *" required maxlength="500"></div>
          <div class="cf-field"><input class="cf-input" type="text" name="postal_code" placeholder="کد پستی (اختیاری)" maxlength="15"></div>
          <div class="cf-field full"><textarea class="cf-textarea" name="note" placeholder="توضیحات سفارش (اختیاری)" maxlength="500"></textarea></div>
        </div>
        <div class="cf-send"><button class="btn btn-dark" type="submit">ثبت نهایی سفارش</button></div>
      </form>
    </div>

    <aside class="cart-side side-widget">
      <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7 L12 13 L21 7"/></svg><span>خلاصه سفارش</span></h4>
      <ul class="cart-items-mini">
        <?php foreach ($rows as $r): ?>
        <li><span><?php echo e($r['title']); ?> × <?php echo e(fa_num((int)$r['qty'])); ?></span><b><?php echo e(fa_price((int)$r['price'] * (int)$r['qty'])); ?></b></li>
        <?php endforeach; ?>
      </ul>
      <div class="coupon-box">
        <form method="post" action="checkout.php" class="coupon-form" style="display:flex;gap:8px;align-items:stretch;flex-wrap:wrap">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="mode" value="coupon">
          <input class="coupon-input" type="text" name="coupon_code" dir="ltr" placeholder="کد تخفیف" maxlength="40" style="flex:1 1 auto;width:100%;min-width:0;height:44px;font-size:15px;line-height:1.6;padding:8px 14px;background:#fff;color:#1f2d16;border:1px solid #cfe0b8;border-radius:10px" value="<?php echo e(coupon_session_get()); ?>">
          <button class="btn btn-outline" type="submit" style="flex:none;min-width:96px;white-space:nowrap">اعمال</button>
        </form>
        <?php if ($couponFlash): ?><p class="coupon-note <?php echo e($couponFlash[0]); ?>"><?php echo e($couponFlash[1]); ?></p><?php endif; ?>
        <?php if ($couponErr): ?><p class="coupon-note err"><?php echo e($couponErr); ?></p><?php endif; ?>
        <?php if ($activeCoupon): ?>
        <p class="coupon-note ok">کد تخفیف <b dir="ltr"><?php echo e($activeCoupon['code']); ?></b> فعال است: <?php echo e(coupon_type_label((string)$activeCoupon['type'], (int)$activeCoupon['value'])); ?></p>
        <form method="post" action="checkout.php" style="margin-top:8px">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="mode" value="coupon">
          <input type="hidden" name="coupon_code" value="">
          <button class="btn btn-outline coupon-remove" type="submit">حذف کد تخفیف</button>
        </form>
        <?php endif; ?>
      </div>
      <ul class="cart-summary">
        <li><span>جمع اقلام</span><b><?php echo e(fa_price($subtotal)); ?> <small>تومان</small></b></li>
        <li><span>هزینه ارسال</span><b><?php echo $shipping === 0 ? 'رایگان' : (e(fa_price($shipping)) . ' <small>تومان</small>'); ?></b></li>
        <?php if ($discount > 0): ?>
        <li><span>تخفیف<?php echo $activeCoupon ? ' (' . e(coupon_type_label((string)$activeCoupon['type'], (int)$activeCoupon['value'])) . ')' : ''; ?></span><b class="coupon-line">− <?php echo e(fa_price($discount)); ?> <small>تومان</small></b></li>
        <?php endif; ?>
        <li class="cart-total"><span>مبلغ نهایی</span><b><?php echo e(fa_price($total)); ?> <small>تومان</small></b></li>
      </ul>
      <p class="cart-note">پرداخت در محل یا هماهنگی تلفنی پس از ثبت سفارش انجام می‌شود.</p>
    </aside>
  </div>

<?php endif; ?>
</div>


<?php require __DIR__ . '/includes/layout/footer-fa.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>
