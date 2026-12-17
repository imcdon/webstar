<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';

use Webstar\Shop\Helpers;
use Webstar\Shop\Reviews;
use Webstar\Shop\Seo;

$slug = trim((string) ($_GET['slug'] ?? ''));
$product = $slug !== '' ? $shopCatalog->getBySlug($slug) : null;
if (!$product) {
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    exit;
}

$flash = null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    try {
        if ($action === 'review') {
            Reviews::make($shopConfig)->submit(
                (string) $product['id'],
                (string) ($_POST['author_name'] ?? ''),
                (string) ($_POST['body'] ?? ''),
                (int) ($_POST['rating'] ?? 5),
                (string) ($_POST['author_email'] ?? ($shopAccount['email'] ?? '')),
                $shopAccount['id'] ?? null,
            );
            $flash = ['ok', 'Thanks! Your review has been submitted and is pending moderation.'];
        }
    } catch (\Throwable $e) {
        $flash = ['err', $e->getMessage()];
    }
    $product = $shopCatalog->getBySlug($slug) ?: $product;
}

$variations = $product['variations'];
$selected = $variations[0] ?? null;
foreach ($variations as $v) {
    if ((int) $v['quantity'] > 0 || !(int) $v['track_inventory']) {
        $selected = $v;
        break;
    }
}

$badge = $selected
    ? Helpers::stockBadge((int) $selected['quantity'], $shopConfig->lowStockThreshold, (bool) $selected['track_inventory'])
    : ['label' => 'Select options', 'class' => 'in-stock', 'state' => 'available'];

$media = ripdip_product_media((string) ($product['slug'] ?? $slug));
$seo = Seo::make($shopConfig);

$productDescription = trim((string) ($product['description'] ?? ''));
if ($productDescription === '' && !empty($product['description_html'])) {
    $productDescription = trim(strip_tags((string) $product['description_html']));
}

$storySections = ripdip_product_sections((string) ($product['slug'] ?? $slug), $productDescription);
$approvedReviews = is_array($product['reviews'] ?? null) ? $product['reviews'] : [];
$reviewCount = count($approvedReviews);
$reviewAvg = (float) ($product['review_avg'] ?? 0);

$page_title = $product['name'] . ' | Rip Dip Fishing';
$descPlain = trim(strip_tags($productDescription));
$page_description = $descPlain !== ''
    ? mb_substr($descPlain, 0, 155) . (mb_strlen($descPlain) > 155 ? '…' : '')
    : (string) $product['name'];

$canonical_path = '/product/?slug=' . rawurlencode($product['slug']);
$body_class = 'product-page';
$body_attrs = 'data-product-id="' . Helpers::e($product['id']) . '"';
$json_ld = [
    $seo->productJsonLd($product),
    $seo->breadcrumbJsonLd([
        ['name' => 'Home', 'url' => $shopConfig->absoluteUrl()],
        ['name' => $product['name'], 'url' => $shopConfig->absoluteUrl('product/?slug=' . rawurlencode($product['slug']))],
    ]),
];

require dirname(__DIR__) . '/includes/header.php';

$options = $product['options'] ?? [];
$colorOption = null;
$otherOptions = [];
foreach ($options as $opt) {
    if (strcasecmp((string) ($opt['name'] ?? ''), 'Color') === 0) {
        $colorOption = $opt;
    } else {
        $otherOptions[] = $opt;
    }
}
$colorCharts = $colorOption ? ripdip_group_product_colors((array) ($colorOption['values'] ?? [])) : [];
$selectedColor = $selected['option_values'][$colorOption['name'] ?? 'Color'] ?? null;

$variationMap = [];
foreach ($variations as $v) {
    $vb = Helpers::stockBadge((int) $v['quantity'], $shopConfig->lowStockThreshold, (bool) $v['track_inventory']);
    $variationMap[] = [
        'id' => $v['id'],
        'name' => $v['name'],
        'sku' => $v['sku'],
        'price' => Helpers::money((int) $v['price_cents']),
        'stock' => $vb['label'],
        'stock_class' => $vb['class'],
        'sold_out' => ($vb['state'] ?? '') === 'sold_out',
        'options' => $v['option_values'] ?? [],
        'image' => product_image_url($product, $v),
    ];
}
?>
<section class="section product-detail">
  <div class="product-shell">
    <div class="product-header-bar">
      <a
        class="product-back"
        href="<?= Helpers::e(url()) ?>"
        data-back-link
        data-site-base="<?= Helpers::e(url()) ?>"
        aria-label="Go back"
      >
        <span aria-hidden="true">←</span>
        <span>Back</span>
      </a>

      <h1 class="product-title"><?= Helpers::e($product['name']) ?></h1>
      <span class="product-header-spacer" aria-hidden="true"></span>
    </div>

    <div class="product-hero">
      <div class="product-gallery" data-product-gallery>
        <div class="gallery-stage" data-gallery-stage>
          <?php
          $first = $media[0] ?? null;
          $firstReady = $first && !empty($first['ready']);
          $firstType = $first['type'] ?? 'image';
          ?>
          <?php if ($firstReady && $firstType === 'video'): ?>
            <video src="<?= Helpers::e($first['src']) ?>" controls playsinline data-gallery-media></video>
          <?php elseif ($firstReady): ?>
            <img src="<?= Helpers::e($first['src']) ?>" alt="<?= Helpers::e($product['name']) ?>" width="800" height="800" data-gallery-media data-product-image>
          <?php else: ?>
            <div class="gallery-placeholder" data-gallery-media aria-label="<?= Helpers::e($first['label'] ?? 'Media') ?>"></div>
          <?php endif; ?>
        </div>
        <div class="gallery-thumbs" role="tablist" aria-label="Product media">
          <?php foreach ($media as $i => $slot): ?>
            <button
              type="button"
              class="gallery-thumb"
              role="tab"
              aria-label="<?= Helpers::e($slot['label']) ?>"
              aria-current="<?= $i === 0 ? 'true' : 'false' ?>"
              data-gallery-thumb
              data-type="<?= Helpers::e($slot['type']) ?>"
              data-src="<?= Helpers::e($slot['src']) ?>"
              data-ready="<?= $slot['ready'] ? '1' : '0' ?>"
              data-label="<?= Helpers::e($slot['label']) ?>"
            >
              <?php if ($slot['ready'] && $slot['type'] === 'image'): ?>
                <img src="<?= Helpers::e($slot['src']) ?>" alt="" width="52" height="52" loading="lazy">
              <?php else: ?>
                <span class="gallery-thumb-label"><?= Helpers::e(mb_substr($slot['label'], 0, 3)) ?></span>
              <?php endif; ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="product-info">
        <div class="product-meta">
          <div class="product-badges">
            <span class="badge <?= Helpers::e($badge['class']) ?>" data-stock-badge><?= Helpers::e($badge['label']) ?></span>
          </div>
          <p class="product-price" data-product-price>
            <?php if ($selected): ?>
              <?= Helpers::e(Helpers::money((int) $selected['price_cents'])) ?>
            <?php endif; ?>
          </p>
        </div>

        <div class="product-options">
          <?php if ($options && count($variations) > 1): ?>
            <div class="option-groups" data-option-picker>
              <?php if ($colorOption): ?>
                <div class="color-charts-group" data-option-group="<?= Helpers::e($colorOption['name']) ?>" data-color-charts>
                  <div class="color-charts-head">
                    <span class="color-charts-prompt">Pick your color</span>
                    <span class="color-charts-selected" data-option-current><?= Helpers::e($selectedColor ?? 'Choose…') ?></span>
                  </div>
                  <div class="color-charts-list">
                    <?php foreach ($colorCharts as $chart): ?>
                      <?php
                      $chartHasSelected = $selectedColor !== null && in_array($selectedColor, $chart['values'], true);
                      ?>
                      <details
                        class="option-group option-dropdown color-chart-dropdown<?= $chartHasSelected ? ' has-selected' : '' ?>"
                        data-color-chart="<?= Helpers::e($chart['key']) ?>"
                      >
                        <summary class="option-dropdown-summary">
                          <span class="option-dropdown-label"><strong><?= Helpers::e($chart['label']) ?></strong></span>
                          <span class="color-chart-meta">
                            <span class="color-chart-active" data-chart-active><?= $chartHasSelected ? Helpers::e((string) $selectedColor) : '' ?></span>
                            <span class="color-chart-chevron" aria-hidden="true">▾</span>
                          </span>
                        </summary>
                        <div class="variation-list option-dropdown-panel" role="radiogroup" aria-label="<?= Helpers::e($chart['label']) ?>">
                          <?php if ($chart['values'] === []): ?>
                            <p class="muted color-chart-empty">Colors coming soon.</p>
                          <?php else: ?>
                            <?php foreach ($chart['values'] as $val): ?>
                              <button
                                type="button"
                                role="radio"
                                data-option-name="<?= Helpers::e($colorOption['name']) ?>"
                                data-option-value="<?= Helpers::e($val) ?>"
                                aria-checked="<?= $selectedColor === $val ? 'true' : 'false' ?>"
                              >
                                <?= Helpers::e($val) ?>
                              </button>
                            <?php endforeach; ?>
                          <?php endif; ?>
                        </div>
                      </details>
                    <?php endforeach; ?>
                    <a class="btn btn-secondary product-custom-color-btn" href="<?= Helpers::e(url('contact/')) ?>">Ask for a custom color</a>
                  </div>
                </div>
              <?php endif; ?>

              <?php foreach ($otherOptions as $opt): ?>
                <details class="option-group option-dropdown" data-option-group="<?= Helpers::e($opt['name']) ?>">
                  <summary class="option-dropdown-summary">
                    <span class="option-dropdown-label"><strong><?= Helpers::e($opt['name']) ?></strong></span>
                    <span class="muted option-dropdown-value" data-option-current><?= Helpers::e($selected['option_values'][$opt['name']] ?? 'Choose…') ?></span>
                  </summary>
                  <div class="variation-list option-dropdown-panel" role="radiogroup" aria-label="<?= Helpers::e($opt['name']) ?>">
                    <?php foreach ($opt['values'] as $val): ?>
                      <button
                        type="button"
                        role="radio"
                        data-option-name="<?= Helpers::e($opt['name']) ?>"
                        data-option-value="<?= Helpers::e($val) ?>"
                        aria-checked="<?= ($selected['option_values'][$opt['name']] ?? null) === $val ? 'true' : 'false' ?>"
                      >
                        <?= Helpers::e($val) ?>
                      </button>
                    <?php endforeach; ?>
                  </div>
                </details>
              <?php endforeach; ?>
            </div>
          <?php elseif (count($variations) > 1): ?>
            <div class="variation-list" role="list">
              <?php foreach ($variationMap as $vm): ?>
                <button
                  type="button"
                  data-variation="<?= Helpers::e($vm['id']) ?>"
                  data-price="<?= Helpers::e($vm['price']) ?>"
                  data-stock="<?= Helpers::e($vm['stock']) ?>"
                  data-stock-class="<?= Helpers::e($vm['stock_class']) ?>"
                  aria-pressed="<?= $selected && $selected['id'] === $vm['id'] ? 'true' : 'false' ?>"
                >
                  <?= Helpers::e($vm['name']) ?>
                </button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <script type="application/json" data-variations-json><?= json_encode($variationMap, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
          <input type="hidden" name="variation_id" value="<?= Helpers::e($selected['id'] ?? '') ?>">
        </div>

        <div class="product-actions">
          <div class="qty-row product-qty">
            <label for="qty">Qty</label>
            <input id="qty" name="qty" type="number" min="1" value="1" aria-label="Quantity">
          </div>
          <button
            class="btn btn-primary product-add-btn"
            type="button"
            data-add-to-cart
            data-variation-id="<?= Helpers::e($selected['id'] ?? '') ?>"<?= (!$selected || ($badge['state'] ?? '') === 'sold_out') ? ' disabled' : '' ?>
          >
            Add to cart
          </button>
          <button
            class="btn btn-secondary product-share-btn"
            type="button"
            data-share-product
            data-share-title="<?= Helpers::e($product['name'] . ' | Rip Dip Fishing') ?>"
            data-share-url="<?= Helpers::e($canonical_url) ?>"
            aria-label="Share <?= Helpers::e($product['name']) ?>"
          >
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
              <path fill="currentColor" d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7a3.27 3.27 0 0 0 0-1.39l7.05-4.11A2.99 2.99 0 1 0 14 5a2.9 2.9 0 0 0 .09.7L7.04 9.81a3 3 0 1 0 0 4.38l7.05 4.12c-.05.21-.09.44-.09.69a3 3 0 1 0 3-2.92z"/>
            </svg>
            <span data-share-label>Share</span>
          </button>
        </div>
      </div>
    </div>

    <div class="product-story">
      <?php foreach ($storySections as $idx => $sec): ?>
        <section
          class="product-story-section<?= $idx % 2 === 1 ? ' product-story-section--flip' : '' ?>"
          aria-labelledby="story-<?= Helpers::e($sec['key']) ?>"
        >
          <div class="product-story-copy">
            <h2 id="story-<?= Helpers::e($sec['key']) ?>" class="product-story-heading"><?= Helpers::e($sec['heading']) ?></h2>
            <?php foreach ($sec['paragraphs'] as $para): ?>
              <p><?= Helpers::e($para) ?></p>
            <?php endforeach; ?>
          </div>
          <div class="product-story-media">
            <?php if ($sec['image_ready']): ?>
              <img
                src="<?= Helpers::e($sec['image_src']) ?>"
                alt="<?= Helpers::e($sec['image_alt']) ?>"
                width="800"
                height="600"
                loading="lazy"
              >
            <?php else: ?>
              <div class="product-story-placeholder" role="img" aria-label="<?= Helpers::e($sec['image_label']) ?>">
                <span><?= Helpers::e($sec['image_label']) ?></span>
              </div>
            <?php endif; ?>
          </div>
        </section>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section product-reviews-section" id="reviews" aria-labelledby="product-reviews-heading">
  <div class="product-shell">
    <?php if ($flash): ?>
      <div class="flash <?= Helpers::e($flash[0]) ?>" role="status"><?= Helpers::e($flash[1]) ?></div>
    <?php endif; ?>

    <div class="product-reviews-layout">
      <div class="product-reviews-col">
        <div class="product-reviews-head">
          <h2 id="product-reviews-heading" class="product-reviews-title">Reviews</h2>
          <?php if ($reviewCount > 0): ?>
            <p class="product-reviews-summary">
              <span class="review-stars" aria-label="<?= Helpers::e(number_format($reviewAvg, 1)) ?> out of 5 stars"><?= str_repeat('★', (int) round($reviewAvg)) . str_repeat('☆', max(0, 5 - (int) round($reviewAvg))) ?></span>
              <span><?= Helpers::e(number_format($reviewAvg, 1)) ?> (<?= $reviewCount ?> <?= $reviewCount === 1 ? 'review' : 'reviews' ?>)</span>
            </p>
          <?php endif; ?>
        </div>

        <?php if ($approvedReviews === []): ?>
          <p class="muted">No reviews yet. Be the first to review the <?= Helpers::e($product['name']) ?>.</p>
        <?php else: ?>
          <div class="product-reviews-list">
            <?php foreach ($approvedReviews as $review): ?>
              <?php
              $stars = max(1, min(5, (int) ($review['rating'] ?? 5)));
              $createdRaw = (string) ($review['created_at'] ?? '');
              $createdLabel = $createdRaw !== '' && strtotime($createdRaw) !== false
                  ? date('M j, Y', (int) strtotime($createdRaw))
                  : '';
              ?>
              <article class="review-card">
                <header class="review-card-head">
                  <span class="review-stars" aria-label="<?= $stars ?> out of 5 stars"><?= str_repeat('★', $stars) . str_repeat('☆', 5 - $stars) ?></span>
                  <?php if (!empty($review['is_verified'])): ?>
                    <span class="badge in-stock">Verified buyer</span>
                  <?php endif; ?>
                </header>
                <p class="review-card-body"><?= nl2br(Helpers::e(trim((string) ($review['body'] ?? '')))) ?></p>
                <footer class="review-card-footer">
                  <strong class="review-card-author"><?= Helpers::e((string) ($review['author_name'] ?? 'Angler')) ?></strong>
                  <?php if ($createdLabel !== ''): ?>
                    <span class="muted"><?= Helpers::e($createdLabel) ?></span>
                  <?php endif; ?>
                </footer>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <form method="post" action="#reviews" class="card review-form">
        <h3>Write a review</h3>
        <input type="hidden" name="action" value="review">
        <label>
          Name
          <input name="author_name" required value="<?= Helpers::e($shopAccount['name'] ?? '') ?>">
        </label>
        <label>
          Email <span class="muted">(optional — verifies purchase)</span>
          <input type="email" name="author_email" value="<?= Helpers::e($shopAccount['email'] ?? '') ?>">
        </label>
        <label>
          Rating
          <select name="rating">
            <?php for ($i = 5; $i >= 1; $i--): ?>
              <option value="<?= $i ?>"><?= $i ?> <?= $i === 1 ? 'star' : 'stars' ?></option>
            <?php endfor; ?>
          </select>
        </label>
        <label>
          Review
          <textarea name="body" rows="4" required placeholder="How did this bait fish for you?"></textarea>
        </label>
        <button class="btn btn-primary" type="submit">Submit review</button>
      </form>
    </div>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
