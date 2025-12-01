<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['staff', 'manager', 'admin']);

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $order_id])) {
        $success = "Order status updated successfully!";
    } else {
        $error = "Failed to update order status!";
    }
}

// Get orders that need attention (pending, confirmed, preparing)
$orders = $pdo->query("SELECT o.*, u.full_name, u.phone 
                      FROM orders o 
                      LEFT JOIN users u ON o.customer_id = u.id 
                      WHERE o.status IN ('pending', 'confirmed', 'preparing', 'out_for_delivery')
                      ORDER BY 
                        CASE o.status 
                            WHEN 'pending' THEN 1
                            WHEN 'confirmed' THEN 2
                            WHEN 'preparing' THEN 3
                            WHEN 'out_for_delivery' THEN 4
                        END,
                        o.created_at ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Orders - Aunt Joy's Restaurant</title>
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
                    <li><a href="orders.php" class="active">Orders</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Order Management</h1>
            <p style="color: #666; margin-block-end: 30px;">Update order status and track progress.</p>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="orders-grid">
                <?php if (count($orders) > 0): ?>
                    <?php foreach ($orders as $order): ?>
                    <div class="order-card" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-block-end: 20px; border-inline-start: 5px solid var(--primary);">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-block-end: 15px; flex-wrap: wrap; gap: 15px;">
                            <div style="flex: 1;">
                                <h3 style="margin-block-end: 10px; color: var(--dark);">Order #<?php echo $order['order_number']; ?></h3>
                                <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['full_name']); ?></p>
                                <p><strong>Phone:</strong> <?php echo $order['customer_phone']; ?></p>
                                <p><strong>Address:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
                                <p><strong>Total:</strong> MK <?php echo number_format($order['total_amount'], 2); ?></p>
                                <p><strong>Current Status:</strong> 
                                    <span class="status-badge status-<?php echo $order['status']; ?>" style="margin-inline-start: 10px;">
                                        <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                                    </span>
                                </p>
                            </div>
                            <div style="min-inline-size: 200px;">
                                <form method="POST">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <div class="form-group">
                                        <label for="status_<?php echo $order['id']; ?>" style="font-weight: 600; margin-block-end: 8px; display: block;">Update Status:</label>
                                        <select name="status" id="status_<?php echo $order['id']; ?>" onchange="this.form.submit()" 
                                                style="padding: 10px 12px; border-radius: 5px; border: 1px solid #ddd; font-size: 14px; inline-size: 100%; background: white;">
                                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="preparing" <?php echo $order['status'] == 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                                            <option value="out_for_delivery" <?php echo $order['status'] == 'out_for_delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                                            <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                        </select>
                                    </div>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </div>
                        </div>
                        
                        <?php if ($order['special_instructions']): ?>
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-block-start: 15px;">
                                <p style="margin: 0;"><strong>Special Instructions:</strong> <?php echo htmlspecialchars($order['special_instructions']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div style="margin-block-start: 15px;">
                            <a href="../admin/order_details.php?id=<?php echo $order['id']; ?>" 
                               class="btn" style="padding: 8px 15px;">
                                <i class="fas fa-eye"></i> View Order Details
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 60px;">
                        <div style="font-size: 60px; color: #ddd; margin-block-end: 20px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3>No active orders</h3>
                        <p>All orders are delivered or cancelled. Great job!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</body>
</html>