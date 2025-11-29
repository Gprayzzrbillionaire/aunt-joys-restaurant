<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$cart = $_SESSION['cart'] ?? [];

// Return cart data as JSON
echo json_encode($cart);
?>