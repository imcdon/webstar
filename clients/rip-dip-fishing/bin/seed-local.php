<?php

declare(strict_types=1);

/**
 * Seed SQLite from seed/catalog.php (no Square credentials required).
 * Usage: php bin/seed-local.php
 */

$root = dirname(__DIR__);
$shop_config_path = is_file($root . '/includes/shop-config.php')
    ? $root . '/includes/shop-config.php'
    : $root . '/includes/shop-config.example.php';

$shopConfig = require dirname($root) . '/shared/shop/bootstrap.php';

$listings = \Webstar\Shop\SeedCatalog::load($root);

$catalog = \Webstar\Shop\Catalog::make($shopConfig);
$n = $catalog->seedFromArray($listings);
echo "Seeded {$n} products into {$shopConfig->sqlitePath}\n";
