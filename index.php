<?php
// Bật hiển thị lỗi (dùng để tìm lỗi nếu màn hình bị trắng)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Bắt đầu session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Gọi bộ định tuyến trung tâm
require_once __DIR__ . '/config/routes.php';
?>