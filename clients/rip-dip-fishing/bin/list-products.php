<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$shop_config_path = is_file($root . '/includes/shop-config.php')
    ? $root . '/includes/shop-config.php'
    : $root . '/includes/shop-config.example.php';

$shopConfig = require dirname($root) . '/shared/shop/bootstrap.php';
$catalog = \Webstar\Shop\Catalog::make($shopConfig);

foreach (['jigging-minnow', 'diamond-tail-worm', 'ffs-bait'] as $slug) {
    $p = $catalog->getBySlug($slug);
    if ($p === null) {
        echo $slug . " | MISSING\n";
        continue;
    }
    echo $slug . ' | ' . $p['name'] . ' | vars=' . count($p['variations'] ?? []) . PHP_EOL;
}
