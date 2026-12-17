<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
$slug = trim((string) ($_GET['slug'] ?? ''));
$service = webstar_service_by_slug($slug);
if ($service === null) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    return;
}
$currentPage = 'services';
$pageTitle = $service['title'] . ' | Webstar';
$pageDescription = (string) $service['meta_description'];
$canonicalPath = 'services/' . rawurlencode($slug) . '/';
$featured = ($service['badge'] ?? '') !== '';
$packageHeaderClass = 'package-page__header' . ($featured ? ' package-page__header--featured' : '');
$serviceUrl = webstar_absolute_url($canonicalPath);
$offer = [
    '@type' => 'Offer',
    'url' => $serviceUrl,
    'priceCurrency' => 'USD',
    'availability' => 'https://schema.org/InStock',
    'description' => (string) $service['price'],
];
$jsonLd = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => (string) $service['title'],
    'description' => (string) $service['meta_description'],
    'provider' => [
        '@type' => 'ProfessionalService',
        'name' => webstar_config()['business_name'],
        'url' => webstar_absolute_url(''),
    ],
    'areaServed' => webstar_config()['service_area'],
    'url' => $serviceUrl,
    'offers' => $offer,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

include __DIR__ . '/library/layout-start.php';
$primaryCtaHref = !empty($service['plans_hub'])
    ? webstar_url('plans.php')
    : webstar_url('book.php');
?>
<section class="package-page home-section home-section--night">
    <div class="home-section__inner">
        <div class="<?php echo webstar_h($packageHeaderClass); ?>">
            <?php if ($featured) : ?>
                <span class="package-card__badge"><?php echo webstar_h((string) $service['badge']); ?></span>
            <?php endif; ?>

            <div class="package-page__top">
                <div class="package-page__intro">
                    <h1 class="home-section__heading"><?php echo webstar_h((string) $service['title']); ?></h1>
                    <p class="package-page__summary"><?php echo webstar_h((string) $service['summary']); ?></p>
                    <p class="package-page__ideal"><strong>Ideal for:</strong> <?php echo webstar_h((string) $service['ideal_for']); ?></p>
                </div>
                <div class="package-page__facts">
                    <p class="package-page__price"><?php echo webstar_h((string) $service['price']); ?></p>
                    <p class="package-card__meta"><?php echo webstar_h((string) ($service['price_note'] ?? '')); ?></p>
                    <?php if (($service['turnaround'] ?? '') !== '') : ?>
                        <p class="package-card__meta">Turnaround: <?php echo webstar_h((string) $service['turnaround']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <h2 class="package-page__list-title">Deliverables</h2>
            <ul class="package-page__deliverables">
                <?php foreach ($service['includes'] as $item) : ?>
                    <li><?php echo webstar_h((string) $item); ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="package-page__actions">
                <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h($primaryCtaHref); ?>"><?php echo !empty($service['plans_hub']) ? 'View hosting tiers' : 'Book a 1-on-1'; ?></a>
                <a class="home-section__btn home-section__btn--secondary" href="<?php echo webstar_h(webstar_url('contact.php#inquiry')); ?>">Ask a question</a>
            </div>
            <p class="package-page__compare"><a href="<?php echo webstar_h(webstar_url('services.php')); ?>">Back to all services</a> · <a href="<?php echo webstar_h(webstar_url('intake.php') . '?package=' . rawurlencode($slug)); ?>">Start intake</a></p>
        </div>
    </div>
</section>
<?php include __DIR__ . '/library/layout-end.php'; ?>