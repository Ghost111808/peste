<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'en'; $NAV = 'shop';
$LANG_SWITCH = ['fa' => 'shop.php', 'en' => 'shop-en.php'];

$q = req_str($_GET, 'q', 100);
$selCats = [];
if (!empty($_GET['cat']) && is_array($_GET['cat'])) {
    foreach ($_GET['cat'] as $sc) {
        if (is_string($sc) && preg_match('/^[a-z0-9\-]{1,40}$/', $sc)) {
            $selCats[] = $sc;
        }
    }
}
$sortMap = ['default', 'popular', 'newest', 'cheap', 'expensive'];
$sort = in_array($_GET['sort'] ?? '', $sortMap, true) ? $_GET['sort'] : 'default';
$page = max(1, req_int($_GET, 'page', 1));
$shop = shop_products(['q' => $q, 'cats' => $selCats, 'sort' => $sort], $page, 12, $LANG);

// آدرس صفحه‌بندی با حفظ فیلترها
$qb = http_build_query(array_filter(['q' => $q, 'sort' => $sort]));
$fmtBase = 'shop-en.php?';
$params = [];
if ($qb !== '') $params[] = $qb;
foreach ($selCats as $sc) $params[] = 'cat[]=' . rawurlencode($sc);
$fmtBase .= $params ? implode('&', $params) . '&page=%d' : 'page=%d';
$shop_pagination_html = pagination_html($shop['page'], $shop['pages'], $fmtBase, $LANG);

$cats = categories_all();
foreach ($cats as &$cr) { $cr['name'] = $LANG === 'en' ? $cr['name_en'] : $cr['name_fa']; }
unset($cr);
$footer_cats = footer_categories($LANG);
$buy_label = $LANG === 'fa' ? 'سبد خرید' : 'Shopping Cart';
$filtered = $q !== '' || $selCats || $sort !== 'default';
$SEO = [
    'title' => $LANG === 'en' ? s('seo_title_shop_en', 'Shop | Iranian Pistachio Store') : s('seo_title_shop_fa', 'فروشگاه | فروشگاه پسته ایرانی'),
    'desc'  => $LANG === 'en' ? s('seo_desc_shop_en', 'Browse all Iranian pistachio products: bulk, packaged, kernels and Gaz.') : s('seo_desc_shop_fa', 'مشاهده همه محصولات فروشگاه پسته ایرانی: پسته فله، بسته‌بندی، مغز پسته و گز با بهترین قیمت.'),
    'path'  => 'shop-en.php' . ($page > 1 ? '?page=' . $shop['page'] : ''),
    'fa_path' => 'shop.php',
    'en_path' => 'shop-en.php',
    'noindex' => $filtered,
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

<div class="container"><div class="shop-layout">
  <aside class="shop-side"><form class="side-widget" method="get" action="shop-en.php">
  <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21 L16.5 16.5"/></svg><span>Search</span></h4>
  <div class="side-search"><input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Search products..."><button type="submit" aria-label="search"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21 L16.5 16.5"/></svg></button></div>
  <h4 style="margin-top:18px"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9.5 L12 3 L21 9.5 V21 H3 Z"/><path d="M8.5 21 V13 H15.5 V21"/></svg><span>Categories</span></h4>
  <ul class="cat-list"><?php foreach ($cats as $c): ?><li><label><input type="checkbox" name="cat[]" value="<?php echo e($c['slug']); ?>"<?php echo in_array($c['slug'], $selCats, true) ? ' checked' : ''; ?>><?php echo e($c['name']); ?></label></li><?php endforeach; ?></ul>
  <h4><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="9" r="5.5"/><path d="M8.8 13.5 L7 21 l5-2.8 L17 21 l-1.8-7.5"/></svg><span>Brands</span></h4>
  <div class="brand-tags"><span>David Yurman</span><span>Gaz Kermani</span><span>Miscellaneous</span><span>Royal</span><span>Tiffany</span><span>Zarbar Talebi</span></div>
  <a class="more-brands" href="#">Show all brands +</a>
  <button class="btn btn-dark">Apply Filters</button>
</form></aside>
  <div class="shop-main">
    <form class="shop-head" method="get" action="shop-en.php"><?php foreach ($selCats as $sc): ?><input type="hidden" name="cat[]" value="<?php echo e($sc); ?>"><?php endforeach; ?><input type="hidden" name="q" value="<?php echo e($q); ?>"><h1>Shop</h1><select name="sort"><option value="default"<?php echo $sort === 'default' ? ' selected' : ''; ?>>Default</option><option value="popular"<?php echo $sort === 'popular' ? ' selected' : ''; ?>>Most popular</option><option value="newest"<?php echo $sort === 'newest' ? ' selected' : ''; ?>>Newest</option><option value="cheap"<?php echo $sort === 'cheap' ? ' selected' : ''; ?>>Price: low to high</option><option value="expensive"<?php echo $sort === 'expensive' ? ' selected' : ''; ?>>Price: high to low</option></select><noscript><button class="btn btn-dark" type="submit">Go</button></noscript></form>
    <div class="p-grid p-grid--3"><?php if ($shop['rows']): foreach ($shop['rows'] as $p): ?><?php echo card_product($p, $LANG, $buy_label); ?><?php endforeach; ?><?php else: ?><div class="shop-empty"><?php echo e('No products matched your search.'); ?></div><?php endif; ?></div>
    <?php echo $shop_pagination_html; ?>
  </div>
</div>
</div>

<?php require __DIR__ . '/includes/layout/footer-en.php'; ?><script src="js/main.js?v=12" defer></script>
</body>
</html>
