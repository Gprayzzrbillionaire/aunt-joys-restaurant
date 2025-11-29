<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'aunt_joys_restaurant');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base URL
define('BASE_URL', 'http://localhost/aunt-joys-restaurant');

// Debug mode
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session with proper configuration
session_start([
    'cookie_lifetime' => 86400,
    'read_and_close'  => false,
]);

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>