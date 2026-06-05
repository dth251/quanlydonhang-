<?php
class AuthController {
    private $pdo;

    public function __construct($pdo = null) {
        if ($pdo === null) {
            require_once __DIR__ . '/../config/database.php';
            $this->pdo = Database::getConnection();
        } else {
            $this->pdo = $pdo;
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $stmt = $this->pdo->prepare("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.username = ? AND u.is_active = 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['role_id']   = $user['role_id'];
                $_SESSION['role_name'] = $user['role_name'];
                $_SESSION['name']      = $user['full_name'];

                // Lấy customer_id nếu là khách hàng
                if ($user['role_name'] === 'CUSTOMER') {
                    $stmtC = $this->pdo->prepare("SELECT id FROM customers WHERE user_id = ?");
                    $stmtC->execute([$user['id']]);
                    $customer = $stmtC->fetch();
                    $_SESSION['customer_id'] = $customer['id'] ?? null;
                }

                echo json_encode(['success' => true, 'role' => $user['role_name']]);
                exit;
            } else {
                http_response_code(401);
                if (!$user) {
                    echo 'Tài khoản không tồn tại hoặc đã bị khóa';
                } else {
                    echo 'Mật khẩu không chính xác';
                }
                exit;
            }
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username  = trim($_POST['username'] ?? '');
            $password  = $_POST['password'] ?? '';
            $confirm   = $_POST['confirm_password'] ?? '';
            $fullName  = trim($_POST['full_name'] ?? '');
            // Validate
            if (!$username || !$password || !$fullName) {
                http_response_code(400);
                echo 'Vui lòng điền đầy đủ thông tin tài khoản';
                exit;
            }
            if (strlen($password) < 6) {
                http_response_code(400);
                echo 'Mật khẩu phải có ít nhất 6 ký tự';
                exit;
            }
            if ($password !== $confirm) {
                http_response_code(400);
                echo 'Mật khẩu xác nhận không khớp';
                exit;
            }

            // Kiểm tra username đã tồn tại
            $stmtCheck = $this->pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmtCheck->execute([$username]);
            if ($stmtCheck->fetch()) {
                http_response_code(409);
                echo 'Tên đăng nhập đã được sử dụng';
                exit;
            }



            // Lấy role_id của CUSTOMER
            $stmtRole = $this->pdo->prepare("SELECT id FROM roles WHERE role_name = 'CUSTOMER'");
            $stmtRole->execute();
            $role = $stmtRole->fetch();
            $roleId = $role['id'] ?? 3;

            try {
                $this->pdo->beginTransaction();

                // Tạo user account
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmtUser = $this->pdo->prepare(
                    "INSERT INTO users (role_id, username, password_hash, full_name, is_active) VALUES (?, ?, ?, ?, 1)"
                );
                $stmtUser->execute([$roleId, $username, $hash, $fullName]);
                $userId = $this->pdo->lastInsertId();

                // Tạo customer record với số điện thoại tạm thời (vì schema bắt buộc NOT NULL)
                $tempPhone = 'TEMP_' . time() . rand(10,99);
                $stmtCustomer = $this->pdo->prepare(
                    "INSERT INTO customers (user_id, full_name, phone, email, address) VALUES (?, ?, ?, NULL, NULL)"
                );
                $stmtCustomer->execute([$userId, $fullName, $tempPhone]);

                $this->pdo->commit();
                echo 'Đăng ký thành công';
                exit;

            } catch (Exception $e) {
                $this->pdo->rollBack();
                http_response_code(500);
                echo 'Lỗi hệ thống, vui lòng thử lại';
                exit;
            }
        }

        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}
?>
