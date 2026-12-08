<?php
// NutriFit database connection and common JSON helpers.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
$DB_HOST = 'localhost';
$DB_NAME = 'nutrifit_db';
$DB_USER = 'root';
$DB_PASS = ''; // Default XAMPP MySQL password is empty. Change if you configured one.
try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed. Check XAMPP MySQL and api/db.php settings.']);
    exit;
}
function json_input(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : $_POST;
}
function respond(array $data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data);
    exit;
}
function require_login(): int {
    if (empty($_SESSION['user_id'])) respond(['success' => false, 'message' => 'Please log in again.'], 401);
    return (int) $_SESSION['user_id'];
}
