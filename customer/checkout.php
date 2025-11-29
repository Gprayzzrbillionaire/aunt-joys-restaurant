<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
$auth->requireAuth();
$auth->requireRole(['customer']);

$cart = $_SESSION['cart'] ?? [];
$user_id = $_SESSION['user_id'];

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delivery_address = $_POST['delivery_address'];
    $customer_phone = $_POST['customer_phone'];
    $special_instructions = $_POST['special_instructions'];
    
    // Generate order number
    $order_number = generateOrderNumber();
    
    try {
        $pdo->beginTransaction();
        
        // Create order
        $stmt = $pdo->prepare("INSERT INTO orders (customer_id, order_number, total_amount, delivery_address, customer_phone, special_instructions) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $order_number, $total, $delivery_address, $customer_phone, $special_instructions]);
        $order_id = $pdo->lastInsertId();
        
        // Add order items
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, meal_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cart as $item) {
            $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
        }
        
        $pdo->commit();
        
        // Clear cart
        $_SESSION['cart'] = [];
        
        header("Location: order_success.php?order_id=" . $order_id);
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Failed to place order. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Aunt Joy's Restaurant</title>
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
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <div class="section-title">
                <h2>Checkout</h2>
                <p>Complete your order</p>
            </div>
            
            <?php if (empty($cart)): ?>
                <div class="alert alert-error">
                    Your cart is empty. <a href="menu.php">Add some meals</a> first.
                </div>
            <?php else: ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                    <div>
                        <h3>Order Summary</h3>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Meal</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>MK <?php echo number_format($item['price'], 2); ?></td>
                                    <td>MK <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" style="text-align: right; font-weight: bold;">Total:</td>
                                    <td style="font-weight: bold;">MK <?php echo number_format($total, 2); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div>
                        <h3>Delivery Information</h3>
                        <form method="POST">
                            <div class="form-group">
                                <label for="full_name">Full Name</label>
                                <input type="text" id="full_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly>
                            </div>
                            
                            <div class="form-group">
                                <label for="customer_phone">Phone Number</label>
                                <input type="tel" id="customer_phone" name="customer_phone" 
                                       class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="delivery_address">Delivery Address</label>
                                <textarea id="delivery_address" name="delivery_address" 
                                          class="form-control" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="special_instructions">Special Instructions (Optional)</label>
                                <textarea id="special_instructions" name="special_instructions" 
                                          class="form-control" placeholder="Any special delivery instructions..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn" style="width: 100%;">
                                <i class="fas fa-check-circle"></i> Place Order - MK <?php echo number_format($total, 2); ?>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</body>
</html>