<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
$currentPage = 'examples';
$pageTitle = 'Website Examples & Client Work | Webstar';
$pageDescription = 'Live websites built by Webstar Business Services. Metro Detroit web design with clear packages and intake.';
$canonicalPath = 'examples/';
include __DIR__ . '/library/layout-start.php';
?>
<section class="home-section home-section--night">
    <div class="home-section__inner">
        <h1 class="home-section__heading">Examples &amp; client work</h1>
        <p class="home-section__textbox examples-lead">Live client sites you can visit today. More examples are added when projects launch on their own domains.</p>
        <?php include __DIR__ . '/library/examples-grid.php'; ?>
    </div>
</section>

<?php include __DIR__ . '/library/site-cta-band.php'; ?>
<?php include __DIR__ . '/library/layout-end.php'; ?>
