<?php
$cartCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['quantity'];
    }
}
$currentShopPage = $_GET['page'] ?? 'home';
$userName = htmlspecialchars($_SESSION['name'] ?? '');
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BloomShop - Cửa hàng hoa tươi uy tín, giao hàng tận nhà nhanh chóng.">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?>BloomShop | Hoa tươi cao cấp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/quanlydonhang/assets/css/shop.css?v=<?= time() ?>">
</head>

<body>

    <header class="shop-header" id="siteHeader">
        <div class="shop-container">
            <a href="index.php?page=home" class="shop-logo">
                <img src="assets/images/logo-shop-hoa-10.jpg" alt="BloomShop Logo"
                    style="width: 55px; height: 55px; object-fit: cover; border-radius: 50%;">
                <div>
                    <div class="shop-logo-text">Hanoi<em>Florist</em></div>
                </div>
            </a>

            <nav class="shop-nav">
                <a href="index.php?page=home"
                    class="shop-nav-link <?= $currentShopPage === 'home' ? 'active' : '' ?>">Trang chủ</a>
                <a href="index.php?page=shop"
                    class="shop-nav-link <?= $currentShopPage === 'shop' ? 'active' : '' ?>">Sản phẩm</a>
                <a href="index.php?page=my_orders"
                    class="shop-nav-link <?= $currentShopPage === 'my_orders' ? 'active' : '' ?>">Đơn hàng</a>
                <a href="index.php?page=my_returns"
                    class="shop-nav-link <?= $currentShopPage === 'my_returns' ? 'active' : '' ?>">Đổi trả hàng</a>
            </nav>

            <!-- Thêm đoạn CSS này vào file style của bạn -->
            <style>
                .cart-btn {
                    position: relative;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    width: 44px;
                    height: 44px;
                    color: #1e293b;
                    background: #f1f5f9;
                    border-radius: 50%;
                    text-decoration: none;
                    transition: all 0.2s ease;
                }

                .cart-btn:hover {
                    background: #e2e8f0;
                    color: #5b5ce6;
                    /* Đổi sang màu xanh khi hover */
                }

                /* Chỉnh lại vị trí của cục báo số lượng (badge) */
                .cart-badge {
                    position: absolute;
                    top: -4px;
                    right: -4px;
                    background: #ef4444;
                    /* Màu đỏ nổi bật */
                    color: white;
                    font-size: 11px;
                    font-weight: bold;
                    height: 20px;
                    min-width: 20px;
                    padding: 0 6px;
                    border-radius: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border: 2px solid #ffffff;
                    /* Viền trắng để tách biệt với nền */
                }
            </style>

            <!-- Đoạn HTML thay thế cho cái cũ của bạn -->
            <div class="shop-header-actions">
                <a href="index.php?page=cart" class="cart-btn" id="cartBtn" title="Giỏ hàng">
                    <!-- Icon xe đẩy hàng bằng SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>

                    <!-- Badge hiển thị số lượng -->
                    <span class="cart-badge" id="cartBadge" <?= $cartCount === 0 ? 'style="display:none"' : '' ?>>
                        <?= $cartCount ?>
                    </span>
                </a>
            </div>
            <div class="user-menu">
                <span>Xin chào, <strong><?= $userName ?></strong></span>
                <a href="index.php?page=logout" class="logout-btn">Đăng xuất</a>
            </div>
        </div>
        </div>
    </header>

    <?php if ($currentShopPage !== 'home'): ?>
        <main class="shop-main">
            <div class="shop-container">
            <?php endif; ?>

            <script>
                const _hdr = document.getElementById('siteHeader');
                window.addEventListener('scroll', () => {
                    _hdr.classList.toggle('scrolled', window.scrollY > 10);
                }, { passive: true });
            </script>