<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
require __DIR__ . '/library/faq-helpers.php';
$config = webstar_config();
$currentPage = 'plans';
$hostingPlans = webstar_hosting_plans();
$pageTitle = 'Webstar Hosting | Metro Detroit | Webstar';
$pageDescription = 'Managed Webstar Hosting for Metro Detroit small businesses: Base ($50/mo) and Extended ($100/mo) plans with monthly edits, phone support, and monitoring.';
$canonicalPath = 'plans/';

$planFaqs = webstar_site_faqs('plans');

$serviceLd = [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Webstar Hosting',
    'description' => $pageDescription,
    'provider' => [
        '@type' => 'ProfessionalService',
        'name' => $config['business_name'],
        'url' => webstar_absolute_url(''),
    ],
    'areaServed' => $config['service_area'],
    'url' => webstar_absolute_url($canonicalPath),
];
$ldGraphs = [$serviceLd];
$faqLd = webstar_faq_json_ld($planFaqs);
if ($faqLd !== null) {
    $ldGraphs[] = $faqLd;
}
$jsonLd = json_encode(
    count($ldGraphs) === 1 ? $ldGraphs[0] : $ldGraphs,
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);

include __DIR__ . '/library/layout-start.php';
?>
<section class="home-section home-section--night hosting-plans" id="hosting">
    <div class="home-section__inner">
        <h1 class="home-section__heading">Webstar Hosting</h1>
        <div class="package-grid">
            <?php foreach ($hostingPlans as $key => $plan) :
                $featured = ($plan['badge'] ?? '') !== '';
                $cardClass = 'package-card' . ($featured ? ' package-card--featured' : '');
                $anchor = $key === 'extended' ? 'extended' : 'base';
                ?>
                <article class="<?php echo webstar_h($cardClass); ?>" id="<?php echo webstar_h($anchor); ?>">
                    <?php if ($featured) : ?>
                        <span class="package-card__badge"><?php echo webstar_h((string) $plan['badge']); ?></span>
                    <?php endif; ?>
                    <h2 class="package-card__title"><?php echo webstar_h((string) $plan['title']); ?></h2>
                    <p class="package-card__price"><?php echo webstar_h((string) $plan['price']); ?> <span class="plan-price__period"><?php echo webstar_h((string) $plan['period']); ?></span></p>
                    <ul class="package-card__list">
                        <?php foreach ($plan['includes'] as $item) : ?>
                            <li><?php echo webstar_h((string) $item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h(webstar_url('book.php')); ?>?plan=<?php echo webstar_h((string) ($plan['slug'] ?? '')); ?>">Book a 1-on-1</a>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="home-section__textbox"><a href="<?php echo webstar_h(webstar_url('services.php')); ?>">All services</a> · <a href="<?php echo webstar_h(webstar_url('contact.php#inquiry')); ?>">Ask a question</a></p>
    </div>
</section>

<?php
$faqItems = $planFaqs;
$faqHeading = 'FAQ';
$faqSectionId = 'hosting-faq';
$faqSectionClass = 'home-section home-section--panel';
include __DIR__ . '/library/faq-section.php';
?>
<?php include __DIR__ . '/library/layout-end.php'; ?>