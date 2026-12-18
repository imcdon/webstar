<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
require __DIR__ . '/library/article-helpers.php';
require __DIR__ . '/library/faq-helpers.php';

$currentPage = 'resources';
$pageTitle = 'Small Business Website Guides | Webstar';
$pageDescription = 'Practical guides on website cost, Google Business Profile, launch checklists, and Wix alternatives for Metro Detroit and Michigan small businesses.';
$canonicalPath = 'resources/';

$articles = webstar_articles_sorted();
$resourcesFaqs = webstar_site_faqs('resources-hub');

$itemList = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Webstar resources and guides',
    'itemListElement' => [],
];
$pos = 1;
foreach ($articles as $article) {
    $slug = (string) ($article['slug'] ?? '');
    if ($slug === '') {
        continue;
    }
    $itemList['itemListElement'][] = [
        '@type' => 'ListItem',
        'position' => $pos++,
        'name' => (string) ($article['title'] ?? $slug),
        'url' => webstar_production_site_url('resources/' . rawurlencode($slug) . '/'),
    ];
}
$ldGraphs = [$itemList];
if (count($resourcesFaqs) >= 2) {
    $faqLd = webstar_faq_json_ld($resourcesFaqs);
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
<section class="home-section home-section--night resources-hub">
    <div class="home-section__inner">
        <h1 class="home-section__heading">Guides &amp; Resources: read case studies, how-tos, and more!</h1>
        <ul class="resources-list">
            <?php foreach ($articles as $article) :
                $slug = (string) ($article['slug'] ?? '');
                $title = (string) ($article['title'] ?? $slug);
                $thumb = trim((string) ($article['thumbnail'] ?? ''));
                ?>
                <li class="resources-panel">
                    <a class="resources-panel__link" href="<?php echo webstar_h(webstar_article_url($slug)); ?>">
                        <?php if ($thumb !== '') : ?>
                            <span class="resources-panel__thumb">
                                <?php echo webstar_picture($thumb, [
                                    'alt' => '',
                                    'width' => 420,
                                    'height' => 280,
                                    'loading' => 'lazy',
                                ]); ?>
                            </span>
                        <?php else : ?>
                            <span class="resources-panel__thumb resources-panel__thumb--placeholder" aria-hidden="true">
                                <span class="resources-panel__thumb-label">Thumbnail</span>
                            </span>
                        <?php endif; ?>
                        <span class="resources-panel__content">
                            <span class="resources-panel__title"><?php echo webstar_h($title); ?></span>
                            <span class="resources-panel__meta"><?php echo webstar_h((string) ($article['excerpt'] ?? $article['meta_description'] ?? '')); ?></span>
                            <?php if (!empty($article['published'])) : ?>
                                <span class="resources-panel__date"><?php echo webstar_h(date('F j, Y', strtotime((string) $article['published']))); ?></span>
                            <?php endif; ?>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="home-section__textbox">
            <a href="<?php echo webstar_h(webstar_url('services.php')); ?>">View services</a> ·
            <a href="<?php echo webstar_h(webstar_url('service-areas.php')); ?>">Service areas</a> ·
            <a href="<?php echo webstar_h(webstar_url('industries.php')); ?>">Industries</a>
        </p>
    </div>
</section>
<?php
$faqItems = $resourcesFaqs;
$faqHeading = 'FAQ';
$faqSectionId = 'resources-faq';
$faqSectionClass = 'home-section home-section--panel';
include __DIR__ . '/library/faq-section.php';
?>
<?php include __DIR__ . '/library/layout-end.php'; ?>
