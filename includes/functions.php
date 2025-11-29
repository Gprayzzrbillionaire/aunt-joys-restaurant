<?php
function generateOrderNumber() {
    return 'AJ' . date('Ymd') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
}

function formatCurrency($amount) {
    return 'MK ' . number_format($amount, 2);
}

function getStatusBadge($status) {
    $badges = [
        'pending' => 'status-pending',
        'confirmed' => 'status-confirmed', 
        'preparing' => 'status-preparing',
        'out_for_delivery' => 'status-out_for_delivery',
        'delivered' => 'status-delivered',
        'cancelled' => 'status-cancelled'
    ];
    
    return $badges[$status] ?? 'status-pending';
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^\+?[0-9\s\-\(\)]{10,}$/', $phone);
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function addToCart($meal_id, $name, $price, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $cart = $_SESSION['cart'];
    $found = false;
    
    foreach ($cart as &$item) {
        if ($item['id'] == $meal_id) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $cart[] = [
            'id' => $meal_id,
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity
        ];
    }
    
    $_SESSION['cart'] = $cart;
    return true;
}
?>