<?php
// Cập nhật Report model để thêm doanh thu theo ngày/tháng/năm
class Report {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Lấy N đơn hàng mới nhất
    public function getRecentOrders($limit = 5) {
        $stmt = $this->pdo->prepare("SELECT o.id, c.full_name as customer, c.phone, o.total_amount as total, o.order_date as date, o.status 
                                     FROM orders o 
                                     JOIN customers c ON o.customer_id = c.id 
                                     ORDER BY o.order_date DESC LIMIT " . (int)$limit);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Tính tổng doanh thu trong ngày
    public function getTodayRevenue() {
        $stmt = $this->pdo->query("SELECT SUM(total_amount) as today_revenue 
                                   FROM orders 
                                   WHERE DATE(order_date) = CURDATE() AND status = 'SUCCESS'");
        return $stmt->fetch()['today_revenue'] ?? 0;
    }

    // Đếm thống kê các trạng thái đơn hàng trong ngày
    public function getTodayOrderStats() {
        $stmt = $this->pdo->query("SELECT 
                                   SUM(CASE WHEN status = 'SUCCESS' THEN 1 ELSE 0 END) as success_count,
                                   SUM(CASE WHEN status = 'PENDING' THEN 1 ELSE 0 END) as pending_count,
                                   SUM(CASE WHEN status = 'CANCELLED' THEN 1 ELSE 0 END) as cancelled_count
                                   FROM orders 
                                   WHERE DATE(order_date) = CURDATE()");
        return $stmt->fetch();
    }

    // Doanh thu theo từng ngày trong tháng hiện tại (hoặc tháng được chọn)
    public function getRevenueByDay(?int $month = null, ?int $year = null): array {
        $month = $month ?? (int)date('m');
        $year  = $year  ?? (int)date('Y');
        $stmt = $this->pdo->prepare("
            SELECT DATE(order_date) as day_label,
                   SUM(total_amount) as revenue,
                   COUNT(*) as order_count
            FROM orders
            WHERE MONTH(order_date) = ? AND YEAR(order_date) = ? AND status = 'SUCCESS'
            GROUP BY DATE(order_date)
            ORDER BY DATE(order_date) ASC
        ");
        $stmt->execute([$month, $year]);
        return $stmt->fetchAll();
    }

    // Doanh thu theo từng tháng trong năm hiện tại (hoặc năm được chọn)
    public function getRevenueByMonth(?int $year = null): array {
        $year = $year ?? (int)date('Y');
        $stmt = $this->pdo->prepare("
            SELECT MONTH(order_date) as month_num,
                   DATE_FORMAT(order_date, '%m/%Y') as month_label,
                   SUM(total_amount) as revenue,
                   COUNT(*) as order_count
            FROM orders
            WHERE YEAR(order_date) = ? AND status = 'SUCCESS'
            GROUP BY MONTH(order_date)
            ORDER BY MONTH(order_date) ASC
        ");
        $stmt->execute([$year]);
        return $stmt->fetchAll();
    }

    // Doanh thu theo từng năm (5 năm gần nhất)
    public function getRevenueByYear(): array {
        $stmt = $this->pdo->query("
            SELECT YEAR(order_date) as year_label,
                   SUM(total_amount) as revenue,
                   COUNT(*) as order_count
            FROM orders
            WHERE status = 'SUCCESS'
            GROUP BY YEAR(order_date)
            ORDER BY YEAR(order_date) DESC
            LIMIT 5
        ");
        return $stmt->fetchAll();
    }

    // Tổng doanh thu tháng này
    public function getMonthRevenue(): float {
        $stmt = $this->pdo->query("SELECT SUM(total_amount) as rev FROM orders 
                                   WHERE MONTH(order_date) = MONTH(CURDATE()) 
                                   AND YEAR(order_date) = YEAR(CURDATE()) 
                                   AND status = 'SUCCESS'");
        return (float)($stmt->fetch()['rev'] ?? 0);
    }

    // Tổng doanh thu năm nay
    public function getYearRevenue(): float {
        $stmt = $this->pdo->query("SELECT SUM(total_amount) as rev FROM orders 
                                   WHERE YEAR(order_date) = YEAR(CURDATE()) 
                                   AND status = 'SUCCESS'");
        return (float)($stmt->fetch()['rev'] ?? 0);
    }
}
?>