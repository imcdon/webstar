<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
require __DIR__ . '/library/faq-helpers.php';
$config = webstar_config();
$currentPage = 'services';
$pageTitle = 'Services | Metro Detroit | Webstar';
$pageDescription = 'Custom web design and marketing services for Metro Detroit businesses: Base Website ($500+), Integrations, Local SEO, custom Content, and Webstar Hosting.';
$canonicalPath = 'services/';
$services = webstar_services();
$servicesFaqs = webstar_site_faqs('services-hub');
$listItems = [];
$position = 1;
foreach ($services as $svc) {
    $listItems[] = [
        '@type' => 'ListItem',
        'position' => $position,
        'name' => (string) $svc['title'],
        'url' => webstar_absolute_url(!empty($svc['plans_hub']) ? 'plans/' : 'services/' . rawurlencode((string) $svc['slug']) . '/'),
    ];
    $position++;
}
$itemListLd = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Webstar services',
    'itemListElement' => $listItems,
];
$ldGraphs = [$itemListLd];
if (count($servicesFaqs) >= 2) {
    $faqLd = webstar_faq_json_ld($servicesFaqs);
    if ($faqLd !== null) {
        $ldGraphs[] = $faqLd;
    }
}
$jsonLd = json_encode(
    count($ldGraphs) === 1 ? $ldGraphs[0] : $ldGraphs,
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
include __DIR__ . '/library/layout-start.php';
?>
<section class="home-section home-section--night" id="services">
    <div class="home-section__inner">
        <h1 class="home-section__heading">Services</h1>
        <div class="package-grid">
            <?php foreach ($services as $svc) :
                $featured = ($svc['badge'] ?? '') !== '';
                $cardClass = 'package-card' . ($featured ? ' package-card--featured' : '');
                $slug = (string) $svc['slug'];
                $href = !empty($svc['plans_hub'])
                    ? webstar_url('plans.php')
                    : webstar_service_url($slug);
                ?>
                <article class="<?php echo webstar_h($cardClass); ?>">
                    <?php if ($featured) : ?>
                        <span class="package-card__badge"><?php echo webstar_h((string) $svc['badge']); ?></span>
                    <?php endif; ?>
                    <h2 class="package-card__title"><?php echo webstar_h((string) $svc['title']); ?></h2>
                    <p class="package-card__price"><?php echo webstar_h((string) $svc['price']); ?></p>
                    <p class="package-card__price-note"><?php echo webstar_h((string) ($svc['price_note'] ?? '')); ?></p>
                    <p class="package-card__summary"><?php echo webstar_h((string) $svc['summary']); ?></p>
                    <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h($href); ?>">View service</a>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="home-section__textbox">
            <a href="<?php echo webstar_h(webstar_url('plans.php')); ?>">Webstar Hosting</a>
            · <a href="<?php echo webstar_h(webstar_url('book.php')); ?>">Book a 1-on-1</a>
        </p>
    </div>
</section>
<?php
$faqItems = $servicesFaqs;
$faqHeading = 'FAQ';
$faqSectionId = 'services-faq';
$faqSectionClass = 'home-section home-section--panel';
include __DIR__ . '/library/faq-section.php';
?>
<?php include __DIR__ . '/library/layout-end.php'; ?>