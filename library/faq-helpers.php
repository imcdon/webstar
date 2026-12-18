<?php

declare(strict_types=1);

/**
 * Shared FAQ normalization, data loading, and FAQPage JSON-LD helpers.
 */

/**
 * Filter raw FAQ entries down to valid non-empty Q&A pairs.
 *
 * @param array<int|string, mixed> $faqs
 * @return list<array{q:string, a:string}>
 */
function webstar_faqs_normalized(array $faqs): array
{
    $out = [];
    foreach ($faqs as $item) {
        if (!is_array($item)) {
            continue;
        }
        $q = trim((string) ($item['q'] ?? ''));
        $a = trim((string) ($item['a'] ?? ''));
        if ($q === '' || $a === '') {
            continue;
        }
        if (str_starts_with($q, '[FAQ') || str_starts_with($a, '[FAQ')) {
            continue;
        }
        $out[] = ['q' => $q, 'a' => $a];
    }

    return $out;
}

/**
 * Load all site-level FAQ collections from library/site-faqs-data.php.
 *
 * @return array<string, list<array{q:string, a:string}>>
 */
function webstar_site_faqs_all(): array
{
    static $data = null;
    if ($data === null) {
        $raw = require __DIR__ . '/site-faqs-data.php';
        $data = is_array($raw) ? $raw : [];
    }

    return $data;
}

/**
 * Fetch normalized site FAQs for a page key (home, plans, services-hub, resources-hub).
 *
 * @return list<array{q:string, a:string}>
 */
function webstar_site_faqs(string $key): array
{
    $all = webstar_site_faqs_all();
    $list = $all[$key] ?? [];

    return is_array($list) ? webstar_faqs_normalized($list) : [];
}

/**
 * Build a Schema.org FAQPage node from FAQ items, or null if none are valid.
 *
 * @param array<int|string, mixed> $faqs
 * @return array<string, mixed>|null
 */
function webstar_faq_json_ld(array $faqs): ?array
{
    $items = webstar_faqs_normalized($faqs);
    if ($items === []) {
        return null;
    }

    $entities = [];
    foreach ($items as $item) {
        $entities[] = [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ];
    }

    return [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $entities,
    ];
}
