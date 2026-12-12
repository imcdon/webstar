<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';

use Webstar\Shop\Helpers;
use Webstar\Shop\Seo;

$slug = trim((string) ($_GET['slug'] ?? ''));
$product = $slug !== '' ? $shopCatalog->getBySlug($slug) : null;
if (!$product) {
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    exit;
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

$page_title = $product['name'] . ' | Rip Dip Fishing';
$descPlain = trim(strip_tags((string) ($product['description'] ?? '')));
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
    <a class="product-back" href="<?= Helpers::e(url()) ?>" aria-label="Back to home">
      <span aria-hidden="true">←</span>
      <span>Home</span>
    </a>

    <div class="product-hero">
      <h1 class="product-title h1-plain"><?= Helpers::e($product['name']) ?></h1>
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
            <img src="<?= Helpers::e($first['src']) ?>" alt="<?= Helpers::e($product['name']) ?>" width="800" height="800" data-gallery-media>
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
          <div class="product-price-stack">
            <p class="product-price" data-product-price>
              <?php if ($selected): ?>
                <?= Helpers::e(Helpers::money((int) $selected['price_cents'])) ?>
              <?php endif; ?>
            </p>
            <span class="badge <?= Helpers::e($badge['class']) ?>" data-stock-badge><?= Helpers::e($badge['label']) ?></span>
          </div>
        </div>

        <div class="product-options">
          <?php if ($options && count($variations) > 1): ?>
            <div class="option-groups" data-option-picker>
              <?php foreach ($options as $opt): ?>
                <details class="option-group option-dropdown" data-option-group="<?= Helpers::e($opt['name']) ?>" open>
                  <summary class="option-dropdown-summary">
                    <span class="option-dropdown-label"><strong><?= Helpers::e($opt['name']) ?></strong></span>
                    <span class="muted option-dropdown-value" data-option-current><?= Helpers::e($selected['option_values'][$opt['name']] ?? 'Choose…') ?></span>
                  </summary>
                  <div class="variation-list option-dropdown-panel" role="radiogroup" aria-label="<?= Helpers::e($opt['name']) ?>">
                    <?php foreach ($opt['values'] as $val): ?>
                      <button type="button" role="radio"
                        data-option-name="<?= Helpers::e($opt['name']) ?>"
                        data-option-value="<?= Helpers::e($val) ?>"
                        aria-checked="<?= ($selected['option_values'][$opt['name']] ?? null) === $val ? 'true' : 'false' ?>">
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
                <button type="button"
                  data-variation="<?= Helpers::e($vm['id']) ?>"
                  data-price="<?= Helpers::e($vm['price']) ?>"
                  data-stock="<?= Helpers::e($vm['stock']) ?>"
                  data-stock-class="<?= Helpers::e($vm['stock_class']) ?>"
                  aria-pressed="<?= $selected && $selected['id'] === $vm['id'] ? 'true' : 'false' ?>">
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
            <label class="visually-hidden" for="qty">Qty</label>
            <input id="qty" name="qty" type="number" min="1" value="1" aria-label="Quantity">
          </div>
          <button class="btn btn-primary" type="button" data-add-to-cart data-variation-id="<?= Helpers::e($selected['id'] ?? '') ?>"<?= (!$selected || ($badge['state'] ?? '') === 'sold_out') ? ' disabled' : '' ?>>Add to cart</button>
        </div>

        <?php
        $productDescription = trim((string) ($product['description'] ?? ''));
        if ($productDescription === '' && !empty($product['description_html'])) {
            $productDescription = trim(strip_tags((string) $product['description_html']));
        }
        ?>
        <?php if ($productDescription !== ''): ?>
          <div class="product-description prose">
            <p><?= Helpers::e($productDescription) ?></p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
