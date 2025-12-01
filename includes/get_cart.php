<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$cart = $_SESSION['cart'] ?? [];
echo json_encode(array_values($cart));
?>