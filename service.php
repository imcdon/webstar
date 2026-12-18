<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
require __DIR__ . '/library/faq-helpers.php';
$slug = trim((string) ($_GET['slug'] ?? ''));
$service = webstar_service_by_slug($slug);
if ($service === null) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    return;
}
$currentPage = 'services';
$pageTitle = (string) ($service['seo_title'] ?? ($service['title'] . ' | Webstar'));
$pageDescription = (string) $service['meta_description'];
$canonicalPath = !empty($service['plans_hub']) ? 'plans/' : 'services/' . rawurlencode($slug) . '/';
$featured = ($service['badge'] ?? '') !== '';
$serviceUrl = webstar_absolute_url($canonicalPath);
$serviceFaqs = webstar_faqs_normalized(is_array($service['faq'] ?? null) ? $service['faq'] : []);
$offer = [
    '@type' => 'Offer',
    'url' => $serviceUrl,
    'priceCurrency' => 'USD',
    'availability' => 'https://schema.org/InStock',
    'description' => (string) $service['price'],
];
$serviceLd = [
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
];
$ldGraphs = [$serviceLd];
$faqLd = webstar_faq_json_ld($serviceFaqs);
if ($faqLd !== null) {
    $ldGraphs[] = $faqLd;
}
$jsonLd = json_encode(
    count($ldGraphs) === 1 ? $ldGraphs[0] : $ldGraphs,
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);

$includeItems = array_values(array_filter(
    (array) ($service['includes'] ?? []),
    static function ($item): bool {
        $text = trim((string) $item);

        return $text !== '' && $text !== '[Deliverable]';
    }
));
$idealFor = trim((string) ($service['ideal_for'] ?? ''));

$webstarExamplesForGrid = [];
if ($slug === 'base-website') {
    $webstarExamplesForGrid = webstar_examples();
} elseif (is_array($service['example_ids'] ?? null) && ($service['example_ids'] ?? []) !== []) {
    $wanted = array_flip(array_map('strval', $service['example_ids']));
    foreach (webstar_examples() as $example) {
        $id = (string) ($example['id'] ?? '');
        if ($id !== '' && isset($wanted[$id])) {
            $webstarExamplesForGrid[] = $example;
        }
    }
}

include __DIR__ . '/library/layout-start.php';
$primaryCtaHref = !empty($service['plans_hub'])
    ? webstar_url('plans.php')
    : webstar_url('book.php');
$primaryCtaLabel = !empty($service['plans_hub']) ? 'View hosting tiers' : 'Book a 1-on-1';
?>
<section class="service-page package-page home-section home-section--night">
    <div class="home-section__inner service-page__inner">
        <nav class="landing-breadcrumbs" aria-label="Breadcrumb">
            <ol class="landing-breadcrumbs__list">
                <li><a href="<?php echo webstar_h(webstar_url('')); ?>">Home</a></li>
                <li><a href="<?php echo webstar_h(webstar_url('services.php')); ?>">Services</a></li>
                <li aria-current="page"><?php echo webstar_h((string) $service['title']); ?></li>
            </ol>
        </nav>

        <div class="service-page__layout">
            <div class="service-page__main">
                <header class="service-page__hero">
                    <h1 class="home-section__heading service-page__title"><?php echo webstar_h((string) $service['title']); ?></h1>
                    <p class="service-page__summary"><?php echo webstar_h((string) $service['summary']); ?></p>
                    <?php if ($idealFor !== '' && !str_starts_with($idealFor, '[Ideal for:')) : ?>
                        <p class="service-page__ideal">Ideal for <?php echo webstar_h($idealFor); ?></p>
                    <?php endif; ?>
                </header>

                <?php if ($includeItems !== []) : ?>
                    <section class="service-page__included" aria-labelledby="service-includes-heading">
                        <h2 id="service-includes-heading" class="service-page__section-title">What&rsquo;s included</h2>
                        <ul class="service-page__deliverables">
                            <?php foreach ($includeItems as $item) : ?>
                                <li><?php echo webstar_h((string) $item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>
            </div>

            <aside class="service-page__rail" aria-label="Pricing and next steps">
                <div class="service-page__offer-card<?php echo $featured ? ' service-page__offer-card--featured' : ''; ?>">
                    <?php if ($featured) : ?>
                        <span class="package-card__badge service-page__badge"><?php echo webstar_h((string) $service['badge']); ?></span>
                    <?php endif; ?>
                    <p class="service-page__price"><?php echo webstar_h((string) $service['price']); ?></p>
                    <?php if (trim((string) ($service['price_note'] ?? '')) !== '') : ?>
                        <p class="service-page__price-note"><?php echo webstar_h((string) $service['price_note']); ?></p>
                    <?php endif; ?>
                    <div class="service-page__actions">
                        <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h($primaryCtaHref); ?>"><?php echo webstar_h($primaryCtaLabel); ?></a>
                        <a class="home-section__btn home-section__btn--secondary" href="<?php echo webstar_h(webstar_url('contact.php#inquiry')); ?>">Ask a question</a>
                    </div>
                    <p class="service-page__utility">
                        <a href="<?php echo webstar_h(webstar_url('intake.php') . '?package=' . rawurlencode($slug)); ?>">Start intake</a>
                        <span class="service-page__utility-sep" aria-hidden="true">·</span>
                        <a href="<?php echo webstar_h(webstar_url('services.php')); ?>">All services</a>
                    </p>
                </div>
            </aside>
        </div>

        <?php if ($webstarExamplesForGrid !== []) : ?>
            <section class="service-page__examples" aria-labelledby="service-examples-heading">
                <h2 id="service-examples-heading" class="service-page__section-title service-page__section-title--on-dark">Website examples</h2>
                <?php include __DIR__ . '/library/examples-grid.php'; ?>
                <p class="service-page__examples-more">
                    <a href="<?php echo webstar_h(webstar_url('examples.php')); ?>">View full examples page</a>
                </p>
            </section>
        <?php endif; ?>
    </div>
</section>
<?php
$faqItems = $serviceFaqs;
$faqHeading = 'FAQ';
$faqSectionId = 'service-faq';
$faqSectionClass = 'home-section home-section--panel';
include __DIR__ . '/library/faq-section.php';
?>
<?php include __DIR__ . '/library/site-cta-band.php'; ?>
<?php include __DIR__ . '/library/layout-end.php'; ?>