<?php
// Thiết lập thông số kết nối MySQL (Phù hợp với XAMPP mặc định)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'shop_db_v2');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

class Database {
    // Biến tĩnh lưu trữ kết nối dùng chung
    private static $pdo = null;

    public static function getConnection() {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Kích hoạt báo lỗi ngoại lệ
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Trả dữ liệu dạng mảng liên hợp
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // Bảo mật chống SQL Injection
                ];
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (\PDOException $e) {
                // Trả về thông báo raw message thay vì hiển thị lỗi HTML của PHP
                http_response_code(500);
                die("Lỗi kết nối cơ sở dữ liệu: Hệ thống không thể kết nối tới MySQL.");
            }
        }
        return self::$pdo;
    }
}
?>