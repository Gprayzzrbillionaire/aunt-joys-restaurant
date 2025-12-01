<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['manager', 'admin']);

$month = $_GET['month'] ?? date('n');
$year = $_GET['year'] ?? date('Y');

$revenue_report = $pdo->prepare("
    SELECT DATE(created_at) as date, COUNT(*) as orders, SUM(total_amount) as revenue
    FROM orders 
    WHERE status = 'delivered' AND MONTH(created_at) = ? AND YEAR(created_at) = ?
    GROUP BY DATE(created_at)
    ORDER BY date
");
$revenue_report->execute([$month, $year]);
$daily_revenue = $revenue_report->fetchAll(PDO::FETCH_ASSOC);

$best_sellers = $pdo->prepare("
    SELECT m.name, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.price) as revenue
    FROM order_items oi
    JOIN meals m ON oi.meal_id = m.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status = 'delivered' AND MONTH(o.created_at) = ? AND YEAR(o.created_at) = ?
    GROUP BY m.id
    ORDER BY total_sold DESC
    LIMIT 10
");
$best_sellers->execute([$month, $year]);
$top_items = $best_sellers->fetchAll(PDO::FETCH_ASSOC);

$monthly_summary = $pdo->prepare("
    SELECT 
        COUNT(*) as total_orders,
        SUM(total_amount) as total_revenue,
        AVG(total_amount) as avg_order_value
    FROM orders 
    WHERE status = 'delivered' AND MONTH(created_at) = ? AND YEAR(created_at) = ?
");
$monthly_summary->execute([$month, $year]);
$summary = $monthly_summary->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 16px;
            text-transform: uppercase;
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #e63946;
        }
        .export-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .export-btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .export-btn i {
            font-size: 16px;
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
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="reports.php" class="active">Reports</a></li>
                    <li><a href="../admin/order.php">Orders</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Sales Reports</h1>
            <p style="color: #666; margin-bottom: 30px;">Analyze restaurant performance and sales data.</p>
            
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                <h3>Report Filters</h3>
                <form method="GET">
                    <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                        <div class="form-group" style="min-width: 200px;">
                            <label for="month">Month</label>
                            <select id="month" name="month" class="form-control">
                                <?php for($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo $i == $month ? 'selected' : ''; ?>>
                                        <?php echo date('F', mktime(0, 0, 0, $i, 1)); ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <div class="form-group" style="min-width: 150px;">
                            <label for="year">Year</label>
                            <select id="year" name="year" class="form-control">
                                <?php for($i = date('Y'); $i >= 2020; $i--): ?>
                                    <option value="<?php echo $i; ?>" <?php echo $i == $year ? 'selected' : ''; ?>>
                                        <?php echo $i; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn">
                            <i class="fas fa-filter"></i> Generate Report
                        </button>
                    </div>
                </form>
                
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                    <h4>Export Report</h4>
                    <div class="export-buttons">
                        <a href="simple_export.php?format=pdf&month=<?php echo $month; ?>&year=<?php echo $year; ?>" class="export-btn" style="background: #dc3545;" target="_blank">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                        <a href="simple_export.php?format=excel&month=<?php echo $month; ?>&year=<?php echo $year; ?>" class="export-btn" style="background: #28a745;">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                        <a href="simple_export.php?format=word&month=<?php echo $month; ?>&year=<?php echo $year; ?>" class="export-btn" style="background: #007bff;">
                            <i class="fas fa-file-word"></i> Export Word
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <div class="stat-number"><?php echo $summary['total_orders'] ?? 0; ?></div>
                    <p style="color: #666; margin-top: 10px;">Completed orders</p>
                </div>
                <div class="stat-card">
                    <h3>Total Revenue</h3>
                    <div class="stat-number">MK <?php echo number_format($summary['total_revenue'] ?? 0, 2); ?></div>
                    <p style="color: #666; margin-top: 10px;">Total sales</p>
                </div>
                <div class="stat-card">
                    <h3>Average Order</h3>
                    <div class="stat-number">MK <?php echo number_format($summary['avg_order_value'] ?? 0, 2); ?></div>
                    <p style="color: #666; margin-top: 10px;">Per order</p>
                </div>
            </div>
            
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                <h2>Daily Revenue - <?php echo date('F Y', mktime(0, 0, 0, $month, 1, $year)); ?></h2>
                <?php if (count($daily_revenue) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Orders</th>
                                <th>Revenue</th>
                                <th>Average</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($daily_revenue as $day): ?>
                            <tr>
                                <td><?php echo date('M j, Y', strtotime($day['date'])); ?></td>
                                <td><?php echo $day['orders']; ?></td>
                                <td>MK <?php echo number_format($day['revenue'], 2); ?></td>
                                <td>MK <?php echo number_format($day['revenue'] / $day['orders'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; padding: 40px; color: #666;">
                        No data available for <?php echo date('F Y', mktime(0, 0, 0, $month, 1, $year)); ?>
                    </p>
                <?php endif; ?>
            </div>
            
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h2>Best Selling Items - <?php echo date('F Y', mktime(0, 0, 0, $month, 1, $year)); ?></h2>
                <?php if (count($top_items) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Meal</th>
                                <th>Quantity Sold</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($top_items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td><?php echo $item['total_sold']; ?></td>
                                <td>MK <?php echo number_format($item['revenue'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; padding: 40px; color: #666;">
                        No sales data available for <?php echo date('F Y', mktime(0, 0, 0, $month, 1, $year)); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</body>
</html>
