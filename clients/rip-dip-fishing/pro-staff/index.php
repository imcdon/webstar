<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';

use Webstar\Shop\Helpers;

$staff = [
    ['name' => 'Pro Staff I', 'bio' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'],
    ['name' => 'Pro Staff II', 'bio' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco.'],
    ['name' => 'Pro Staff III', 'bio' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse.'],
];

$page_title = 'Pro staff | Rip Dip Fishing';
$page_description = 'Rip Dip Fishing pro staff';
$canonical_path = '/pro-staff/';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container"><h1>Pro staff</h1></div>
</section>
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="staff-list" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem">
      <?php foreach ($staff as $person): ?>
        <article class="staff-card">
          <div class="staff-photo" aria-hidden="true"></div>
          <strong><?= Helpers::e($person['name']) ?></strong>
          <p class="muted"><?= Helpers::e($person['bio']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
