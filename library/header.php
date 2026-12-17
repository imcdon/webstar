<?php
declare(strict_types=1);
if (!isset($currentPage)) {
    $currentPage = '';
}
if (!isset($headerVariant)) {
    $headerVariant = 'full';
}
$config = webstar_config();
$navItems = [
    ['id' => 'home', 'label' => 'Home', 'href' => webstar_url('index.php')],
    ['id' => 'services', 'label' => 'Services', 'href' => webstar_url('services.php')],
    ['id' => 'plans', 'label' => 'Hosting', 'href' => webstar_url('plans.php')],
    ['id' => 'resources', 'label' => 'Resources', 'href' => webstar_url('resources.php')],
    ['id' => 'examples', 'label' => 'Examples', 'href' => webstar_url('examples.php')],
    ['id' => 'about', 'label' => 'About', 'href' => webstar_url('about.php')],
    ['id' => 'contact', 'label' => 'Contact', 'href' => webstar_url('contact.php')],
    ['id' => 'portal', 'label' => 'Client Portal', 'href' => webstar_url('portal/')],
    ['id' => 'book', 'label' => 'Book a 1-on-1', 'href' => webstar_url('book.php'), 'cta' => true],
];
$headerClass = 'site-header';
if ($headerVariant === 'home-immersive') {
    $headerClass .= ' site-header--immersive';
}
$logoSrc = 'assets/images/logo-new-white-text.png';
$logoClass = 'site-header__logo-img';
?>
<header class="<?php echo webstar_h($headerClass); ?>">
    <?php if ($headerVariant !== 'home-immersive') : ?>
    <div class="site-header__brand">
        <a href="<?php echo webstar_h(webstar_url('index.php')); ?>" class="site-header__logo">
            <img src="<?php echo webstar_h(webstar_url($logoSrc)); ?>" alt="<?php echo webstar_h($config['business_name']); ?>" class="<?php echo webstar_h($logoClass); ?>" width="320" height="76">
        </a>
    </div>
    <?php endif; ?>
    <div class="site-header__actions">
        <?php if (webstar_phone_display() !== '') : ?>
            <a class="site-header__phone" href="<?php echo webstar_h(webstar_phone_href()); ?>"><?php echo webstar_h(webstar_phone_display()); ?></a>
        <?php endif; ?>
        <button type="button" class="site-header__menu-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu">
            <span class="site-header__menu-label" aria-hidden="true">
                <span class="site-header__menu-word site-header__menu-word--open">Menu</span>
                <span class="site-header__menu-word site-header__menu-word--close">Close</span>
            </span>
            <svg class="site-header__star" viewBox="0 0 40 40" width="40" height="40" aria-hidden="true" focusable="false">
                <path class="site-header__star-shape" d="M20 4 C21.2 14.2 25.8 18.8 36 20 C25.8 21.2 21.2 25.8 20 36 C18.8 25.8 14.2 21.2 4 20 C14.2 18.8 18.8 14.2 20 4 Z" />
                <line class="site-header__star-axis" x1="20" y1="6" x2="20" y2="34" />
                <line class="site-header__star-axis" x1="6" y1="20" x2="34" y2="20" />
            </svg>
        </button>
    </div>
    <nav id="site-nav" class="site-header__nav" aria-label="Site navigation" inert>
        <span class="site-header__nav-horizon" aria-hidden="true"></span>
        <ul class="site-header__nav-list">
            <?php foreach ($navItems as $index => $item) : ?>
                <?php
                $isActive = $currentPage === $item['id'];
                $linkClass = 'site-header__nav-link';
                if ($isActive) {
                    $linkClass .= ' is-active';
                }
                if (!empty($item['cta'])) {
                    $linkClass .= ' site-header__nav-link--cta';
                }
                ?>
                <li class="site-header__nav-item" style="--nav-index: <?php echo (int) $index; ?>;">
                    <a href="<?php echo webstar_h($item['href']); ?>" class="<?php echo webstar_h($linkClass); ?>" <?php echo $isActive ? 'aria-current="page"' : ''; ?>><?php echo webstar_h($item['label']); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>