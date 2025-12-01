<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['manager', 'admin']);

$format = $_GET['format'] ?? 'pdf';
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

// Get report data
$revenue_report = $pdo->prepare("
    SELECT DATE(created_at) as date, SUM(total_amount) as revenue, COUNT(*) as orders 
    FROM orders 
    WHERE status = 'delivered' AND MONTH(created_at) = ? AND YEAR(created_at) = ?
    GROUP BY DATE(created_at) 
    ORDER BY date DESC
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

if ($format === 'excel') {
    // Excel export
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="sales_report_' . $year . '_' . $month . '.xls"');
    
    echo "<table border='1'>";
    echo "<tr><th colspan='4'>Sales Report - " . date('F Y', mktime(0, 0, 0, $month, 1, $year)) . "</th></tr>";
    echo "<tr><th>Total Orders</th><th>Total Revenue</th><th>Average Order</th><th></th></tr>";
    echo "<tr><td>" . ($summary['total_orders'] ?? 0) . "</td><td>MK " . number_format($summary['total_revenue'] ?? 0, 2) . "</td><td>MK " . number_format($summary['avg_order_value'] ?? 0, 2) . "</td><td></td></tr>";
    echo "<tr><th colspan='4'></th></tr>";
    echo "<tr><th>Date</th><th>Orders</th><th>Revenue</th><th>Average</th></tr>";
    
    foreach($daily_revenue as $day) {
        echo "<tr>";
        echo "<td>" . date('M j, Y', strtotime($day['date'])) . "</td>";
        echo "<td>" . $day['orders'] . "</td>";
        echo "<td>MK " . number_format($day['revenue'], 2) . "</td>";
        echo "<td>MK " . number_format($day['revenue'] / $day['orders'], 2) . "</td>";
        echo "</tr>";
    }
    
    echo "<tr><th colspan='4'></th></tr>";
    echo "<tr><th>Best Selling Items</th><th>Quantity Sold</th><th>Revenue</th><th></th></tr>";
    
    foreach($top_items as $item) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($item['name']) . "</td>";
        echo "<td>" . $item['total_sold'] . "</td>";
        echo "<td>MK " . number_format($item['revenue'], 2) . "</td>";
        echo "<td></td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
} else {
    // PDF export using DomPDF
    require_once '../vendor/autoload.php';
    
    $options = new \Dompdf\Options();
    $options->set('defaultFont', 'Arial');
    $dompdf = new \Dompdf\Dompdf($options);
    
    // Calculate date range
    $start_date = date('F j', mktime(0, 0, 0, $month, 1, $year));
    $end_date = date('j, Y', mktime(0, 0, 0, $month, date('t', mktime(0, 0, 0, $month, 1, $year)), $year));
    $report_date = date('F j, Y');
    $month_name = date('F Y', mktime(0, 0, 0, $month, 1, $year));
    
    // Calculate total revenue for percentages
    $total_revenue = $summary['total_revenue'] ?? 0;
    
    // Sort items by revenue for revenue ranking
    $items_by_revenue = $top_items;
    usort($items_by_revenue, function($a, $b) { return $b['revenue'] - $a['revenue']; });
    
    $html = '
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; margin: 30px; color: #333; line-height: 1.6; }
            h1 { font-size: 24px; margin: 0 0 5px 0; color: #264653; }
            h2 { font-size: 18px; margin: 25px 0 10px 0; color: #264653; border-bottom: 3px solid #e63946; padding-bottom: 5px; }
            h3 { font-size: 16px; margin: 20px 0 10px 0; color: #264653; }
            .header-info { font-size: 12px; color: #666; margin-bottom: 20px; }
            .divider { border-top: 2px solid #e63946; margin: 20px 0; }
            table { width: 100%; border-collapse: collapse; margin: 15px 0; }
            th { background: #264653; color: white; padding: 10px; text-align: left; border: 1px solid #264653; font-weight: bold; }
            td { padding: 10px; border: 1px solid #ddd; }
            .total-row { font-weight: bold; background: #f8f9fa; border-top: 2px solid #e63946; }
            .summary-list { margin: 10px 0; padding-left: 20px; }
            .summary-list li { margin: 5px 0; }
            .summary-list strong { color: #264653; }
            .footer { margin-top: 40px; padding-top: 15px; border-top: 2px solid #264653; font-size: 11px; color: #666; text-align: center; }
        </style>
    </head>
    <body>
        <h1>Aunt Joy\'s Restaurant - Sales Report</h1>
        <div class="header-info">
            <strong>Period:</strong> ' . $month_name . '<br>
            <strong>Report Date:</strong> ' . $report_date . '<br>
            <strong>Generated by:</strong> System Administrator
        </div>
        
        <div class="divider"></div>
        
        <h2>Executive Summary</h2>
        <ul class="summary-list">
            <li><strong>Total Orders:</strong> ' . ($summary['total_orders'] ?? 0) . '</li>
            <li><strong>Total Revenue:</strong> MK ' . number_format($total_revenue, 2) . '</li>
            <li><strong>Average Order Value:</strong> MK ' . number_format($summary['avg_order_value'] ?? 0, 2) . '</li>
            <li><strong>Reporting Period:</strong> ' . $start_date . '-' . $end_date . '</li>
        </ul>
        
        <div class="divider"></div>
        
        <h2>Daily Performance - ' . $month_name . '</h2>
        <table>
            <tr>
                <th>Date</th>
                <th>Orders</th>
                <th>Revenue</th>
                <th>Average Order Value</th>
            </tr>';
    
    $total_orders = 0;
    $total_daily_revenue = 0;
    foreach($daily_revenue as $day) {
        $total_orders += $day['orders'];
        $total_daily_revenue += $day['revenue'];
        $html .= '<tr>
            <td>' . date('M j, Y', strtotime($day['date'])) . '</td>
            <td>' . $day['orders'] . '</td>
            <td>MK ' . number_format($day['revenue'], 2) . '</td>
            <td>MK ' . number_format($day['revenue'] / $day['orders'], 2) . '</td>
        </tr>';
    }
    
    $avg_total = $total_orders > 0 ? $total_daily_revenue / $total_orders : 0;
    $html .= '<tr class="total-row">
            <td><strong>Total</strong></td>
            <td><strong>' . $total_orders . '</strong></td>
            <td><strong>MK ' . number_format($total_daily_revenue, 2) . '</strong></td>
            <td><strong>MK ' . number_format($avg_total, 2) . '</strong></td>
        </tr>
        </table>
        
        <div class="divider"></div>
        
        <h2>Product Performance</h2>
        
        <h3>Best Selling Items by Revenue</h3>
        <table>
            <tr>
                <th>Meal</th>
                <th>Quantity Sold</th>
                <th>Revenue</th>
                <th>% of Total Revenue</th>
            </tr>';
    
    foreach($items_by_revenue as $item) {
        $percentage = $total_revenue > 0 ? ($item['revenue'] / $total_revenue) * 100 : 0;
        $html .= '<tr>
            <td>' . htmlspecialchars($item['name']) . '</td>
            <td>' . $item['total_sold'] . '</td>
            <td>MK ' . number_format($item['revenue'], 2) . '</td>
            <td>' . number_format($percentage, 1) . '%</td>
        </tr>';
    }
    
    $html .= '</table>
        
        <h3>Best Selling Items by Quantity</h3>
        <table>
            <tr>
                <th>Meal</th>
                <th>Quantity Sold</th>
                <th>Revenue</th>
            </tr>';
    
    foreach($top_items as $item) {
        $html .= '<tr>
            <td>' . htmlspecialchars($item['name']) . '</td>
            <td>' . $item['total_sold'] . '</td>
            <td>MK ' . number_format($item['revenue'], 2) . '</td>
        </tr>';
    }
    
    $html .= '</table>
        
        <div class="divider"></div>
        
        <h2>Key Insights</h2>
        <ol class="summary-list">';
    
    // Generate insights
    if (count($daily_revenue) == 1) {
        $html .= '<li><strong>Single Order Day:</strong> All revenue generated from one order on ' . date('F j, Y', strtotime($daily_revenue[0]['date'])) . '</li>';
    } else {
        $html .= '<li><strong>Active Days:</strong> Sales recorded on ' . count($daily_revenue) . ' days during the period</li>';
    }
    
    $html .= '<li><strong>Product Mix:</strong> ' . count($top_items) . ' different menu items sold during this period</li>';
    
    if (count($items_by_revenue) > 0) {
        $html .= '<li><strong>Premium Item Performance:</strong> ' . htmlspecialchars($items_by_revenue[0]['name']) . ' generated the highest revenue per item</li>';
    }
    
    $html .= '</ol>
        
        <div class="divider"></div>
        
        <h2>Recommendations</h2>
        <ol class="summary-list">';
    
    // Generate recommendations
    if ($total_orders < 10) {
        $html .= '<li>Consider promotional activities to increase order frequency</li>';
    }
    
    if (count($items_by_revenue) > 0) {
        $html .= '<li>Highlight ' . htmlspecialchars($items_by_revenue[0]['name']) . ' as a premium best-seller in marketing materials</li>';
    }
    
    if (count($daily_revenue) <= 5) {
        $html .= '<li>Monitor if this order pattern continues in subsequent periods</li>';
    } else {
        $html .= '<li>Continue monitoring daily sales trends to identify peak days</li>';
    }
    
    $html .= '</ol>
        
        <div class="divider"></div>
        
        <div class="footer">
            <p><em>Report generated automatically by Restaurant Management System</em><br>
            <em>Confidential - For internal use only</em></p>
        </div>
    </body>
    </html>';
    
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="sales_report_' . $year . '_' . $month . '.pdf"');
    
    echo $dompdf->output();
}
?>