<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireAuth();
$auth->requireRole(['customer']);

if (isset($_GET['id'])) {
    $meal_id = intval($_GET['id']);
    $cart = $_SESSION['cart'] ?? [];
    
    // Remove item from cart
    $_SESSION['cart'] = array_filter($cart, function($item) use ($meal_id) {
        return $item['id'] != $meal_id;
    });
    
    // Determine redirect based on source
    $redirect = $_GET['redirect'] ?? 'cart';
    
    if ($redirect === 'modal') {
        header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'menu.php') . "?item_removed=true");
    } else {
        header("Location: cart.php?item_removed=true");
    }
    exit;
} else {
    header("Location: cart.php");
    exit;
}
?>