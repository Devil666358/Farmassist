<?php
session_start();

$host = '127.0.0.1';
$db   = 'farmassist';
$user = 'root';
$pass = '';
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

// ensure uploads directory exists
$uploads_dir = __DIR__ . '/uploads';
if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);
// add image column to crops if not exists (runs once)
try {
  $pdo->exec("ALTER TABLE crops ADD COLUMN IF NOT EXISTS image VARCHAR(255) NULL");
} catch (Exception $e) {
  // ignore if DB doesn't support IF NOT EXISTS
  try { $pdo->exec("ALTER TABLE crops ADD COLUMN image VARCHAR(255) NULL"); } catch (Exception $e) {}
}
} catch (PDOException $e) {
    http_response_code(500);
    echo "Database connection failed.";
    exit;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function current_user(PDO $pdo) {
    if (!is_logged_in()) return null;
    $st = $pdo->prepare("SELECT id, name, email, role FROM users WHERE id=?");
    $st->execute([$_SESSION['user_id']]);
    return $st->fetch();
}
?>
