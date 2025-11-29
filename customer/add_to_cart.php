<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
$auth->requireAuth();
$auth->requireRole(['customer']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $meal_id = $_POST['meal_id'];
    $meal_name = $_POST['meal_name'];
    $meal_price = $_POST['meal_price'];
    
    // Add to cart
    addToCart($meal_id, $meal_name, $meal_price);
    
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'menu.php') . "?added_to_cart=true");
    exit;
} else {
    header("Location: menu.php");
    exit;
}
?>