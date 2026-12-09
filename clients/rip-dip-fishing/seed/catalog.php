<?php

declare(strict_types=1);

/**
 * Rip Dip Fishing — v1 catalog (three products only).
 * Consumed by: bin/seed-local.php, ../shared/shop/bin/seed-sandbox.php
 */

$colors = [
    'Natural',
    'Black',
    'Green Pumpkin',
    'Chartreuse',
];

return [
    [
        'key' => 'jigging-minnow',
        'name' => 'Jigging Minnow',
        'category' => 'Soft Plastics',
        'description' => '',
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
        'description' => '',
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
        'description' => '',
        'local_image' => null,
        'options' => [
            'Color' => $colors,
        ],
        'price_cents' => 625,
        'quantity' => 25,
        'sku_prefix' => 'RDF-FFS',
    ],
];
