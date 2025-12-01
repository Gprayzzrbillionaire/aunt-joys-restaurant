<?php
function addToCart($meal_id, $meal_name, $meal_price, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$meal_id])) {
        $_SESSION['cart'][$meal_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$meal_id] = [
            'id' => $meal_id,
            'name' => $meal_name,
            'price' => $meal_price,
            'quantity' => $quantity
        ];
    }
}

function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}
?>
