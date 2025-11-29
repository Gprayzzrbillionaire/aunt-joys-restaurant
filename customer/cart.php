<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireAuth();
$auth->requireRole(['customer']);

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        // Update cart quantities
        foreach ($_POST['quantity'] as $meal_id => $quantity) {
            $meal_id = intval($meal_id);
            $quantity = intval($quantity);
            
            if ($quantity <= 0) {
                // Remove item
                $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($meal_id) {
                    return $item['id'] != $meal_id;
                });
            } else {
                // Update quantity
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $meal_id) {
                        $item['quantity'] = $quantity;
                    }
                }
            }
        }
        header("Location: cart.php?cart_updated=true");
        exit;
    }
    
    if (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
        header("Location: cart.php?cart_cleared=true");
        exit;
    }
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;

foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header id="header">
        <div class="container header-container">
            <a href="../index.php" class="logo">
                <i class="fas fa-utensils"></i>
                Aunt Joy's<span>Restaurant</span>
            </a>
            <nav>
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="orders.php">My Orders</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <div class="cart-icon" id="cartIcon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count"><?php echo array_sum(array_column($cart, 'quantity')); ?></span>
                </div>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <div class="section-title">
                <h2>Shopping Cart</h2>
                <p>Review your order</p>
            </div>
            
            <?php if (isset($_GET['cart_updated'])): ?>
                <div class="alert alert-success">Cart updated successfully!</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['cart_cleared'])): ?>
                <div class="alert alert-info">Cart cleared successfully!</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['item_removed'])): ?>
                <div class="alert alert-info">Item removed from cart!</div>
            <?php endif; ?>
            
            <?php if (empty($cart)): ?>
                <div style="text-align: center; padding: 40px;">
                    <h3>Your cart is empty</h3>
                    <p>Add some delicious meals to get started!</p>
                    <a href="menu.php" class="btn">Browse Menu</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Meal</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td>MK <?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" name="quantity[<?php echo $item['id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" min="1" max="10" 
                                           style="width: 60px; padding: 5px;">
                                </td>
                                <td>MK <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>&redirect=cart" 
                                       class="btn" style="padding: 5px 10px; background: #dc3545;"
                                       onclick="return confirm('Are you sure you want to remove this item from your cart?')">
                                        Remove
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right; font-weight: bold;">Total:</td>
                                <td colspan="2" style="font-weight: bold;">
                                    MK <?php echo number_format($total, 2); ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                    
                    <div style="display: flex; gap: 15px; margin-top: 20px; flex-wrap: wrap;">
                        <button type="submit" name="update_cart" class="btn btn-secondary">
                            <i class="fas fa-sync-alt"></i> Update Cart
                        </button>
                        <button type="submit" name="clear_cart" class="btn" style="background: #dc3545;"
                                onclick="return confirm('Are you sure you want to clear your entire cart?')">
                            <i class="fas fa-trash"></i> Clear Cart
                        </button>
                        <a href="checkout.php" class="btn" style="margin-left: auto;">
                            <i class="fas fa-credit-card"></i> Proceed to Checkout
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <!-- Cart Modal -->
    <div class="cart-modal" id="cartModal">
        <div class="cart-content">
            <div class="cart-header">
                <h2>Your Order</h2>
                <button class="close-cart" id="closeCart">&times;</button>
            </div>
            <div class="cart-items" id="cartItems">
                <?php if (empty($cart)): ?>
                    <p style="text-align: center; padding: 20px; color: #666;">Your cart is empty</p>
                <?php else: ?>
                    <?php 
                    $modalTotal = 0;
                    foreach ($cart as $item): 
                        $itemTotal = $item['price'] * $item['quantity'];
                        $modalTotal += $itemTotal;
                    ?>
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="cart-item-price">MK <?php echo number_format($item['price'], 2); ?></div>
                        </div>
                        <div class="cart-item-quantity">
                            <span>Qty: <?php echo $item['quantity']; ?></span>
                            <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>&redirect=modal" class="remove-item"
                               onclick="return confirm('Remove this item from cart?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">MK <?php echo number_format($modalTotal, 2); ?></span>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="cart.php" class="checkout-btn" style="background: var(--secondary);">
                    <i class="fas fa-shopping-cart"></i> View Full Cart
                </a>
                <?php if (!empty($cart)): ?>
                <a href="checkout.php" class="checkout-btn">
                    <i class="fas fa-credit-card"></i> Checkout
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>