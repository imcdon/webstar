<?php

declare(strict_types=1);

require __DIR__ . '/includes/config.php';

use Webstar\Shop\Helpers;

$page_title = 'Rip Dip Fishing';
$page_description = $site_description;
$canonical_path = '/';
$body_class = 'home-page';
require __DIR__ . '/includes/header.php';

$hero_desktop = 'home-collage.webp';
$hero_desktop_file = __DIR__ . '/assets/img/' . $hero_desktop;
$hero_ready = is_file($hero_desktop_file);
$hero_desktop_v = $hero_ready ? (string) filemtime($hero_desktop_file) : '1';
?>
<section class="home-hero" aria-label="Angler photo collage">
  <?php if ($hero_ready): ?>
    <img
      class="home-hero-img"
      src="<?= Helpers::e(url('assets/img/' . $hero_desktop) . '?v=' . $hero_desktop_v) ?>"
      alt=""
      width="3000"
      height="1688"
      decoding="async"
      fetchpriority="high"
    >
  <?php else: ?>
    <div class="home-hero-img home-hero-img--placeholder" role="presentation"></div>
  <?php endif; ?>
  <div class="home-hero-copy">
    <h1 class="home-hero-title">Thousands of anglers—the same result</h1>
    <p class="home-hero-lede">From the Detroit River to Saginaw Bay, see why anglers all over are using Rip Dip.</p>
  </div>
</section>
<section class="home-lineup" aria-labelledby="home-lineup-heading">
  <div class="container">
    <h2 id="home-lineup-heading" class="home-lineup-title">The Lineup</h2>
    <div class="home-products">
      <?php foreach ($product_slugs as $slug => $label): ?>
        <a class="home-product-card" href="<?= Helpers::e(url('product/?slug=' . rawurlencode($slug))) ?>">
          <div class="home-product-thumb" aria-hidden="true"></div>
          <strong><?= Helpers::e($label) ?></strong>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
$about_video = 'about.mp4';
$about_video_file = __DIR__ . '/assets/video/' . $about_video;
$about_video_ready = is_file($about_video_file);
$about_video_v = $about_video_ready ? (string) filemtime($about_video_file) : '1';
?>
<section class="home-about" aria-labelledby="home-about-heading">
  <div class="container home-about-grid">
    <div class="home-about-media">
      <?php if ($about_video_ready): ?>
        <video
          class="home-about-video"
          controls
          playsinline
          preload="metadata"
        >
          <source src="<?= Helpers::e(url('assets/video/' . $about_video) . '?v=' . $about_video_v) ?>" type="video/mp4">
        </video>
      <?php else: ?>
        <div class="home-about-video home-about-video--placeholder" role="img" aria-label="About video coming soon"></div>
      <?php endif; ?>
    </div>
    <div class="home-about-copy">
      <h2 id="home-about-heading" class="home-about-title">About</h2>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
      <p>Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Nullam varius, turpis et commodo pharetra, est eros bibendum elit, nec luctus magna felis sollicitudin mauris. Integer in mauris eu nibh euismod gravida. Duis ac tellus et risus vulputate vehicula. Donec lobortis risus a elit. Etiam tempor. Ut ullamcorper, ligula eu tempor congue, eros est euismod turpis, id tincidunt sapien risus a quam. Maecenas fermentum consequat mi. Donec fermentum. Pellentesque malesuada nulla a mi. Duis sapien sem, aliquet nec, feugiat eget, fermentum sit amet, sagittis.</p>
      <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; Proin vel ante a orci tempus eleifend ut et magna. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Sed nisi. Nulla quis sem at nibh elementum imperdiet. Duis sagittis ipsum. Praesent mauris. Fusce nec tellus sed augue semper porta. Mauris massa. Vestibulum lacinia arcu eget nulla.</p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
