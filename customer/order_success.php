<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireAuth();
$auth->requireRole(['customer']);

$order_id = $_GET['order_id'] ?? 0;

// Get order details
$stmt = $pdo->prepare("SELECT o.* FROM orders o WHERE o.id = ? AND o.customer_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: orders.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Aunt Joy's Restaurant</title>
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
            <div style="text-align: center; padding: 40px;">
                <div style="font-size: 80px; color: var(--secondary); margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                
                <h1>Order Placed Successfully!</h1>
                <p>Thank you for your order. We're preparing your food and will deliver it soon.</p>
                
                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); max-width: 500px; margin: 30px auto;">
                    <h3>Order Details</h3>
                    <p><strong>Order Number:</strong> <?php echo $order['order_number']; ?></p>
                    <p><strong>Total Amount:</strong> MK <?php echo number_format($order['total_amount'], 2); ?></p>
                    <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-<?php echo $order['status']; ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                        </span>
                    </p>
                </div>
                
                <div style="display: flex; gap: 15px; justify-content: center; margin-top: 30px;">
                    <a href="orders.php" class="btn">View My Orders</a>
                    <a href="menu.php" class="btn btn-secondary">Order More</a>
                </div>
            </div>
        </div>
    </section>
</body>
</html>