<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function clean(string $key, int $maxLength = 500): string
{
    $value = trim((string)($_POST[$key] ?? ''));
    $value = preg_replace('/\s+/', ' ', $value) ?? '';
    return substr($value, 0, $maxLength);
}

function renderResponse(string $title, string $message, array $errors = []): void
{
    http_response_code($errors ? 422 : 200);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Ethio Tour booking response">
        <title><?= e($title) ?> | Ethio Tour</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <main class="section">
            <div class="form-card response-card">
                <p class="eyebrow">Booking request</p>
                <h1><?= e($title) ?></h1>
                <p><?= e($message) ?></p>
                <?php if ($errors): ?>
                    <ul class="check-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="btn btn--secondary" href="html/booking.html">Back to Booking</a>
                <?php else: ?>
                    <a class="btn btn--primary" href="index.html">Back Home</a>
                    <a class="btn btn--outline" href="html/place.html">View Tours</a>
                <?php endif; ?>
            </div>
        </main>
    </body>
    </html>
    <?php
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    renderResponse('Use the booking form', 'Please submit your request from the booking page.', ['Invalid request method.']);
    exit;
}

if (!empty($_POST['website'] ?? '')) {
    renderResponse('Thanks', 'Your request was received.');
    exit;
}

$tour = clean('tour', 120);
$name = clean('name', 120);
$email = clean('email', 180);
$phone = clean('phone', 60);
$travelDate = clean('travel_date', 20);
$people = filter_input(INPUT_POST, 'people', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 30],
]);
$pickup = clean('pickup', 180);
$message = clean('message', 1000);

$errors = [];

if ($tour === '') {
    $errors[] = 'Please choose a tour.';
}

if (strlen($name) < 2) {
    $errors[] = 'Please enter your full name.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if ($phone === '') {
    $errors[] = 'Please enter your phone or WhatsApp number.';
}

$date = DateTime::createFromFormat('!Y-m-d', $travelDate);
$dateErrors = DateTime::getLastErrors();
$today = new DateTime('today');
if (!$date || ($dateErrors && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0)) || $date < $today) {
    $errors[] = 'Please choose today or a future travel date.';
}

if ($people === false || $people === null) {
    $errors[] = 'Please enter a group size from 1 to 30 people.';
}

if ($errors) {
    renderResponse('Check your booking details', 'Some fields need attention before we can save your request.', $errors);
    exit;
}

try {
    $dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
    if (!is_dir($dataDir) && !mkdir($dataDir, 0755, true) && !is_dir($dataDir)) {
        throw new RuntimeException('Unable to create booking storage directory.');
    }

    $denyFile = $dataDir . DIRECTORY_SEPARATOR . '.htaccess';
    if (!is_file($denyFile)) {
        @file_put_contents($denyFile, "Require all denied\n");
    }

    $pdo = new PDO('sqlite:' . $dataDir . DIRECTORY_SEPARATOR . 'bookings.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS bookings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            tour TEXT NOT NULL,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT NOT NULL,
            travel_date TEXT NOT NULL,
            people INTEGER NOT NULL,
            pickup TEXT,
            message TEXT,
            created_at TEXT NOT NULL
        )'
    );

    $stmt = $pdo->prepare(
        'INSERT INTO bookings (tour, name, email, phone, travel_date, people, pickup, message, created_at)
         VALUES (:tour, :name, :email, :phone, :travel_date, :people, :pickup, :message, :created_at)'
    );

    $stmt->execute([
        ':tour' => $tour,
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':travel_date' => $travelDate,
        ':people' => $people,
        ':pickup' => $pickup,
        ':message' => $message,
        ':created_at' => (new DateTimeImmutable())->format(DateTimeInterface::ATOM),
    ]);

    renderResponse('Booking request sent', 'Thank you, ' . $name . '. We saved your request and will contact you soon to confirm availability.');
} catch (Throwable $exception) {
    error_log('Booking submission failed: ' . $exception->getMessage());
    renderResponse('We could not save the request', 'Please contact us by WhatsApp or email while we check the booking system.', ['The booking database is not available right now.']);
}
