<?php
class CustomerController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        // Fetch all customers with their total order count and total spent
        $stmt = $this->pdo->query("
            SELECT c.*, 
                   COUNT(o.id) as total_orders, 
                   SUM(o.total_amount) as total_spent
            FROM customers c
            LEFT JOIN orders o ON c.id = o.customer_id AND o.status = 'SUCCESS'
            GROUP BY c.id
            ORDER BY c.created_at DESC
        ");
        $customers = $stmt->fetchAll();
        require_once __DIR__ . '/../views/customers/index.php';
    }

    public function history() {
        $customerId = $_GET['id'] ?? 0;
        
        // Lấy thông tin khách hàng
        $stmtInfo = $this->pdo->prepare("SELECT * FROM customers WHERE id = ?");
        $stmtInfo->execute([$customerId]);
        $customerInfo = $stmtInfo->fetch();

        // Lấy lịch sử đơn hàng của khách đó
        $stmtOrders = $this->pdo->prepare("SELECT id, order_date, shipping_fee, discount_amount, total_amount, status 
                                           FROM orders 
                                           WHERE customer_id = ? 
                                           ORDER BY order_date DESC");
        $stmtOrders->execute([$customerId]);
        $historyOrders = $stmtOrders->fetchAll();

        require_once __DIR__ . '/../views/customers/history.php';
    }
}
?>