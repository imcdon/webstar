<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
$slug = trim((string) ($_GET['slug'] ?? ''));
$map = [
    'simple-website' => 'base-website',
    'business-website' => 'base-website',
    'business-growth-website' => 'base-website',
    'get-me-on-google' => 'local-seo',
];
$target = $map[$slug] ?? $slug;
if (webstar_service_by_slug($target) !== null) {
    header('Location: ' . webstar_service_url($target), true, 301);
    exit;
}
http_response_code(404);
include __DIR__ . '/404.php';