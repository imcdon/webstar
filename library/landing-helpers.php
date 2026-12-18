<?php

declare(strict_types=1);

require_once __DIR__ . '/faq-helpers.php';

/**
 * Resolve the current public service for an SEO landing page (mapping legacy package slugs).
 *
 * @return array<string, mixed>|null
 */
function webstar_landing_service(array $page): ?array
{
    $pageSlug = (string) ($page['slug'] ?? '');
    if ($pageSlug === 'google-business-profile-setup') {
        return webstar_service_by_slug('local-seo');
    }

    $raw = (string) ($page['service_slug'] ?? $page['package_slug'] ?? '');
    if ($raw === '') {
        return null;
    }

    $direct = webstar_service_by_slug($raw);
    if ($direct !== null) {
        return $direct;
    }

    $mapped = match ($raw) {
        'get-me-on-google' => 'local-seo',
        'simple-website', 'business-website', 'business-growth-website' => 'base-website',
        default => 'base-website',
    };

    return webstar_service_by_slug($mapped);
}

/**
 * Build JSON-LD graphs for an SEO landing page.
 *
 * @return list<array<string, mixed>>
 */
function webstar_landing_json_ld(array $page, string $landingUrl, string $h1): array
{
    $config = webstar_config();
    $type = (string) ($page['type'] ?? 'region');
    $hub = webstar_seo_hub_for_type($type);

    $breadcrumbs = [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => webstar_production_site_url(''),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $hub['label'],
                'item' => webstar_production_site_url($hub['path']),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $h1,
                'item' => $landingUrl,
            ],
        ],
    ];

    $service = [
        '@type' => 'Service',
        'name' => $h1,
        'description' => (string) ($page['meta_description'] ?? ''),
        'url' => $landingUrl,
        'provider' => [
            '@type' => 'Organization',
            'name' => (string) ($config['legal_name'] ?? $config['business_name']),
            'url' => webstar_production_site_url(''),
        ],
        'areaServed' => (string) ($page['area_served'] ?? $config['service_area']),
    ];

    $svc = webstar_landing_service($page);
    if ($svc !== null) {
        $offerPath = !empty($svc['plans_hub'])
            ? 'plans/'
            : 'services/' . rawurlencode((string) $svc['slug']) . '/';
        $service['offers'] = [
            '@type' => 'Offer',
            'url' => webstar_production_site_url($offerPath),
            'priceCurrency' => 'USD',
            'description' => (string) $svc['price'],
        ];
    }

    $graphs = [$breadcrumbs, $service];

    $updated = trim((string) ($page['updated'] ?? ''));
    if ($updated !== '') {
        $graphs[] = [
            '@type' => 'WebPage',
            'url' => $landingUrl,
            'name' => $h1,
            'dateModified' => $updated,
        ];
    }

    $faqLd = webstar_faq_json_ld(is_array($page['faq'] ?? null) ? $page['faq'] : []);
    if ($faqLd !== null) {
        unset($faqLd['@context']);
        $graphs[] = $faqLd;
    }

    return $graphs;
}
