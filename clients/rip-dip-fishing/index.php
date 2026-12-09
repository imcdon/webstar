<?php

declare(strict_types=1);

require __DIR__ . '/includes/config.php';

use Webstar\Shop\Helpers;

$page_title = 'Rip Dip Fishing';
$page_description = $site_description;
$canonical_path = '/';
$body_class = 'home-page';
require __DIR__ . '/includes/header.php';

$hero_desktop = 'hero-customer.jpg';
$hero_mobile = 'hero-customer-mobile.jpg';
$hero_desktop_file = __DIR__ . '/assets/img/' . $hero_desktop;
$hero_mobile_file = __DIR__ . '/assets/img/' . $hero_mobile;
$hero_ready = is_file($hero_desktop_file);
$hero_desktop_v = $hero_ready ? (string) filemtime($hero_desktop_file) : '1';
$hero_mobile_v = is_file($hero_mobile_file) ? (string) filemtime($hero_mobile_file) : $hero_desktop_v;
?>
<section class="home-hero" aria-label="Customer with catch">
  <?php if ($hero_ready): ?>
    <picture>
      <?php if (is_file($hero_mobile_file)): ?>
        <source
          media="(max-width: 699px)"
          srcset="<?= Helpers::e(url('assets/img/' . $hero_mobile) . '?v=' . $hero_mobile_v) ?>"
          width="1152"
          height="2048"
        >
      <?php endif; ?>
      <img
        class="home-hero-img"
        src="<?= Helpers::e(url('assets/img/' . $hero_desktop) . '?v=' . $hero_desktop_v) ?>"
        alt=""
        width="1536"
        height="864"
        decoding="async"
        fetchpriority="high"
      >
    </picture>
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
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
      <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
