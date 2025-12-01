<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../vendor/autoload.php';

$auth->requireRole(['manager', 'admin']);

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Dompdf\Dompdf;
use Dompdf\Options;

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

switch($format) {
    case 'excel':
        exportExcel($daily_revenue, $top_items, $summary, $report_title);
        break;
    case 'word':
        exportWord($daily_revenue, $top_items, $summary, $report_title);
        break;
    case 'pdf':
    default:
        exportPDF($daily_revenue, $top_items, $summary, $report_title);
        break;
}

function exportPDF($daily_revenue, $top_items, $summary, $title) {
    $options = new Options();
    $options->set('defaultFont', 'Arial');
    $dompdf = new Dompdf($options);
    
    $html = generateReportHTML($daily_revenue, $top_items, $summary, $title);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    $filename = 'sales_report_' . date('Y_m_d') . '.pdf';
    $dompdf->stream($filename, array('Attachment' => true));
}

function exportExcel($daily_revenue, $top_items, $summary, $title) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // Title
    $sheet->setCellValue('A1', $title);
    $sheet->mergeCells('A1:D1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
    
    // Summary
    $sheet->setCellValue('A3', 'Summary');
    $sheet->getStyle('A3')->getFont()->setBold(true);
    $sheet->setCellValue('A4', 'Total Orders:');
    $sheet->setCellValue('B4', $summary['total_orders'] ?? 0);
    $sheet->setCellValue('A5', 'Total Revenue:');
    $sheet->setCellValue('B5', 'MK ' . number_format($summary['total_revenue'] ?? 0, 2));
    $sheet->setCellValue('A6', 'Average Order:');
    $sheet->setCellValue('B6', 'MK ' . number_format($summary['avg_order_value'] ?? 0, 2));
    
    // Daily Revenue
    $row = 8;
    $sheet->setCellValue('A' . $row, 'Daily Revenue');
    $sheet->getStyle('A' . $row)->getFont()->setBold(true);
    $row++;
    $sheet->setCellValue('A' . $row, 'Date');
    $sheet->setCellValue('B' . $row, 'Orders');
    $sheet->setCellValue('C' . $row, 'Revenue');
    $sheet->setCellValue('D' . $row, 'Average');
    $sheet->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);
    
    foreach($daily_revenue as $day) {
        $row++;
        $sheet->setCellValue('A' . $row, date('M j, Y', strtotime($day['date'])));
        $sheet->setCellValue('B' . $row, $day['orders']);
        $sheet->setCellValue('C' . $row, 'MK ' . number_format($day['revenue'], 2));
        $sheet->setCellValue('D' . $row, 'MK ' . number_format($day['revenue'] / $day['orders'], 2));
    }
    
    // Best Sellers
    $row += 3;
    $sheet->setCellValue('A' . $row, 'Best Selling Items');
    $sheet->getStyle('A' . $row)->getFont()->setBold(true);
    $row++;
    $sheet->setCellValue('A' . $row, 'Meal');
    $sheet->setCellValue('B' . $row, 'Quantity Sold');
    $sheet->setCellValue('C' . $row, 'Revenue');
    $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
    
    foreach($top_items as $item) {
        $row++;
        $sheet->setCellValue('A' . $row, $item['name']);
        $sheet->setCellValue('B' . $row, $item['total_sold']);
        $sheet->setCellValue('C' . $row, 'MK ' . number_format($item['revenue'], 2));
    }
    
    $sheet->getColumnDimension('A')->setAutoSize(true);
    $sheet->getColumnDimension('B')->setAutoSize(true);
    $sheet->getColumnDimension('C')->setAutoSize(true);
    $sheet->getColumnDimension('D')->setAutoSize(true);
    
    $writer = new Xlsx($spreadsheet);
    $filename = 'sales_report_' . date('Y_m_d') . '.xlsx';
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    
    $writer->save('php://output');
}

function exportWord($daily_revenue, $top_items, $summary, $title) {
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();
    
    // Title
    $section->addText($title, array('bold' => true, 'size' => 16));
    $section->addTextBreak(2);
    
    // Summary
    $section->addText('Summary', array('bold' => true, 'size' => 14));
    $section->addText('Total Orders: ' . ($summary['total_orders'] ?? 0));
    $section->addText('Total Revenue: MK ' . number_format($summary['total_revenue'] ?? 0, 2));
    $section->addText('Average Order: MK ' . number_format($summary['avg_order_value'] ?? 0, 2));
    $section->addTextBreak(2);
    
    // Daily Revenue Table
    $section->addText('Daily Revenue', array('bold' => true, 'size' => 14));
    $table = $section->addTable();
    $table->addRow();
    $table->addCell(2000)->addText('Date', array('bold' => true));
    $table->addCell(1500)->addText('Orders', array('bold' => true));
    $table->addCell(2000)->addText('Revenue', array('bold' => true));
    $table->addCell(2000)->addText('Average', array('bold' => true));
    
    foreach($daily_revenue as $day) {
        $table->addRow();
        $table->addCell(2000)->addText(date('M j, Y', strtotime($day['date'])));
        $table->addCell(1500)->addText($day['orders']);
        $table->addCell(2000)->addText('MK ' . number_format($day['revenue'], 2));
        $table->addCell(2000)->addText('MK ' . number_format($day['revenue'] / $day['orders'], 2));
    }
    
    $section->addTextBreak(2);
    
    // Best Sellers Table
    $section->addText('Best Selling Items', array('bold' => true, 'size' => 14));
    $table2 = $section->addTable();
    $table2->addRow();
    $table2->addCell(3000)->addText('Meal', array('bold' => true));
    $table2->addCell(2000)->addText('Quantity Sold', array('bold' => true));
    $table2->addCell(2000)->addText('Revenue', array('bold' => true));
    
    foreach($top_items as $item) {
        $table2->addRow();
        $table2->addCell(3000)->addText($item['name']);
        $table2->addCell(2000)->addText($item['total_sold']);
        $table2->addCell(2000)->addText('MK ' . number_format($item['revenue'], 2));
    }
    
    $filename = 'sales_report_' . date('Y_m_d') . '.docx';
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    
    $writer = IOFactory::createWriter($phpWord, 'Word2007');
    $writer->save('php://output');
}

function generateReportHTML($daily_revenue, $top_items, $summary, $title) {
    $html = '
    <!DOCTYPE html>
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
            .summary { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <h1>' . $title . '</h1>
        
        <div class="summary">
            <h2>Summary</h2>
            <p><strong>Total Orders:</strong> ' . ($summary['total_orders'] ?? 0) . '</p>
            <p><strong>Total Revenue:</strong> MK ' . number_format($summary['total_revenue'] ?? 0, 2) . '</p>
            <p><strong>Average Order:</strong> MK ' . number_format($summary['avg_order_value'] ?? 0, 2) . '</p>
        </div>
        
        <h2>Daily Revenue</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Orders</th>
                    <th>Revenue</th>
                    <th>Average</th>
                </tr>
            </thead>
            <tbody>';
    
    foreach($daily_revenue as $day) {
        $html .= '<tr>
            <td>' . date('M j, Y', strtotime($day['date'])) . '</td>
            <td>' . $day['orders'] . '</td>
            <td>MK ' . number_format($day['revenue'], 2) . '</td>
            <td>MK ' . number_format($day['revenue'] / $day['orders'], 2) . '</td>
        </tr>';
    }
    
    $html .= '</tbody>
        </table>
        
        <h2>Best Selling Items</h2>
        <table>
            <thead>
                <tr>
                    <th>Meal</th>
                    <th>Quantity Sold</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>';
    
    foreach($top_items as $item) {
        $html .= '<tr>
            <td>' . htmlspecialchars($item['name']) . '</td>
            <td>' . $item['total_sold'] . '</td>
            <td>MK ' . number_format($item['revenue'], 2) . '</td>
        </tr>';
    }
    
    $html .= '</tbody>
        </table>
    </body>
    </html>';
    
    return $html;
}
?>