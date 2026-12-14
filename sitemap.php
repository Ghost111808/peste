<?php
/**
 * sitemap.php — نقشه سایت XML (صفحات، محصولات، مقالات، دسته‌ها)
 * XML sitemap: static pages (fa/en), products, posts, categories.
 * با .htaccess روی sitemap.xml سوار می‌شود / mapped to sitemap.xml via .htaccess
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';

header('Content-Type: application/xml; charset=utf-8');

$base = site_url();
$today = date('Y-m-d');

$urls = [];

// صفحات ثابت
$static = [
    ['index.php', 'index-en.php', '1.0', 'daily'],
    ['shop.php', 'shop-en.php', '0.9', 'daily'],
    ['blog.php', 'blog-en.php', '0.8', 'daily'],
    ['about.php', 'about-en.php', '0.6', 'monthly'],
    ['contact.php', 'contact-en.php', '0.6', 'monthly'],
];
foreach ($static as [$fa, $en, $pri, $freq]) {
    $urls[] = ['loc' => $base . '/' . $fa, 'lastmod' => $today, 'priority' => $pri, 'changefreq' => $freq];
    $urls[] = ['loc' => $base . '/' . $en, 'lastmod' => $today, 'priority' => $pri, 'changefreq' => $freq];
}

// محصولات
try {
    foreach (q_all('SELECT `slug`, `updated_at` FROM `' . T('products') . '` WHERE `status` = 1') as $p) {
        $lm = substr((string)($p['updated_at'] ?? $today), 0, 10);
        $urls[] = ['loc' => $base . '/product.php?p=' . rawurlencode($p['slug']), 'lastmod' => $lm, 'priority' => '0.8', 'changefreq' => 'weekly'];
        $urls[] = ['loc' => $base . '/product-en.php?p=' . rawurlencode($p['slug']), 'lastmod' => $lm, 'priority' => '0.8', 'changefreq' => 'weekly'];
    }
    // مقالات
    foreach (q_all('SELECT `slug`, `published_at` FROM `' . T('posts') . '` WHERE `status` = 1') as $po) {
        $lm = substr((string)$po['published_at'], 0, 10);
        $urls[] = ['loc' => $base . '/post.php?p=' . rawurlencode($po['slug']), 'lastmod' => $lm, 'priority' => '0.6', 'changefreq' => 'monthly'];
        $urls[] = ['loc' => $base . '/post-en.php?p=' . rawurlencode($po['slug']), 'lastmod' => $lm, 'priority' => '0.6', 'changefreq' => 'monthly'];
    }
    // دسته‌های مقالات
    foreach (q_all('SELECT `slug` FROM `' . T('post_categories') . '` WHERE `status` = 1') as $c) {
        $urls[] = ['loc' => $base . '/blog.php?cat=' . rawurlencode($c['slug']), 'lastmod' => $today, 'priority' => '0.5', 'changefreq' => 'weekly'];
        $urls[] = ['loc' => $base . '/blog-en.php?cat=' . rawurlencode($c['slug']), 'lastmod' => $today, 'priority' => '0.5', 'changefreq' => 'weekly'];
    }
} catch (Throwable $e) {
    // بدون دیتابیس فقط صفحات ثابت / static pages only
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . '</loc>' . "\n";
    echo '    <lastmod>' . $u['lastmod'] . '</lastmod>' . "\n";
    echo '    <changefreq>' . $u['changefreq'] . '</changefreq>' . "\n";
    echo '    <priority>' . $u['priority'] . '</priority>' . "\n";
    echo "  </url>\n";
}
echo '</urlset>' . "\n";
