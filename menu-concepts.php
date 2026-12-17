<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
$currentPage = '';
$config = webstar_config();
$pageTitle = 'Nav menu concepts | Webstar';
$pageDescription = 'Internal showcase of five navigation trigger and dropdown concepts for Webstar Business Services.';
$robotsMeta = 'noindex, nofollow';
$skipCanonical = true;
$skipMobileCta = true;

$cssPath = __DIR__ . '/assets/css/menu-concepts.css';
$jsPath = __DIR__ . '/scripts/menu-concepts.js';
$extraHead = '<link rel="stylesheet" href="' . webstar_h(webstar_url('assets/css/menu-concepts.css')) . '?v=' . (int) @filemtime($cssPath) . '">';
$extraScripts = '<script src="' . webstar_h(webstar_url('scripts/menu-concepts.js')) . '?v=' . (int) @filemtime($jsPath) . '" defer></script>';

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

$activePreviewId = 'services';
$logoUrl = webstar_url('assets/images/logo-new-white-text.png');

$navById = [];
foreach ($navItems as $item) {
    $navById[$item['id']] = $item;
}

$sheetGroups = [
    'Work' => [$navById['services'], $navById['plans'], $navById['resources'], $navById['examples']],
    'Company' => [$navById['home'], $navById['about'], $navById['contact'], $navById['portal']],
];
$bookItem = $navById['book'];

$primaryItems = array_values(array_filter($navItems, static function (array $item): bool {
    return empty($item['cta']);
}));

$demos = [
    [
        'num' => 1,
        'slug' => 'tab',
        'title' => 'Index tab',
        'rationale' => 'Gold-edged tab notched into the right edge of the bar; panel drops flush with matching width and no gap.',
        'canvas' => 'inner',
    ],
    [
        'num' => 2,
        'slug' => 'star',
        'title' => 'Star latch',
        'rationale' => 'Four-point star rotates 45 degrees into an X; panel fades in beneath a gold horizon rule.',
        'canvas' => 'inner',
    ],
    [
        'num' => 3,
        'slug' => 'signal',
        'title' => 'Signal bars',
        'rationale' => 'Two staggered gold bars slide apart while the panel unfolds from the right edge; CTA pinned to the bottom.',
        'canvas' => 'inner',
    ],
    [
        'num' => 4,
        'slug' => 'sheet',
        'title' => 'Command sheet',
        'rationale' => 'Labeled pill trigger with chevron; wider sheet grouping links into Work and Company above a CTA footer.',
        'canvas' => 'inner',
    ],
    [
        'num' => 5,
        'slug' => 'veil',
        'title' => 'Full veil',
        'rationale' => 'Minimal trigger opens a fixed dark scrim below the bar with an editorial link column on the right.',
        'canvas' => 'hero',
    ],
];

/**
 * Render the mock brand logo clipped cleanly inside the 15vh / 20vh bar.
 */
$renderBrand = static function () use ($logoUrl): void {
    ?>
    <div class="menu-demo__brand" aria-hidden="true">
        <span class="menu-demo__logo">
            <img src="<?php echo webstar_h($logoUrl); ?>" alt="" class="menu-demo__logo-img" width="320" height="76" decoding="async">
        </span>
    </div>
    <?php
};

/**
 * Render a standard list of demo nav links.
 *
 * @param array<int, array<string, mixed>> $items
 */
$renderLinks = static function (array $items, string $conceptTitle) use ($activePreviewId): void {
    foreach ($items as $idx => $item) {
        $isActive = $item['id'] === $activePreviewId;
        $isCta = !empty($item['cta']);
        $linkClass = 'menu-demo__link';
        if ($isActive) {
            $linkClass .= ' is-active';
        }
        if ($isCta) {
            $linkClass .= ' menu-demo__link--cta';
        }
        ?>
        <li class="menu-demo__item" style="--item-index: <?php echo (int) $idx; ?>;">
            <a href="<?php echo webstar_h((string) $item['href']); ?>"
               class="<?php echo webstar_h($linkClass); ?>"
               data-demo-link="<?php echo webstar_h((string) $item['label']); ?>"
               data-demo-concept="<?php echo webstar_h($conceptTitle); ?>"
               <?php echo $isActive ? 'aria-current="page"' : ''; ?>><?php echo webstar_h((string) $item['label']); ?></a>
        </li>
        <?php
    }
};

include __DIR__ . '/library/layout-start.php';
?>
<section class="menu-showcase__intro home-section home-section--night">
    <div class="home-section__inner">
        <h1 class="menu-showcase__title">Nav menu concepts</h1>
        <p class="menu-showcase__lead">Click each trigger to compare how it opens and closes. Only one stays open at a time, and Escape closes it. Each bar matches the live height (15vh on phone, 20vh on desktop).</p>
        <nav class="menu-showcase__jump" aria-label="Jump to concept">
            <?php foreach ($demos as $demo) : ?>
                <a class="menu-showcase__jump-link" href="#concept-<?php echo (int) $demo['num']; ?>">
                    <?php echo (int) $demo['num']; ?>. <?php echo webstar_h($demo['title']); ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <p class="menu-showcase__status" id="menu-demo-status" role="status" aria-live="polite"></p>
    </div>
</section>

<div class="menu-showcase__list">
    <?php foreach ($demos as $demo) : ?>
        <?php
        $num = (int) $demo['num'];
        $slug = (string) $demo['slug'];
        $title = (string) $demo['title'];
        $panelId = 'menu-demo-panel-' . $num;
        $headingId = 'menu-demo-heading-' . $num;
        $fullTitle = 'Concept ' . $num . ': ' . $title;
        ?>
        <section class="menu-demo menu-demo--<?php echo webstar_h($slug); ?>"
                 id="concept-<?php echo $num; ?>"
                 aria-labelledby="<?php echo webstar_h($headingId); ?>"
                 data-menu-demo="<?php echo $num; ?>"
                 data-menu-slug="<?php echo webstar_h($slug); ?>">
            <div class="menu-demo__meta">
                <div class="home-section__inner menu-demo__meta-inner">
                    <h2 class="menu-demo__title" id="<?php echo webstar_h($headingId); ?>">
                        <span class="menu-demo__num"><?php echo $num; ?>.</span> <?php echo webstar_h($title); ?>
                    </h2>
                    <p class="menu-demo__rationale"><?php echo webstar_h($demo['rationale']); ?></p>
                </div>
            </div>

            <div class="menu-demo__stage menu-demo__stage--<?php echo webstar_h($demo['canvas']); ?>">
                <div class="menu-demo__header" data-demo-header>
                    <?php $renderBrand(); ?>

                    <?php if ($slug === 'tab') : ?>
                        <button type="button"
                                class="menu-demo__trigger menu-demo__trigger--tab"
                                aria-expanded="false"
                                aria-controls="<?php echo webstar_h($panelId); ?>"
                                aria-label="Open menu (Concept 1: Index tab)"
                                data-open-label="Open menu (Concept 1: Index tab)"
                                data-close-label="Close menu (Concept 1: Index tab)"
                                data-demo-trigger>
                            <span class="menu-demo__tab-text" aria-hidden="true">
                                <span class="menu-demo__tab-word menu-demo__tab-word--open">Menu</span>
                                <span class="menu-demo__tab-word menu-demo__tab-word--close">Close</span>
                            </span>
                            <span class="menu-demo__tab-mark" aria-hidden="true"></span>
                        </button>
                    <?php elseif ($slug === 'star') : ?>
                        <button type="button"
                                class="menu-demo__trigger menu-demo__trigger--star"
                                aria-expanded="false"
                                aria-controls="<?php echo webstar_h($panelId); ?>"
                                aria-label="Open menu (Concept 2: Star latch)"
                                data-open-label="Open menu (Concept 2: Star latch)"
                                data-close-label="Close menu (Concept 2: Star latch)"
                                data-demo-trigger>
                            <svg class="menu-demo__star-svg" viewBox="0 0 40 40" width="40" height="40" aria-hidden="true" focusable="false">
                                <path class="menu-demo__star-shape" d="M20 4 C21.2 14.2 25.8 18.8 36 20 C25.8 21.2 21.2 25.8 20 36 C18.8 25.8 14.2 21.2 4 20 C14.2 18.8 18.8 14.2 20 4 Z" />
                                <line class="menu-demo__star-axis menu-demo__star-axis--v" x1="20" y1="6" x2="20" y2="34" />
                                <line class="menu-demo__star-axis menu-demo__star-axis--h" x1="6" y1="20" x2="34" y2="20" />
                            </svg>
                        </button>
                    <?php elseif ($slug === 'signal') : ?>
                        <button type="button"
                                class="menu-demo__trigger menu-demo__trigger--signal"
                                aria-expanded="false"
                                aria-controls="<?php echo webstar_h($panelId); ?>"
                                aria-label="Open menu (Concept 3: Signal bars)"
                                data-open-label="Open menu (Concept 3: Signal bars)"
                                data-close-label="Close menu (Concept 3: Signal bars)"
                                data-demo-trigger>
                            <span class="menu-demo__signal-bars" aria-hidden="true">
                                <span class="menu-demo__signal-bar menu-demo__signal-bar--top"></span>
                                <span class="menu-demo__signal-close">Close</span>
                                <span class="menu-demo__signal-bar menu-demo__signal-bar--bottom"></span>
                            </span>
                        </button>
                    <?php elseif ($slug === 'sheet') : ?>
                        <button type="button"
                                class="menu-demo__trigger menu-demo__trigger--sheet"
                                aria-expanded="false"
                                aria-controls="<?php echo webstar_h($panelId); ?>"
                                aria-label="Open menu (Concept 4: Command sheet)"
                                data-open-label="Open menu (Concept 4: Command sheet)"
                                data-close-label="Close menu (Concept 4: Command sheet)"
                                data-demo-trigger>
                            <span class="menu-demo__sheet-label" aria-hidden="true">Menu</span>
                            <svg class="menu-demo__sheet-chevron" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false">
                                <path d="M3.5 6L8 10.5L12.5 6" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    <?php elseif ($slug === 'veil') : ?>
                        <button type="button"
                                class="menu-demo__trigger menu-demo__trigger--veil"
                                aria-expanded="false"
                                aria-controls="<?php echo webstar_h($panelId); ?>"
                                aria-label="Open menu (Concept 5: Full veil)"
                                data-open-label="Open menu (Concept 5: Full veil)"
                                data-close-label="Close menu (Concept 5: Full veil)"
                                data-demo-trigger>
                            <span class="menu-demo__veil-text" aria-hidden="true">
                                <span class="menu-demo__veil-word menu-demo__veil-word--open">Menu</span>
                                <span class="menu-demo__veil-word menu-demo__veil-word--close">Close</span>
                            </span>
                            <span class="menu-demo__veil-lines" aria-hidden="true">
                                <span class="menu-demo__veil-line menu-demo__veil-line--top"></span>
                                <span class="menu-demo__veil-line menu-demo__veil-line--bottom"></span>
                            </span>
                        </button>
                    <?php endif; ?>

                    <?php if ($slug === 'signal') : ?>
                        <nav id="<?php echo webstar_h($panelId); ?>"
                             class="menu-demo__panel menu-demo__panel--signal"
                             aria-label="<?php echo webstar_h($fullTitle); ?>"
                             data-demo-panel
                             inert>
                            <ul class="menu-demo__list menu-demo__list--signal">
                                <?php $renderLinks($primaryItems, $fullTitle); ?>
                            </ul>
                            <div class="menu-demo__signal-footer">
                                <a href="<?php echo webstar_h((string) $bookItem['href']); ?>"
                                   class="menu-demo__signal-cta"
                                   data-demo-link="<?php echo webstar_h((string) $bookItem['label']); ?>"
                                   data-demo-concept="<?php echo webstar_h($fullTitle); ?>"><?php echo webstar_h((string) $bookItem['label']); ?></a>
                            </div>
                        </nav>
                    <?php elseif ($slug === 'sheet') : ?>
                        <nav id="<?php echo webstar_h($panelId); ?>"
                             class="menu-demo__panel menu-demo__panel--sheet"
                             aria-label="<?php echo webstar_h($fullTitle); ?>"
                             data-demo-panel
                             inert>
                            <div class="menu-demo__sheet-grid">
                                <?php foreach ($sheetGroups as $groupLabel => $groupItems) : ?>
                                    <div class="menu-demo__sheet-group">
                                        <p class="menu-demo__sheet-heading"><?php echo webstar_h($groupLabel); ?></p>
                                        <ul class="menu-demo__list menu-demo__list--sheet">
                                            <?php $renderLinks($groupItems, $fullTitle); ?>
                                        </ul>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="menu-demo__sheet-footer">
                                <a href="<?php echo webstar_h((string) $bookItem['href']); ?>"
                                   class="menu-demo__sheet-cta"
                                   data-demo-link="<?php echo webstar_h((string) $bookItem['label']); ?>"
                                   data-demo-concept="<?php echo webstar_h($fullTitle); ?>"><?php echo webstar_h((string) $bookItem['label']); ?></a>
                            </div>
                        </nav>
                    <?php elseif ($slug === 'veil') : ?>
                        <div id="<?php echo webstar_h($panelId); ?>"
                             class="menu-demo__panel menu-demo__panel--veil"
                             data-demo-panel
                             data-veil-scrim
                             inert>
                            <div class="menu-demo__veil-inner">
                                <nav class="menu-demo__veil-nav" aria-label="<?php echo webstar_h($fullTitle); ?>">
                                    <ul class="menu-demo__list menu-demo__list--veil">
                                        <?php $renderLinks($navItems, $fullTitle); ?>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    <?php else : ?>
                        <nav id="<?php echo webstar_h($panelId); ?>"
                             class="menu-demo__panel menu-demo__panel--<?php echo webstar_h($slug); ?>"
                             aria-label="<?php echo webstar_h($fullTitle); ?>"
                             data-demo-panel
                             inert>
                            <?php if ($slug === 'star') : ?>
                                <span class="menu-demo__star-horizon" aria-hidden="true"></span>
                            <?php endif; ?>
                            <ul class="menu-demo__list menu-demo__list--<?php echo webstar_h($slug); ?>">
                                <?php $renderLinks($navItems, $fullTitle); ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>

                <div class="menu-demo__canvas" aria-hidden="true">
                    <div class="home-section__inner menu-demo__canvas-inner">
                        <div class="menu-demo__wire-heading"></div>
                        <div class="menu-demo__wire-line menu-demo__wire-line--wide"></div>
                        <div class="menu-demo__wire-line"></div>
                    </div>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<section class="menu-showcase__outro home-section home-section--deep">
    <div class="home-section__inner">
        <p class="menu-showcase__pick">Tell Ian: concept #N</p>
    </div>
</section>
<?php include __DIR__ . '/library/layout-end.php'; ?>
