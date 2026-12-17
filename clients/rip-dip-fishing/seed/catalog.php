<?php

declare(strict_types=1);

/**
 * Rip Dip Fishing — v1 catalog (three products only).
 * Consumed by: bin/seed-local.php, ../shared/shop/bin/seed-sandbox.php
 */

require_once dirname(__DIR__) . '/includes/product-content.php';

$colors = ripdip_all_chart_colors();

$loremJm = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.';

$loremDt = 'Vestibulum lacinia arcu eget nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur sodales ligula in libero. Sed dignissim lacinia nunc. Curabitur tortor. Pellentesque nibh. Aenean quam. In scelerisque sem at dolor. Maecenas mattis. Sed convallis tristique sem.';

$loremFfs = 'Nulla lectus. Donec et nisl at quam consectetur ultrices. Aenean et nisl a massa fringilla fermentum. Donec laoreet, nisi vel tincidunt fringilla, libero magna viverra lacus, sit amet egestas orci mi sit amet ipsum. Sed posuere quam at libero. Nam nisl. Nulla facilisi. Integer lacinia sollicitudin massa.';

return [
    [
        'key' => 'jigging-minnow',
        'name' => 'Jigging Minnow',
        'category' => 'Soft Plastics',
        'description' => $loremJm,
        'local_image' => null,
        'options' => [
            'Color' => $colors,
        ],
        'price_cents' => 625,
        'quantity' => 25,
        'sku_prefix' => 'RDF-JM',
    ],
    [
        'key' => 'diamond-tail-worm',
        'name' => 'Diamond Tail Worm',
        'category' => 'Soft Plastics',
        'description' => $loremDt,
        'local_image' => null,
        'options' => [
            'Color' => $colors,
        ],
        'price_cents' => 575,
        'quantity' => 25,
        'sku_prefix' => 'RDF-DT',
    ],
    [
        'key' => 'ffs-bait',
        'name' => 'FFS bait',
        'category' => 'Soft Plastics',
        'description' => $loremFfs,
        'local_image' => null,
        'options' => [
            'Color' => $colors,
        ],
        'price_cents' => 625,
        'quantity' => 25,
        'sku_prefix' => 'RDF-FFS',
    ],
];
