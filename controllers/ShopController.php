<?php
class ShopController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // ── Trang chủ (home)
    public function home()
    {
        $this->requireCustomer();
        // Top 4 sản phẩm nổi bật
        $stmt = $this->pdo->query("SELECT * FROM products WHERE stock_quantity > 0 AND is_active = 1 ORDER BY created_at DESC LIMIT 4");
        $featuredProducts = $stmt->fetchAll();
        // Danh sách categories
        $stmt2 = $this->pdo->query("SELECT category, COUNT(*) as total FROM products WHERE stock_quantity > 0 AND is_active = 1 AND category IS NOT NULL GROUP BY category ORDER BY total DESC");
        $categories = $stmt2->fetchAll();
        require_once __DIR__ . '/../views/shop/home.php';
    }

    // ── Trang danh sách sản phẩm (shop)
    public function index()
    {
        $this->requireCustomer();
        $stmt = $this->pdo->query("SELECT * FROM products WHERE stock_quantity > 0 AND is_active = 1 ORDER BY created_at DESC");
        $products = $stmt->fetchAll();
        // Danh sách categories cho filter pills
        $stmt2 = $this->pdo->query("SELECT category, COUNT(*) as total FROM products WHERE stock_quantity > 0 AND is_active = 1 AND category IS NOT NULL GROUP BY category ORDER BY total DESC");
        $categories = $stmt2->fetchAll();
        require_once __DIR__ . '/../views/shop/index.php';
    }

    // ── Trang chi tiết sản phẩm
    public function productDetail()
    {
        $this->requireCustomer();
        $id = (int) ($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if (!$product) {
            http_response_code(404);
            echo "Sản phẩm không tồn tại.";
            exit;
        }

        require_once __DIR__ . '/../views/shop/product_detail.php';
    }

    // ── Thêm vào giỏ hàng (AJAX)
    public function addToCart()
    {
        // Đảm bảo dữ liệu trả về luôn là chuẩn JSON
        header('Content-Type: application/json; charset=utf-8');

        $this->requireCustomer();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ']);
            exit;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        if ($quantity < 1)
            $quantity = 1;

        // BƯỚC 1: Lấy số lượng trong giỏ hàng một cách cực kỳ an toàn
        $currentCartQty = 0;
        if (isset($_SESSION['cart']) && isset($_SESSION['cart'][$productId])) {
            $currentCartQty = $_SESSION['cart'][$productId]['quantity'];
        }
        $totalRequestedQty = $currentCartQty + $quantity;

        try {
            // BƯỚC 2: Kiểm tra sản phẩm và số lượng tồn kho
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
                exit;
            }

            // BƯỚC 3: So sánh tổng số lượng yêu cầu với tồn kho thực tế
            if ($totalRequestedQty > $product['stock_quantity']) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Kho không đủ hàng! Hiện chỉ còn ' . $product['stock_quantity'] . ' sản phẩm.'
                ]);
                exit;
            }

            // BƯỚC 4: Lưu giỏ hàng vào session
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = [
                    'product_id' => $productId,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity,
                ];
            }

            // Thành công
            echo json_encode([
                'success' => true,
                'cart_count' => array_sum(array_column($_SESSION['cart'], 'quantity'))
            ]);
            exit;

        } catch (Exception $e) {
            // Nếu có lỗi database, trả về JSON báo lỗi thay vì sập trang
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
            exit;
        }
    }

    // ── Cập nhật số lượng trong giỏ (AJAX)
    public function updateCart()
    {
        $this->requireCustomer();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            // Kiểm tra số lượng tồn kho trước khi cho phép cập nhật
            $stmt = $this->pdo->prepare("SELECT stock_quantity FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            $stock = $stmt->fetchColumn();

            if ($stock !== false && $quantity > $stock) {
                http_response_code(400);
                echo 'Kho không đủ hàng! Hiện chỉ còn ' . $stock . ' sản phẩm.';
                exit;
            }

            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] = $quantity;
            }
        }
        echo json_encode(['success' => true]);
        exit;
    }

    // ── Trang giỏ hàng
    public function cart()
    {
        $this->requireCustomer();
        $cart = $_SESSION['cart'] ?? [];
        require_once __DIR__ . '/../views/shop/cart.php';
    }

    // ── Đặt hàng (checkout)
    public function checkout()
    {
        $this->requireCustomer();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cart = $_SESSION['cart'] ?? [];
            if (empty($cart)) {
                http_response_code(400);
                echo 'Giỏ hàng trống';
                exit;
            }

            $shippingAddress = trim($_POST['shipping_address'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $note = trim($_POST['note'] ?? '');
            $customerId = $_SESSION['customer_id'] ?? null;

            if (!$phone) {
                http_response_code(400);
                echo 'Vui lòng nhập số điện thoại liên hệ';
                exit;
            }
            if (!$email) {
                http_response_code(400);
                echo 'Vui lòng nhập địa chỉ email';
                exit;
            }
            if (!$shippingAddress) {
                http_response_code(400);
                echo 'Vui lòng nhập địa chỉ giao hàng';
                exit;
            }
            if (!$customerId) {
                http_response_code(400);
                echo 'Không tìm thấy thông tin khách hàng';
                exit;
            }

            // Tính tổng tiền
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            $shippingFee = 30000; // Phí ship cố định 30k
            $totalAmount = $subtotal + $shippingFee;

            try {
                $this->pdo->beginTransaction();

                // Cập nhật thông tin khách hàng
                $stmtUpdateCustomer = $this->pdo->prepare("UPDATE customers SET phone = ?, email = ?, address = ? WHERE id = ?");
                $stmtUpdateCustomer->execute([$phone, $email, $shippingAddress, $customerId]);

                // Tạo đơn hàng
                $stmt = $this->pdo->prepare(
                    "INSERT INTO orders (customer_id, status, shipping_fee, total_amount, shipping_address, note) VALUES (?, 'PENDING', ?, ?, ?, ?)"
                );
                $stmt->execute([$customerId, $shippingFee, $totalAmount, $shippingAddress, $note ?: null]);
                $orderId = $this->pdo->lastInsertId();

                // Chuẩn bị câu lệnh Thêm chi tiết và Trừ tồn kho
                $stmtDetail = $this->pdo->prepare(
                    "INSERT INTO order_details (order_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)"
                );
                $stmtStock = $this->pdo->prepare(
                    "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?"
                );

                foreach ($cart as $item) {
                    // Trừ tồn kho trước, nếu không có dòng nào bị ảnh hưởng (rowCount = 0) 
                    // tức là số lượng tồn không đủ điều kiện (stock_quantity >= quantity)
                    $stmtStock->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
                    if ($stmtStock->rowCount() === 0) {
                        throw new Exception("Sản phẩm '{$item['name']}' không đủ số lượng trong kho hoặc đã hết hàng.");
                    }

                    $sub = $item['price'] * $item['quantity'];
                    $stmtDetail->execute([$orderId, $item['product_id'], $item['quantity'], $item['price'], $sub]);
                }

                $this->pdo->commit();

                // Xóa giỏ hàng
                $_SESSION['cart'] = [];
                echo json_encode(['success' => true, 'order_id' => $orderId]);

            } catch (Exception $e) {
                // Rollback (hủy bỏ) toàn bộ nếu có bất kỳ lỗi nào xảy ra
                $this->pdo->rollBack();
                http_response_code(400);
                echo $e->getMessage();
            }
            exit;
        }

        // GET: hiển thị trang checkout
        $cart = $_SESSION['cart'] ?? [];
        $customer = $this->getCustomerInfo();
        require_once __DIR__ . '/../views/shop/checkout.php';
    }

    // ── Lịch sử đơn hàng của khách
    public function myOrders()
    {
        $this->requireCustomer();
        $customerId = $_SESSION['customer_id'] ?? 0;

        $stmt = $this->pdo->prepare(
            "SELECT o.*, 
                    COUNT(od.id) as item_count
             FROM orders o
             LEFT JOIN order_details od ON o.id = od.order_id
             WHERE o.customer_id = ?
             GROUP BY o.id
             ORDER BY o.order_date DESC"
        );
        $stmt->execute([$customerId]);
        $orders = $stmt->fetchAll();
        require_once __DIR__ . '/../views/shop/my_orders.php';
    }

    // ── Chi tiết đơn hàng của khách
    public function myOrderDetail()
    {
        $this->requireCustomer();
        $orderId = (int) ($_GET['id'] ?? 0);
        $customerId = $_SESSION['customer_id'] ?? 0;

        // Verify order belongs to customer
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE id = ? AND customer_id = ?");
        $stmt->execute([$orderId, $customerId]);
        $order = $stmt->fetch();

        if (!$order) {
            http_response_code(404);
            echo "Không tìm thấy đơn hàng.";
            exit;
        }

        // Get details
        $stmtDetails = $this->pdo->prepare("
            SELECT od.*, p.name as product_name, p.sku 
            FROM order_details od 
            JOIN products p ON od.product_id = p.id 
            WHERE od.order_id = ?
        ");
        $stmtDetails->execute([$orderId]);
        $orderDetails = $stmtDetails->fetchAll();

        // Get customer info
        $customer = $this->getCustomerInfo();

        // Get return request info if exists
        require_once __DIR__ . '/../models/ReturnRequest.php';
        $returnModel = new ReturnRequest($this->pdo);
        $returnRequest = $returnModel->getRequestByOrderId($orderId);

        require_once __DIR__ . '/../views/shop/my_order_detail.php';
    }

    // ── Helper: bắt buộc đăng nhập là CUSTOMER
    private function requireCustomer()
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id']) || ($_SESSION['role_name'] ?? '') !== 'CUSTOMER') {
            header('Location: index.php?page=login');
            exit;
        }
    }

    // ── Lấy thông tin khách hàng hiện tại
    private function getCustomerInfo()
    {
        $customerId = $_SESSION['customer_id'] ?? 0;
        $stmt = $this->pdo->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$customerId]);
        return $stmt->fetch();
    }
}
?>