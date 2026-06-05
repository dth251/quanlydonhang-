<?php
class AuthMiddleware {

    // Kiểm tra đã đăng nhập chưa
    public static function check() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    // Chỉ cho phép ADMIN hoặc STAFF vào admin panel
    // CUSTOMER bị đẩy về shop
    public static function requireAdminOrStaff() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $role = $_SESSION['role_name'] ?? '';
        if ($role === 'CUSTOMER') {
            header('Location: index.php?page=shop');
            exit;
        }
        if (!in_array($role, ['ADMIN', 'STAFF'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    // Kiểm tra quyền theo role_id (giữ tương thích)
    public static function checkRole($allowedRoles = []) {
        self::check();
        $userRole = $_SESSION['role_id'] ?? null;
        if (!in_array($userRole, $allowedRoles)) {
            http_response_code(403);
            die("Lỗi 403: Bạn không có quyền truy cập vào chức năng này.");
        }
    }
}
?>
