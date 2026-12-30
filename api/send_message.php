<?php
/**
 * Contact form handler — saves message to `messages` table.
 * Expects POST with JSON response. Protected with CSRF + input validation.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
}

// CSRF validation
$token = $_POST['_csrf'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    jsonResponse(['success' => false, 'message' => 'Invalid security token. Please refresh and try again.'], 403);
}

// Sanitize and filter inputs
$full_name = trim(filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$email     = trim(filter_input(INPUT_POST, 'email',     FILTER_SANITIZE_EMAIL)         ?? '');
$phone     = trim(filter_input(INPUT_POST, 'phone',     FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$province  = trim(filter_input(INPUT_POST, 'province',  FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$district  = trim(filter_input(INPUT_POST, 'district',  FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$sector    = trim(filter_input(INPUT_POST, 'sector',    FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$message   = trim(filter_input(INPUT_POST, 'message',   FILTER_SANITIZE_SPECIAL_CHARS) ?? '');

// Validation
$errors = [];
if (mb_strlen($full_name) < 2 || mb_strlen($full_name) > 120) $errors[] = 'Full name must be 2–120 characters.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))                 $errors[] = 'Valid email address is required.';
if (mb_strlen($email) > 180)                                    $errors[] = 'Email address is too long.';
if (mb_strlen($message) < 10)                                   $errors[] = 'Message must be at least 10 characters.';
if (mb_strlen($message) > 5000)                                 $errors[] = 'Message must not exceed 5000 characters.';
if ($phone && !preg_match('/^\+?[\d\s\-]{7,30}$/', $phone))    $errors[] = 'Invalid phone number format.';

if ($errors) {
    jsonResponse(['success' => false, 'message' => implode(' ', $errors)]);
}

$pdo  = getPDO();
$stmt = $pdo->prepare(
    'INSERT INTO messages (full_name, email, phone, province, district, sector, message)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'),
    $email,
    $phone  ?: null,
    $province ?: null,
    $district ?: null,
    $sector   ?: null,
    htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
]);

jsonResponse(['success' => true, 'message' => "Thank you! Your message has been sent. We'll be in touch shortly."]);
