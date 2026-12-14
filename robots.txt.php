<?php
/**
 * robots.txt.php — robots.txt داینامیک با آدرس مطلق نقشه سایت
 * Dynamic robots.txt with absolute sitemap URL (served via .htaccess rewrite).
 */
require_once __DIR__ . '/includes/bootstrap.php';
header('Content-Type: text/plain; charset=utf-8');

echo 'User-agent: *' . PHP_EOL;
echo 'Allow: /' . PHP_EOL;
echo 'Disallow: /admin/' . PHP_EOL;
echo 'Disallow: /includes/' . PHP_EOL;
echo 'Disallow: /storage/' . PHP_EOL;
echo 'Disallow: /install/' . PHP_EOL;
echo 'Disallow: /cart.php' . PHP_EOL;
echo 'Disallow: /cart-en.php' . PHP_EOL;
echo 'Disallow: /checkout.php' . PHP_EOL;
echo 'Disallow: /checkout-en.php' . PHP_EOL;
echo 'Disallow: /dashboard.php' . PHP_EOL;
echo 'Disallow: /account.php' . PHP_EOL;
echo 'Disallow: /account-en.php' . PHP_EOL;
echo 'Disallow: /forgot-password.php' . PHP_EOL;
echo 'Disallow: /forgot-password-en.php' . PHP_EOL;
echo 'Disallow: /*?*sort=' . PHP_EOL;
echo 'Disallow: /*?*q=' . PHP_EOL;
echo PHP_EOL;
echo 'Sitemap: ' . site_url() . '/sitemap.xml' . PHP_EOL;
