<?php
/**
 * cart-en.php — English cart page + actions (same theme)
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'en'; $NAV = '';
$LANG_SWITCH = ['fa' => 'cart.php', 'en' => 'cart-en.php'];

$action = $_GET['action'] ?? ($_POST['action'] ?? '');
if ($action !== '') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_require();
    }
    if ($action === 'add') {
        $pid = req_int($_GET, 'id', 0) ?: req_int($_POST, 'id', 0);
        $qty = max(1, req_int($_POST, 'qty', 1));
        $exists = q_val('SELECT `id` FROM `' . T('products') . '` WHERE `id` = ? AND `status` = 1', [$pid]);
        if ($exists) {
            cart_add((int)$pid, $qty);
        }
    } elseif ($action === 'remove') {
        $pid = req_int($_GET, 'id', 0) ?: req_int($_POST, 'id', 0);
        cart_set((int)$pid, 0);
    } elseif ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $qtys = $_POST['qty'] ?? [];
        if (is_array($qtys)) {
            foreach ($qtys as $pid => $qty) {
                if (is_numeric($pid) && is_numeric($qty)) {
                    cart_set((int)$pid, (int)$qty);
                }
            }
        }
    } elseif ($action === 'clear') {
        cart_clear();
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => true, 'count' => cart_count(), 'label' => cart_count_label()], JSON_UNESCAPED_UNICODE);
        exit;
    }
    header('Location: cart-en.php');
    exit;
}

$rows = cart_rows();
// محاسبه دلاری برای زبان انگلیسی / USD display for EN
$usdSub = 0;
foreach ($rows as $r) {
    $usdSub += (int)$r['price_usd'] * (int)$r['qty'];
}
$usdFreeOver = 20;
$usdFlat = 2;
$usdShip = ($usdSub >= $usdFreeOver) ? 0 : $usdFlat;
$usdTotal = $usdSub + $usdShip;
// مبلغ تومانی ملاک ثبت سفارش است / Toman totals are used for order placement
$subtotal = cart_subtotal();
$shipping = cart_shipping($subtotal);
$total = $subtotal + $shipping;
$footer_cats = footer_categories($LANG);

$SEO = [
    'title' => 'Shopping Cart | ' . s('site_title_en', 'Iranian Pistachio Store'),
    'desc'  => 'Your shopping cart — review selected items before checkout.',
    'path'  => 'cart-en.php',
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
  <div class="breadcrumb"><a href="index-en.php">Home</a><span class="sep">/</span>Shopping Cart</div>

  <div class="cart-layout">
    <div class="cart-main">
      <?php if ($rows): ?>
      <form method="post" action="cart-en.php" class="side-widget">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="update">
        <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="20" r="1.6"/><circle cx="17" cy="20" r="1.6"/><path d="M3 4 H5.4 L8 15 H18 L21 7 H6.2"/></svg><span>Cart items</span></h4>
        <ul class="cart-list">
          <?php foreach ($rows as $r): ?>
          <li class="cart-row">
            <a class="cart-thumb" href="<?php echo e(product_url($LANG, (string)$r['slug'])); ?>"><img src="images/<?php echo e($r['image']); ?>" alt="<?php echo e($r['title']); ?>" loading="lazy"></a>
            <div class="cart-info">
              <h4><a href="<?php echo e(product_url($LANG, (string)$r['slug'])); ?>"><?php echo e($r['title']); ?></a></h4>
              <span class="cart-unit"><?php echo e(price_label((int)$r['price_usd'], 'en')); ?> <small>USD</small></span>
            </div>
            <div class="qty-input">
              <button type="button" data-step="-1" aria-label="minus">−</button>
              <input type="number" name="qty[<?php echo (int)$r['id']; ?>]" value="<?php echo (int)$r['qty']; ?>" min="0" max="99">
              <button type="button" data-step="1" aria-label="plus">+</button>
            </div>
            <span class="cart-line-total"><?php echo e(price_label((int)$r['price_usd'] * (int)$r['qty'], 'en')); ?> <small>USD</small></span>
            <a class="cart-remove" href="cart-en.php?action=remove&amp;id=<?php echo (int)$r['id']; ?>" aria-label="remove"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7 H19"/><path d="M9 7 V5 H15 V7"/><path d="M7 7 L8.5 20 H15.5 L17 7"/></svg></a>
          </li>
          <?php endforeach; ?>
        </ul>
        <div class="cart-actions-row">
          <button class="btn btn-outline" type="submit">Update cart</button>
          <a class="btn btn-outline" href="cart-en.php?action=clear">Clear cart</a>
          <a class="btn btn-dark" href="shop-en.php">Continue shopping</a>
        </div>
      </form>
      <?php else: ?>
      <div class="side-widget cart-empty-state">
        <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="20" r="1.6"/><circle cx="17" cy="20" r="1.6"/><path d="M3 4 H5.4 L8 15 H18 L21 7 H6.2"/></svg><span>Your cart is empty</span></h4>
        <p>You have not added any products yet.</p>
        <a class="btn btn-dark" href="shop-en.php">Browse products</a>
      </div>
      <?php endif; ?>
    </div>

    <aside class="cart-side side-widget">
      <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7 L12 13 L21 7"/></svg><span>Order summary</span></h4>
      <ul class="cart-summary">
        <li><span>Subtotal</span><b><?php echo e(price_label($usdSub, 'en')); ?> <small>USD</small></b></li>
        <li><span>Shipping</span><b><?php echo $usdShip === 0 ? 'Free' : (e(price_label($usdShip, 'en')) . ' <small>USD</small>'); ?></b></li>
        <li class="cart-total"><span>Total</span><b><?php echo e(price_label($usdTotal, 'en')); ?> <small>USD</small></b></li>
      </ul>
      <a class="btn btn-dark<?php echo $rows ? '' : ' btn-disabled'; ?>" href="checkout-en.php"<?php echo $rows ? '' : ' aria-disabled="true"'; ?>>Checkout</a>
      <p class="cart-note">Free shipping on orders over <?php echo e((string)$usdFreeOver); ?> USD.</p>
    </aside>
  </div>
</div>


<?php require __DIR__ . '/includes/layout/footer-en.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>
