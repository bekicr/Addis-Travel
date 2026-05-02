<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'db.php';

function repo_categories(): array
{
    $fallback = require __DIR__ . DIRECTORY_SEPARATOR . 'categories.php';

    $pdo = db_pdo();
    if (!$pdo || !db_has_table($pdo, 'categories')) {
        return $fallback;
    }

    try {
        $rows = $pdo->query('SELECT slug, name, icon, image FROM categories ORDER BY sort_order ASC, name ASC')->fetchAll();
        return $rows ?: $fallback;
    } catch (Throwable $e) {
        return $fallback;
    }
}

function repo_tours(?string $categorySlug = null): array
{
    $fallback = require __DIR__ . DIRECTORY_SEPARATOR . 'tours.php';

    $pdo = db_pdo();
    if (!$pdo || !db_has_table($pdo, 'tours')) {
        if ($categorySlug) {
            return array_values(array_filter($fallback, static fn(array $t) => ($t['category'] ?? '') === $categorySlug));
        }
        return $fallback;
    }

    try {
        if ($categorySlug) {
            $stmt = $pdo->prepare('SELECT slug, title, image, price, duration, category_slug AS category FROM tours WHERE category_slug = :c ORDER BY id DESC');
            $stmt->execute([':c' => $categorySlug]);
            $rows = $stmt->fetchAll();
            return $rows ?: [];
        }

        $rows = $pdo->query('SELECT slug, title, image, price, duration, category_slug AS category FROM tours ORDER BY id DESC')->fetchAll();
        return $rows ?: $fallback;
    } catch (Throwable $e) {
        return $fallback;
    }
}

