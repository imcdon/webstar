<?php

declare(strict_types=1);

require_once __DIR__ . '/paths.php';
require_once __DIR__ . '/staging-gate.php';

$site_name = 'Rip Dip Fishing';
$site_domain = 'ripdipfishing.com';
$site_url = 'https://ripdipfishing.com';
$site_tagline = 'Lorem ipsum dolor sit amet';
$site_description = 'Rip Dip Fishing — Commerce Township, MI. Soft plastics.';
$company_name = 'Rip Dip Fishing';

$phone = '(248) 904-9289';
$phone_href = 'tel:+12489049289';
$email = 'hello@ripdipfishing.com';
$email_href = 'mailto:hello@ripdipfishing.com';
$contact_form_to = 'hello@ripdipfishing.com';
$mail_from = 'noreply@ripdipfishing.com';

$address = [
    'line1' => '',
    'city' => 'Commerce Township',
    'region' => 'MI',
    'postal_code' => '48382',
    'country' => 'US',
    'note' => 'Online store · Local pickup available',
];

$hours = [
    ['day' => 'Online', 'hours' => 'Open 24/7'],
    ['day' => 'Pickup', 'hours' => 'By appointment — Commerce Township, MI'],
];

$social = [
    'facebook' => '',
    'instagram' => '',
];

$ga4_measurement_id = '';
$gtm_container_id = '';

$product_slugs = [
    'jigging-minnow' => 'Jigging Minnow',
    'diamond-tail-worm' => 'Diamond Tail Worm',
    'ffs-bait' => 'FFS bait',
];

$nav_links = [
    'Jigging Minnow' => '/product/?slug=jigging-minnow',
    'Diamond Tail Worm' => '/product/?slug=diamond-tail-worm',
    'FFS bait' => '/product/?slug=ffs-bait',
    'About' => '/about/',
    'Dealerships' => '/dealerships/',
    'Pro staff' => '/pro-staff/',
    'FAQ' => '/faq/',
    'Contact' => '/contact/',
];

$footer_links = [
    'Cart' => '/cart/',
    'FAQ' => '/faq/',
    'Contact' => '/contact/',
    'About' => '/about/',
];

$retail_stores = [
    [
        'name' => 'Lakes Area Bait Shop',
        'location' => '2600 Benstein Rd, Wolverine Lake, MI 48390',
        'url' => 'https://www.lakesareabaitshop.com/',
    ],
    [
        'name' => 'Lorem Dealer Two',
        'location' => 'Lorem ipsum dolor sit amet',
        'url' => '#',
    ],
];

$shop_config_file = __DIR__ . '/shop-config.php';
if (!is_file($shop_config_file)) {
    $shop_config_file = __DIR__ . '/shop-config.example.php';
}
$shop_config_path = $shop_config_file;

$shopConfig = require dirname(__DIR__, 2) . '/shared/shop/bootstrap.php';

$host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
if (str_contains($host, 'localhost') || str_contains($host, '127.0.0.1')) {
    global $base_path;
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $site_url = $scheme . '://' . $host . ($base_path ?? '');
}

if (!class_exists('Helpers', false)) {
    class_alias(\Webstar\Shop\Helpers::class, 'Helpers');
}

$shopCatalog = \Webstar\Shop\Catalog::make($shopConfig);
if ($shopConfig->demoMode) {
    try {
        $prodCount = (int) \Webstar\Shop\Db::pdo()->query('SELECT COUNT(*) FROM products')->fetchColumn();
        if ($prodCount === 0) {
            $seedListings = \Webstar\Shop\SeedCatalog::load(dirname(__DIR__));
            $shopCatalog->seedFromArray($seedListings);
        }
    } catch (\Throwable $e) {
        // Leave catalog empty if storage is unavailable; product page will 404 cleanly.
    }
}
$shopCart = \Webstar\Shop\Cart::make($shopConfig);
$shopAccounts = \Webstar\Shop\Accounts::make($shopConfig);
$shopWishlist = \Webstar\Shop\Wishlist::make($shopConfig);
$shopAccount = $shopAccounts->current();
$cart_count = $shopCart->count();

require_once __DIR__ . '/product-media.php';
require_once __DIR__ . '/product-content.php';

if (!function_exists('product_image_url')) {
    /**
     * @param array<string,mixed> $product
     * @param array<string,mixed>|null $variation
     */
    function product_image_url(array $product, ?array $variation = null): string
    {
        $root = dirname(__DIR__);
        $candidates = [
            $variation['local_image'] ?? null,
            $variation['image_url'] ?? null,
            $product['local_image'] ?? null,
            $product['image_url'] ?? null,
        ];
        foreach ($candidates as $candidate) {
            $path = is_string($candidate) ? trim($candidate) : '';
            if ($path === '') {
                continue;
            }
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }
            if (is_file($root . '/' . ltrim(str_replace('\\', '/', $path), '/'))) {
                return url($path);
            }
        }
        return '';
    }
}
