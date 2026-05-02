-- addistravel schema + starter data
-- Import in phpMyAdmin: Database "addistravel" → Import → choose this file.

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(60) NOT NULL,
  name VARCHAR(120) NOT NULL,
  icon VARCHAR(20) NOT NULL,
  image VARCHAR(120) NOT NULL,
  sort_order INT NOT NULL DEFAULT 100,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tours (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(120) NOT NULL,
  title VARCHAR(200) NOT NULL,
  image VARCHAR(120) NOT NULL,
  price VARCHAR(40) NOT NULL,
  duration VARCHAR(40) NOT NULL,
  category_slug VARCHAR(60) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_tours_slug (slug),
  KEY idx_tours_category (category_slug),
  CONSTRAINT fk_tours_category FOREIGN KEY (category_slug) REFERENCES categories (slug)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (slug, name, icon, image, sort_order) VALUES
('city', 'City Tours', '🏙️', 'p5.jpg', 10),
('coffee-culture', 'Coffee & Culture', '☕', 'p10.jpg', 20),
('food', 'Food Experiences', '🍽️', 'p3.jpg', 30),
('local', 'Local Experiences', '🧭', 'p12.jpg', 40),
('museums-history', 'Museums & History', '🏛️', 'p7.jpg', 50),
('nature-parks', 'Nature & Parks', '🌿', 'p21.jpg', 60),
('shopping', 'Shopping Tours', '🛍️', 'p5.jpg', 70),
('nightlife', 'Nightlife', '🌙', 'p10.jpg', 80),
('private', 'Private Tours', '⭐', 'p12.jpg', 90)
ON DUPLICATE KEY UPDATE
  name=VALUES(name),
  icon=VALUES(icon),
  image=VALUES(image),
  sort_order=VALUES(sort_order);

INSERT INTO tours (slug, title, image, price, duration, category_slug) VALUES
('addis-city-highlights', 'Addis City Highlights', 'p5.jpg', 'From $65', '1 day', 'city'),
('entoto-culture-viewpoint', 'Entoto Culture and Viewpoint', 'p12.jpg', 'From $55', 'Half day', 'nature-parks'),
('coffee-market-walk', 'Coffee and Market Walk', 'p10.jpg', 'From $45', '4 hours', 'coffee-culture'),
('unity-park-palace-quarter', 'Unity Park and Palace Quarter', 'p3.jpg', 'From $70', '1 day', 'museums-history'),
('debre-libanos-day-trip', 'Debre Libanos Day Trip', 'p21.jpg', 'From $120', 'Full day', 'private'),
('wenchi-crater-lake', 'Wenchi Crater Lake Escape', 'p7.jpg', 'From $145', 'Full day', 'nature-parks')
ON DUPLICATE KEY UPDATE
  title=VALUES(title),
  image=VALUES(image),
  price=VALUES(price),
  duration=VALUES(duration),
  category_slug=VALUES(category_slug);

