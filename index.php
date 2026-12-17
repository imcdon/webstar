<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
$config = webstar_config();
$currentPage = 'home';
$headerVariant = 'home-immersive';
$pageTitle = 'Web Design & Marketing for Metro Detroit | Webstar';
$pageDescription = '[Meta description: home]';
$canonicalPath = '';
$heroImage = 'assets/images/new-home-page.jpg';
$heroV = is_file(__DIR__ . '/' . $heroImage) ? (string) filemtime(__DIR__ . '/' . $heroImage) : '1';
$preloadImages = [
    ['path' => $heroImage],
];

$homeFaqs = [
    [
        'q' => '[FAQ question]',
        'a' => '[FAQ answer]',
    ],
];

$businessLd = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => $config['business_name'],
    'url' => webstar_absolute_url(''),
    'email' => $config['email'],
    'image' => webstar_absolute_url('assets/images/logo-new.png'),
    'description' => $pageDescription,
    'areaServed' => $config['service_area'],
    'priceRange' => '$500+',
];
$phoneE164 = webstar_phone_e164();
if ($phoneE164 !== '') {
    $businessLd['telephone'] = $phoneE164;
}
$sameAs = array_values(array_filter(array_map('strval', $config['sameAs'] ?? [])));
if ($sameAs !== []) {
    $businessLd['sameAs'] = $sameAs;
}

$faqLd = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static function (array $item): array {
        return [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ];
    }, $homeFaqs),
];

$jsonLd = json_encode([$businessLd, $faqLd], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
include __DIR__ . '/library/layout-start.php';
?>
<section class="home-hero home-hero--immersive" aria-label="Home">
    <div class="home-hero__media">
        <img
            class="home-hero__img"
            src="<?php echo webstar_h(webstar_url($heroImage) . '?v=' . $heroV); ?>"
            alt=""
            width="5034"
            height="2832"
            fetchpriority="high"
            decoding="async"
        >
    </div>
    <div class="home-hero__panel">
        <h1 class="home-hero__title">Building Web Presence for Metro Detroit and Beyond</h1>
        <p class="home-hero__lede">Build a foundation with a base website with a hosting plan, then grow with integrations, Local Search Engine Optimization, and content creation.</p>
        <div class="home-hero__actions">
            <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h(webstar_url('services.php')); ?>">Services</a>
            <a class="home-section__btn home-section__btn--secondary home-hero__btn-secondary" href="<?php echo webstar_h(webstar_url('examples.php')); ?>">Examples</a>
        </div>
    </div>
</section>

<section class="home-section home-section--night" id="services-preview">
    <div class="home-section__inner">
        <h2 class="home-section__heading">Services</h2>
        <p class="home-section__textbox">Whether you're an established company looking to bolster your online presence or just starting out, see which services are right for you.</p>
        <div class="package-grid">
            <?php foreach (webstar_services() as $svc) :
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
                    <h3 class="package-card__title"><?php echo webstar_h((string) $svc['title']); ?></h3>
                    <p class="package-card__price"><?php echo webstar_h((string) $svc['price']); ?></p>
                    <p class="package-card__summary"><?php echo webstar_h((string) $svc['summary']); ?></p>
                    <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h($href); ?>">View service</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/library/as-seen-on.php';
include __DIR__ . '/library/social-proof-band.php';
?>

<section class="home-section home-section--night" id="process">
    <div class="home-section__inner">
        <h2 class="home-section__heading">How it works</h2>
        <ol class="home-section__textbox">
            <li><!-- COPY: process step 1 -->[Process step 1]</li>
            <li><!-- COPY: process step 2 -->[Process step 2]</li>
            <li><!-- COPY: process step 3 -->[Process step 3]</li>
            <li><!-- COPY: process step 4 -->[Process step 4]</li>
            <li><!-- COPY: process step 5 -->[Process step 5]</li>
        </ol>
        <p class="home-section__textbox">
            <a href="<?php echo webstar_h(webstar_url('process.php')); ?>">See the full process</a>,
            <a href="<?php echo webstar_h(webstar_url('services.php')); ?>">view all services</a>, or
            <a href="<?php echo webstar_h(webstar_url('examples.php')); ?>">see client examples</a>.
        </p>
    </div>
</section>

<section class="home-section home-section--night" id="explore">
    <div class="home-section__inner">
        <h2 class="home-section__heading">Explore by city, industry, or guide</h2>
        <p class="home-section__textbox"><!-- COPY: explore intro -->[Explore intro]</p>
        <p class="home-section__textbox">
            <a href="<?php echo webstar_h(webstar_url('service-areas/')); ?>">Service areas</a>
            · <a href="<?php echo webstar_h(webstar_url('industries/')); ?>">Industries</a>
            · <a href="<?php echo webstar_h(webstar_url('resources/')); ?>">Resources</a>
            · <a href="<?php echo webstar_h(webstar_url('web-design-services-metro-detroit/')); ?>">Metro Detroit web design</a>
        </p>
    </div>
</section>

<section class="home-section home-section--night" id="faq">
    <div class="home-section__inner">
        <h2 class="home-section__heading">FAQ</h2>
        <div class="faq-list">
            <?php foreach ($homeFaqs as $faq) : ?>
                <details>
                    <summary><?php echo webstar_h($faq['q']); ?></summary>
                    <p><?php echo webstar_h($faq['a']); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="cta-band">
    <p><!-- COPY: bottom CTA -->[Bottom CTA]</p>
    <div class="hero__actions">
        <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h(webstar_url('book.php')); ?>">Book a free 1-on-1</a>
        <a class="home-section__btn home-section__btn--secondary" href="<?php echo webstar_h(webstar_url('contact.php#inquiry')); ?>">General questions</a>
    </div>
</div>
<?php include __DIR__ . '/library/layout-end.php'; ?>