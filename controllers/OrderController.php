<?php
// Tạm thời require file Model (bạn sẽ tạo file này trong thư mục models sau)
require_once __DIR__ . '/../models/Order.php';

class OrderController {
    private $pdo;
    private $orderModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->orderModel = new Order($pdo);
    }

    // Xử lý hiển thị danh sách đơn hàng
    public function list() {
        $search = $_GET['search'] ?? '';
        
        // Gọi $this->orderModel->searchOrders($search)
        $orders = $this->orderModel->searchOrders($search);

        // Gọi View và truyền dữ liệu biến $orders sang
        require_once __DIR__ . '/../views/orders/list.php';
    }

    // Xử lý hiển thị chi tiết một đơn hàng
    public function detail() {
        $id = $_GET['id'] ?? 0;
        
        // Gọi Model lấy order và order_details
        $order = $this->orderModel->getOrderById($id);
        $orderDetails = $this->orderModel->getOrderDetails($id);

        // Lấy thông tin yêu cầu đổi trả (nếu có)
        require_once __DIR__ . '/../models/ReturnRequest.php';
        $returnModel = new ReturnRequest($this->pdo);
        $returnRequest = $returnModel->getRequestByOrderId($id);

        require_once __DIR__ . '/../views/orders/detail.php';
    }

    // API Cập nhật trạng thái đơn hàng (Trả về Raw Message)
    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = $_POST['order_id'] ?? 0;
            $newStatus = $_POST['status'] ?? '';
            $userId = $_SESSION['user_id'] ?? null;

            // Kiểm tra dữ liệu đầu vào
            if (!$orderId || !$newStatus) {
                http_response_code(400);
                echo "Lỗi: Dữ liệu không hợp lệ.";
                exit;
            }

            try {
                // Gọi Model để thực hiện lệnh UPDATE
                $this->orderModel->updateStatus($orderId, $newStatus, $userId);
                
                // Trả về đúng 1 chuỗi raw message báo thành công
                echo "Cập nhật trạng thái đơn hàng thành công";
            } catch (Exception $e) {
                http_response_code(500);
                echo "Lỗi hệ thống: Không thể cập nhật trạng thái.";
            }
            exit;
        }
    }
}
?>