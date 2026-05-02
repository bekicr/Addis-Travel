<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

require_once __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'repository.php';

$categories = repo_categories();
$tours = repo_tours();

// Homepage shows a short "featured" list (keep it simple).
$featuredTours = array_slice($tours, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Book private Addis Ababa city tours, cultural walks, day trips, and custom Ethiopia travel experiences with Ethio Tour.">
    <title>Ethio Tour | Addis Ababa Tours and Ethiopia Day Trips</title>
    <link rel="preload" as="image" href="photo/photo2jpg.jpg">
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
                <li><a href="index.php" aria-current="page">Home</a></li>
                <li><a href="category.php">Categories</a></li>
                <li><a href="html/place.html">Tours</a></li>
                <li><a href="html/aboutus.html">About</a></li>
                <li><a href="html/serviceus.html">Services</a></li>
                <li><a href="html/contactus.html">Contact</a></li>
            </ul>
        </nav>
        <a class="header-cta" href="html/booking.html">Book Your Tour</a>
    </div>
</header>

<main>
    <section class="hero hero--home">
        <div class="hero__content reveal">
            <p class="eyebrow">Private Addis Ababa tours</p>
            <h1>Experience Addis Ababa with local guides who know the city by heart.</h1>
            <p class="hero__lead">Choose a city highlights tour, cultural walk, coffee experience, or a full-day escape from Addis. We make booking simple, personal, and fast.</p>
            <div class="hero__actions">
                <a class="btn btn--primary" href="html/booking.html">Book Your Tour</a>
                <a class="btn btn--light" href="category.php">Browse Categories</a>
            </div>
        </div>
    </section>

    <section class="section section--category">
        <div class="section__heading reveal">
            <p class="eyebrow">Browse by category</p>
            <h2>Find the right experience fast</h2>
            <p>Pick a category to filter tours instantly. Great for first-time visitors and short stays in Addis Ababa.</p>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
                <a class="category-card reveal" href="category.php?category=<?= e($cat['slug']) ?>" aria-label="Browse <?= e($cat['name']) ?>">
                    <img class="category-card__image" src="photo/<?= e($cat['image']) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
                    <span class="category-card__overlay" aria-hidden="true"></span>
                    <span class="category-card__content">
                        <span class="category-card__icon" aria-hidden="true"><?= e($cat['icon']) ?></span>
                        <span class="category-card__title"><?= e($cat['name']) ?></span>
                        <span class="category-card__hint">View tours →</span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section section--intro">
        <div class="section__heading reveal">
            <p class="eyebrow">Why travel with us</p>
            <h2>Designed for easy planning and memorable days in Ethiopia.</h2>
            <p>Fast responses, flexible itineraries, and friendly local support from first message to final drop-off.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card reveal">
                <span class="feature-icon">01</span>
                <h3>Local expertise</h3>
                <p>Guides who understand Addis history, food, markets, museums, and day-trip routes.</p>
            </article>
            <article class="feature-card reveal">
                <span class="feature-icon">02</span>
                <h3>Flexible booking</h3>
                <p>Tell us your date, group size, and pace. We confirm the best itinerary for you.</p>
            </article>
            <article class="feature-card reveal">
                <span class="feature-icon">03</span>
                <h3>Clear pricing</h3>
                <p>Tour cards show starting prices, duration, and what to expect before you book.</p>
            </article>
        </div>
    </section>

    <section class="section section--soft">
        <div class="section__heading reveal">
            <p class="eyebrow">Featured tours</p>
            <h2>Popular Addis Ababa experiences</h2>
            <p>Start with one of our most requested tours or ask us to customize your route.</p>
        </div>

        <div class="tour-grid">
            <?php foreach ($featuredTours as $tour): ?>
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

        <div class="section-action reveal">
            <a class="btn btn--secondary" href="html/place.html">View All Tours</a>
        </div>
    </section>

    <section class="booking-strip reveal">
        <div>
            <p class="eyebrow">Ready when you are</p>
            <h2>Book your Addis Ababa tour in under a minute.</h2>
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

