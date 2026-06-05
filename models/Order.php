<?php
class Order
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Tra cứu danh sách đơn hàng (Đã cập nhật tìm theo tên)
    public function searchOrders($search = '')
    {
        $sql = "SELECT o.*, c.full_name as customer_name, c.phone 
                FROM orders o 
                JOIN customers c ON o.customer_id = c.id ";

        if (!empty($search)) {
            // BỔ SUNG: Thêm điều kiện OR c.full_name LIKE :search_name
            $sql .= "WHERE o.id LIKE :search_id 
                        OR c.phone LIKE :search_phone 
                        OR c.full_name LIKE :search_name ";
        }
        $sql .= "ORDER BY o.order_date DESC";

        $stmt = $this->pdo->prepare($sql);

        if (!empty($search)) {
            // BỔ SUNG: Truyền thêm giá trị cho search_name
            $stmt->execute([
                'search_id' => "%$search%",
                'search_phone' => "%$search%",
                'search_name' => "%$search%"
            ]);
        } else {
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }

    // Lấy thông tin chung của 1 đơn hàng
    public function getOrderById($id)
    {
        $stmt = $this->pdo->prepare("SELECT o.*, c.full_name as customer_name, c.phone 
                                     FROM orders o JOIN customers c ON o.customer_id = c.id 
                                     WHERE o.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Lấy danh sách sản phẩm trong đơn
    public function getOrderDetails($orderId)
    {
        $stmt = $this->pdo->prepare("SELECT od.*, p.name as product_name, p.sku 
                                     FROM order_details od JOIN products p ON od.product_id = p.id 
                                     WHERE od.order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    // Cập nhật trạng thái và tự động ghi log (Dùng Transaction)
    public function updateStatus($orderId, $newStatus, $userId)
    {
        $this->pdo->beginTransaction();
        try {
            // 1. Cập nhật bảng orders
            $stmt = $this->pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $orderId]);

            // 2. Ghi vết vào order_status_history
            $stmtLog = $this->pdo->prepare("INSERT INTO order_status_history (order_id, user_id, new_status, note) VALUES (?, ?, ?, ?)");
            $stmtLog->execute([$orderId, $userId, $newStatus, 'Cập nhật trạng thái từ hệ thống']);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
?>