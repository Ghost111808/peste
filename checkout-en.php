<?php
/**
 * checkout-en.php — English checkout (USD display, order stored in Toman)
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'en'; $NAV = '';
$LANG_SWITCH = ['fa' => 'checkout.php', 'en' => 'checkout-en.php'];

if (cart_count() === 0) {
    header('Location: cart-en.php');
    exit;
}

$errors = [];
$user = current_user();

// ---------- Apply or remove discount coupon ----------
$couponFlash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'coupon') {
    csrf_require();
    $codeIn = coupon_normalize(req_str($_POST, 'coupon_code', 40));
    if ($codeIn === '') {
        coupon_session_set('');
        $couponFlash = ['ok', 'Coupon removed.'];
    } elseif (($couponRow = coupon_find($codeIn)) === null) {
        $couponFlash = ['err', 'This coupon is invalid, expired or fully used.'];
    } else {
        [$okc, $errc] = coupon_apply_calc($couponRow, cart_subtotal(), 0);
        if (!$okc) {
            $couponFlash = ['err', 'This coupon needs a minimum subtotal of ' . number_format((int)$couponRow['min_order']) . ' Toman.'];
        } else {
            coupon_session_set((string)$couponRow['code']);
            $couponFlash = ['ok', 'Coupon applied: ' . ((string)$couponRow['type'] === 'free_shipping' ? 'free shipping' : (int)$couponRow['value'] . '% off')];
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'checkout') {
    csrf_require();
    if (!rate_limit(rate_key('checkout'), 10, 600)) {
        $errors[] = 'Too many attempts; please try again later.';
    }
    $name = req_str($_POST, 'name', 100);
    $phone = latin_num(req_str($_POST, 'phone', 20));
    $email = mb_strtolower(req_str($_POST, 'email', 150));
    $city = req_str($_POST, 'city', 60);
    $address = req_str($_POST, 'address', 500);
    $postal = latin_num(req_str($_POST, 'postal_code', 15));
    $note = req_str($_POST, 'note', 500);

    if (mb_strlen($name) < 2) $errors[] = 'Please enter your full name.';
    if (!preg_match('/^0?\d{10}$/', $phone)) $errors[] = 'Please enter a valid phone number.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
    if (mb_strlen($city) < 2) $errors[] = 'Please enter your city.';
    if (mb_strlen($address) < 10) $errors[] = 'Please enter the full shipping address.';

    if (!$errors) {
        $orderId = order_place([
            'name' => $name, 'phone' => $phone, 'email' => $email,
            'city' => $city, 'address' => $address, 'postal_code' => $postal, 'note' => $note,
        ]);
        if ($orderId) {
            cart_clear();
            coupon_session_set('');
            $code = q_val('SELECT `code` FROM `' . T('orders') . '` WHERE `id` = ?', [$orderId]);
            header('Location: checkout-en.php?success=' . rawurlencode((string)$code));
            exit;
        }
        $errors[] = 'Order placement failed; please try again.';
    }
}

$successCode = (isset($_GET['success']) && is_string($_GET['success']) && preg_match('/^PS-\d{6}-[A-F0-9]{6}$/', $_GET['success'])) ? $_GET['success'] : null;

$rows = cart_rows();
$usdSub = 0;
foreach ($rows as $r) {
    $usdSub += (int)$r['price_usd'] * (int)$r['qty'];
}
$usdShip = ($usdSub >= 20) ? 0 : 2;
// اعتبارسنجی کد روی مبنای تومان (مبنای ثبت سفارش) + معادل دلاری برای نمایش
$tomanSub = cart_subtotal();
$tomanShip = cart_shipping($tomanSub);
[$activeCoupon, $tomanDiscount, $tomanShip, $couponErr] = coupon_cart_calc($tomanSub, $tomanShip);
[$usdDiscount, $usdShip] = coupon_usd_calc($activeCoupon, $usdSub, $usdShip);
$usdTotal = $usdSub + $usdShip - $usdDiscount;
$footer_cats = footer_categories($LANG);

$SEO = [
    'title' => 'Checkout | ' . s('site_title_en', 'Iranian Pistachio Store'),
    'desc'  => 'Complete shipping details and place your order.',
    'path'  => 'checkout-en.php',
    'noindex' => true,
];
?><!DOCTYPE html>
<html lang="en" dir="ltr">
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


<?php require __DIR__ . '/includes/layout/header-en.php'; ?>

<div class="container">
  <div class="breadcrumb"><a href="index-en.php">Home</a><span class="sep">/</span><a href="cart-en.php">Cart</a><span class="sep">/</span>Checkout</div>

<?php if ($successCode): ?>
  <div class="auth-wrap">
    <div class="auth-col" style="width:100%">
      <div class="auth-head">Order placed successfully</div>
      <div class="auth-card">
        <p style="margin-bottom:10px">Your tracking code: <b dir="ltr"><?php echo e($successCode); ?></b></p>
        <p style="margin-bottom:16px">Our team will contact you shortly to arrange delivery. Order details are available in your <a class="f-link" href="dashboard.php?lang=en">account</a>.</p>
        <a class="btn btn-dark" href="shop-en.php">Continue shopping</a>
      </div>
    </div>
  </div>
<?php else: ?>

  <div class="checkout-layout">
    <div class="cf-card">
      <h3>Complete your shipping details</h3>
      <?php if ($errors): ?>
        <div class="form-note err"><?php foreach ($errors as $er): ?><span><?php echo e($er); ?></span><?php endforeach; ?></div>
      <?php endif; ?>
      <form method="post" action="checkout-en.php">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="mode" value="checkout">
        <div class="cf-grid">
          <div class="cf-field"><input class="cf-input" type="text" name="name" placeholder="Full name *" required maxlength="100" value="<?php echo e($user['username'] ?? ''); ?>"></div>
          <div class="cf-field"><input class="cf-input" type="tel" name="phone" placeholder="Phone number *" required maxlength="20"></div>
          <div class="cf-field"><input class="cf-input" type="email" name="email" placeholder="Email (optional)" maxlength="150"></div>
          <div class="cf-field"><input class="cf-input" type="text" name="city" placeholder="City *" required maxlength="60"></div>
          <div class="cf-field full"><input class="cf-input" type="text" name="address" placeholder="Full shipping address *" required maxlength="500"></div>
          <div class="cf-field"><input class="cf-input" type="text" name="postal_code" placeholder="Postal code (optional)" maxlength="15"></div>
          <div class="cf-field full"><textarea class="cf-textarea" name="note" placeholder="Order note (optional)" maxlength="500"></textarea></div>
        </div>
        <div class="cf-send"><button class="btn btn-dark" type="submit">Place order</button></div>
      </form>
    </div>

    <aside class="cart-side side-widget">
      <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7 L12 13 L21 7"/></svg><span>Order summary</span></h4>
      <ul class="cart-items-mini">
        <?php foreach ($rows as $r): ?>
        <li><span><?php echo e($r['title']); ?> × <?php echo (int)$r['qty']; ?></span><b><?php echo e(price_label((int)$r['price_usd'] * (int)$r['qty'], 'en')); ?></b></li>
        <?php endforeach; ?>
      </ul>
      <div class="coupon-box">
        <form method="post" action="checkout-en.php" class="coupon-form" style="display:flex;gap:8px;align-items:stretch;flex-wrap:wrap">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="mode" value="coupon">
          <input class="coupon-input" type="text" name="coupon_code" dir="ltr" placeholder="Discount code" maxlength="40" style="flex:1 1 auto;width:100%;min-width:0;height:44px;font-size:15px;line-height:1.6;padding:8px 14px;background:#fff;color:#1f2d16;border:1px solid #cfe0b8;border-radius:10px" value="<?php echo e(coupon_session_get()); ?>">
          <button class="btn btn-outline" type="submit" style="flex:none;min-width:96px;white-space:nowrap">Apply</button>
        </form>
        <?php if ($couponFlash): ?><p class="coupon-note <?php echo e($couponFlash[0]); ?>"><?php echo e($couponFlash[1]); ?></p><?php endif; ?>
        <?php if ($couponErr): ?><p class="coupon-note err"><?php echo e($couponErr); ?></p><?php endif; ?>
        <?php if ($activeCoupon): ?>
        <p class="coupon-note ok">Coupon <b dir="ltr"><?php echo e($activeCoupon['code']); ?></b> is active: <?php echo (string)$activeCoupon['type'] === 'free_shipping' ? 'free shipping' : e((int)$activeCoupon['value'] . '% off'); ?></p>
        <form method="post" action="checkout-en.php" style="margin-top:8px">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="mode" value="coupon">
          <input type="hidden" name="coupon_code" value="">
          <button class="btn btn-outline coupon-remove" type="submit">Remove coupon</button>
        </form>
        <?php endif; ?>
      </div>
      <ul class="cart-summary">
        <li><span>Subtotal</span><b><?php echo e(price_label($usdSub, 'en')); ?> <small>USD</small></b></li>
        <li><span>Shipping</span><b><?php echo $usdShip === 0 ? 'Free' : (e(price_label($usdShip, 'en')) . ' <small>USD</small>'); ?></b></li>
        <?php if ($usdDiscount > 0): ?>
        <li><span>Discount<?php echo $activeCoupon && (string)$activeCoupon['type'] !== 'free_shipping' ? ' (' . e((int)$activeCoupon['value'] . '% off') . ')' : ''; ?></span><b class="coupon-line">− <?php echo e(price_label($usdDiscount, 'en')); ?> <small>USD</small></b></li>
        <?php endif; ?>
        <li class="cart-total"><span>Total</span><b><?php echo e(price_label($usdTotal, 'en')); ?> <small>USD</small></b></li>
      </ul>
      <p class="cart-note">Payment is settled by phone after the order is placed.</p>
    </aside>
  </div>

<?php endif; ?>
</div>


<?php require __DIR__ . '/includes/layout/footer-en.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>
