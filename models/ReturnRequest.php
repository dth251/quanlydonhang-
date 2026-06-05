<?php
class ReturnRequest
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Tạo yêu cầu đổi trả mới (Sử dụng Transaction)
    public function createRequest($orderId, $customerId, $type, $reason, $items)
    {
        $this->pdo->beginTransaction();
        try {
            // 1. Thêm vào bảng return_requests
            $stmt = $this->pdo->prepare("
                INSERT INTO return_requests (order_id, customer_id, type, reason, status) 
                VALUES (?, ?, ?, ?, 'PENDING')
            ");
            $stmt->execute([$orderId, $customerId, $type, $reason]);
            $requestId = $this->pdo->lastInsertId();

            // 2. Thêm chi tiết vào bảng return_request_items
            $stmtItem = $this->pdo->prepare("
                INSERT INTO return_request_items (return_request_id, product_id, quantity) 
                VALUES (?, ?, ?)
            ");

            foreach ($items as $item) {
                $stmtItem->execute([
                    $requestId,
                    $item['product_id'],
                    $item['quantity']
                ]);
            }

            $this->pdo->commit();
            return $requestId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // Lấy danh sách đổi trả của một khách hàng
    public function getRequestsByCustomer($customerId)
    {
        $stmt = $this->pdo->prepare("
            SELECT r.*, 
                   COUNT(ri.id) as item_count
            FROM return_requests r
            LEFT JOIN return_request_items ri ON r.id = ri.return_request_id
            WHERE r.customer_id = ?
            GROUP BY r.id
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }

    // Lấy chi tiết một yêu cầu đổi trả
    public function getRequestById($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT r.*, 
                   c.full_name as customer_name, c.phone, c.address as customer_address,
                   o.order_date, o.total_amount
            FROM return_requests r
            JOIN customers c ON r.customer_id = c.id
            JOIN orders o ON r.order_id = o.id
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Lấy danh sách sản phẩm trong yêu cầu đổi trả
    public function getRequestItems($requestId)
    {
        $stmt = $this->pdo->prepare("
            SELECT ri.*, p.name as product_name, p.sku, p.price as current_price,
                   od.unit_price as purchase_price
            FROM return_request_items ri
            JOIN products p ON ri.product_id = p.id
            JOIN return_requests rr ON ri.return_request_id = rr.id
            LEFT JOIN order_details od ON rr.order_id = od.order_id AND ri.product_id = od.product_id
            WHERE ri.return_request_id = ?
        ");
        $stmt->execute([$requestId]);
        return $stmt->fetchAll();
    }

    // Lấy tất cả yêu cầu đổi trả cho Admin (có tìm kiếm, lọc)
    public function getAllRequests($search = '', $status = '')
    {
        $sql = "SELECT r.*, c.full_name as customer_name, c.phone, o.order_date
                FROM return_requests r
                JOIN customers c ON r.customer_id = c.id
                JOIN orders o ON r.order_id = o.id WHERE 1=1 ";
        
        $params = [];
        if (!empty($status)) {
            $sql .= "AND r.status = :status ";
            $params['status'] = $status;
        }

        if (!empty($search)) {
            $sql .= "AND (c.full_name LIKE :search_name OR c.phone LIKE :search_phone OR r.id LIKE :search_id) ";
            $params['search_name'] = "%$search%";
            $params['search_phone'] = "%$search%";
            $params['search_id'] = "%$search%";
        }

        $sql .= "ORDER BY r.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Cập nhật trạng thái yêu cầu đổi trả và tự động hoàn trả kho
    public function updateStatus($id, $newStatus, $adminNote, $userId)
    {
        // 1. Kiểm tra trạng thái hiện tại trước
        $stmtCheck = $this->pdo->prepare("SELECT * FROM return_requests WHERE id = ?");
        $stmtCheck->execute([$id]);
        $request = $stmtCheck->fetch();

        if (!$request) {
            throw new Exception("Yêu cầu đổi trả không tồn tại.");
        }

        // Nếu trạng thái đã duyệt hoặc từ chối rồi thì không cho phép cập nhật lại để tránh hoàn trả kho nhiều lần
        if ($request['status'] !== 'PENDING') {
            throw new Exception("Yêu cầu này đã được xử lý trước đó.");
        }

        $this->pdo->beginTransaction();
        try {
            // 2. Cập nhật bảng return_requests
            $stmt = $this->pdo->prepare("
                UPDATE return_requests 
                SET status = ?, admin_note = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            $stmt->execute([$newStatus, $adminNote, $id]);

            // 3. Nếu được phê duyệt (APPROVED), tự động cộng lại tồn kho sản phẩm hoàn trả
            if ($newStatus === 'APPROVED') {
                $items = $this->getRequestItems($id);
                $stmtStock = $this->pdo->prepare("
                    UPDATE products 
                    SET stock_quantity = stock_quantity + ? 
                    WHERE id = ?
                ");
                foreach ($items as $item) {
                    $stmtStock->execute([$item['quantity'], $item['product_id']]);
                }
            }

            // 4. Ghi vết vào bảng order_status_history
            $statusLabel = ($newStatus === 'APPROVED') ? 'Phê duyệt' : 'Từ chối';
            $typeLabel = ($request['type'] === 'RETURN') ? 'Hoàn trả' : 'Đổi hàng';
            $logNote = "Admin xử lý yêu cầu $typeLabel #$id: $statusLabel. Phản hồi: " . ($adminNote ?: 'Không có ghi chú');

            $stmtLog = $this->pdo->prepare("
                INSERT INTO order_status_history (order_id, user_id, new_status, note) 
                VALUES (?, ?, ?, ?)
            ");
            $stmtLog->execute([
                $request['order_id'],
                $userId,
                'SUCCESS', // Trạng thái đơn hàng gốc vẫn giữ nguyên SUCCESS
                $logNote
            ]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // Kiểm tra xem đơn hàng đã có yêu cầu đổi trả nào đang xử lý (PENDING) hoặc đã duyệt (APPROVED) chưa
    public function hasActiveRequest($orderId)
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) 
            FROM return_requests 
            WHERE order_id = ? AND status IN ('PENDING', 'APPROVED')
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchColumn() > 0;
    }

    // Lấy thông tin yêu cầu đổi trả liên kết với đơn hàng (nếu có)
    public function getRequestByOrderId($orderId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM return_requests WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$orderId]);
        return $stmt->fetch();
    }
}
