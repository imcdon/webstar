<?php

declare(strict_types=1);

$ctaBandClass = 'cta-band';
if (!empty($ctaBandExtraClass)) {
    $ctaBandClass .= ' ' . (string) $ctaBandExtraClass;
}
?>
<div class="<?php echo webstar_h($ctaBandClass); ?>">
    <h2 class="cta-band__heading">Ignite your online presence</h2>
    <div class="hero__actions cta-band__actions">
        <a class="home-section__btn home-section__btn--primary" href="<?php echo webstar_h(webstar_url('book.php')); ?>">Book a 1-on-1</a>
        <?php if (webstar_phone_display() !== '') : ?>
            <a class="home-section__btn home-section__btn--secondary cta-band__call" href="<?php echo webstar_h(webstar_phone_href()); ?>">
                <svg class="cta-band__call-icon" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">
                    <path fill="currentColor" d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 0 0-1.01.24l-1.57 1.57c-2.83-1.44-5.15-3.75-6.59-6.59l1.57-1.57a.996.996 0 0 0 .24-1.01A11.96 11.96 0 0 1 8.63 4.1a1 1 0 0 0-.99-.86h-3.5a1 1 0 0 0-1 1C3 13.39 10.61 21 20.49 21a1 1 0 0 0 1-1v-3.51a1 1 0 0 0-.88-.99z"/>
                </svg>
                <span class="cta-band__call-num"><?php echo webstar_h(webstar_phone_display()); ?></span>
            </a>
        <?php endif; ?>
    </div>
</div>