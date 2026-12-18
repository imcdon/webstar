<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';
$config = webstar_config();
$pageTitle = $pageTitle ?? $config['business_name'];
$pageDescription = $pageDescription ?? 'Websites with Google Business Profile, Analytics, and Search Console setup for Metro Detroit small businesses.';
$canonicalPath = $canonicalPath ?? '';
$skipCanonical = !empty($skipCanonical);
$robotsMeta = $robotsMeta ?? '';
$canonicalUrl = $canonicalPath !== '' ? webstar_absolute_url($canonicalPath) : webstar_absolute_url('');
$ogImagePath = $ogImagePath ?? 'assets/images/og-default.webp';
$ogImageUrl = webstar_absolute_url($ogImagePath);
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="HFGBTaMM5j9LrSA3VpHdyX-6mFDYKF40Zx3Iy4VMFcw">
    <title><?php echo webstar_h($pageTitle); ?></title>
    <meta name="description" content="<?php echo webstar_h($pageDescription); ?>">
    <?php if ($robotsMeta !== '') : ?>
    <meta name="robots" content="<?php echo webstar_h($robotsMeta); ?>">
    <?php endif; ?>
    <?php if (!$skipCanonical) : ?>
    <link rel="canonical" href="<?php echo webstar_h($canonicalUrl); ?>">
    <?php endif; ?>
    <link rel="icon" href="<?php echo webstar_h(webstar_url('assets/images/favicon.png')); ?>" type="image/png">
    <meta property="og:title" content="<?php echo webstar_h($pageTitle); ?>">
    <meta property="og:description" content="<?php echo webstar_h($pageDescription); ?>">
    <meta property="og:type" content="website">
    <?php if (!$skipCanonical) : ?>
    <meta property="og:url" content="<?php echo webstar_h($canonicalUrl); ?>">
    <?php endif; ?>
    <meta property="og:site_name" content="<?php echo webstar_h($config['business_name']); ?>">
    <meta property="og:image" content="<?php echo webstar_h($ogImageUrl); ?>">
    <meta name="theme-color" content="#0a2f2c">
    <link rel="preload" as="font" href="<?php echo webstar_h(webstar_url('assets/fonts/google/barlow-condensed-800.woff2')); ?>" type="font/woff2" crossorigin>
    <link rel="preload" as="font" href="<?php echo webstar_h(webstar_url('assets/fonts/google/source-sans-3-latin.woff2')); ?>" type="font/woff2" crossorigin>
    <?php
    if (!empty($preloadImages) && is_array($preloadImages)) :
        foreach ($preloadImages as $preloadImage) :
            $preloadPath = trim((string) ($preloadImage['path'] ?? ''));
            $preloadSrcset = trim((string) ($preloadImage['srcset'] ?? ''));
            if ($preloadPath === '' && $preloadSrcset === '') {
                continue;
            }
            $preloadMedia = trim((string) ($preloadImage['media'] ?? ''));
            $preloadType = trim((string) ($preloadImage['type'] ?? ''));
            $preloadSizes = trim((string) ($preloadImage['sizes'] ?? ''));
            $preloadQuery = trim((string) ($preloadImage['query'] ?? ''));
            $preloadHref = $preloadPath !== ''
                ? webstar_url($preloadPath) . ($preloadQuery !== '' ? '?' . ltrim($preloadQuery, '?') : '')
                : '';
            ?>
    <link rel="preload" as="image"<?php echo $preloadHref !== '' ? ' href="' . webstar_h($preloadHref) . '"' : ''; ?><?php echo $preloadSrcset !== '' ? ' imagesrcset="' . webstar_h($preloadSrcset) . '"' : ''; ?><?php echo $preloadSizes !== '' ? ' imagesizes="' . webstar_h($preloadSizes) . '"' : ''; ?><?php echo $preloadType !== '' ? ' type="' . webstar_h($preloadType) . '"' : ''; ?><?php echo $preloadMedia !== '' ? ' media="' . webstar_h($preloadMedia) . '"' : ''; ?> fetchpriority="high">
            <?php
        endforeach;
    endif;
    ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo webstar_h($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo webstar_h($pageDescription); ?>">
    <meta name="twitter:image" content="<?php echo webstar_h($ogImageUrl); ?>">
    <?php
    $cssFile = 'library/styles.css';
    $cssAbs = __DIR__ . '/styles.css';
    $cssMinAbs = __DIR__ . '/styles.min.css';
    if (is_file($cssMinAbs) && (int) @filemtime($cssMinAbs) >= (int) @filemtime($cssAbs)) {
        $cssFile = 'library/styles.min.css';
        $cssAbs = $cssMinAbs;
    }
    ?>
    <link rel="stylesheet" href="<?php echo webstar_h(webstar_url($cssFile)); ?>?v=<?php echo (int) @filemtime($cssAbs); ?>">
    <?php if (!empty($extraHead)) : ?>
    <?php echo $extraHead; ?>
    <?php endif; ?>
    <?php
    $jsonLdOut = webstar_json_ld_script($jsonLd ?? null);
    if ($jsonLdOut !== '') :
        ?>
    <script type="application/ld+json"><?php echo $jsonLdOut; ?></script>
    <?php endif; ?>
    <?php
    $gtmId = trim((string) ($config['gtm_container_id'] ?? ''));
    if ($gtmId !== '') :
        ?>
    <!-- Google Tag Manager (deferred until load so analytics never competes with LCP) -->
    <script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
    (function(id){
        var loaded = false;
        function loadGtm(){
            if (loaded) return;
            loaded = true;
            var s = document.createElement('script');
            s.async = true;
            s.src = 'https://www.googletagmanager.com/gtm.js?id=' + id;
            document.head.appendChild(s);
        }
        if (document.readyState === 'complete') { loadGtm(); }
        else { window.addEventListener('load', loadGtm, { once: true }); }
    })('<?php echo webstar_h($gtmId); ?>');
    </script>
    <!-- End Google Tag Manager -->
    <?php endif; ?>
</head>
<body<?php
    $bodyClass = trim((string) ($bodyClass ?? ''));
    $presenceGate = trim((string) ($presenceGate ?? ''));
    $bodyAttrs = [];
    if ($bodyClass !== '') {
        $bodyAttrs[] = 'class="' . webstar_h($bodyClass) . '"';
    }
    if ($presenceGate !== '') {
        $bodyAttrs[] = 'data-presence-gate="' . webstar_h($presenceGate) . '"';
    }
    echo $bodyAttrs !== [] ? ' ' . implode(' ', $bodyAttrs) : '';
?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo webstar_h($config['gtm_container_id'] ?? ''); ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php if (empty($skipSiteHeader)) : ?>
<?php include __DIR__ . '/header.php'; ?>
<?php endif; ?>
<main<?php echo !empty($mainClass) ? ' class="' . webstar_h((string) $mainClass) . '"' : ''; ?>>

