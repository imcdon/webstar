<?php

declare(strict_types=1);

/**
 * Reusable FAQ section partial.
 *
 * Expected optional variables before include:
 * - array  $faqItems        List of ['q' => ..., 'a' => ...]
 * - string $faqHeading      Section H2 text (default: 'FAQ')
 * - string $faqSectionId    Optional section id attribute
 * - string $faqSectionClass Section classes (default: 'home-section home-section--night')
 * - string $faqInnerClass   Inner wrapper classes (default: 'home-section__inner')
 */
require_once __DIR__ . '/faq-helpers.php';

$normalizedFaqs = webstar_faqs_normalized(is_array($faqItems ?? null) ? $faqItems : []);
if ($normalizedFaqs === []) {
    return;
}

$heading = trim((string) ($faqHeading ?? 'FAQ'));
if ($heading === '') {
    $heading = 'FAQ';
}
$sectionId = trim((string) ($faqSectionId ?? ''));
$sectionClass = trim((string) ($faqSectionClass ?? 'home-section home-section--night'));
$innerClass = trim((string) ($faqInnerClass ?? 'home-section__inner'));
?>
<section class="<?php echo webstar_h($sectionClass); ?>"<?php echo $sectionId !== '' ? ' id="' . webstar_h($sectionId) . '"' : ''; ?>>
    <div class="<?php echo webstar_h($innerClass); ?>">
        <h2 class="home-section__heading"><?php echo webstar_h($heading); ?></h2>
        <div class="faq-list">
            <?php foreach ($normalizedFaqs as $faq) : ?>
                <details>
                    <summary><?php echo webstar_h($faq['q']); ?></summary>
                    <p><?php echo webstar_h($faq['a']); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
