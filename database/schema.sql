-- Thiết lập encoding UTF-8 trước tiên
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- Thiết lập Database
CREATE DATABASE IF NOT EXISTS `shop_database` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `shop_database`;

-- =========================================
-- 1. HỆ THỐNG PHÂN QUYỀN VÀ TÀI KHOẢN (AUTH)
-- =========================================

-- Bảng Nhóm quyền (roles)
CREATE TABLE IF NOT EXISTS `roles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `role_name` VARCHAR(50) NOT NULL UNIQUE COMMENT 'ADMIN, STAFF, CUSTOMER',
  `description` VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng Tài khoản nội bộ (users)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `role_id` INT NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 2. QUẢN LÝ KHÁCH HÀNG VÀ SẢN PHẨM
-- =========================================

-- Bảng Khách hàng (customers) - liên kết với users cho customer portal
CREATE TABLE IF NOT EXISTS `customers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL COMMENT 'Liên kết với tài khoản user nếu có',
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(15) NOT NULL UNIQUE,
  `email` VARCHAR(100),
  `address` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng Sản phẩm (products)
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sku` VARCHAR(50) UNIQUE NOT NULL COMMENT 'Mã sản phẩm',
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL COMMENT 'Giá bán',
  `stock_quantity` INT DEFAULT 0 COMMENT 'Số lượng tồn kho',
  `image_url` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = Đang bán, 0 = Đã ẩn',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 3. QUẢN LÝ ĐƠN HÀNG (ORDERS)
-- =========================================

-- Bảng Đơn hàng (orders)
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL,
  `user_id` INT DEFAULT NULL COMMENT 'Nhân viên xử lý đơn (NULL nếu khách tự đặt)',
  `status` ENUM('PENDING', 'PROCESSING', 'SHIPPED', 'SUCCESS', 'CANCELLED') DEFAULT 'PENDING',
  `shipping_fee` DECIMAL(10,2) DEFAULT 0,
  `discount_amount` DECIMAL(10,2) DEFAULT 0,
  `total_amount` DECIMAL(10,2) NOT NULL COMMENT 'Tổng tiền cuối cùng',
  `shipping_address` TEXT NOT NULL,
  `note` TEXT DEFAULT NULL,
  `order_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng Chi tiết đơn hàng (order_details)
CREATE TABLE IF NOT EXISTS `order_details` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL CHECK (quantity > 0),
  `unit_price` DECIMAL(10,2) NOT NULL COMMENT 'Giá tại thời điểm mua',
  `subtotal` DECIMAL(10,2) NOT NULL COMMENT 'quantity * unit_price',
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng lịch sử trạng thái đơn hàng
CREATE TABLE IF NOT EXISTS `order_status_history` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `user_id` INT DEFAULT NULL,
  `new_status` VARCHAR(50) NOT NULL,
  `note` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 4. QUẢN LÝ ĐỔI TRẢ HÀNG (RETURNS & EXCHANGES)
-- =========================================

-- Bảng yêu cầu Đổi trả hàng (return_requests)
CREATE TABLE IF NOT EXISTS `return_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `customer_id` INT NOT NULL,
  `type` ENUM('RETURN', 'EXCHANGE') NOT NULL COMMENT 'RETURN: Hoàn trả, EXCHANGE: Đổi hàng',
  `reason` TEXT NOT NULL COMMENT 'Lý do đổi trả',
  `status` ENUM('PENDING', 'APPROVED', 'REJECTED') DEFAULT 'PENDING' COMMENT 'Trạng thái yêu cầu',
  `admin_note` TEXT DEFAULT NULL COMMENT 'Ghi chú phản hồi từ admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng chi tiết sản phẩm trong yêu cầu đổi trả (return_request_items)
CREATE TABLE IF NOT EXISTS `return_request_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `return_request_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL CHECK (quantity > 0),
  FOREIGN KEY (`return_request_id`) REFERENCES `return_requests`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 5. DỮ LIỆU MẪU CƠ BẢN (DUMMY DATA)
-- =========================================

-- Thêm quyền
INSERT IGNORE INTO `roles` (`role_name`, `description`) VALUES
('ADMIN', 'Quản trị viên toàn quyền'),
('STAFF', 'Nhân viên bán hàng'),
('CUSTOMER', 'Khách hàng mua sắm');

-- Thêm tài khoản admin (Mật khẩu: 123456)
INSERT IGNORE INTO `users` (`role_id`, `username`, `password_hash`, `full_name`) VALUES
(1, 'admin', '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Quản trị viên');

-- Thêm sản phẩm mẫu
INSERT IGNORE INTO `products` (`sku`, `name`, `description`, `price`, `stock_quantity`, `is_active`) VALUES
('SP001', 'Hoa Hồng Đỏ', 'Bó hoa hồng đỏ tươi 12 bông, phù hợp tặng người thân yêu', 150000.00, 100, 1),
('SP002', 'Lẵng Hoa Khai Trương', 'Lẵng hoa tươi sang trọng, phù hợp khai trương, tân gia', 850000.00, 15, 1),
('SP003', 'Hoa Cúc Vàng', 'Bó hoa cúc vàng tươi 20 bông, màu sắc rực rỡ', 120000.00, 80, 1),
('SP004', 'Giỏ Hoa Trái Cây', 'Giỏ hoa kết hợp trái cây tươi, quà tặng ý nghĩa', 450000.00, 30, 1),
('SP005', 'Hoa Tulip', 'Hoa tulip nhập khẩu 10 bông, thanh lịch và tinh tế', 280000.00, 50, 1);