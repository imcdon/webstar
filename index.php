<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
require __DIR__ . '/library/article-helpers.php';
require __DIR__ . '/library/faq-helpers.php';
$config = webstar_config();
$homeArticles = webstar_articles_sorted();
$currentPage = 'home';
$headerVariant = 'home-immersive';
$pageTitle = 'Web Design & Marketing for Metro Detroit | Webstar';
$pageDescription = 'Custom-coded websites, integrations, local SEO, custom content, and hosting for Metro Detroit and Michigan small businesses. Base websites from $500.';
$canonicalPath = '';
$heroImage = 'assets/images/new-home-page.jpg';
$heroWebp = webstar_webp_sibling($heroImage);
$heroWebp800 = is_file(__DIR__ . '/assets/images/new-home-page-800.webp') ? 'assets/images/new-home-page-800.webp' : '';
$heroV = is_file(__DIR__ . '/' . $heroImage) ? (string) filemtime(__DIR__ . '/' . $heroImage) : '1';
$heroWebpV = ($heroWebp !== '' && is_file(__DIR__ . '/' . $heroWebp)) ? (string) filemtime(__DIR__ . '/' . $heroWebp) : $heroV;
$heroWebp800V = $heroWebp800 !== '' ? (string) filemtime(__DIR__ . '/' . $heroWebp800) : $heroWebpV;
$heroWebpSrcset = $heroWebp !== ''
    ? ($heroWebp800 !== ''
        ? webstar_url($heroWebp800) . '?v=' . $heroWebp800V . ' 800w, ' . webstar_url($heroWebp) . '?v=' . $heroWebpV . ' 1600w'
        : webstar_url($heroWebp) . '?v=' . $heroWebpV)
    : '';
$preloadImages = [
    $heroWebp !== ''
        ? [
            'srcset' => $heroWebpSrcset,
            'sizes' => '100vw',
            'type' => 'image/webp',
        ]
        : ['path' => $heroImage, 'query' => 'v=' . $heroV],
];

$homeFaqs = webstar_site_faqs('home');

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

$ldGraphs = [$businessLd];
$faqLd = webstar_faq_json_ld($homeFaqs);
if ($faqLd !== null) {
    $ldGraphs[] = $faqLd;
}

$jsonLd = json_encode(
    count($ldGraphs) === 1 ? $ldGraphs[0] : $ldGraphs,
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
include __DIR__ . '/library/layout-start.php';
?>
<section class="home-hero home-hero--immersive" aria-label="Home">
    <div class="home-hero__media">
        <picture>
            <?php if ($heroWebpSrcset !== '') : ?>
            <source srcset="<?php echo webstar_h($heroWebpSrcset); ?>" sizes="100vw" type="image/webp">
            <?php endif; ?>
            <img
                class="home-hero__img"
                src="<?php echo webstar_h(webstar_url($heroImage) . '?v=' . $heroV); ?>"
                alt=""
                width="1600"
                height="900"
                fetchpriority="high"
                decoding="async"
            >
        </picture>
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
        <div class="package-grid package-grid--home">
            <?php foreach (webstar_services() as $svc) :
                $featured = ($svc['badge'] ?? '') !== '';
                $slug = (string) $svc['slug'];
                $cardClass = 'package-card package-card--home' . ($featured ? ' package-card--featured' : '');
                if ($slug === 'base-website') {
                    $cardClass .= ' package-card--home-price-compact';
                }
                $href = !empty($svc['plans_hub'])
                    ? webstar_url('plans.php')
                    : webstar_service_url($slug);
                ?>
                <article class="<?php echo webstar_h($cardClass); ?>">
                    <?php if ($featured) : ?>
                        <span class="package-card__badge"><?php echo webstar_h((string) $svc['badge']); ?></span>
                    <?php endif; ?>
                    <div class="package-card__content">
                        <h3 class="package-card__title"><?php echo webstar_h((string) $svc['title']); ?></h3>
                        <p class="package-card__summary"><?php echo webstar_h((string) $svc['summary']); ?></p>
                    </div>
                    <div class="package-card__footer">
                        <p class="package-card__price"><?php echo webstar_h((string) $svc['price']); ?></p>
                        <a class="package-card__read-more" href="<?php echo webstar_h($href); ?>">Read more</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/library/as-seen-on.php';
include __DIR__ . '/library/social-proof-band.php';
?>

<section class="home-section home-section--night process-home" id="process">
    <div class="home-section__inner process-home__inner">
        <h2 class="home-section__heading process-home__heading">How it works</h2>
        <ol class="process-home__steps">
            <li class="process-home__step">
                <p class="process-home__step-text"><strong>Book a 1-on-1 or call Ian</strong> — Narrow down your business needs, features, and Ian will get a feel for your brand&rsquo;s image.</p>
            </li>
            <li class="process-home__step">
                <p class="process-home__step-text">Fill out the <a href="<?php echo webstar_h(webstar_url('intake.php#intake')); ?>">intake form</a>, supply the intake materials, and pay the deposit.</p>
            </li>
            <li class="process-home__step">
                <p class="process-home__step-text">See your deliverables being built in the <a href="<?php echo webstar_h(webstar_url('portal/')); ?>">client portal</a> in real time.</p>
            </li>
            <li class="process-home__step">
                <p class="process-home__step-text">When you&rsquo;re happy with the finished product, pay the other half of the deposit, and your deliverables will be deployed.</p>
            </li>
            <li class="process-home__step">
                <p class="process-home__step-text">Host and grow your online presence over time as your business changes and grows.</p>
            </li>
        </ol>
        <div class="process-home__actions hero__actions">
            <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h(webstar_url('book.php')); ?>">Book a 1-on-1</a>
            <?php if (webstar_phone_display() !== '') : ?>
                <a class="home-section__btn home-section__btn--secondary process-home__call" href="<?php echo webstar_h(webstar_phone_href()); ?>">
                    <svg class="process-home__call-icon" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 0 0-1.01.24l-1.57 1.57c-2.83-1.44-5.15-3.75-6.59-6.59l1.57-1.57a.996.996 0 0 0 .24-1.01A11.96 11.96 0 0 1 8.63 4.1a1 1 0 0 0-.99-.86h-3.5a1 1 0 0 0-1 1C3 13.39 10.61 21 20.49 21a1 1 0 0 0 1-1v-3.51a1 1 0 0 0-.88-.99z"/>
                    </svg>
                    <span class="process-home__call-num"><?php echo webstar_h(webstar_phone_display()); ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="home-section home-section--night home-read-more" id="explore">
    <div class="home-section__inner">
        <h2 class="home-section__heading home-read-more__heading">Read more from Webstar</h2>
        <div class="home-read-more__carousel" data-read-more-carousel>
            <button type="button" class="home-read-more__arrow home-read-more__arrow--prev" data-read-more-prev aria-label="Show previous articles">
                <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
                    <path fill="currentColor" d="M14.5 5.5 8 12l6.5 6.5 1.4-1.4L10.8 12l5.1-5.1-1.4-1.4z"/>
                </svg>
            </button>
            <div class="home-read-more__viewport" data-read-more-viewport tabindex="0">
                <ul class="home-read-more__track" data-read-more-track>
                    <?php foreach ($homeArticles as $article) :
                        $slug = (string) ($article['slug'] ?? '');
                        if ($slug === '') {
                            continue;
                        }
                        ?>
                        <li class="home-read-more__panel">
                            <a class="home-read-more__panel-link" href="<?php echo webstar_h(webstar_article_url($slug)); ?>">
                                <h3 class="home-read-more__panel-title"><?php echo webstar_h((string) ($article['title'] ?? $slug)); ?></h3>
                                <p class="home-read-more__panel-excerpt"><?php echo webstar_h((string) ($article['excerpt'] ?? $article['meta_description'] ?? '')); ?></p>
                                <?php if (!empty($article['published'])) : ?>
                                    <time class="home-read-more__panel-date" datetime="<?php echo webstar_h((string) $article['published']); ?>"><?php echo webstar_h(date('F j, Y', strtotime((string) $article['published']))); ?></time>
                                <?php endif; ?>
                                <span class="home-read-more__panel-cta">Read article</span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <button type="button" class="home-read-more__arrow home-read-more__arrow--next" data-read-more-next aria-label="Show more articles">
                <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
                    <path fill="currentColor" d="M9.5 5.5 16 12l-6.5 6.5-1.4-1.4L13.2 12 8.1 6.9l1.4-1.4z"/>
                </svg>
            </button>
        </div>
    </div>
</section>

<?php
$faqItems = $homeFaqs;
$faqHeading = 'FAQ';
$faqSectionId = 'faq';
$faqSectionClass = 'home-section home-section--night';
include __DIR__ . '/library/faq-section.php';
?>

<?php include __DIR__ . '/library/site-cta-band.php'; ?>
<?php include __DIR__ . '/library/layout-end.php'; ?>