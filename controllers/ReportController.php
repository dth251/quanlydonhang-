<?php
require_once __DIR__ . '/../models/Report.php';

class ReportController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function dashboard() {
        $report = new Report($this->pdo);

        // Stat Cards
        $todayRevenue  = $report->getTodayRevenue();
        $monthRevenue  = $report->getMonthRevenue();
        $yearRevenue   = $report->getYearRevenue();
        $orderStats    = $report->getTodayOrderStats();
        $successCount  = $orderStats['success_count'] ?? 0;
        $pendingCount  = $orderStats['pending_count']  ?? 0;

        // Recent Orders
        $recentOrders = $report->getRecentOrders(5);

        // Top Products
        $stmtTopProducts = $this->pdo->query("
            SELECT p.id, p.name, p.sku, p.price, p.stock_quantity, 
                   SUM(od.quantity) as total_sold
            FROM products p
            JOIN order_details od ON p.id = od.product_id
            JOIN orders o ON od.order_id = o.id
            WHERE o.status = 'SUCCESS'
            GROUP BY p.id
            ORDER BY total_sold DESC
            LIMIT 5
        ");
        $topProducts = $stmtTopProducts->fetchAll();

        require_once __DIR__ . '/../views/dashboard.php';
    }

    // -------------------------------------------------------
    // Trang thống kê doanh thu riêng biệt
    // -------------------------------------------------------
    public function revenue() {
        $report = new Report($this->pdo);

        // Stat Cards
        $todayRevenue = $report->getTodayRevenue();
        $monthRevenue = $report->getMonthRevenue();
        $yearRevenue  = $report->getYearRevenue();

        // Chart filter params
        $chartType  = $_GET['chart'] ?? 'month';
        $chartYear  = (int)($_GET['year']  ?? date('Y'));
        $chartMonth = (int)($_GET['month'] ?? date('m'));

        switch ($chartType) {
            case 'day':
                $revenueData = $report->getRevenueByDay($chartMonth, $chartYear);
                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $chartMonth, $chartYear);
                $byDay       = array_column($revenueData, null, 'day_label');
                $chartData   = [];
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $key = sprintf('%04d-%02d-%02d', $chartYear, $chartMonth, $d);
                    $chartData[] = [
                        'label'       => sprintf('%02d/%02d', $d, $chartMonth),
                        'revenue'     => isset($byDay[$key]) ? (float)$byDay[$key]['revenue'] : 0,
                        'order_count' => isset($byDay[$key]) ? (int)$byDay[$key]['order_count'] : 0,
                    ];
                }
                break;

            case 'year':
                $raw       = $report->getRevenueByYear();
                $chartData = array_map(fn($r) => [
                    'label'       => (string)$r['year_label'],
                    'revenue'     => (float)$r['revenue'],
                    'order_count' => (int)$r['order_count'],
                ], $raw);
                break;

            default: // month
                $raw     = $report->getRevenueByMonth($chartYear);
                $byMonth = array_column($raw, null, 'month_num');
                $chartData = [];
                for ($m = 1; $m <= 12; $m++) {
                    $chartData[] = [
                        'label'       => sprintf('T%d/%d', $m, $chartYear),
                        'revenue'     => isset($byMonth[$m]) ? (float)$byMonth[$m]['revenue'] : 0,
                        'order_count' => isset($byMonth[$m]) ? (int)$byMonth[$m]['order_count'] : 0,
                    ];
                }
                break;
        }

        require_once __DIR__ . '/../views/reports/revenue.php';
    }
}
?>