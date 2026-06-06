-- ============================================================
--  HanoiFlorist - Quản Lý Đơn Hàng
--  File: database/schema.sql
--  Mô tả: Định nghĩa cấu trúc bảng (KHÔNG có dữ liệu mẫu)
--  Dùng khi chỉ cần tạo lại cấu trúc, không cần seed data.
--  Để có đầy đủ schema + data, dùng: quanlydonhang_full.sql
-- ============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `shop_db_v2`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `shop_db_v2`;

-- ─────────────────────────────────────────────────────────────
-- 1. PHÂN QUYỀN & TÀI KHOẢN
-- ─────────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `roles` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `role_name`   VARCHAR(50)  NOT NULL UNIQUE COMMENT 'ADMIN, STAFF, CUSTOMER',
  `description` VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `role_id`       INT          NOT NULL,
  `username`      VARCHAR(50)  NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name`     VARCHAR(100) NOT NULL,
  `is_active`     TINYINT(1)   DEFAULT 1,
  `created_at`    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- 2. KHÁCH HÀNG & SẢN PHẨM
-- ─────────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `customers` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT          DEFAULT NULL COMMENT 'Liên kết tài khoản nếu có',
  `full_name`  VARCHAR(100) NOT NULL,
  `phone`      VARCHAR(15)  NOT NULL UNIQUE,
  `email`      VARCHAR(100),
  `address`    TEXT,
  `created_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `sku`            VARCHAR(50)   UNIQUE NOT NULL COMMENT 'Mã sản phẩm',
  `name`           VARCHAR(255)  NOT NULL,
  `category`       VARCHAR(100)  DEFAULT NULL  COMMENT 'Danh mục sản phẩm',
  `description`    TEXT          DEFAULT NULL,
  `price`          DECIMAL(10,2) NOT NULL       COMMENT 'Giá bán',
  `stock_quantity` INT           DEFAULT 0      COMMENT 'Số lượng tồn kho',
  `image_url`      VARCHAR(255)  DEFAULT NULL,
  `is_active`      TINYINT(1)    NOT NULL DEFAULT 1 COMMENT '1=Đang bán, 0=Ẩn',
  `created_at`     TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- 3. QUẢN LÝ ĐƠN HÀNG
-- ─────────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `orders` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id`      INT           NOT NULL,
  `user_id`          INT           DEFAULT NULL COMMENT 'Nhân viên xử lý (NULL nếu khách tự đặt)',
  `status`           ENUM('PENDING','PROCESSING','SHIPPED','SUCCESS','CANCELLED') DEFAULT 'PENDING',
  `shipping_fee`     DECIMAL(10,2) DEFAULT 0,
  `discount_amount`  DECIMAL(10,2) DEFAULT 0,
  `total_amount`     DECIMAL(10,2) NOT NULL COMMENT 'Tổng tiền cuối cùng',
  `shipping_address` TEXT          NOT NULL,
  `note`             TEXT          DEFAULT NULL,
  `order_date`       DATETIME      DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`user_id`)     REFERENCES `users`(`id`)     ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_details` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `order_id`   INT           NOT NULL,
  `product_id` INT           NOT NULL,
  `quantity`   INT           NOT NULL CHECK (`quantity` > 0),
  `unit_price` DECIMAL(10,2) NOT NULL COMMENT 'Giá tại thời điểm mua',
  `subtotal`   DECIMAL(10,2) NOT NULL COMMENT 'quantity × unit_price',
  FOREIGN KEY (`order_id`)   REFERENCES `orders`(`id`)   ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_status_history` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `order_id`   INT         NOT NULL,
  `user_id`    INT         DEFAULT NULL,
  `new_status` VARCHAR(50) NOT NULL,
  `note`       TEXT,
  `created_at` TIMESTAMP   DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`)  REFERENCES `users`(`id`)  ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- 4. ĐỔI TRẢ HÀNG
-- ─────────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `return_requests` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `order_id`    INT          NOT NULL,
  `customer_id` INT          NOT NULL,
  `type`        ENUM('RETURN','EXCHANGE') NOT NULL COMMENT 'RETURN=Hoàn trả, EXCHANGE=Đổi hàng',
  `reason`      TEXT         NOT NULL,
  `status`      ENUM('PENDING','APPROVED','REJECTED') DEFAULT 'PENDING',
  `admin_note`  TEXT         DEFAULT NULL,
  `created_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`)    REFERENCES `orders`(`id`)    ON DELETE CASCADE,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `return_request_items` (
  `id`                INT AUTO_INCREMENT PRIMARY KEY,
  `return_request_id` INT NOT NULL,
  `product_id`        INT NOT NULL,
  `quantity`          INT NOT NULL CHECK (`quantity` > 0),
  FOREIGN KEY (`return_request_id`) REFERENCES `return_requests`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`)        REFERENCES `products`(`id`)        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- 5. DỮ LIỆU MẶC ĐỊNH TỐI THIỂU
-- ─────────────────────────────────────────────────────────────

-- Roles
INSERT IGNORE INTO `roles` (`role_name`, `description`) VALUES
('ADMIN',    'Quản trị viên toàn quyền'),
('STAFF',    'Nhân viên bán hàng'),
('CUSTOMER', 'Khách hàng mua sắm');

-- Tài khoản admin mặc định (mật khẩu: 123456)
INSERT IGNORE INTO `users` (`role_id`, `username`, `password_hash`, `full_name`) VALUES
(1, 'admin', '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Quản Trị Viên');

SET FOREIGN_KEY_CHECKS = 1;