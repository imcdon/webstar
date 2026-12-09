<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';

use Webstar\Shop\Helpers;

$page_title = 'Dealerships | Rip Dip Fishing';
$page_description = 'Rip Dip Fishing dealerships';
$canonical_path = '/dealerships/';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container"><h1>Dealerships</h1></div>
</section>
<section class="section" style="padding-top:0">
  <div class="container">
    <p class="muted prose">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
    <ul class="dealer-list">
      <?php foreach ($retail_stores as $store): ?>
        <li>
          <strong><?= Helpers::e($store['name']) ?></strong>
          <p class="muted" style="margin:.35rem 0"><?= Helpers::e($store['location']) ?></p>
          <?php if (!empty($store['url']) && $store['url'] !== '#'): ?>
            <a href="<?= Helpers::e($store['url']) ?>" target="_blank" rel="noopener noreferrer">Visit</a>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
