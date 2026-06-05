<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$userName = htmlspecialchars($_SESSION['name'] ?? 'Admin');
$userRole = $_SESSION['role'] ?? 'ADMIN';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Đơn hàng</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/quanlydonhang/assets/css/style.css">
</head>

<body>
    <div class="app-wrapper">

        <!-- ===== SIDEBAR ===== -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <style>
                    /* Tổng thể dòng chữ */
                    .sidebar-brand-name {
                        font-size: 20px;
                        /* Kích thước chữ (có thể chỉnh to nhỏ tùy ý) */
                        font-weight: 800;
                        /* In đậm giống trang login */
                        color: #fafafbff;
                        /* Màu chữ đen đậm cho 'Hanoi' */
                        letter-spacing: -0.5px;
                        display: flex;
                        align-items: center;
                    }

                    /* Chữ 'Florist' màu xanh tím */
                    .sidebar-brand-name .brand-highlight {
                        color: #5b5ce6;
                    }

                    /* Nhãn 'ADMIN' cực kỳ chuyên nghiệp */
                    .sidebar-brand-name .brand-admin-badge {
                        font-size: 10px;
                        font-weight: 700;
                        color: #5b5ce6;
                        /* Chữ màu xanh */
                        background-color: #eef2ff;
                        /* Nền xanh nhạt */
                        padding: 2px 6px;
                        border-radius: 6px;
                        margin-left: 8px;
                        /* Cách chữ Florist một chút */
                        letter-spacing: 0.5px;
                    }
                </style>
                <!-- Logo chữ đã được chia nhỏ -->
                <div class="sidebar-brand-text">
                    <span class="sidebar-brand-name">
                        Hanoi<span class="brand-highlight">Florist</span>
                        <span class="brand-admin-badge">ADMIN</span>
                    </span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="sidebar-section-label">Tổng quan</div>
                <a href="index.php" class="sidebar-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                    <span class="link-dot"></span> Bảng điều khiển
                </a>

                <div class="sidebar-section-label">Quản lý</div>
                <a href="index.php?page=orders" class="sidebar-link <?= $currentPage === 'orders' ? 'active' : '' ?>">
                    <span class="link-dot"></span> Đơn hàng
                </a>
                <a href="index.php?page=customers"
                    class="sidebar-link <?= ($currentPage === 'customers') ? 'active' : '' ?>">
                    <span class="link-dot"></span> Khách hàng
                </a>
                <a href="index.php?page=products"
                    class="sidebar-link <?= ($currentPage === 'products' || $currentPage === 'product_create' || $currentPage === 'product_edit') ? 'active' : '' ?>">
                    <span class="link-dot"></span> Sản phẩm Hoa
                </a>
                <a href="index.php?page=admin_returns"
                    class="sidebar-link <?= ($currentPage === 'admin_returns' || $currentPage === 'admin_return_detail') ? 'active' : '' ?>">
                    <span class="link-dot"></span> Đổi trả hàng
                </a>

                <div class="sidebar-section-label">Báo cáo</div>
                <a href="index.php?page=revenue"
                    class="sidebar-link <?= $currentPage === 'revenue' ? 'active' : '' ?>">
                    <span class="link-dot"></span> Thống kê Doanh thu
                </a>
            </nav>
        </aside>

        <!-- ===== MAIN AREA ===== -->
        <div class="main-area">
            <!-- TOPBAR -->
            <div class="topbar">
                <div class="topbar-left">
                    <span class="topbar-title">
                        <?php
                        $titles = [
                            'dashboard'      => 'Bảng điều khiển',
                            'orders'         => 'Quản lý Đơn hàng',
                            'order_detail'   => 'Chi tiết Đơn hàng',
                            'admin_returns'         => 'Quản lý Đổi trả hàng',
                            'admin_return_detail'   => 'Chi tiết Yêu cầu Đổi trả',
                            'customers'      => 'Khách hàng',
                            'products'       => 'Quản lý Sản phẩm Hoa',
                            'product_create' => 'Thêm Sản phẩm Mới',
                            'product_edit'   => 'Chỉnh sửa Sản phẩm',
                            'revenue'        => 'Thống kê Doanh thu',
                        ];
                        echo $titles[$currentPage] ?? 'Trang';
                        ?>
                    </span>
                </div>
                <div class="topbar-right">
                    <div class="topbar-user">
                        <span>Xin chào, <strong><?= $userName ?></strong></span>
                    </div>
                    <a href="index.php?page=logout" class="topbar-logout">Đăng xuất</a>
                </div>
            </div>

            <!-- PAGE CONTENT starts here -->
            <div class="page-content">