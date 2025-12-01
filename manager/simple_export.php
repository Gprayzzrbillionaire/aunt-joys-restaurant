<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['manager', 'admin']);

$format = $_GET['format'] ?? 'pdf';
$month = $_GET['month'] ?? date('n');
$year = $_GET['year'] ?? date('Y');

// Get report data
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

$report_title = "Sales Report - " . date('F Y', mktime(0, 0, 0, $month, 1, $year));

if ($format === 'excel') {
    // Excel export (CSV format)
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="sales_report_' . $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.xls"');
    
    echo "<table border='1'>";
    echo "<tr><td colspan='4' style='font-weight:bold; font-size:16px;'>" . $report_title . "</td></tr>";
    echo "<tr><td></td><td></td><td></td><td></td></tr>";
    
    // Summary
    echo "<tr><td style='font-weight:bold;'>SUMMARY</td><td></td><td></td><td></td></tr>";
    echo "<tr><td>Total Orders</td><td>" . ($summary['total_orders'] ?? 0) . "</td><td></td><td></td></tr>";
    echo "<tr><td>Total Revenue</td><td>MK " . number_format($summary['total_revenue'] ?? 0, 2) . "</td><td></td><td></td></tr>";
    echo "<tr><td>Average Order</td><td>MK " . number_format($summary['avg_order_value'] ?? 0, 2) . "</td><td></td><td></td></tr>";
    echo "<tr><td></td><td></td><td></td><td></td></tr>";
    
    // Daily Revenue
    echo "<tr><td style='font-weight:bold;'>DAILY REVENUE</td><td></td><td></td><td></td></tr>";
    echo "<tr style='font-weight:bold;'><td>Date</td><td>Orders</td><td>Revenue</td><td>Average</td></tr>";
    
    foreach($daily_revenue as $day) {
        echo "<tr>";
        echo "<td>" . date('M j, Y', strtotime($day['date'])) . "</td>";
        echo "<td>" . $day['orders'] . "</td>";
        echo "<td>MK " . number_format($day['revenue'], 2) . "</td>";
        echo "<td>MK " . number_format($day['revenue'] / $day['orders'], 2) . "</td>";
        echo "</tr>";
    }
    
    echo "<tr><td></td><td></td><td></td><td></td></tr>";
    
    // Best Sellers
    echo "<tr><td style='font-weight:bold;'>BEST SELLING ITEMS</td><td></td><td></td><td></td></tr>";
    echo "<tr style='font-weight:bold;'><td>Meal</td><td>Quantity Sold</td><td>Revenue</td><td></td></tr>";
    
    foreach($top_items as $item) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($item['name']) . "</td>";
        echo "<td>" . $item['total_sold'] . "</td>";
        echo "<td>MK " . number_format($item['revenue'], 2) . "</td>";
        echo "<td></td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
} elseif ($format === 'word') {
    // Word export (HTML format)
    header('Content-Type: application/msword');
    header('Content-Disposition: attachment; filename="sales_report_' . $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.doc"');
    
    echo '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            h1 { color: #e63946; text-align: center; }
            h2 { color: #333; border-bottom: 2px solid #e63946; padding-bottom: 5px; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #e63946; color: white; }
            .summary { background-color: #f8f9fa; padding: 15px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <h1>' . $report_title . '</h1>
        
        <div class="summary">
            <h2>Summary</h2>
            <p><strong>Total Orders:</strong> ' . ($summary['total_orders'] ?? 0) . '</p>
            <p><strong>Total Revenue:</strong> MK ' . number_format($summary['total_revenue'] ?? 0, 2) . '</p>
            <p><strong>Average Order:</strong> MK ' . number_format($summary['avg_order_value'] ?? 0, 2) . '</p>
        </div>
        
        <h2>Daily Revenue</h2>
        <table>
            <tr>
                <th>Date</th>
                <th>Orders</th>
                <th>Revenue</th>
                <th>Average</th>
            </tr>';
    
    foreach($daily_revenue as $day) {
        echo '<tr>
            <td>' . date('M j, Y', strtotime($day['date'])) . '</td>
            <td>' . $day['orders'] . '</td>
            <td>MK ' . number_format($day['revenue'], 2) . '</td>
            <td>MK ' . number_format($day['revenue'] / $day['orders'], 2) . '</td>
        </tr>';
    }
    
    echo '</table>
        
        <h2>Best Selling Items</h2>
        <table>
            <tr>
                <th>Meal</th>
                <th>Quantity Sold</th>
                <th>Revenue</th>
            </tr>';
    
    foreach($top_items as $item) {
        echo '<tr>
            <td>' . htmlspecialchars($item['name']) . '</td>
            <td>' . $item['total_sold'] . '</td>
            <td>MK ' . number_format($item['revenue'], 2) . '</td>
        </tr>';
    }
    
    echo '</table>
    </body>
    </html>';
    
} else {
    // PDF export (HTML format)
    header('Content-Type: text/html');
    header('Content-Disposition: inline; filename="sales_report_' . $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.html"');
    
    echo '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>' . $report_title . '</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            h1 { color: #e63946; text-align: center; }
            h2 { color: #333; border-bottom: 2px solid #e63946; padding-bottom: 5px; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #e63946; color: white; }
            .summary { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .print-btn { background: #e63946; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 10px 0; }
            @media print { .print-btn { display: none; } }
        </style>
        <script>
            function printReport() {
                window.print();
            }
        </script>
    </head>
    <body>
        <button class="print-btn" onclick="printReport()">Print Report</button>
        
        <h1>' . $report_title . '</h1>
        
        <div class="summary">
            <h2>Summary</h2>
            <p><strong>Total Orders:</strong> ' . ($summary['total_orders'] ?? 0) . '</p>
            <p><strong>Total Revenue:</strong> MK ' . number_format($summary['total_revenue'] ?? 0, 2) . '</p>
            <p><strong>Average Order:</strong> MK ' . number_format($summary['avg_order_value'] ?? 0, 2) . '</p>
        </div>
        
        <h2>Daily Revenue</h2>
        <table>
            <tr>
                <th>Date</th>
                <th>Orders</th>
                <th>Revenue</th>
                <th>Average</th>
            </tr>';
    
    foreach($daily_revenue as $day) {
        echo '<tr>
            <td>' . date('M j, Y', strtotime($day['date'])) . '</td>
            <td>' . $day['orders'] . '</td>
            <td>MK ' . number_format($day['revenue'], 2) . '</td>
            <td>MK ' . number_format($day['revenue'] / $day['orders'], 2) . '</td>
        </tr>';
    }
    
    echo '</table>
        
        <h2>Best Selling Items</h2>
        <table>
            <tr>
                <th>Meal</th>
                <th>Quantity Sold</th>
                <th>Revenue</th>
            </tr>';
    
    foreach($top_items as $item) {
        echo '<tr>
            <td>' . htmlspecialchars($item['name']) . '</td>
            <td>' . $item['total_sold'] . '</td>
            <td>MK ' . number_format($item['revenue'], 2) . '</td>
        </tr>';
    }
    
    echo '</table>
    </body>
    </html>';
}
?>