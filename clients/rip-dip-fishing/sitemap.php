<?php

declare(strict_types=1);

require __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=UTF-8');

$urls = [
    ['loc' => absolute_url(''), 'priority' => '1.0'],
    ['loc' => absolute_url('about/'), 'priority' => '0.7'],
    ['loc' => absolute_url('dealerships/'), 'priority' => '0.6'],
    ['loc' => absolute_url('pro-staff/'), 'priority' => '0.6'],
    ['loc' => absolute_url('faq/'), 'priority' => '0.6'],
    ['loc' => absolute_url('contact/'), 'priority' => '0.6'],
];

foreach (array_keys($product_slugs) as $slug) {
    $urls[] = [
        'loc' => absolute_url('product/?slug=' . rawurlencode($slug)),
        'priority' => '0.95',
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $u): ?>
  <url>
    <loc><?= htmlspecialchars($u['loc'], ENT_XML1) ?></loc>
    <priority><?= htmlspecialchars($u['priority'], ENT_XML1) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
