<?php
// 1. Nhúng các Controllers
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/CustomerController.php';
require_once __DIR__ . '/../controllers/OrderController.php';
require_once __DIR__ . '/../controllers/ReportController.php';
require_once __DIR__ . '/../controllers/ShopController.php';
require_once __DIR__ . '/../controllers/ProductController.php';
require_once __DIR__ . '/../controllers/ReturnRequestController.php';

// 2. Khởi tạo kết nối DB
require_once __DIR__ . '/database.php';
$pdo = Database::getConnection();

// 3. Khởi tạo Controllers
$authController     = new AuthController($pdo);
$customerController = new CustomerController($pdo);
$orderController    = new OrderController($pdo);
$reportController   = new ReportController($pdo);
$shopController     = new ShopController($pdo);
$productController  = new ProductController($pdo);
$returnController   = new ReturnRequestController($pdo);

// 4. Bắt tham số 'page' — mặc định theo role
$_role = $_SESSION['role_name'] ?? '';
$_defaultPage = match($_role) {
    'CUSTOMER' => 'home',
    'ADMIN', 'STAFF' => 'dashboard',
    default => 'login',
};
$page = $_GET['page'] ?? $_defaultPage;

// 5. Router trung tâm
switch ($page) {

    // ---- CÔNG KHAI (Không cần đăng nhập) ----
    case 'login':
        $authController->login();
        break;

    case 'register':
        $authController->register();
        break;

    case 'logout':
        $authController->logout();
        break;

    // ---- CUSTOMER PORTAL ----
    case 'home':
        $shopController->home();
        break;

    case 'shop':
        $shopController->index();
        break;

    case 'product_detail':
        $shopController->productDetail();
        break;

    case 'add_to_cart':
        $shopController->addToCart();
        break;

    case 'update_cart':
        $shopController->updateCart();
        break;

    case 'cart':
        $shopController->cart();
        break;

    case 'checkout':
        $shopController->checkout();
        break;

    case 'my_orders':
        $shopController->myOrders();
        break;

    case 'my_order_detail':
        $shopController->myOrderDetail();
        break;

    // ---- ADMIN / STAFF PANEL ----
    case 'dashboard':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $reportController->dashboard();
        break;

    case 'revenue':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $reportController->revenue();
        break;

    case 'orders':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $orderController->list();
        break;

    case 'order_detail':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $orderController->detail();
        break;

    case 'customers':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $customerController->index();
        break;

    case 'customer_history':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $customerController->history();
        break;

    case 'update_status':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $orderController->updateStatus();
        break;

    // ---- PRODUCT MANAGEMENT (ADMIN) ----
    case 'products':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $productController->index();
        break;

    case 'product_create':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $productController->create();
        break;

    case 'product_store':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $productController->store();
        break;

    case 'product_edit':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $productController->edit();
        break;

    case 'product_update':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $productController->update();
        break;

    case 'product_delete':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $productController->delete();
        break;

    case 'product_toggle_status':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $productController->toggleStatus();
        break;

    // ---- RETURN / EXCHANGE SYSTEM ----
    case 'my_returns':
        $returnController->myReturns();
        break;

    case 'request_return':
        $returnController->requestReturn();
        break;

    case 'submit_return':
        $returnController->submitReturn();
        break;

    case 'admin_returns':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $returnController->adminList();
        break;

    case 'admin_return_detail':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $returnController->adminDetail();
        break;

    case 'admin_update_return_status':
        AuthMiddleware::check();
        AuthMiddleware::requireAdminOrStaff();
        $returnController->adminUpdateStatus();
        break;

    // ---- 404 ----
    default:
        http_response_code(404);
        echo "404 Not Found: Trang không tồn tại.";
        break;
}
?>