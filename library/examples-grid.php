<?php

declare(strict_types=1);

/**
 * Portfolio grid — expects webstar_examples() from helpers.php.
 * Optional: set $webstarExamplesForGrid to a filtered list before include.
 *
 * @var list<array<string, mixed>>|null $webstarExamplesForGrid
 */
$examplesForGrid = isset($webstarExamplesForGrid) && is_array($webstarExamplesForGrid)
    ? $webstarExamplesForGrid
    : webstar_examples();
?>
<div class="examples-grid">
    <?php foreach ($examplesForGrid as $example) :
        $packageSlug = trim((string) ($example['package_slug'] ?? ''));
        $title = (string) $example['title'];
        $siteUrl = (string) $example['url'];
        $description = trim((string) ($example['description'] ?? ''));
        $testing = (($example['status'] ?? '') === 'testing');
        ?>
        <article class="example-panel">
            <?php
            $thumb = trim((string) ($example['thumbnail'] ?? ''));
            if ($thumb !== '') :
                ?>
                <a class="example-panel__media" href="<?php echo webstar_h($siteUrl); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo webstar_picture($thumb, [
                        'alt' => $title . ' website screenshot',
                        'width' => 640,
                        'height' => 400,
                        'loading' => 'lazy',
                    ]); ?>
                </a>
            <?php else : ?>
                <a class="example-panel__media example-panel__media--placeholder" href="<?php echo webstar_h($siteUrl); ?>" target="_blank" rel="noopener noreferrer">
                    <span><?php echo webstar_h($title); ?></span>
                </a>
            <?php endif; ?>
            <div class="example-panel__body example-panel__body--compact">
                <?php if ($testing) : ?>
                    <p class="example-panel__type">In testing</p>
                <?php endif; ?>
                <h2 class="example-panel__title"><?php echo webstar_h($title); ?></h2>
                <?php if ($description !== '') : ?>
                    <p class="example-panel__desc"><?php echo webstar_h($description); ?></p>
                <?php endif; ?>
                <div class="example-panel__actions">
                    <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h($siteUrl); ?>" target="_blank" rel="noopener noreferrer">Visit live site</a>
                    <?php if ($packageSlug !== '') : ?>
                        <a class="home-section__btn home-section__btn--secondary" href="<?php echo webstar_h(webstar_package_url($packageSlug)); ?>">Start similar project</a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>