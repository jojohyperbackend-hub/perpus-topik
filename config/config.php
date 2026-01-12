<?php
// ==============================
// START SESSION
// ==============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==============================
// .env FILE
// ==============================
$envPath = dirname(__DIR__) . '/.env';

if (!file_exists($envPath)) {
    die('File .env tidak ditemukan');
}

$lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lines as $line) {
    if (str_starts_with(trim($line), '#')) {
        continue;
    }

    [$key, $value] = array_map('trim', explode('=', $line, 2));
    $_ENV[$key] = $value;
}

// ==============================
// DATABASE CONNECTION
// ==============================
$host = $_ENV['DB_HOST'] ?? 'localhost';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? '';
$db   = $_ENV['DB_NAME'] ?? '';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('Koneksi database gagal');
}

// ==============================
// ADMIN CONFIG 
// ==============================
define('ADMIN_USERNAME', $_ENV['ADMIN_USERNAME']);
define('ADMIN_PASSWORD', $_ENV['ADMIN_PASSWORD']);
