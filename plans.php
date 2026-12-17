<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
$config = webstar_config();
$currentPage = 'plans';
$hostingPlans = webstar_hosting_plans();
$pageTitle = 'Webstar Hosting | Metro Detroit | Webstar';
$pageDescription = '[Meta description: Webstar Hosting]';
$canonicalPath = 'plans/';

$planFaqs = [
    [
        'q' => '[FAQ question]',
        'a' => '[FAQ answer]',
    ],
];

$jsonLd = json_encode([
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
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

include __DIR__ . '/library/layout-start.php';
?>
<section class="home-section home-section--night" id="hosting">
    <div class="home-section__inner">
        <h1 class="home-section__heading">Webstar Hosting</h1>
        <p class="home-section__textbox"><!-- COPY: hosting intro -->[Hosting intro]</p>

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
                    <p class="package-card__summary"><?php echo webstar_h((string) $plan['summary']); ?></p>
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

<?php if ($planFaqs !== []) : ?>
<section class="home-section home-section--panel" id="hosting-faq">
    <div class="home-section__inner">
        <h2 class="home-section__heading">FAQ</h2>
        <div class="faq-list">
            <?php foreach ($planFaqs as $faq) : ?>
                <details>
                    <summary><?php echo webstar_h($faq['q']); ?></summary>
                    <p><?php echo webstar_h($faq['a']); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/library/layout-end.php'; ?>