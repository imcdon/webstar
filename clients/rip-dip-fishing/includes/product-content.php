<?php

declare(strict_types=1);

/**
 * Rip Dip Fishing — product color charts and below-the-fold story sections.
 *
 * Update ripdip_color_charts() once final color names per chart are confirmed,
 * then re-seed local SQLite via `php bin/seed-local.php`.
 */

/**
 * Four color charts shown under "Pick your color".
 *
 * @return list<array{key:string,label:string,colors:list<string>}>
 */
function ripdip_color_charts(): array
{
    return [
        [
            'key' => 'classic',
            'label' => 'Classic Colors',
            'colors' => [
                'Black',
                'Chartreuse',
            ],
        ],
        [
            'key' => 'naturals',
            'label' => 'Naturals',
            'colors' => [
                'Natural',
                'Green Pumpkin',
            ],
        ],
        [
            'key' => 'walleye-killers',
            'label' => 'Walleye Killers',
            'colors' => [
                'Fire Tiger',
                'Purple Pearl',
            ],
        ],
        [
            'key' => 'exclusives',
            'label' => 'Exclusives',
            'colors' => [
                'Rip Dip Special',
                'Detroit River Gold',
            ],
        ],
    ];
}

/**
 * Flat deduplicated list of all chart colors (consumed by seed/catalog.php).
 *
 * @return list<string>
 */
function ripdip_all_chart_colors(): array
{
    $all = [];
    $seen = [];
    foreach (ripdip_color_charts() as $chart) {
        foreach ($chart['colors'] as $color) {
            $k = strtolower(trim($color));
            if ($k === '' || isset($seen[$k])) {
                continue;
            }
            $seen[$k] = true;
            $all[] = $color;
        }
    }
    return $all;
}

/**
 * Group a product's available Color option values into the 4 color charts.
 * Any catalog color not yet listed in ripdip_color_charts() is appended to
 * Classic Colors so synced Square items are always selectable.
 *
 * @param list<string> $availableColors
 * @return list<array{key:string,label:string,values:list<string>}>
 */
function ripdip_group_product_colors(array $availableColors): array
{
    $byLower = [];
    foreach ($availableColors as $val) {
        $trimmed = trim((string) $val);
        if ($trimmed === '') {
            continue;
        }
        $byLower[strtolower($trimmed)] = $trimmed;
    }

    $used = [];
    $grouped = [];
    foreach (ripdip_color_charts() as $chart) {
        $values = [];
        foreach ($chart['colors'] as $color) {
            $k = strtolower(trim($color));
            if (isset($byLower[$k])) {
                $values[] = $byLower[$k];
                $used[$k] = true;
            }
        }
        $grouped[] = [
            'key' => $chart['key'],
            'label' => $chart['label'],
            'values' => $values,
        ];
    }

    // Append any unmapped catalog colors to the first chart so nothing disappears.
    foreach ($byLower as $k => $original) {
        if (!isset($used[$k]) && isset($grouped[0])) {
            $grouped[0]['values'][] = $original;
        }
    }

    return $grouped;
}

/**
 * Below-the-fold story sections (each with an image slot) for a product slug.
 *
 * @return list<array{
 *   key:string,
 *   heading:string,
 *   paragraphs:list<string>,
 *   image_src:string,
 *   image_ready:bool,
 *   image_alt:string,
 *   image_label:string
 * }>
 */
function ripdip_product_sections(string $slug, string $catalogDescription = ''): array
{
    $descText = trim($catalogDescription);

    $defaults = [
        'description' => [
            'heading' => 'Product Description',
            'paragraphs' => [
                $descText !== ''
                    ? $descText
                    : 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Built for Great Lakes anglers who demand durability and consistent action.',
            ],
            'image' => "assets/img/products/{$slug}/section-description.webp",
            'image_alt' => 'Product close-up',
            'image_label' => 'Product photo',
        ],
        'scent' => [
            'heading' => 'Attractant-Infused Scent',
            'paragraphs' => [
                'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Every Rip Dip plastic is infused with our signature attractant blend so fish hold on longer through every tap and drift.',
                'Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Scent stays locked into the body rather than washing off after the first few casts.',
            ],
            'image' => "assets/img/products/{$slug}/section-scent.webp",
            'image_alt' => 'Attractant-infused soft plastic detail',
            'image_label' => 'Scent photo',
        ],
        'colors' => [
            'heading' => 'Colors Built for Any Water',
            'paragraphs' => [
                'From gin-clear flats to stained river current, our four color charts—Classic Colors, Naturals, Walleye Killers, and Exclusives—cover every clarity and light condition.',
                'Need something specific for your home water? Reach out through our custom order request and we can pour a match for your bite.',
            ],
            'image' => "assets/img/products/{$slug}/section-colors.webp",
            'image_alt' => 'Color lineup assortment',
            'image_label' => 'Colors photo',
        ],
        'action' => [
            'heading' => 'Action & How to Fish It',
            'paragraphs' => [
                'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Rig straight on your preferred jig head or presentation and work it with crisp snaps or a controlled dead-stick.',
                'Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; adjust weight to stay vertical in current and let the tail do the work.',
            ],
            'image' => "assets/img/products/{$slug}/section-action.webp",
            'image_alt' => 'Rigged bait and fishing action',
            'image_label' => 'Action & rigging photo',
        ],
    ];

    $perProduct = [
        'jigging-minnow' => [
            'action' => [
                'heading' => 'Action & How to Fish It',
                'paragraphs' => [
                    'Vertical jig the Jigging Minnow tight to bottom in river current or snap-jig it over breaks. The darting profile and supple tail trigger reaction strikes on the fall.',
                    'Pair with a 3/8 to 1 oz jig head depending on drift speed, keeping contact with bottom and pausing briefly after each lift.',
                ],
            ],
        ],
        'diamond-tail-worm' => [
            'action' => [
                'heading' => 'Action & How to Fish It',
                'paragraphs' => [
                    'The Diamond Tail Worm shines when pitched, dragged, or drifted slowly through high-pressure water. Even the slightest current sets the diamond tail pulsing.',
                    'Rig it on a round-head or stand-up jig and let it glide just off bottom—subtle rod twitches are all it takes to draw bites.',
                ],
            ],
        ],
        'ffs-bait' => [
            'action' => [
                'heading' => 'Action & How to Fish It',
                'paragraphs' => [
                    'Designed for forward-facing sonar presentations, the FFS bait tracks cleanly on screen and hovers naturally in the strike zone when shaken or moping.',
                    'Match your jig head weight to target depth, cast past suspended fish, and keep a steady, subtle shimmy as you bring it over their nose.',
                ],
            ],
        ],
    ];

    $overrides = $perProduct[$slug] ?? [];
    $root = dirname(__DIR__);
    $out = [];

    foreach ($defaults as $key => $section) {
        if (isset($overrides[$key]) && is_array($overrides[$key])) {
            $section = array_merge($section, $overrides[$key]);
        }

        $imgRel = isset($section['image']) && is_string($section['image']) ? trim($section['image']) : '';
        $imgSrc = '';
        $imgReady = false;
        if ($imgRel !== '') {
            if (str_starts_with($imgRel, 'http://') || str_starts_with($imgRel, 'https://')) {
                $imgSrc = $imgRel;
                $imgReady = true;
            } elseif (is_file($root . '/' . ltrim(str_replace('\\', '/', $imgRel), '/'))) {
                $imgSrc = url($imgRel);
                $imgReady = true;
            }
        }

        $out[] = [
            'key' => $key,
            'heading' => (string) ($section['heading'] ?? ''),
            'paragraphs' => array_values(array_filter(
                (array) ($section['paragraphs'] ?? []),
                static fn ($p): bool => is_string($p) && trim($p) !== ''
            )),
            'image_src' => $imgSrc,
            'image_ready' => $imgReady,
            'image_alt' => (string) ($section['image_alt'] ?? ''),
            'image_label' => (string) ($section['image_label'] ?? 'Photo'),
        ];
    }

    return $out;
}
