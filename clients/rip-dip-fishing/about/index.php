<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';

use Webstar\Shop\Helpers;

$page_title = 'About | Rip Dip Fishing';
$page_description = 'About Rip Dip Fishing';
$canonical_path = '/about/';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container"><h1>About</h1></div>
</section>
<section class="section" style="padding-top:0">
  <div class="container prose">
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
    <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
    <p><a class="btn btn-primary" href="<?= Helpers::e(url('contact/')) ?>">Contact</a></p>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
