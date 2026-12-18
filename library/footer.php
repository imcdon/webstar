<?php
$config = webstar_config();
$seoFooter = webstar_seo_footer_links(6);
$footerSocials = array_values(array_filter([
    [
        'id' => 'linkedin',
        'label' => 'LinkedIn',
        'url' => trim((string) ($config['linkedin_url'] ?? '')),
        'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>',
    ],
    [
        'id' => 'facebook',
        'label' => 'Facebook',
        'url' => trim((string) ($config['facebook_url'] ?? '')),
        'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.99 3.66 9.12 8.44 9.88v-6.99H7.9V12h2.54V9.8c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99C18.34 21.12 22 16.99 22 12z"/></svg>',
    ],
    [
        'id' => 'instagram',
        'label' => 'Instagram',
        'url' => trim((string) ($config['instagram_url'] ?? '')),
        'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>',
    ],
    [
        'id' => 'yelp',
        'label' => 'Yelp',
        'url' => trim((string) ($config['yelp_url'] ?? '')),
        'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12.2 2c.7-.1 1.3.4 1.4 1.1l.9 6.2c.1.7-.5 1.3-1.2 1.2l-1.9-.3c-.6-.1-1-.6-1-1.2l.4-5.9c0-.6.7-1.1 1.4-1.1zm-6.1 8.5c-.4-.6-.2-1.4.4-1.7l1.7-.9c.6-.3 1.4-.1 1.7.5l2.7 5.2c.3.6-.1 1.4-.8 1.4l-4.5-.2c-.6 0-1.1-.5-1.2-1.1l-.0-3.2zm1.5 9.8c-.6-.3-.9-1.1-.6-1.7l2.5-4.9c.3-.6 1.1-.8 1.7-.4l1.5 1c.5.4.7 1.1.4 1.7l-3.1 4.5c-.4.6-1.2.7-1.8.3l-.6-.5zm10.6-3.7c.7.2 1 .9.8 1.6l-.6 1.8c-.2.7-.9 1-1.6.8l-4.9-2.2c-.6-.3-.8-1.1-.3-1.6l1.2-1.3c.4-.5 1.1-.6 1.7-.3l3.7 1.2zm.7-6.1c.6.4.8 1.2.4 1.8l-1 1.6c-.4.6-1.2.8-1.8.4l-3.8-2.9c-.6-.4-.6-1.3 0-1.7l3.7-2.4c.6-.4 1.4-.2 1.8.4l.7 2.8z"/></svg>',
    ],
    [
        'id' => 'google-maps',
        'label' => 'Google Maps',
        'url' => trim((string) ($config['google_maps_url'] ?? '')),
        'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>',
    ],
    [
        'id' => 'google-review',
        'label' => 'Leave a Google review',
        'url' => trim((string) ($config['google_review_url'] ?? '')),
        'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>',
    ],
], static function (array $item): bool {
    return $item['url'] !== '';
}));
?>
<footer class="site-footer">
    <div class="site-footer__inner">
        <a href="<?php echo webstar_h(webstar_url('index.php')); ?>" class="site-footer__logo-link">
            <?php echo webstar_picture('assets/images/logo-new-white-text.png', ['alt' => (string) $config['business_name'], 'class' => 'site-footer__logo', 'width' => 640, 'height' => 327, 'loading' => 'lazy']); ?>
        </a>
        <p class="site-footer__contact">
            <?php if (webstar_phone_display() !== '') : ?>
                Phone: <a href="<?php echo webstar_h(webstar_phone_href()); ?>" class="site-footer__link"><?php echo webstar_h(webstar_phone_display()); ?></a>
                <span class="site-footer__contact-sep" aria-hidden="true"> · </span>
            <?php endif; ?>
            Email: <a href="mailto:<?php echo webstar_h($config['email']); ?>" class="site-footer__link"><?php echo webstar_h($config['email']); ?></a>
        </p>
        <p class="site-footer__area">Service area: <?php echo webstar_h($config['service_area']); ?></p>

        <?php if ($footerSocials !== []) : ?>
            <nav class="site-footer__socials" aria-label="Social profiles and reviews">
                <ul class="site-footer__social-list">
                    <?php foreach ($footerSocials as $social) : ?>
                        <li>
                            <a href="<?php echo webstar_h($social['url']); ?>" class="site-footer__social-link" target="_blank" rel="noopener noreferrer">
                                <?php echo $social['icon']; ?>
                                <span><?php echo webstar_h($social['label']); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>

        <div class="site-footer__grid">
            <nav class="site-footer__sitemap" aria-label="Footer sitemap">
                <p class="site-footer__sitemap-title">Sitemap</p>
                <ul class="site-footer__sitemap-list">
                    <li><a href="<?php echo webstar_h(webstar_url('index.php')); ?>" class="site-footer__link">Home</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('services.php')); ?>" class="site-footer__link">Services</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('plans.php')); ?>" class="site-footer__link">Hosting</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('process.php')); ?>" class="site-footer__link">Process</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('resources.php')); ?>" class="site-footer__link">Resources</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('service-areas.php')); ?>" class="site-footer__link">Service areas</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('industries.php')); ?>" class="site-footer__link">Industries</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('examples.php')); ?>" class="site-footer__link">Examples</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('reviews.php')); ?>" class="site-footer__link">Reviews</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('about.php')); ?>" class="site-footer__link">About</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('contact.php')); ?>" class="site-footer__link">Contact</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('book.php')); ?>" class="site-footer__link">Book a 1-on-1</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('portal/')); ?>" class="site-footer__link">Client Portal</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('intake.php')); ?>" class="site-footer__link">Project intake</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('privacy.php')); ?>" class="site-footer__link">Privacy</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('terms.php')); ?>" class="site-footer__link">Terms</a></li>
                    <li><a href="<?php echo webstar_h(webstar_url('accessibility.php')); ?>" class="site-footer__link">Accessibility</a></li>
                </ul>
            </nav>

            <?php if ($seoFooter['areas'] !== []) : ?>
                <nav class="site-footer__sitemap" aria-label="Service areas">
                    <p class="site-footer__sitemap-title">Service areas</p>
                    <ul class="site-footer__sitemap-list site-footer__sitemap-list--stack">
                        <?php foreach ($seoFooter['areas'] as $link) : ?>
                            <li><a href="<?php echo webstar_h($link['href']); ?>" class="site-footer__link"><?php echo webstar_h($link['label']); ?></a></li>
                        <?php endforeach; ?>
                        <?php if (($seoFooter['areas_total'] ?? 0) > count($seoFooter['areas'])) : ?>
                            <li><a href="<?php echo webstar_h(webstar_url('service-areas.php')); ?>" class="site-footer__link">All service areas</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>

            <?php if ($seoFooter['industries'] !== []) : ?>
                <nav class="site-footer__sitemap" aria-label="Industries">
                    <p class="site-footer__sitemap-title">Industries</p>
                    <ul class="site-footer__sitemap-list site-footer__sitemap-list--stack">
                        <?php foreach ($seoFooter['industries'] as $link) : ?>
                            <li><a href="<?php echo webstar_h($link['href']); ?>" class="site-footer__link"><?php echo webstar_h($link['label']); ?></a></li>
                        <?php endforeach; ?>
                        <?php if (($seoFooter['industries_total'] ?? 0) > count($seoFooter['industries'])) : ?>
                            <li><a href="<?php echo webstar_h(webstar_url('industries.php')); ?>" class="site-footer__link">All industries</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>

        <p class="site-footer__meta">&copy; <?php echo date('Y'); ?> <?php echo webstar_h($config['legal_name'] ?? $config['business_name']); ?> · <?php echo webstar_h($config['locality'] ?? 'Metro Detroit'); ?>, <?php echo webstar_h($config['region'] ?? 'MI'); ?>. All rights reserved.</p>
    </div>
</footer>
