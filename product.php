<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'fa'; $NAV = 'shop';
$LANG_SWITCH = ['fa' => 'product.php?p=' . ($_GET['p'] ?? ''), 'en' => 'product-en.php?p=' . ($_GET['p'] ?? '')];

$slug = req_str($_GET, 'p', 160);
$id = req_int($_GET, 'id', 0);
$product = $slug !== '' ? product_find($slug) : null;
if (!$product && $id > 0) {
    $product = q_one('SELECT * FROM `' . T('products') . '` WHERE `id` = ? AND `status` = 1 LIMIT 1', [$id]);
}
if (!$product) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
product_track_view((int)$product['id']);

$cat = q_one('SELECT `slug`, `name_fa`, `name_en` FROM `' . T('categories') . '` WHERE `id` = ? LIMIT 1', [(int)$product['category_id']]);
$catName = $cat ? ($LANG === 'en' ? $cat['name_en'] : $cat['name_fa']) : '';
$catSlug = $cat ? $cat['slug'] : '';

$gallery = json_decode((string)$product['gallery'], true);
if (!is_array($gallery) || !$gallery) {
    $gallery = [$product['image']];
}

$attrs = json_decode((string)$product['attrs_' . ($LANG === 'en' ? 'en' : 'fa')], true);
if (!is_array($attrs)) {
    if ($LANG === 'en') {
        $attrs = [
            ['label' => 'Dried Fruits & Nuts Features', 'value' => 'Aromatic'],
            ['label' => 'Brand', 'value' => (string)$product['brand_en']],
            ['label' => 'Packaging Type', 'value' => 'Bulk'],
            ['label' => 'Net Weight', 'value' => (int)$product['weight_g'] . ' grams'],
            ['label' => 'Harvest Time', 'value' => 'Current season harvest'],
        ];
    } else {
        $attrs = [
            ['label' => 'ویژگی خشکبار', 'value' => 'معطر'],
            ['label' => 'برند', 'value' => (string)$product['brand_fa']],
            ['label' => 'نوع بسته‌بندی', 'value' => 'فله'],
            ['label' => 'وزن خالص', 'value' => fa_num((int)$product['weight_g']) . ' گرم'],
            ['label' => 'زمان برداشت', 'value' => 'فصل برداشت امسال'],
        ];
    }
}
$specs = json_decode((string)$product['specs_' . ($LANG === 'en' ? 'en' : 'fa')], true);
if (!is_array($specs) || !$specs) {
    if ($LANG === 'en') {
        $specs = [
            ['Weight', (int)$product['weight_g'] . ' grams'],
            ['Brand', (string)$product['brand_en']],
            ['Packaging type', 'Bulk'],
            ['Growing region', 'Rafsanjan, Kerman'],
            ['Variety', (string)$product['variety_en']],
            ['Condition', 'Raw'],
        ];
    } else {
        $specs = [
            ['وزن', fa_num((int)$product['weight_g']) . ' گرم'],
            ['برند', (string)$product['brand_fa']],
            ['نوع بسته‌بندی', 'فله'],
            ['منطقه کشت', 'رفسنجان، کرمان'],
            ['واریته', (string)$product['variety_fa']],
            ['وضعیت', 'خام'],
        ];
    }
}
$descParas = array_values(array_filter(array_map('trim', explode("\n", (string)($product['desc_' . ($LANG === 'en' ? 'en' : 'fa')])))));
if (!$descParas) {
    $descParas = [(string)($product['short_' . ($LANG === 'en' ? 'en' : 'fa')])];
}
$reviews = product_reviews((int)$product['id']);
$revCount = count($reviews);
$ratingAvg = product_rating_avg((int)$product['id']);
$related = product_related((int)$product['category_id'], (int)$product['id'], 4);
$footer_cats = footer_categories($LANG);
$buy_label = $LANG === 'fa' ? 'سبد خرید' : 'Shopping Cart';

$SEO = [
    'title' => $LANG === 'en'
        ? (string)$product['title_en'] . ' | ' . s('site_title_en', 'Iranian Pistachio Store')
        : (string)$product['title_fa'] . ' | ' . s('site_title', 'فروشگاه پسته ایرانی'),
    'desc'  => excerpt((string)($product['short_' . ($LANG === 'en' ? 'en' : 'fa')]) ?: (string)($product['title_' . ($LANG === 'en' ? 'en' : 'fa')]), 160),
    'path'  => ($LANG === 'en' ? 'product-en.php' : 'product.php') . '?p=' . rawurlencode((string)$product['slug']),
    'og_type' => 'product',
    'og_image' => 'images/' . $product['image'],
    'breadcrumb' => $LANG === 'en'
        ? ['Home' => 'index-en.php', $catName => 'shop-en.php?cat=' . $catSlug]
        : ['خانه' => 'index.php', $catName => 'shop.php?cat=' . $catSlug],
    'product' => seo_product_ld($product, $ratingAvg, $revCount),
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
  <div class="breadcrumb"><a href="index.php">خانه</a><span class="sep">/</span><a href="<?php echo shop_url($LANG, ['cat' => $catSlug]); ?>"><?php echo e($catName); ?></a><span class="sep">/</span><?php echo e($product['title_fa']); ?></div>

  <div class="product-wrap">
    <div class="gallery">
      <div class="g-main">
        <button class="g-zoom" aria-label="zoom"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21 L16.5 16.5"/><path d="M8 11 H14"/><path d="M11 8 V14"/></svg></button>
        <img src="images/<?php echo e($gallery[0]); ?>" alt="<?php echo e($product['title_fa']); ?>" id="g-main-img">
      </div>
      <div class="g-thumbs"><?php foreach ($gallery as $gi => $gimg): ?><button<?php echo $gi === 0 ? ' class="on"' : ''; ?> data-src="<?php echo e($gimg); ?>"><img src="images/<?php echo e($gimg); ?>" alt="thumbnail"></button><?php endforeach; ?></div>
    </div>

    <div class="summary">
      <h1><?php echo e($product['title_fa']); ?></h1>
      <div class="p-sub"><?php echo e($product['short_fa']); ?></div>
      <div class="rating-row">
        <span class="stars"><svg class="ic ic--fill" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5 L14.9 8.7 21.5 9.5 16.6 14.1 17.9 20.7 12 17.4 6.1 20.7 7.4 14.1 2.5 9.5 9.1 8.7 Z"/></svg></span>
        <span class="rcount">(<?php echo $revCount > 0 ? fa_comments_label($revCount) : 'بدون دیدگاه'; ?>)</span>
        <a class="share" href="#"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M16.5 3 H21 V7.5"/><path d="M21 3 L14 10"/><path d="M7.5 21 H3 V16.5"/><path d="M3 21 L10 14"/></svg>اشتراک گذاری</a>
      </div>
      <div class="p-features">
        <h3>ویژگی های محصول</h3>
        <ul><?php foreach ($attrs as $at): ?><li><span class="dot"></span><span><?php echo e($at['label']); ?>: <b><?php echo e($at['value']); ?></b></span></li><?php endforeach; ?></ul>
      </div>
      <div class="ship-box">
        <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M1.5 7 H14 V16 H1.5 Z"/><path d="M14 10 H18.5 L22 13.5 V16 H14 Z"/><circle cx="6" cy="18.5" r="1.8"/><circle cx="17.5" cy="18.5" r="1.8"/></svg><span>شرایط ارسال</span></h4>
        <ul><li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.5 L9.5 18 L20 6"/></svg><span>ارسال سریع سفارش‌ها در ۲۴ ساعت روزکاری.</span></li><li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.5 L9.5 18 L20 6"/></svg><span>ارسال رایگان برای سفارش‌های بالای ۵۰۰٬۰۰۰ تومان.</span></li></ul>
      </div>
      <div class="return-note"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3.5 12 a8.5 8.5 0 0 1 14.6-6 L21 8.5"/><path d="M21 3.5 v5 h-5"/><path d="M20.5 12 a8.5 8.5 0 0 1-14.6 6 L3 15.5"/><path d="M3 20.5 v-5 h5"/></svg><span>بازگشت کالا فقط در صورتی پذیرفته می‌شود که پلمپ بسته‌بندی باز نشده باشد.</span></div>
    </div>

    <aside class="buy-box">
      <h3><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9.5 L12 3 L21 9.5 V21 H3 Z"/><path d="M8.5 21 V13 H15.5 V21"/></svg><span>خرید محصول</span></h3>
      <ul class="buy-services"><li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 L20 6 V12 C20 17 16.5 20 12 21.5 C7.5 20 4 17 4 12 V6 Z"/><path d="M9 12 L11.2 14.3 L15.5 9.8"/></svg><span>ارسال توسط فروشگاه</span></li><li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 L20 6 V12 C20 17 16.5 20 12 21.5 C7.5 20 4 17 4 12 V6 Z"/><path d="M9 12 L11.2 14.3 L15.5 9.8"/></svg><span>ضمانت اصالت و سلامت فیزیکی کالا</span></li><li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 L20 6 V12 C20 17 16.5 20 12 21.5 C7.5 20 4 17 4 12 V6 Z"/><path d="M9 12 L11.2 14.3 L15.5 9.8"/></svg><span>ضمانت بازگشت کالا تا ۷ روز</span></li><li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 L20 6 V12 C20 17 16.5 20 12 21.5 C7.5 20 4 17 4 12 V6 Z"/><path d="M9 12 L11.2 14.3 L15.5 9.8"/></svg><span>گارانتی تعویض محصول</span></li></ul>
      <div class="buy-price"><?php echo price_label($LANG === 'en' ? (int)$product['price_usd'] : (int)$product['price'], $LANG); ?> <small>تومان</small></div>
      <div class="buy-row">
        <div class="qty-input">
          <button type="button" aria-label="minus">−</button>
          <input type="number" value="1" min="1" max="99" id="qty-input">
          <button type="button" aria-label="plus">+</button>
        </div>
        <button class="btn btn-dark" data-add="<?php echo (int)$product['id']; ?>" id="add-to-cart">افزودن به سبد خرید</button>
      </div>
      <div class="buy-help"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.6 13.4 L13.4 20.6 a2 2 0 0 1-2.8 0 L3 13 V3 H13 L20.6 10.6 a2 2 0 0 1 0 2.8 Z"/><circle cx="7.5" cy="7.5" r="1.4"/></svg><span>آیا قیمت مناسب‌تری سراغ دارید؟</span></div>
      <div class="return-note" style="margin-top:14px"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7 V12 L15 14"/></svg><span>لیست قیمت‌ها به صورت روزانه به‌روزرسانی می‌شود و قیمت نهایی هنگام ثبت سفارش محاسبه می‌گردد.</span></div>
    </aside>
  </div>

  <div class="tabs">
    <input type="radio" name="tab" id="tab-desc" checked>
    <input type="radio" name="tab" id="tab-info">
    <input type="radio" name="tab" id="tab-rev">
    <div class="tab-labels">
      <label for="tab-desc">توضیحات</label>
      <label for="tab-info">ویژگی‌ها</label>
      <label for="tab-rev">نظرات (<?php echo $LANG === 'fa' ? fa_num($revCount) : $revCount; ?>)</label>
    </div>
    <div class="tab-panel tp-desc"><?php foreach ($descParas as $dp): ?><p><?php echo e($dp); ?></p><?php endforeach; ?></div>
    <div class="tab-panel tp-info">
      <table><thead><tr><th>مشخصه</th><th>مقدار</th></tr></thead><tbody><?php foreach ($specs as $sp): ?><tr><th><?php echo e($sp[0]); ?></th><td><?php echo e($sp[1]); ?></td></tr><?php endforeach; ?></tbody></table>
    </div>
    <div class="tab-panel tp-rev"><?php if ($reviews): ?><?php foreach ($reviews as $rv): ?><div class="review-item"><div class="r-head"><b><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20 C5.5 16.5 8.5 15 12 15 s6.5 1.5 7.5 5"/></svg></b><span><?php echo e($rv['name']); ?> · <?php echo e(display_date(substr((string)$rv['created_at'], 0, 10), $LANG, 'long')); ?></span></div><div class="t-stars" style="margin:4px 0"><?php echo str_repeat('<svg class="ic ic--fill" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5 L14.9 8.7 21.5 9.5 16.6 14.1 17.9 20.7 12 17.4 6.1 20.7 7.4 14.1 2.5 9.5 9.1 8.7 Z"/></svg>', (int)$rv['rating']); ?></div><p><?php echo e($rv['body']); ?></p></div><?php endforeach; ?><?php else: ?><div class="review-item"><div class="r-head"><b><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20 C5.5 16.5 8.5 15 12 15 s6.5 1.5 7.5 5"/></svg></b><span>هنوز دیدگاهی برای این محصول ثبت نشده است. اولین نفری باشید که نظر خود را ثبت می‌کنید!</span></div></div><?php endif; ?>
    </div>
  </div>

  <section class="sec">
    <h2 class="sec-title"><svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg>محصولات مرتبط<svg class="leaf" viewBox="0 0 32 24" aria-hidden="true">
  <path d="M16 22 C16 14 10 8 2 8 c0 8 6 14 14 14 Z" fill="currentColor"/>
  <path d="M16 22 C16 14 22 8 30 8 c0 8-6 14-14 14 Z" fill="currentColor" opacity="0.55"/>
  <path d="M16 22 V9" stroke="currentColor" stroke-width="1.6" fill="none"/>
</svg></h2>
    <div class="p-grid p-grid--4" style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px"><?php foreach ($related as $rp): ?><?php echo card_product($rp, $LANG, $buy_label); ?><?php endforeach; ?></div>
  </section>
</div>




<?php require __DIR__ . '/includes/layout/footer-fa.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>
