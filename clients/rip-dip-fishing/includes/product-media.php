<?php

declare(strict_types=1);

/**
 * Six-slot product gallery: featured, cutout, angle, video, rigging, catch.
 * path null = black placeholder (preserve credits; no generated assets).
 *
 * @return list<array{slot:string,label:string,type:string,path:?string}>
 */
function ripdip_default_media_slots(): array
{
    return [
        ['slot' => 'featured', 'label' => 'Featured', 'type' => 'image', 'path' => null],
        ['slot' => 'cutout', 'label' => 'Cutout', 'type' => 'image', 'path' => null],
        ['slot' => 'angle', 'label' => 'Angle', 'type' => 'image', 'path' => null],
        ['slot' => 'video', 'label' => 'Video', 'type' => 'video', 'path' => null],
        ['slot' => 'rigging', 'label' => 'Rigging', 'type' => 'image', 'path' => null],
        ['slot' => 'catch', 'label' => 'Catch', 'type' => 'image', 'path' => null],
    ];
}

/**
 * @return array<string, list<array{slot:string,label:string,type:string,path:?string}>>
 */
function ripdip_product_media_map(): array
{
    static $map = null;
    if ($map !== null) {
        return $map;
    }

    $defaults = ripdip_default_media_slots();
    $map = [
        'jigging-minnow' => $defaults,
        'diamond-tail-worm' => $defaults,
        'ffs-bait' => $defaults,
    ];

    $overrideFile = dirname(__DIR__) . '/includes/product-media-overrides.php';
    if (is_file($overrideFile)) {
        $overrides = require $overrideFile;
        if (is_array($overrides)) {
            foreach ($overrides as $slug => $slots) {
                if (!is_array($slots)) {
                    continue;
                }
                $map[(string) $slug] = $slots;
            }
        }
    }

    return $map;
}

/**
 * @return list<array{slot:string,label:string,type:string,path:?string,src:string,ready:bool}>
 */
function ripdip_product_media(string $slug): array
{
    $root = dirname(__DIR__);
    $slots = ripdip_product_media_map()[$slug] ?? ripdip_default_media_slots();
    $out = [];
    foreach ($slots as $slot) {
        $path = isset($slot['path']) && is_string($slot['path']) ? trim($slot['path']) : '';
        $ready = false;
        $src = '';
        if ($path !== '') {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                $src = $path;
                $ready = true;
            } elseif (is_file($root . '/' . ltrim(str_replace('\\', '/', $path), '/'))) {
                $src = url($path);
                $ready = true;
            }
        }
        $out[] = [
            'slot' => (string) ($slot['slot'] ?? ''),
            'label' => (string) ($slot['label'] ?? ''),
            'type' => (string) ($slot['type'] ?? 'image'),
            'path' => $path !== '' ? $path : null,
            'src' => $src,
            'ready' => $ready,
        ];
    }

    return $out;
}
