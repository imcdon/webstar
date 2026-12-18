<?php

declare(strict_types=1);

// Top-level function declarations are registered when the file is included even after
// an early return — wrap so a double require cannot fatally redeclare.
if (!function_exists('webstar_config')) {

require_once __DIR__ . '/seo-global.php';

function webstar_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/site-config.php';
    }

    return $config;
}

function webstar_h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function webstar_phone_display(): string
{
    return trim((string) (webstar_config()['phone_display'] ?? ''));
}

/** E.164 telephone for schema.org (e.g. +12485643663). */
function webstar_phone_e164(): string
{
    $digits = preg_replace('/\D+/', '', (string) (webstar_config()['phone_tel'] ?? '')) ?? '';
    if ($digits === '') {
        $digits = preg_replace('/\D+/', '', webstar_phone_display()) ?? '';
    }
    if ($digits === '') {
        return '';
    }
    if (strlen($digits) === 10) {
        $digits = '1' . $digits;
    }

    return '+' . $digits;
}

function webstar_phone_href(): string
{
    $e164 = webstar_phone_e164();

    return $e164 !== '' ? 'tel:' . $e164 : '';
}

/**
 * Site root URL path (strips /portal or /library when the current script lives there).
 */
function webstar_base_path(): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $dir = dirname($script);
    if ($dir === '/' || $dir === '.') {
        return '';
    }
    $dir = rtrim($dir, '/');
    if (preg_match('#/(portal|library|weddings)$#', $dir)) {
        $dir = dirname($dir);
        if ($dir === '/' || $dir === '\\' || $dir === '.') {
            return '';
        }
    }
    // Nested under /weddings/... (e.g. demos)
    if (preg_match('#/weddings(/|$)#', $dir)) {
        $dir = preg_replace('#/weddings(/.*)?$#', '', $dir) ?? '';
        if ($dir === '/' || $dir === '\\' || $dir === '.' || $dir === '') {
            return '';
        }
    }

    return rtrim(str_replace('\\', '/', $dir), '/');
}

function webstar_url(string $path = ''): string
{
    $base = webstar_base_path();
    $fragment = '';
    $hashPos = strpos($path, '#');
    if ($hashPos !== false) {
        $fragment = substr($path, $hashPos);
        $path = substr($path, 0, $hashPos);
    }

    $path = ltrim($path, '/');
    $path = webstar_clean_path($path);

    if ($path === '') {
        $url = $base === '' ? '/' : $base . '/';
    } else {
        $url = ($base === '' ? '' : $base) . '/' . $path;
    }

    return $url . $fragment;
}

/**
 * Map legacy PHP / query paths to clean public paths.
 */
function webstar_clean_path(string $path): string
{
    if ($path === '' || $path === 'index.php') {
        return '';
    }

    $query = '';
    $qPos = strpos($path, '?');
    if ($qPos !== false) {
        $query = substr($path, $qPos + 1);
        $path = substr($path, 0, $qPos);
    }

    $static = [
        'packages.php' => 'services/',
        'services.php' => 'services/',
        'examples.php' => 'examples/',
        'about.php' => 'about/',
        'contact.php' => 'contact/',
        'book.php' => 'book/',
        'intake.php' => 'intake/',
        'privacy.php' => 'privacy/',
        'terms.php' => 'terms/',
        'plans.php' => 'plans/',
        'process.php' => 'process/',
        'accessibility.php' => 'accessibility/',
        'service-areas.php' => 'service-areas/',
        'industries.php' => 'industries/',
        'resources.php' => 'resources/',
        'reviews.php' => 'reviews/',
    ];
    if (isset($static[$path])) {
        return $static[$path];
    }

    if ($path === 'package.php' || $path === 'service.php') {
        parse_str($query, $params);
        $slug = trim((string) ($params['slug'] ?? ''));
        if ($slug !== '') {
            return 'services/' . rawurlencode($slug) . '/';
        }

        return 'services/';
    }

    if ($path === 'landing.php') {
        parse_str($query, $params);
        $slug = trim((string) ($params['slug'] ?? ''));
        if ($slug !== '') {
            return rawurlencode($slug) . '/';
        }

        return '';
    }

    return $path . ($query !== '' ? '?' . $query : '');
}

function webstar_package_url(string $slug, string $fragment = ''): string
{
    $mapped = match ($slug) {
        'simple-website', 'business-website', 'business-growth-website', 'business-website-marketing', 'custom-growth' => 'base-website',
        'get-me-on-google' => 'local-seo',
        default => $slug,
    };
    if ($mapped === 'webstar-hosting') {
        $url = webstar_url('plans.php');

        return $fragment !== '' ? $url . '#' . ltrim($fragment, '#') : $url;
    }

    return webstar_service_url($mapped, $fragment);
}

function webstar_services(): array
{
    static $services = null;
    if ($services === null) {
        $services = require __DIR__ . '/services-data.php';
    }

    return $services;
}

function webstar_service_by_slug(string $slug): ?array
{
    $services = webstar_services();

    return $services[$slug] ?? null;
}

function webstar_service_url(string $slug, string $fragment = ''): string
{
    $url = webstar_url('services/' . rawurlencode($slug) . '/');
    if ($fragment !== '') {
        $url .= '#' . ltrim($fragment, '#');
    }

    return $url;
}

function webstar_absolute_url(string $path = ''): string
{
    // On production, always emit the public www HTTPS canonical — not the
    // request host/scheme (Caddy/BitNinja proxies can otherwise advertise http
    // or a non-www host and confuse Search Console URL Inspection).
    if (!webstar_is_local_host()) {
        return webstar_production_site_url($path);
    }

    $config = webstar_config();
    $host = (string) ($_SERVER['HTTP_HOST'] ?? $config['domain']);
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';

    return $scheme . '://' . $host . webstar_url($path);
}

function webstar_is_local_host(): bool
{
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));

    return str_contains($host, 'localhost')
        || str_starts_with($host, '127.0.0.1')
        || str_ends_with($host, '.local');
}

function webstar_packages(): array
{
    static $packages = null;
    if ($packages === null) {
        $packages = require __DIR__ . '/packages-data.php';
    }

    return $packages;
}

function webstar_package_by_slug(string $slug): ?array
{
    $packages = webstar_packages();

    return $packages[$slug] ?? null;
}

/**
 * Ordered feature keys => human labels for the comparison matrix.
 *
 * @return array<string, string>
 */
function webstar_feature_labels(): array
{
    return [
        'pages' => 'Website pages',
        'contact_form' => 'Contact form',
        'call_book_buttons' => 'Call / book now buttons',
        'booking_integration' => 'Calendar / booking integration',
        'custom_design' => 'Custom design & content',
        'google_business_profile' => 'Google Business Profile setup',
        'google_analytics' => 'Google Analytics 4 & call/form tracking',
        'google_search_console' => 'Google Search Console',
        'flyers' => 'Custom flyers',
        'business_card' => 'Business card',
        'letterhead' => 'Custom letterhead',
        'email_signature' => 'Email signature',
        'custom_functionality' => 'Custom functionality',
        'third_party_integrations' => 'Third-party integrations',
    ];
}

/**
 * Webstar Hosting tiers (monthly).
 *
 * @return array{hosting: array<string, array>}
 */
function webstar_plans(): array
{
    static $plans = null;
    if ($plans === null) {
        $plans = require __DIR__ . '/plans-data.php';
    }

    return $plans;
}

function webstar_hosting_plans(): array
{
    return webstar_plans()['hosting'] ?? [];
}

/** @deprecated Use webstar_hosting_plans() */
function webstar_care_plans(): array
{
    $hosting = webstar_hosting_plans();

    return isset($hosting['base']) ? ['care' => $hosting['base']] : [];
}

/** @deprecated WaaS retired — returns empty structure for legacy includes */
function webstar_waas(): array
{
    return [
        'slug' => '',
        'title' => '',
        'price' => '',
        'period' => '',
        'minimum_term' => '',
        'meta_description' => '',
        'summary' => '',
        'includes' => [],
        'ideal_for' => '',
        'faq' => [],
    ];
}

/**
 * Resolve an intake slug to a service line or hosting tier.
 */
function webstar_offer_by_slug(string $slug): ?array
{
    $service = webstar_service_by_slug($slug);
    if ($service !== null) {
        return $service;
    }
    foreach (webstar_hosting_plans() as $plan) {
        if (($plan['slug'] ?? '') === $slug) {
            return $plan;
        }
    }
    $package = webstar_package_by_slug($slug);
    if ($package !== null) {
        return $package;
    }

    return null;
}

function webstar_seo_pages(): array
{
    static $pages = null;
    if ($pages === null) {
        $pages = array_merge(
            require __DIR__ . '/seo-pages-data.php',
            require __DIR__ . '/seo-pages-batch.php'
        );
    }

    return $pages;
}

/**
 * @return list<array<string, mixed>>
 */
function webstar_seo_by_type(string $type): array
{
    $out = [];
    foreach (webstar_seo_pages() as $page) {
        if (($page['type'] ?? '') === $type) {
            $out[] = $page;
        }
    }

    return $out;
}

function webstar_seo_by_slug(string $slug): ?array
{
    foreach (webstar_seo_pages() as $page) {
        if (($page['slug'] ?? '') === $slug) {
            return $page;
        }
    }

    return null;
}

function webstar_seo_landing_url(string $slug): string
{
    return webstar_url(rawurlencode($slug) . '/');
}

/**
 * Clean public URL under the Weddings microsite.
 */
function webstar_weddings_url(string $path = ''): string
{
    $path = trim($path, '/');
    if ($path === '' || $path === 'index.php') {
        return webstar_url('weddings/');
    }
    if ($path === 'services.php' || $path === 'services') {
        return webstar_url('weddings/services/');
    }
    if ($path === 'examples.php' || $path === 'examples') {
        return webstar_url('weddings/examples/');
    }
    if (str_starts_with($path, 'demos/')) {
        return webstar_url('weddings/' . $path . (str_ends_with($path, '/') ? '' : '/'));
    }

    return webstar_url('weddings/' . $path);
}

/**
 * SEO landing links for footer (service areas vs industries).
 *
 * @return array{areas: list<array{label: string, href: string}>, industries: list<array{label: string, href: string}>}
 */
function webstar_seo_footer_links(int $limitPerGroup = 0): array
{
    $areas = [];
    $industries = [];

    foreach (webstar_seo_pages() as $page) {
        $slug = (string) ($page['slug'] ?? '');
        if ($slug === '') {
            continue;
        }
        $type = (string) ($page['type'] ?? 'region');
        if ($type === 'intent') {
            continue;
        }

        $label = (string) ($page['footer_label'] ?? $page['h1'] ?? $page['title'] ?? $slug);
        $label = preg_replace('/^Web Design Services for /', '', $label) ?? $label;

        $item = [
            'label' => $label,
            'href' => webstar_seo_landing_url($slug),
        ];

        if ($type === 'industry') {
            $industries[] = $item;
        } else {
            $areas[] = $item;
        }
    }

    $areasTotal = count($areas);
    $industriesTotal = count($industries);
    if ($limitPerGroup > 0) {
        if ($areasTotal > $limitPerGroup) {
            $areas = array_slice($areas, 0, $limitPerGroup);
        }
        if ($industriesTotal > $limitPerGroup) {
            $industries = array_slice($industries, 0, $limitPerGroup);
        }
    }

    return [
        'areas' => $areas,
        'industries' => $industries,
        'areas_total' => $areasTotal,
        'industries_total' => $industriesTotal,
    ];
}

/**
 * @return list<array{title:string,url:string,type:string,thumbnail:string,description:string}>
 */
function webstar_examples(): array
{
    static $examples = null;
    if ($examples === null) {
        $examples = require __DIR__ . '/examples-data.php';
    }

    return $examples;
}

function webstar_articles(): array
{
    static $articles = null;
    if ($articles === null) {
        $articles = require __DIR__ . '/articles-data.php';
    }

    return $articles;
}

function webstar_article_by_slug(string $slug): ?array
{
    foreach (webstar_articles() as $article) {
        if (($article['slug'] ?? '') === $slug) {
            return $article;
        }
    }

    return null;
}

function webstar_article_url(string $slug): string
{
    return webstar_url('resources/' . rawurlencode($slug) . '/');
}

/**
 * Prefer a sibling .webp when it exists on disk (JPEG/PNG stay as fallback).
 */
function webstar_webp_sibling(string $path): string
{
    $path = ltrim(str_replace('\\', '/', $path), '/');
    $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path) ?? $path;
    if ($webp === $path) {
        return '';
    }
    $abs = dirname(__DIR__) . '/' . $webp;
    return is_readable($abs) ? $webp : '';
}

/**
 * Render <picture> with WebP source when available, else a plain <img>.
 *
 * @param array{alt?:string,width?:int,height?:int,class?:string,loading?:string} $attrs
 */
function webstar_picture(string $src, array $attrs = []): string
{
    $alt = (string) ($attrs['alt'] ?? '');
    $class = (string) ($attrs['class'] ?? '');
    $loading = (string) ($attrs['loading'] ?? 'lazy');
    $width = isset($attrs['width']) ? (int) $attrs['width'] : 0;
    $height = isset($attrs['height']) ? (int) $attrs['height'] : 0;
    $webp = webstar_webp_sibling($src);

    $srcNorm = ltrim(str_replace('\\', '/', $src), '/');
    $srcExists = is_readable(dirname(__DIR__) . '/' . $srcNorm);
    $imgSrc = ($webp !== '' && !$srcExists) ? $webp : $src;
    $imgAttrs = 'src="' . webstar_h(webstar_url($imgSrc)) . '" alt="' . webstar_h($alt) . '"';
    if ($class !== '') {
        $imgAttrs .= ' class="' . webstar_h($class) . '"';
    }
    if ($width > 0) {
        $imgAttrs .= ' width="' . $width . '"';
    }
    if ($height > 0) {
        $imgAttrs .= ' height="' . $height . '"';
    }
    if ($loading !== '') {
        $imgAttrs .= ' loading="' . webstar_h($loading) . '"';
    }
    $imgAttrs .= ' decoding="async"';

    if ($webp === '') {
        return '<img ' . $imgAttrs . '>';
    }

    return '<picture>'
        . '<source srcset="' . webstar_h(webstar_url($webp)) . '" type="image/webp">'
        . '<img ' . $imgAttrs . '>'
        . '</picture>';
}

/**
 * Hub breadcrumb parent for SEO landing types.
 *
 * @return array{label: string, path: string}
 */
function webstar_seo_hub_for_type(string $type): array
{
    return match ($type) {
        'industry' => ['label' => 'Industries', 'path' => 'industries/'],
        'intent' => ['label' => 'Resources', 'path' => 'resources/'],
        default => ['label' => 'Service areas', 'path' => 'service-areas/'],
    };
}

/**
 * SMTP settings for PHPMailer (contact, intake, consultation). Null when missing or placeholder.
 *
 * @return array<string, mixed>|null
 */
function webstar_mail_config(): ?array
{
    static $resolved = false;
    static $config = null;
    if ($resolved) {
        return $config;
    }
    $resolved = true;

    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    $configPath = __DIR__ . '/mail-config.php';
    if (!is_file($autoload) || !is_file($configPath)) {
        return null;
    }
    require_once $autoload;
    $loaded = require $configPath;
    if (!is_array($loaded)) {
        return null;
    }
    foreach (['smtp_host', 'smtp_port', 'smtp_secure', 'smtp_user', 'smtp_pass', 'mail_from', 'mail_from_name', 'mail_to'] as $key) {
        if (!isset($loaded[$key]) || trim((string) $loaded[$key]) === '') {
            return null;
        }
    }
    $placeholders = ['smtp.example.com', 'your-smtp-user@example.com', 'your-app-password', 'your-email@domain.com'];
    foreach (['smtp_host', 'smtp_user', 'smtp_pass', 'mail_to'] as $key) {
        if (in_array(trim((string) $loaded[$key]), $placeholders, true)) {
            return null;
        }
    }
    $config = $loaded;

    return $config;
}

/**
 * Why SMTP config failed to load (no secrets). For health checks only.
 *
 * @return array{ok: bool, autoload_exists: bool, config_exists: bool, config_readable: bool, missing_keys: list<string>, placeholder_keys: list<string>}
 */
function webstar_mail_config_diagnostics(): array
{
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    $configPath = __DIR__ . '/mail-config.php';
    $missing = [];
    $placeholders = [];
    $required = ['smtp_host', 'smtp_port', 'smtp_secure', 'smtp_user', 'smtp_pass', 'mail_from', 'mail_from_name', 'mail_to'];
    $placeholderValues = ['smtp.example.com', 'your-smtp-user@example.com', 'your-app-password', 'your-email@domain.com'];
    $placeholderKeys = ['smtp_host', 'smtp_user', 'smtp_pass', 'mail_to'];

    if (!is_file($configPath) || !is_readable($configPath)) {
        return [
            'ok' => false,
            'autoload_exists' => is_file($autoload),
            'config_exists' => is_file($configPath),
            'config_readable' => is_readable($configPath),
            'missing_keys' => $missing,
            'placeholder_keys' => $placeholders,
        ];
    }

    $loaded = require $configPath;
    if (!is_array($loaded)) {
        return [
            'ok' => false,
            'autoload_exists' => is_file($autoload),
            'config_exists' => true,
            'config_readable' => true,
            'missing_keys' => ['invalid_config'],
            'placeholder_keys' => $placeholders,
        ];
    }

    foreach ($required as $key) {
        if (!isset($loaded[$key]) || trim((string) $loaded[$key]) === '') {
            $missing[] = $key;
        }
    }
    foreach ($placeholderKeys as $key) {
        if (isset($loaded[$key]) && in_array(trim((string) $loaded[$key]), $placeholderValues, true)) {
            $placeholders[] = $key;
        }
    }

    $ok = is_file($autoload) && $missing === [] && $placeholders === [];

    return [
        'ok' => $ok,
        'autoload_exists' => is_file($autoload),
        'config_exists' => true,
        'config_readable' => true,
        'missing_keys' => $missing,
        'placeholder_keys' => $placeholders,
    ];
}

/**
 * @param array<string, mixed> $config
 */
function webstar_configure_phpmailer(PHPMailer\PHPMailer\PHPMailer $mail, array $config): void
{
    $mail->isSMTP();
    $mail->Host = (string) $config['smtp_host'];
    $mail->Port = (int) $config['smtp_port'];
    $mail->SMTPAuth = true;
    $mail->Username = (string) $config['smtp_user'];
    $mail->Password = (string) $config['smtp_pass'];
    $secure = strtolower((string) $config['smtp_secure']);
    if ($secure === 'ssl') {
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
    } elseif ($secure === 'tls') {
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    } else {
        $mail->SMTPSecure = '';
        $mail->SMTPAutoTLS = false;
    }
    $mail->setFrom((string) $config['mail_from'], (string) $config['mail_from_name']);
    $mail->CharSet = PHPMailer\PHPMailer\PHPMailer::CHARSET_UTF8;
}

} // end if (!function_exists('webstar_config'))
