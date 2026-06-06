-- ============================================================
--  HanoiFlorist - Hệ Thống Quản Lý Đơn Hàng
--  File: database/quanlydonhang_full.sql
--  Mô tả: File SQL đầy đủ — Import vào phpMyAdmin để chạy dự án
--
--  Hướng dẫn import:
--    1. Mở phpMyAdmin (http://localhost/phpmyadmin)
--    2. Chọn tab "Import"
--    3. Chọn file này và nhấn "Go"
--
--  Tài khoản mặc định (mật khẩu: 123456):
--    Admin   : admin / 123456
--    Staff   : staff01 / 123456
--    Khách   : <số điện thoại> / 123456  (VD: 0912111222)
-- ============================================================

SET SQL_MODE   = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone  = "+07:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ─────────────────────────────────────────────────────────────
-- DATABASE
-- ─────────────────────────────────────────────────────────────
DROP DATABASE IF EXISTS `shop_db_v2`;
CREATE DATABASE `shop_db_v2`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `shop_db_v2`;

-- ─────────────────────────────────────────────────────────────
-- 1. BẢNG: roles
-- ─────────────────────────────────────────────────────────────
CREATE TABLE `roles` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `role_name`   VARCHAR(50)  NOT NULL UNIQUE COMMENT 'ADMIN, STAFF, CUSTOMER',
  `description` VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `role_name`, `description`) VALUES
(1, 'ADMIN',    'Quản trị viên toàn quyền'),
(2, 'STAFF',    'Nhân viên bán hàng'),
(3, 'CUSTOMER', 'Khách hàng mua sắm');

-- ─────────────────────────────────────────────────────────────
-- 2. BẢNG: users
-- ─────────────────────────────────────────────────────────────
CREATE TABLE `users` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `role_id`       INT          NOT NULL,
  `username`      VARCHAR(50)  NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name`     VARCHAR(100) NOT NULL,
  `is_active`     TINYINT(1)   DEFAULT 1,
  `created_at`    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mật khẩu tất cả tài khoản: 123456
INSERT INTO `users` (`id`, `role_id`, `username`, `password_hash`, `full_name`, `is_active`) VALUES
(1,  1, 'admin',       '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Quản Trị Viên',   1),
(2,  2, 'staff01',     '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Nguyễn Thị Lan',  1),
(3,  3, '0912111222',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Nguyễn Văn An',   1),
(4,  3, '0983222333',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Trần Thị Bình',   1),
(5,  3, '0904333444',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Lê Hoàng Chung',  1),
(6,  3, '0975444555',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Phạm Mỹ Dung',    1),
(7,  3, '0966555666',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Hoàng Văn Em',    1),
(8,  3, '0917666777',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Vũ Thị Phương',   1),
(9,  3, '0988777888',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Đỗ Anh Tuấn',     1),
(10, 3, '0909888999',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Ngô Bảo Khánh',   1),
(11, 3, '0971999000',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Phan Thu Trang',  1),
(12, 3, '0962000111',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Bùi Tiến Đạt',    1),
(13, 3, '0913111222',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Đặng Hồng Nhung', 1),
(14, 3, '0984222333',  '$2y$10$aDWlaFAMeCzXSw/Wnoje6.OAqmP.G/y80nDIgD4SreHa5WULUQ7FK', 'Lâm Minh Triết',  1);

-- ─────────────────────────────────────────────────────────────
-- 3. BẢNG: customers
-- ─────────────────────────────────────────────────────────────
CREATE TABLE `customers` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT          DEFAULT NULL COMMENT 'Liên kết tài khoản đăng nhập',
  `full_name`  VARCHAR(100) NOT NULL,
  `phone`      VARCHAR(15)  NOT NULL UNIQUE,
  `email`      VARCHAR(100),
  `address`    TEXT,
  `created_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `customers` (`id`, `user_id`, `full_name`, `phone`, `email`, `address`) VALUES
(1,  3,  'Nguyễn Văn An',   '0912111222', 'an.nguyen@gmail.com',   '32 Đê La Thành, Đống Đa, Hà Nội'),
(2,  4,  'Trần Thị Bình',   '0983222333', 'binh.tran@gmail.com',   '15 Cát Linh, Đống Đa, Hà Nội'),
(3,  5,  'Lê Hoàng Chung',  '0904333444', 'chung.le@gmail.com',    '88 Nguyễn Chí Thanh, Láng Thượng, Hà Nội'),
(4,  6,  'Phạm Mỹ Dung',    '0975444555', 'dung.pham@gmail.com',   '120 Trần Duy Hưng, Cầu Giấy, Hà Nội'),
(5,  7,  'Hoàng Văn Em',    '0966555666', 'em.hoang@gmail.com',    '10 Chùa Bộc, Trung Liệt, Hà Nội'),
(6,  8,  'Vũ Thị Phương',   '0917666777', 'phuong.vu@gmail.com',   '54 Kim Mã, Ba Đình, Hà Nội'),
(7,  9,  'Đỗ Anh Tuấn',     '0988777888', 'tuan.do@gmail.com',     '230 Lạc Long Quân, Tây Hồ, Hà Nội'),
(8,  10, 'Ngô Bảo Khánh',   '0909888999', 'khanh.ngo@gmail.com',   '72 Phố Huế, Hai Bà Trưng, Hà Nội'),
(9,  11, 'Phan Thu Trang',  '0971999000', 'trang.phan@gmail.com',  '99 Lò Đúc, Hai Bà Trưng, Hà Nội'),
(10, 12, 'Bùi Tiến Đạt',    '0962000111', 'dat.bui@gmail.com',     '18 Giải Phóng, Phương Mai, Hà Nội'),
(11, 13, 'Đặng Hồng Nhung', '0913111222', 'nhung.dang@gmail.com',  '250 Nguyễn Trãi, Thanh Xuân, Hà Nội'),
(12, 14, 'Lâm Minh Triết',  '0984222333', 'triet.lam@gmail.com',   '142 Khương Đình, Thanh Xuân, Hà Nội');

-- ─────────────────────────────────────────────────────────────
-- 4. BẢNG: products  (có cột category để hỗ trợ trang shop)
-- ─────────────────────────────────────────────────────────────
CREATE TABLE `products` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `sku`            VARCHAR(50)    UNIQUE NOT NULL COMMENT 'Mã sản phẩm',
  `name`           VARCHAR(255)   NOT NULL,
  `category`       VARCHAR(100)   DEFAULT NULL  COMMENT 'Danh mục sản phẩm',
  `description`    TEXT           DEFAULT NULL,
  `price`          DECIMAL(10,2)  NOT NULL COMMENT 'Giá bán',
  `stock_quantity` INT            DEFAULT 0   COMMENT 'Tồn kho',
  `image_url`      VARCHAR(255)   DEFAULT NULL,
  `is_active`      TINYINT(1)     NOT NULL DEFAULT 1 COMMENT '1=Đang bán, 0=Ẩn',
  `created_at`     TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `sku`, `name`, `category`, `description`, `price`, `stock_quantity`, `image_url`, `is_active`) VALUES
(1,  'SP001',   'Hoa Hồng Đỏ',                     'Hoa Hồng',        'Bó hoa hồng đỏ tươi 12 bông, phù hợp tặng người thân yêu',           150000.00, 100, NULL, 1),
(2,  'SP002',   'Lẵng Hoa Khai Trương',             'Hoa Khai Trương', 'Lẵng hoa tươi sang trọng, phù hợp khai trương, tân gia',             850000.00,  15, NULL, 1),
(3,  'SP003',   'Hoa Cúc Vàng',                    'Hoa Cúc',         'Bó hoa cúc vàng tươi 20 bông, màu sắc rực rỡ',                       120000.00,  80, NULL, 1),
(4,  'SP004',   'Giỏ Hoa Trái Cây',                'Giỏ Hoa',         'Giỏ hoa kết hợp trái cây tươi, quà tặng ý nghĩa',                    450000.00,  30, NULL, 1),
(5,  'SP005',   'Hoa Tulip',                        'Hoa Nhập Khẩu',   'Hoa tulip nhập khẩu 10 bông, thanh lịch và tinh tế',                 280000.00,  50, NULL, 1),
(6,  'FLW-001', 'Bó Hoa Hồng Đỏ Ecuador Siêu Đẹp', 'Hoa Hồng',        'Bó hoa hồng đỏ nhập khẩu sang trọng từ Ecuador',                    500000.00, 100, 'assets/images/hoa-hong-ecuador.jpg',    1),
(7,  'FLW-002', 'Lẵng Hoa Khai Trương Hồng Phát',  'Hoa Khai Trương', 'Lẵng hoa chúc mừng khai trương rực rỡ, phong thủy tốt lành',        1200000.00,  50, 'assets/images/lang-hoa-khai-truong.jpg', 1),
(8,  'FLW-003', 'Giỏ Hoa Hướng Dương Hy Vọng',     'Giỏ Hoa',         'Giỏ hoa hướng dương kết hợp thanh liễu tươi sáng',                   650000.00,  80, 'assets/images/gio-hoa-huong-duong.jpg',  1),
(9,  'FLW-004', 'Bó Cẩm Tú Cầu Xanh Lam Yên Bình', 'Hoa Nhập Khẩu',   'Bó hoa cẩm tú cầu xanh kết hợp lá bạc thanh lịch',                  450000.00,  60, 'assets/images/cam-tu-cau-xanh.jpg',      1),
(10, 'FLW-005', 'Hộp Hoa Hồng Phấn Sweet Love',    'Hoa Hồng',        'Hộp quà hoa hồng phấn ngọt ngào lãng mạn',                          750000.00,  70, 'assets/images/hop-hoa-hong-phan.jpg',    1),
(11, 'FLW-006', 'Bó Hoa Ly Trắng Thanh Lịch',      'Hoa Nhập Khẩu',   'Bó hoa ly trắng thơm ngát quyến rũ sang trọng',                      550000.00,  45, 'assets/images/bo-hoa-ly-trang.jpg',      1);

-- ─────────────────────────────────────────────────────────────
-- 5. BẢNG: orders
-- ─────────────────────────────────────────────────────────────
CREATE TABLE `orders` (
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

-- ── Đơn hàng 2025 (SUCCESS) ──────────────────────────────────
INSERT INTO `orders` (`id`, `customer_id`, `user_id`, `status`, `shipping_fee`, `discount_amount`, `total_amount`, `shipping_address`, `note`, `order_date`) VALUES
-- Tháng 01/2025
(1,  1, NULL, 'SUCCESS', 30000, 0,  530000, '32 Đê La Thành, Đống Đa, Hà Nội',               'Giao giờ hành chính',           '2025-01-05 09:30:00'),
(2,  3, NULL, 'SUCCESS', 40000, 0,  890000, '88 Nguyễn Chí Thanh, Láng Thượng, Hà Nội',      'Gọi trước khi giao',            '2025-01-12 14:15:00'),
(3,  5, NULL, 'SUCCESS', 30000, 0,  330000, '10 Chùa Bộc, Trung Liệt, Hà Nội',               NULL,                            '2025-01-20 11:00:00'),
-- Tháng 02/2025
(4,  2, NULL, 'SUCCESS', 50000, 0,  800000, '15 Cát Linh, Đống Đa, Hà Nội',                  'Quà Valentine, giao đúng giờ',  '2025-02-07 10:00:00'),
(5,  7, NULL, 'SUCCESS', 30000, 0,  650000, '230 Lạc Long Quân, Tây Hồ, Hà Nội',             NULL,                            '2025-02-14 16:30:00'),
(6,  9, NULL, 'SUCCESS', 40000, 0, 1240000, '99 Lò Đúc, Hai Bà Trưng, Hà Nội',               'Quà khai trương công ty',       '2025-02-22 09:00:00'),
-- Tháng 03/2025
(7,  4, NULL, 'SUCCESS', 30000, 0,  680000, '120 Trần Duy Hưng, Cầu Giấy, Hà Nội',           NULL,                            '2025-03-08 11:00:00'),
(8,  6, NULL, 'SUCCESS', 40000, 0,  740000, '54 Kim Mã, Ba Đình, Hà Nội',                     'Quà 8/3 tặng mẹ',              '2025-03-15 14:00:00'),
(9,  11,NULL, 'SUCCESS', 30000, 0,  480000, '250 Nguyễn Trãi, Thanh Xuân, Hà Nội',           NULL,                            '2025-03-25 10:30:00'),
-- Tháng 04/2025
(10, 1, NULL, 'SUCCESS', 50000, 0, 1550000, '32 Đê La Thành, Đống Đa, Hà Nội',               NULL,                            '2025-04-03 09:00:00'),
(11, 8, NULL, 'SUCCESS', 30000, 0,  880000, '72 Phố Huế, Hai Bà Trưng, Hà Nội',              'Quà tân gia',                   '2025-04-11 13:30:00'),
(12, 12,NULL, 'SUCCESS', 30000, 0,  480000, '142 Khương Đình, Thanh Xuân, Hà Nội',            NULL,                            '2025-04-22 15:00:00'),
-- Tháng 05/2025
(13, 2, NULL, 'SUCCESS', 30000, 0,  530000, '15 Cát Linh, Đống Đa, Hà Nội',                  NULL,                            '2025-05-02 10:00:00'),
(14, 5, NULL, 'SUCCESS', 40000, 0, 1240000, '10 Chùa Bộc, Trung Liệt, Hà Nội',               'Quà khai trương cửa hàng',      '2025-05-14 11:30:00'),
(15, 10,NULL, 'SUCCESS', 30000, 0,  550000, '18 Giải Phóng, Phương Mai, Hà Nội',              'Giao buổi sáng',                '2025-05-25 14:00:00'),
-- Tháng 06/2025
(16, 3, NULL, 'SUCCESS', 30000, 0,  680000, '88 Nguyễn Chí Thanh, Láng Thượng, Hà Nội',      NULL,                            '2025-06-05 09:30:00'),
(17, 6, NULL, 'SUCCESS', 40000, 0,  740000, '54 Kim Mã, Ba Đình, Hà Nội',                     NULL,                            '2025-06-13 16:00:00'),
(18, 9, NULL, 'SUCCESS', 50000, 0,  950000, '99 Lò Đúc, Hai Bà Trưng, Hà Nội',               NULL,                            '2025-06-22 11:00:00'),
-- Tháng 07/2025
(19, 4, NULL, 'SUCCESS', 30000, 0, 1030000, '120 Trần Duy Hưng, Cầu Giấy, Hà Nội',           NULL,                            '2025-07-04 10:00:00'),
(20, 7, NULL, 'SUCCESS', 30000, 0,  780000, '230 Lạc Long Quân, Tây Hồ, Hà Nội',             NULL,                            '2025-07-14 14:30:00'),
(21, 11,NULL, 'SUCCESS', 40000, 0,  890000, '250 Nguyễn Trãi, Thanh Xuân, Hà Nội',           NULL,                            '2025-07-24 09:00:00'),
-- Tháng 08/2025
(22, 1, NULL, 'SUCCESS', 30000, 0,  580000, '32 Đê La Thành, Đống Đa, Hà Nội',               NULL,                            '2025-08-06 10:30:00'),
(23, 12,NULL, 'SUCCESS', 30000, 0,  800000, '142 Khương Đình, Thanh Xuân, Hà Nội',            NULL,                            '2025-08-15 13:00:00'),
(24, 8, NULL, 'SUCCESS', 40000, 0,  940000, '72 Phố Huế, Hai Bà Trưng, Hà Nội',              NULL,                            '2025-08-25 09:30:00'),
-- Tháng 09/2025
(25, 2, NULL, 'SUCCESS', 40000, 0, 1240000, '15 Cát Linh, Đống Đa, Hà Nội',                  'Quà trung thu',                 '2025-09-03 11:00:00'),
(26, 5, NULL, 'SUCCESS', 30000, 0,  780000, '10 Chùa Bộc, Trung Liệt, Hà Nội',               NULL,                            '2025-09-15 14:00:00'),
(27, 10,NULL, 'SUCCESS', 30000, 0,  680000, '18 Giải Phóng, Phương Mai, Hà Nội',              NULL,                            '2025-09-26 10:00:00'),
-- Tháng 10/2025
(28, 3, NULL, 'SUCCESS', 30000, 0,  480000, '88 Nguyễn Chí Thanh, Láng Thượng, Hà Nội',      NULL,                            '2025-10-07 09:30:00'),
(29, 6, NULL, 'SUCCESS', 50000, 0, 1150000, '54 Kim Mã, Ba Đình, Hà Nội',                     NULL,                            '2025-10-18 14:30:00'),
(30, 9, NULL, 'SUCCESS', 30000, 0,  590000, '99 Lò Đúc, Hai Bà Trưng, Hà Nội',               NULL,                            '2025-10-28 11:00:00'),
-- Tháng 11/2025
(31, 4, NULL, 'SUCCESS', 40000, 0,  890000, '120 Trần Duy Hưng, Cầu Giấy, Hà Nội',           NULL,                            '2025-11-05 10:00:00'),
(32, 7, NULL, 'SUCCESS', 50000, 0, 1300000, '230 Lạc Long Quân, Tây Hồ, Hà Nội',             NULL,                            '2025-11-15 13:30:00'),
(33, 12,NULL, 'SUCCESS', 30000, 0,  680000, '142 Khương Đình, Thanh Xuân, Hà Nội',            NULL,                            '2025-11-25 09:00:00'),
-- Tháng 12/2025
(34, 1, NULL, 'SUCCESS', 40000, 0, 1240000, '32 Đê La Thành, Đống Đa, Hà Nội',               'Quà Noel, giao trước 18h',       '2025-12-05 10:30:00'),
(35, 2, NULL, 'SUCCESS', 50000, 0, 1550000, '15 Cát Linh, Đống Đa, Hà Nội',                  'Quà tất niên công ty',          '2025-12-15 14:00:00'),
(36, 11,NULL, 'SUCCESS', 30000, 0,  980000, '250 Nguyễn Trãi, Thanh Xuân, Hà Nội',           'Giao trước ngày 20',            '2025-12-28 11:30:00'),

-- ── Đơn hàng 2026 (SUCCESS) ──────────────────────────────────
-- Tháng 01/2026
(37, 3, NULL, 'SUCCESS', 40000, 0,  890000, '88 Nguyễn Chí Thanh, Láng Thượng, Hà Nội',      NULL,                            '2026-01-06 09:30:00'),
(38, 5, NULL, 'SUCCESS', 30000, 0,  680000, '10 Chùa Bộc, Trung Liệt, Hà Nội',               NULL,                            '2026-01-15 14:00:00'),
(39, 8, NULL, 'SUCCESS', 30000, 0,  780000, '72 Phố Huế, Hai Bà Trưng, Hà Nội',              NULL,                            '2026-01-24 11:00:00'),
-- Tháng 02/2026
(40, 4, NULL, 'SUCCESS', 30000, 0,  770000, '120 Trần Duy Hưng, Cầu Giấy, Hà Nội',           NULL,                            '2026-02-07 10:00:00'),
(41, 7, NULL, 'SUCCESS', 30000, 0,  580000, '230 Lạc Long Quân, Tây Hồ, Hà Nội',             'Quà Valentine',                 '2026-02-14 14:30:00'),
(42, 10,NULL, 'SUCCESS', 30000, 0,  480000, '18 Giải Phóng, Phương Mai, Hà Nội',              NULL,                            '2026-02-22 09:30:00'),
-- Tháng 03/2026
(43, 1, NULL, 'SUCCESS', 30000, 0,  780000, '32 Đê La Thành, Đống Đa, Hà Nội',               NULL,                            '2026-03-05 10:00:00'),
(44, 9, NULL, 'SUCCESS', 40000, 0, 1240000, '99 Lò Đúc, Hai Bà Trưng, Hà Nội',               'Quà 8/3',                       '2026-03-08 13:30:00'),
(45, 12,NULL, 'SUCCESS', 30000, 0,  460000, '142 Khương Đình, Thanh Xuân, Hà Nội',            NULL,                            '2026-03-25 11:00:00'),
-- Tháng 04/2026
(46, 2, NULL, 'SUCCESS', 40000, 0, 1040000, '15 Cát Linh, Đống Đa, Hà Nội',                  NULL,                            '2026-04-04 09:30:00'),
(47, 11,NULL, 'SUCCESS', 30000, 0,  680000, '250 Nguyễn Trãi, Thanh Xuân, Hà Nội',           NULL,                            '2026-04-15 14:00:00'),
(48, 6, NULL, 'SUCCESS', 50000, 0, 1050000, '54 Kim Mã, Ba Đình, Hà Nội',                     NULL,                            '2026-04-24 10:30:00'),
-- Tháng 05/2026
(49, 3, NULL, 'SUCCESS', 30000, 0,  780000, '88 Nguyễn Chí Thanh, Láng Thượng, Hà Nội',      NULL,                            '2026-05-05 09:00:00'),
(50, 4, NULL, 'SUCCESS', 40000, 0,  890000, '120 Trần Duy Hưng, Cầu Giấy, Hà Nội',           NULL,                            '2026-05-14 14:30:00'),
(51, 7, NULL, 'SUCCESS', 30000, 0,  530000, '230 Lạc Long Quân, Tây Hồ, Hà Nội',             NULL,                            '2026-05-25 11:00:00'),
-- Tháng 06/2026
(52, 5, NULL, 'SUCCESS', 40000, 0, 1240000, '10 Chùa Bộc, Trung Liệt, Hà Nội',               NULL,                            '2026-06-02 10:00:00'),
(53, 8, NULL, 'SUCCESS', 30000, 0,  700000, '72 Phố Huế, Hai Bà Trưng, Hà Nội',              NULL,                            '2026-06-03 14:30:00'),
(54, 10,NULL, 'SUCCESS', 30000, 0,  480000, '18 Giải Phóng, Phương Mai, Hà Nội',              NULL,                            '2026-06-04 09:30:00'),

-- ── Đơn hàng đang xử lý (dữ liệu thực tế) ───────────────────
(55, 1, NULL, 'PENDING',    30000, 0,  530000, '32 Đê La Thành, Đống Đa, Hà Nội',             'Giao buổi chiều',               '2026-06-05 10:00:00'),
(56, 2, NULL, 'PROCESSING', 30000, 0,  780000, '15 Cát Linh, Đống Đa, Hà Nội',                NULL,                            '2026-06-04 08:30:00'),
(57, 6, NULL, 'CANCELLED',  30000, 0,  580000, '54 Kim Mã, Ba Đình, Hà Nội',                   'Khách hủy do bận việc đột xuất','2026-05-20 14:00:00');

-- ─────────────────────────────────────────────────────────────
-- 6. BẢNG: order_details
-- ─────────────────────────────────────────────────────────────
CREATE TABLE `order_details` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `order_id`   INT           NOT NULL,
  `product_id` INT           NOT NULL,
  `quantity`   INT           NOT NULL CHECK (`quantity` > 0),
  `unit_price` DECIMAL(10,2) NOT NULL COMMENT 'Giá tại thời điểm mua',
  `subtotal`   DECIMAL(10,2) NOT NULL COMMENT 'quantity × unit_price',
  FOREIGN KEY (`order_id`)   REFERENCES `orders`(`id`)   ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `order_details` (`order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
-- O1: Hồng Đỏ Ecuador x1
(1,  6,  1, 500000.00,  500000.00),
-- O2: Lẵng Khai Trương x1
(2,  2,  1, 850000.00,  850000.00),
-- O3: Hoa Hồng Đỏ x2
(3,  1,  2, 150000.00,  300000.00),
-- O4: Hộp Hồng Phấn x1
(4,  10, 1, 750000.00,  750000.00),
-- O5: Hồng Đỏ Ecuador x1 + Hoa Cúc x1
(5,  6,  1, 500000.00,  500000.00),
(5,  3,  1, 120000.00,  120000.00),
-- O6: Lẵng Hồng Phát x1
(6,  7,  1, 1200000.00, 1200000.00),
-- O7: Giỏ Hướng Dương x1
(7,  8,  1, 650000.00,  650000.00),
-- O8: Hoa Ly Trắng x1 + Hoa Hồng Đỏ x1
(8,  11, 1, 550000.00,  550000.00),
(8,  1,  1, 150000.00,  150000.00),
-- O9: Giỏ Hoa Trái Cây x1
(9,  4,  1, 450000.00,  450000.00),
-- O10: Hộp Hồng Phấn x2
(10, 10, 2, 750000.00, 1500000.00),
-- O11: Lẵng Khai Trương x1
(11, 2,  1, 850000.00,  850000.00),
-- O12: Cẩm Tú Cầu x1
(12, 9,  1, 450000.00,  450000.00),
-- O13: Hồng Đỏ Ecuador x1
(13, 6,  1, 500000.00,  500000.00),
-- O14: Lẵng Hồng Phát x1
(14, 7,  1, 1200000.00, 1200000.00),
-- O15: Hoa Tulip x1 + Hoa Cúc x2
(15, 5,  1, 280000.00,  280000.00),
(15, 3,  2, 120000.00,  240000.00),
-- O16: Giỏ Hướng Dương x1
(16, 8,  1, 650000.00,  650000.00),
-- O17: Hoa Hồng Đỏ x1 + Hoa Ly Trắng x1
(17, 1,  1, 150000.00,  150000.00),
(17, 11, 1, 550000.00,  550000.00),
-- O18: Giỏ Hoa Trái Cây x2
(18, 4,  2, 450000.00,  900000.00),
-- O19: Hồng Đỏ Ecuador x2
(19, 6,  2, 500000.00, 1000000.00),
-- O20: Hộp Hồng Phấn x1
(20, 10, 1, 750000.00,  750000.00),
-- O21: Lẵng Khai Trương x1
(21, 2,  1, 850000.00,  850000.00),
-- O22: Hoa Ly Trắng x1
(22, 11, 1, 550000.00,  550000.00),
-- O23: Giỏ Hướng Dương x1 + Hoa Cúc x1
(23, 8,  1, 650000.00,  650000.00),
(23, 3,  1, 120000.00,  120000.00),
-- O24: Cẩm Tú Cầu x2
(24, 9,  2, 450000.00,  900000.00),
-- O25: Lẵng Hồng Phát x1
(25, 7,  1, 1200000.00, 1200000.00),
-- O26: Hộp Hồng Phấn x1
(26, 10, 1, 750000.00,  750000.00),
-- O27: Hồng Đỏ Ecuador x1 + Hoa Hồng Đỏ x1
(27, 6,  1, 500000.00,  500000.00),
(27, 1,  1, 150000.00,  150000.00),
-- O28: Giỏ Hoa Trái Cây x1
(28, 4,  1, 450000.00,  450000.00),
-- O29: Hoa Ly Trắng x2
(29, 11, 2, 550000.00, 1100000.00),
-- O30: Hoa Tulip x2
(30, 5,  2, 280000.00,  560000.00),
-- O31: Lẵng Khai Trương x1
(31, 2,  1, 850000.00,  850000.00),
-- O32: Hộp Hồng Phấn x1 + Hồng Đỏ Ecuador x1
(32, 10, 1, 750000.00,  750000.00),
(32, 6,  1, 500000.00,  500000.00),
-- O33: Giỏ Hướng Dương x1
(33, 8,  1, 650000.00,  650000.00),
-- O34: Lẵng Hồng Phát x1
(34, 7,  1, 1200000.00, 1200000.00),
-- O35: Hộp Hồng Phấn x2
(35, 10, 2, 750000.00, 1500000.00),
-- O36: Hồng Đỏ Ecuador x1 + Cẩm Tú Cầu x1
(36, 6,  1, 500000.00,  500000.00),
(36, 9,  1, 450000.00,  450000.00),
-- O37: Lẵng Khai Trương x1
(37, 2,  1, 850000.00,  850000.00),
-- O38: Giỏ Hướng Dương x1
(38, 8,  1, 650000.00,  650000.00),
-- O39: Hộp Hồng Phấn x1
(39, 10, 1, 750000.00,  750000.00),
-- O40: Hồng Đỏ Ecuador x1 + Hoa Cúc x2
(40, 6,  1, 500000.00,  500000.00),
(40, 3,  2, 120000.00,  240000.00),
-- O41: Hoa Ly Trắng x1
(41, 11, 1, 550000.00,  550000.00),
-- O42: Giỏ Hoa Trái Cây x1
(42, 4,  1, 450000.00,  450000.00),
-- O43: Hộp Hồng Phấn x1
(43, 10, 1, 750000.00,  750000.00),
-- O44: Lẵng Hồng Phát x1
(44, 7,  1, 1200000.00, 1200000.00),
-- O45: Hoa Tulip x1 + Hoa Hồng Đỏ x1
(45, 5,  1, 280000.00,  280000.00),
(45, 1,  1, 150000.00,  150000.00),
-- O46: Hồng Đỏ Ecuador x2
(46, 6,  2, 500000.00, 1000000.00),
-- O47: Giỏ Hướng Dương x1
(47, 8,  1, 650000.00,  650000.00),
-- O48: Cẩm Tú Cầu x1 + Hoa Ly Trắng x1
(48, 9,  1, 450000.00,  450000.00),
(48, 11, 1, 550000.00,  550000.00),
-- O49: Hộp Hồng Phấn x1
(49, 10, 1, 750000.00,  750000.00),
-- O50: Lẵng Khai Trương x1
(50, 2,  1, 850000.00,  850000.00),
-- O51: Hồng Đỏ Ecuador x1
(51, 6,  1, 500000.00,  500000.00),
-- O52: Lẵng Hồng Phát x1
(52, 7,  1, 1200000.00, 1200000.00),
-- O53: Hoa Ly Trắng x1 + Hoa Cúc x1
(53, 11, 1, 550000.00,  550000.00),
(53, 3,  1, 120000.00,  120000.00),
-- O54: Giỏ Hoa Trái Cây x1
(54, 4,  1, 450000.00,  450000.00),
-- O55 PENDING: Hồng Đỏ Ecuador x1
(55, 6,  1, 500000.00,  500000.00),
-- O56 PROCESSING: Hộp Hồng Phấn x1
(56, 10, 1, 750000.00,  750000.00),
-- O57 CANCELLED: Hoa Ly Trắng x1
(57, 11, 1, 550000.00,  550000.00);

-- ─────────────────────────────────────────────────────────────
-- 7. BẢNG: order_status_history
-- ─────────────────────────────────────────────────────────────
CREATE TABLE `order_status_history` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `order_id`   INT          NOT NULL,
  `user_id`    INT          DEFAULT NULL,
  `new_status` VARCHAR(50)  NOT NULL,
  `note`       TEXT,
  `created_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`)  REFERENCES `users`(`id`)  ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lịch sử cho tất cả đơn SUCCESS (user_id=2 = staff01)
INSERT INTO `order_status_history` (`order_id`, `user_id`, `new_status`, `note`, `created_at`) VALUES
(1,  2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-01-06 15:00:00'),
(2,  2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-01-13 17:00:00'),
(3,  2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-01-21 14:00:00'),
(4,  2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-02-08 16:00:00'),
(5,  2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-02-15 18:00:00'),
(6,  2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-02-23 11:00:00'),
(7,  2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-03-09 14:00:00'),
(8,  2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-03-16 17:00:00'),
(9,  2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-03-26 13:00:00'),
(10, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-04-04 12:00:00'),
(11, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-04-12 16:00:00'),
(12, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-04-23 17:30:00'),
(13, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-05-03 13:00:00'),
(14, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-05-15 15:00:00'),
(15, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-05-26 17:00:00'),
(16, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-06-06 12:00:00'),
(17, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-06-14 18:00:00'),
(18, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-06-23 14:00:00'),
(19, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-07-05 13:00:00'),
(20, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-07-15 17:00:00'),
(21, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-07-25 12:00:00'),
(22, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-08-07 14:00:00'),
(23, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-08-16 16:00:00'),
(24, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-08-26 12:30:00'),
(25, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-09-04 14:00:00'),
(26, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-09-16 17:00:00'),
(27, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-09-27 13:00:00'),
(28, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-10-08 12:00:00'),
(29, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-10-19 17:00:00'),
(30, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-10-29 14:00:00'),
(31, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-11-06 13:00:00'),
(32, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-11-16 16:00:00'),
(33, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-11-26 12:00:00'),
(34, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-12-06 14:00:00'),
(35, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-12-16 17:00:00'),
(36, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2025-12-29 13:00:00'),
(37, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-01-07 15:00:00'),
(38, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-01-16 17:00:00'),
(39, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-01-25 14:00:00'),
(40, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-02-08 13:00:00'),
(41, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-02-15 17:00:00'),
(42, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-02-23 12:00:00'),
(43, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-03-06 15:00:00'),
(44, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-03-09 18:00:00'),
(45, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-03-26 14:00:00'),
(46, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-04-05 13:00:00'),
(47, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-04-16 17:00:00'),
(48, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-04-25 12:00:00'),
(49, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-05-06 14:00:00'),
(50, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-05-15 17:00:00'),
(51, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-05-26 13:00:00'),
(52, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-06-03 15:00:00'),
(53, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-06-04 17:00:00'),
(54, 2, 'SUCCESS', 'Đơn hàng đã giao thành công', '2026-06-04 14:00:00'),
-- Đơn đang xử lý
(56, 2, 'PROCESSING', 'Đã xác nhận, đang chuẩn bị hàng', '2026-06-04 10:00:00'),
-- Đơn bị hủy
(57, 2, 'CANCELLED',  'Khách hàng yêu cầu hủy đơn',       '2026-05-21 09:00:00');

-- ─────────────────────────────────────────────────────────────
-- 8. BẢNG: return_requests
-- ─────────────────────────────────────────────────────────────
CREATE TABLE `return_requests` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `order_id`    INT          NOT NULL,
  `customer_id` INT          NOT NULL,
  `type`        ENUM('RETURN','EXCHANGE') NOT NULL COMMENT 'RETURN=Hoàn trả, EXCHANGE=Đổi hàng',
  `reason`      TEXT         NOT NULL COMMENT 'Lý do đổi trả',
  `status`      ENUM('PENDING','APPROVED','REJECTED') DEFAULT 'PENDING',
  `admin_note`  TEXT         DEFAULT NULL COMMENT 'Phản hồi từ admin',
  `created_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`)    REFERENCES `orders`(`id`)    ON DELETE CASCADE,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `return_requests` (`id`, `order_id`, `customer_id`, `type`, `reason`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 37, 3, 'RETURN',
 'Lẵng hoa khai trương bị dập nát khá nhiều cành và cánh hoa héo úa do quá trình vận chuyển của shipper. Tôi muốn hoàn trả lại sản phẩm này và được hoàn tiền.',
 'PENDING', NULL,
 '2026-01-08 10:30:00', '2026-01-08 10:30:00'),

(2, 38, 5, 'EXCHANGE',
 'Shop gửi sai mẫu hoa so với thiết kế giỏ hoa hướng dương đã cam kết trên website. Tôi nhận được giỏ hoa khác hoàn toàn.',
 'APPROVED',
 'Đã xác nhận sự cố giao lộn giỏ mẫu từ bộ phận cắm hoa. HanoiFlorist đã điều shipper mang giỏ hoa mới cắm đúng mẫu đến đổi trả trực tiếp và nhận lại giỏ cũ hoàn toàn miễn phí.',
 '2026-01-17 09:00:00', '2026-01-18 14:00:00'),

(3, 40, 4, 'RETURN',
 'Tôi bận việc đột xuất nên không còn nhu cầu tặng hoa sinh nhật nữa. Tôi muốn hoàn lại tiền.',
 'REJECTED',
 'HanoiFlorist xin lỗi vì không thể hỗ trợ hoàn tiền đối với lý do phát sinh từ chủ quan cá nhân của khách hàng sau khi đơn hàng hoa tươi đã được giao thành công đúng giờ và đúng thiết kế cam kết.',
 '2026-02-09 11:00:00', '2026-02-10 09:30:00');

-- ─────────────────────────────────────────────────────────────
-- 9. BẢNG: return_request_items
-- ─────────────────────────────────────────────────────────────
CREATE TABLE `return_request_items` (
  `id`                INT AUTO_INCREMENT PRIMARY KEY,
  `return_request_id` INT NOT NULL,
  `product_id`        INT NOT NULL,
  `quantity`          INT NOT NULL CHECK (`quantity` > 0),
  FOREIGN KEY (`return_request_id`) REFERENCES `return_requests`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`)        REFERENCES `products`(`id`)        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `return_request_items` (`return_request_id`, `product_id`, `quantity`) VALUES
(1, 2,  1),  -- Yêu cầu #1: Lẵng Hoa Khai Trương x1
(2, 8,  1),  -- Yêu cầu #2: Giỏ Hoa Hướng Dương x1
(3, 6,  1);  -- Yêu cầu #3: Bó Hoa Hồng Đỏ Ecuador x1

-- ─────────────────────────────────────────────────────────────
-- Kết thúc
-- ─────────────────────────────────────────────────────────────
SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

-- ============================================================
-- TỔNG KẾT DỮ LIỆU:
--   roles              :  3 bản ghi
--   users              : 14 bản ghi (1 admin, 1 staff, 12 khách)
--   customers          : 12 bản ghi
--   products           : 11 bản ghi (5 SP + 6 FLW, có category)
--   orders             : 57 bản ghi (54 SUCCESS, 1 PENDING, 1 PROCESSING, 1 CANCELLED)
--   order_details      : 69 bản ghi (span 2025-01 đến 2026-06)
--   order_status_history: 56 bản ghi
--   return_requests    :  3 bản ghi (1 PENDING, 1 APPROVED, 1 REJECTED)
--   return_request_items:  3 bản ghi
-- ============================================================
