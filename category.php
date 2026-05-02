<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function clean_get_slug(string $key, int $maxLen = 60): string
{
    $value = (string)($_GET[$key] ?? '');
    $value = trim($value);
    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9\-]/', '', $value) ?? '';
    return substr($value, 0, $maxLen);
}

require_once __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'repository.php';

$categories = repo_categories();

$categorySlug = clean_get_slug('category');
$categoryIndex = [];
foreach ($categories as $cat) {
    $categoryIndex[$cat['slug']] = $cat;
}

$activeCategory = $categorySlug && isset($categoryIndex[$categorySlug]) ? $categoryIndex[$categorySlug] : null;

$filteredTours = repo_tours($activeCategory ? $activeCategory['slug'] : null);

$pageTitle = $activeCategory ? ($activeCategory['name'] . ' | Ethio Tour') : 'Tour Categories | Ethio Tour';
$heroTitle = $activeCategory ? $activeCategory['name'] : 'Browse tours by category';
$heroLead = $activeCategory
    ? 'Filtered tours based on your selected experience. Compare duration and pricing, then view details.'
    : 'Pick a category to see tours that match your travel style in Addis Ababa and beyond.';
$heroImage = $activeCategory ? ('photo/' . $activeCategory['image']) : 'photo/photo2jpg.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse tours by category in Addis Ababa, Ethiopia.">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php" aria-label="Ethio Tour home">
            <span class="brand-mark">ET</span>
            <span>Ethio Tour</span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <nav class="site-nav" aria-label="Main navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="html/place.html">Tours</a></li>
                <li><a href="category.php" aria-current="page">Categories</a></li>
                <li><a href="html/aboutus.html">About</a></li>
                <li><a href="html/serviceus.html">Services</a></li>
                <li><a href="html/contactus.html">Contact</a></li>
            </ul>
        </nav>
        <a class="header-cta" href="html/booking.html">Book Your Tour</a>
    </div>
</header>

<main>
    <section class="page-hero page-hero--category" style="background-image: linear-gradient(90deg, rgba(7, 34, 29, 0.86), rgba(7, 34, 29, 0.44)), url('<?= e($heroImage) ?>');">
        <div class="page-hero__content reveal">
            <p class="eyebrow">Categories</p>
            <h1><?= e($heroTitle) ?></h1>
            <p><?= e($heroLead) ?></p>
        </div>
    </section>

    <section class="section">
        <div class="section__heading reveal">
            <p class="eyebrow">Choose your style</p>
            <h2>Explore categories</h2>
            <p>Use these quick filters to switch between tour themes. Your selection is kept in the URL for easy sharing.</p>
        </div>

        <div class="chip-row reveal" role="navigation" aria-label="Category filters">
            <a class="chip <?= $activeCategory ? '' : 'is-active' ?>" href="category.php">All</a>
            <?php foreach ($categories as $cat): ?>
                <?php $isActive = $activeCategory && $activeCategory['slug'] === $cat['slug']; ?>
                <a class="chip <?= $isActive ? 'is-active' : '' ?>" href="category.php?category=<?= e($cat['slug']) ?>">
                    <span class="chip__icon" aria-hidden="true"><?= e($cat['icon']) ?></span>
                    <?= e($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($categorySlug && !$activeCategory): ?>
            <div class="notice reveal" role="status">
                We couldn't find that category. Showing all tours instead.
            </div>
        <?php endif; ?>
    </section>

    <section class="section section--soft">
        <div class="section__heading reveal">
            <p class="eyebrow">Tours</p>
            <h2><?= e($activeCategory ? ('Tours in ' . $activeCategory['name']) : 'All tours') ?></h2>
            <p><?= e($activeCategory ? 'These tours match your selected category.' : 'Browse the full catalog, then view details to plan your day.') ?></p>
        </div>

        <div class="tour-grid">
            <?php foreach ($filteredTours as $tour): ?>
                <?php
                $detailUrl = 'html/tour-detail.html?tour=' . rawurlencode((string)$tour['slug']);
                $bookingUrl = 'html/booking.html?tour=' . rawurlencode((string)$tour['slug']);
                ?>
                <article class="tour-card reveal">
                    <a href="<?= e($detailUrl) ?>" aria-label="View <?= e($tour['title']) ?> details">
                        <img class="tour-card__media" src="photo/<?= e($tour['image']) ?>" alt="<?= e($tour['title']) ?>" loading="lazy">
                    </a>
                    <div class="tour-card__body">
                        <div class="tour-meta">
                            <span><?= e($tour['duration']) ?></span>
                            <span class="tour-price"><?= e($tour['price']) ?></span>
                        </div>
                        <h3><?= e($tour['title']) ?></h3>
                        <div class="card-actions">
                            <a class="btn btn--secondary btn--small" href="<?= e($bookingUrl) ?>">Book Now</a>
                            <a class="btn btn--outline btn--small" href="<?= e($detailUrl) ?>">View Details</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="booking-strip reveal">
        <div>
            <p class="eyebrow">Not sure what to pick?</p>
            <h2>Tell us your interests and we’ll recommend the best category.</h2>
        </div>
        <div class="booking-strip__actions">
            <a class="btn btn--primary" href="html/booking.html">Book Your Tour</a>
            <a class="btn btn--outline" href="html/contactus.html">Ask a Question</a>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="footer-inner">
        <div>
            <a class="brand brand--footer" href="index.php">
                <span class="brand-mark">ET</span>
                <span>Ethio Tour</span>
            </a>
            <p>Professional Addis Ababa tours, day trips, and custom Ethiopia travel planning.</p>
        </div>
        <div>
            <h3>Quick Links</h3>
            <ul>
                <li><a href="category.php">Categories</a></li>
                <li><a href="html/place.html">Tours</a></li>
                <li><a href="html/booking.html">Booking</a></li>
            </ul>
        </div>
        <div>
            <h3>Contact</h3>
            <ul>
                <li><a href="mailto:tourandtravel@gmail.com">tourandtravel@gmail.com</a></li>
                <li><a href="tel:+251911223344">+251 911 223 344</a></li>
                <li>Asella, Ethiopia</li>
            </ul>
        </div>
    </div>
    <p class="copyright">&copy; 2026 Ethio Tour. All rights reserved.</p>
</footer>

<a class="whatsapp-float" href="#" data-whatsapp target="_blank" rel="noopener" aria-label="Book on WhatsApp">WA</a>
</body>
</html>

