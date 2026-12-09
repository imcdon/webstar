<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';

use Webstar\Shop\Helpers;

$faqs = [
    ['q' => 'Question one?', 'a' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'],
    ['q' => 'Question two?', 'a' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.'],
    ['q' => 'Question three?', 'a' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum.'],
    ['q' => 'Question four?', 'a' => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa.'],
];

$page_title = 'FAQ | Rip Dip Fishing';
$page_description = 'Rip Dip Fishing FAQ';
$canonical_path = '/faq/';
$json_ld = [[
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn ($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ], $faqs),
]];
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container"><h1>FAQ</h1></div>
</section>
<section class="section" style="padding-top:0">
  <div class="container prose">
    <?php foreach ($faqs as $f): ?>
      <h2><?= Helpers::e($f['q']) ?></h2>
      <p><?= Helpers::e($f['a']) ?></p>
    <?php endforeach; ?>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
