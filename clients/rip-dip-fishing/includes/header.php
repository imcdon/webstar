<?php

declare(strict_types=1);

$page_title = $page_title ?? $site_name;
$page_description = $page_description ?? $site_description;
$body_class = $body_class ?? '';
$canonical_path = $canonical_path ?? current_path();
$canonical_url = absolute_url(ltrim($canonical_path === '/' ? '' : $canonical_path, '/'));
$og_image = $og_image ?? absolute_url('assets/img/rip-dip-fishing.png');
$og_type = $og_type ?? 'website';
$meta_robots = $meta_robots ?? null;
$json_ld = $json_ld ?? [];

$path_now = current_path();
if ($meta_robots === null && (str_starts_with($path_now, '/admin') || str_contains($path_now, '/admin/'))) {
    $meta_robots = 'noindex, nofollow';
}

$staging_banner = __DIR__ . '/partials/webstar-staging-banner.php';
$hostNow = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$show_staging_banner = str_contains($hostNow, 'webstarbusinessservices.com');
$gtm_container_id = trim((string) ($gtm_container_id ?? ''));

$nav_items = [];
foreach ($nav_links as $label => $href) {
    $hrefPath = parse_url($href, PHP_URL_PATH) ?: $href;
    $isCurrent = $hrefPath !== '/' && (
        str_starts_with($path_now, rtrim((string) $hrefPath, '/'))
        || (str_contains($href, 'slug=') && str_contains($path_now, '/product') && str_contains((string) ($_SERVER['QUERY_STRING'] ?? ''), (string) parse_url($href, PHP_URL_QUERY)))
    );
    $nav_items[] = [
        'label' => $label,
        'href' => $href,
        'current' => $isCurrent,
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php if ($gtm_container_id !== ''): ?>
    <script async src="https://www.googletagmanager.com/gtm.js?id=<?= Helpers::e($gtm_container_id) ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
    </script>
    <?php endif; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= Helpers::e($page_description) ?>">
    <?php if ($meta_robots): ?>
        <meta name="robots" content="<?= Helpers::e($meta_robots) ?>">
    <?php endif; ?>
    <title><?= Helpers::e($page_title) ?></title>
    <link rel="canonical" href="<?= Helpers::e($canonical_url) ?>">
    <meta property="og:site_name" content="<?= Helpers::e($site_name) ?>">
    <meta property="og:title" content="<?= Helpers::e($page_title) ?>">
    <meta property="og:description" content="<?= Helpers::e($page_description) ?>">
    <meta property="og:url" content="<?= Helpers::e($canonical_url) ?>">
    <meta property="og:type" content="<?= Helpers::e($og_type) ?>">
    <meta property="og:image" content="<?= Helpers::e($og_image) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="<?= Helpers::e(url('assets/img/rip-dip-fishing.png')) ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?= Helpers::e(url('assets/img/rip-dip-fishing.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Agdasima:wght@700&family=Source+Sans+3:wght@400;600&family=Spectral:wght@600;700&display=swap" rel="stylesheet">
    <?php
    $main_css_path = dirname(__DIR__) . '/assets/css/main.css';
    $main_css_v = is_file($main_css_path) ? (string) filemtime($main_css_path) : '1';
    ?>
    <link rel="stylesheet" href="<?= Helpers::e(url('../shared/shop/assets/shop.css')) ?>">
    <link rel="stylesheet" href="<?= Helpers::e(url('assets/css/main.css')) ?>?v=<?= Helpers::e($main_css_v) ?>">
    <?php foreach ((array) $json_ld as $block): ?>
        <?= Helpers::jsonLd($block) ?>
    <?php endforeach; ?>
    <?= $extra_head ?? '' ?>
</head>
<body class="<?= Helpers::e($body_class) ?>"<?= !empty($body_attrs) ? ' ' . $body_attrs : '' ?>>
<?php if ($gtm_container_id !== ''): ?>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= Helpers::e($gtm_container_id) ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>
<?php if ($show_staging_banner && is_file($staging_banner)) { require $staging_banner; } ?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" data-site-header>
    <div class="header-shell">
        <?php
        $nav_banner_path = dirname(__DIR__) . '/assets/img/new-rip-dip-banner.png';
        $nav_banner_v = is_file($nav_banner_path) ? (string) filemtime($nav_banner_path) : '1';
        ?>
        <img
            class="nav-banner"
            src="<?= Helpers::e(url('assets/img/new-rip-dip-banner.png') . '?v=' . $nav_banner_v) ?>"
            alt=""
            width="1366"
            height="432"
            decoding="async"
            fetchpriority="high"
        >
        <a class="brand brand--hotspot" href="<?= Helpers::e(url()) ?>" aria-label="Rip Dip Fishing home"></a>

        <div class="header-rail header-rail--right">
            <div class="header-actions">
                <a class="cart-link" href="<?= Helpers::e(url('cart/')) ?>" aria-label="Cart<?= $cart_count > 0 ? ', ' . (int) $cart_count . ' items' : '' ?>">
                    <span class="cart-link-halo" aria-hidden="true"></span>
                    <svg class="cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.2 14h9.9c.75 0 1.41-.41 1.75-1.03l3.3-5.98A1 1 0 0 0 21.3 5H5.21L4.27 2.55A1 1 0 0 0 3.35 2H1v2h1.7l3.6 7.59-1.35 2.44A2 2 0 0 0 6.8 16H20v-2H7.2l1.1-2z"/>
                    </svg>
                    <span class="cart-badge" data-cart-count><?= (int) $cart_count ?></span>
                </a>
                <button
                    type="button"
                    class="nav-toggle"
                    aria-expanded="false"
                    aria-controls="site-nav"
                    aria-label="Open menu"
                    data-nav-toggle
                >
                    <span class="nav-toggle-halo" aria-hidden="true"></span>
                    <span class="nav-toggle-bars" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>

    <div class="nav-backdrop" data-nav-backdrop hidden></div>
    <div id="site-nav" class="nav-panel" data-nav hidden>
        <div class="nav-panel-inner">
            <div class="nav-panel-top">
                <p class="nav-panel-label">Menu</p>
                <button type="button" class="nav-panel-close" data-nav-close aria-label="Close menu">&times;</button>
            </div>
            <nav class="site-nav site-nav--panel" aria-label="Site">
                <?php foreach ($nav_items as $item): ?>
                    <a href="<?= Helpers::e(url(ltrim($item['href'], '/'))) ?>"<?= $item['current'] ? ' aria-current="page"' : '' ?>><?= Helpers::e($item['label']) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>
</header>
<main id="main">
