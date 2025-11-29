<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['manager', 'admin']);

// Get statistics
$total_orders = $pdo->query("SELECT COUNT(*) as count FROM orders")->fetch()['count'];
$total_revenue = $pdo->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'delivered'")->fetch()['total'] ?? 0;
$pending_orders = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch()['count'];
$avg_order_value = $pdo->query("SELECT AVG(total_amount) as avg FROM orders WHERE status = 'delivered'")->fetch()['avg'] ?? 0;

// Recent orders
$recent_orders = $pdo->query("SELECT o.*, u.full_name 
                             FROM orders o 
                             LEFT JOIN users u ON o.customer_id = u.id 
                             ORDER BY o.created_at DESC 
                             LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: var(--transition);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-card h3 {
            color: var(--dark);
            margin-bottom: 10px;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: var(--primary);
        }
        
        .admin-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .admin-link {
            background: var(--primary);
            color: white;
            padding: 30px 20px;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.3);
        }
        
        .admin-link:hover {
            background: #c1121f;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(230, 57, 70, 0.4);
        }
        
        .admin-link i {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }
        
        .admin-link h3 {
            margin: 0;
            font-size: 18px;
        }
    </style>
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
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <li><a href="../admin/orders.php">Orders</a></li>
                    <li><a href="../admin/meals.php">Meals</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Manager Dashboard</h1>
            <p style="color: #666; margin-bottom: 30px;">Welcome back, <?php echo $_SESSION['full_name']; ?>! Restaurant performance overview.</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <div class="stat-number"><?php echo $total_orders; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Revenue</h3>
                    <div class="stat-number">MK <?php echo number_format($total_revenue, 2); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Pending Orders</h3>
                    <div class="stat-number"><?php echo $pending_orders; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Avg Order Value</h3>
                    <div class="stat-number">MK <?php echo number_format($avg_order_value, 2); ?></div>
                </div>
            </div>
            
            <div class="admin-links">
                <a href="reports.php" class="admin-link">
                    <i class="fas fa-chart-bar"></i>
                    <h3>View Reports</h3>
                </a>
                <a href="../admin/orders.php" class="admin-link">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Manage Orders</h3>
                </a>
                <a href="../admin/meals.php" class="admin-link">
                    <i class="fas fa-utensils"></i>
                    <h3>Manage Meals</h3>
                </a>
                <a href="../staff/orders.php" class="admin-link">
                    <i class="fas fa-tasks"></i>
                    <h3>Staff View</h3>
                </a>
            </div>
            
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h2>Recent Orders</h2>
                <?php if (count($recent_orders) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_orders as $order): ?>
                            <tr>
                                <td><strong><?php echo $order['order_number']; ?></strong></td>
                                <td><?php echo $order['full_name']; ?></td>
                                <td>MK <?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; padding: 40px; color: #666;">No orders found.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</body>
</html>