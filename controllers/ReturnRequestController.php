<?php
require_once __DIR__ . '/../models/ReturnRequest.php';
require_once __DIR__ . '/../models/Order.php';

class ReturnRequestController
{
    private $pdo;
    private $returnModel;
    private $orderModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->returnModel = new ReturnRequest($pdo);
        $this->orderModel = new Order($pdo);
    }

    // ── [USER] Lịch sử đổi trả của khách hàng
    public function myReturns()
    {
        $this->requireCustomer();
        $customerId = $_SESSION['customer_id'] ?? 0;

        $requests = $this->returnModel->getRequestsByCustomer($customerId);
        require_once __DIR__ . '/../views/shop/my_returns.php';
    }

    // ── [USER] Trang tạo yêu cầu đổi trả cho đơn hàng cụ thể
    public function requestReturn()
    {
        $this->requireCustomer();
        $orderId = (int)($_GET['id'] ?? 0);
        $customerId = $_SESSION['customer_id'] ?? 0;

        // 1. Kiểm tra đơn hàng có tồn tại và thuộc về khách hàng này không
        $order = $this->orderModel->getOrderById($orderId);
        if (!$order || (int)$order['customer_id'] !== (int)$customerId) {
            http_response_code(404);
            echo "Đơn hàng không tồn tại.";
            exit;
        }

        // 2. Chỉ cho phép đổi trả khi đơn hàng đã thành công (SUCCESS)
        if ($order['status'] !== 'SUCCESS') {
            http_response_code(400);
            echo "Đơn hàng phải ở trạng thái 'Thành công' mới có thể yêu cầu đổi trả.";
            exit;
        }

        // 3. Kiểm tra xem đơn hàng này đã có yêu cầu đổi trả nào đang xử lý hoặc đã duyệt chưa
        if ($this->returnModel->hasActiveRequest($orderId)) {
            header("Location: index.php?page=my_returns");
            exit;
        }

        // 4. Lấy chi tiết đơn hàng (các sản phẩm)
        $orderDetails = $this->orderModel->getOrderDetails($orderId);

        require_once __DIR__ . '/../views/shop/request_return.php';
    }

    // ── [USER] API Xử lý gửi yêu cầu đổi trả (AJAX)
    public function submitReturn()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->requireCustomer();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
            exit;
        }

        $orderId = (int)($_POST['order_id'] ?? 0);
        $type = trim($_POST['type'] ?? '');
        $reason = trim($_POST['reason'] ?? '');
        $selectedItems = $_POST['selected_items'] ?? [];
        $quantities = $_POST['quantities'] ?? [];
        $customerId = $_SESSION['customer_id'] ?? 0;

        // 1. Validate đầu vào cơ bản
        if (!$orderId || !in_array($type, ['RETURN', 'EXCHANGE']) || !$reason || empty($selectedItems)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Vui lòng chọn sản phẩm và điền đầy đủ lý do đổi trả.']);
            exit;
        }

        // 2. Kiểm tra quyền sở hữu đơn hàng và trạng thái đơn hàng
        $order = $this->orderModel->getOrderById($orderId);
        if (!$order || (int)$order['customer_id'] !== (int)$customerId) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Đơn hàng không hợp lệ.']);
            exit;
        }

        if ($order['status'] !== 'SUCCESS') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Đơn hàng chưa hoàn thành, không thể yêu cầu đổi trả.']);
            exit;
        }

        if ($this->returnModel->hasActiveRequest($orderId)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Đơn hàng này đã có yêu cầu đổi trả đang được xử lý.']);
            exit;
        }

        // 3. Chuẩn bị danh sách sản phẩm đổi trả và validate số lượng
        $orderDetails = $this->orderModel->getOrderDetails($orderId);
        // Tạo mảng map productId -> purchasedQuantity để so sánh dễ dàng
        $purchasedQtyMap = [];
        foreach ($orderDetails as $detail) {
            $purchasedQtyMap[(int)$detail['product_id']] = (int)$detail['quantity'];
        }

        $items = [];
        foreach ($selectedItems as $prodId) {
            $prodId = (int)$prodId;
            $qty = (int)($quantities[$prodId] ?? 0);

            if (!isset($purchasedQtyMap[$prodId])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Sản phẩm chọn đổi trả không thuộc về đơn hàng này.']);
                exit;
            }

            if ($qty <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Số lượng đổi trả sản phẩm phải lớn hơn 0.']);
                exit;
            }

            if ($qty > $purchasedQtyMap[$prodId]) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => "Số lượng đổi trả vượt quá số lượng đã mua ({$purchasedQtyMap[$prodId]})."]);
                exit;
            }

            $items[] = [
                'product_id' => $prodId,
                'quantity' => $qty
            ];
        }

        // 4. Lưu vào Database
        try {
            $requestId = $this->returnModel->createRequest($orderId, $customerId, $type, $reason, $items);
            echo json_encode([
                'success' => true, 
                'message' => 'Gửi yêu cầu đổi trả hàng thành công! Vui lòng chờ phản hồi từ cửa hàng.',
                'request_id' => $requestId
            ]);
            exit;
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: Không thể xử lý yêu cầu đổi trả.']);
            exit;
        }
    }

    // ── [ADMIN] Danh sách tất cả yêu cầu đổi trả
    public function adminList()
    {
        $this->requireAdminOrStaff();
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';

        $requests = $this->returnModel->getAllRequests($search, $status);
        require_once __DIR__ . '/../views/orders/return_list.php';
    }

    // ── [ADMIN] Chi tiết một yêu cầu đổi trả
    public function adminDetail()
    {
        $this->requireAdminOrStaff();
        $id = (int)($_GET['id'] ?? 0);

        $request = $this->returnModel->getRequestById($id);
        if (!$request) {
            http_response_code(404);
            echo "Yêu cầu đổi trả không tồn tại.";
            exit;
        }

        $requestItems = $this->returnModel->getRequestItems($id);
        require_once __DIR__ . '/../views/orders/return_detail.php';
    }

    // ── [ADMIN] API Phê duyệt hoặc từ chối yêu cầu đổi trả (AJAX)
    public function adminUpdateStatus()
    {
        $this->requireAdminOrStaff();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $requestId = (int)($_POST['return_id'] ?? 0);
            $newStatus = trim($_POST['status'] ?? '');
            $adminNote = trim($_POST['admin_note'] ?? '');
            $userId = $_SESSION['user_id'] ?? null;

            if (!$requestId || !in_array($newStatus, ['APPROVED', 'REJECTED'])) {
                http_response_code(400);
                echo "Lỗi: Dữ liệu không hợp lệ.";
                exit;
            }

            try {
                $this->returnModel->updateStatus($requestId, $newStatus, $adminNote ?: null, $userId);
                echo "Cập nhật yêu cầu đổi trả thành công";
            } catch (Exception $e) {
                http_response_code(400);
                echo "Lỗi: " . $e->getMessage();
            }
            exit;
        }
    }

    // ── Helper: bắt buộc đăng nhập là CUSTOMER
    private function requireCustomer()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id']) || ($_SESSION['role_name'] ?? '') !== 'CUSTOMER') {
            header('Location: index.php?page=login');
            exit;
        }
    }

    // ── Helper: bắt buộc đăng nhập là ADMIN hoặc STAFF
    private function requireAdminOrStaff()
    {
        require_once __DIR__ . '/../middleware/AuthMiddleware.php';
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
    }
}
