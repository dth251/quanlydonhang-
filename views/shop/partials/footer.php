<?php $currentShopPage2 = $_GET['page'] ?? 'home'; ?>
<?php if ($currentShopPage2 !== 'home'): ?>
    </div><!-- /.shop-container -->
    </main><!-- /.shop-main -->
<?php endif; ?>

<footer class="shop-footer">
    <div class="shop-container">
        <div class="footer-main">
            <!-- Cột 1: Thương hiệu -->
            <div>
                <div class="footer-brand-name">Hanoi<em>Florist</em></div>
                <p class="footer-tagline">
                    Chuyên cung cấp hoa tươi cao cấp, nhập khẩu và nội địa.
                    Giao hàng tận nơi — nhanh chóng, uy tín, chất lượng đảm bảo.
                </p>
                <div class="footer-badges">
                    <span class="footer-badge">Hoa tươi mỗi ngày</span>
                    <span class="footer-badge">Giao trong ngày</span>
                    <span class="footer-badge">Bảo đảm chất lượng</span>
                </div>
            </div>

            <!-- Cột 2: Liên kết nhanh -->
            <div>
                <div class="footer-col-title">Liên kết nhanh</div>
                <ul class="footer-links">
                    <li><a href="index.php?page=home">Trang chủ</a></li>
                    <li><a href="index.php?page=shop">Tất cả sản phẩm</a></li>
                    <li><a href="index.php?page=cart">Giỏ hàng</a></li>
                    <li><a href="index.php?page=my_orders">Đơn hàng của tôi</a></li>
                </ul>
            </div>

            <!-- Cột 3: Liên hệ -->
            <div>
                <div class="footer-col-title">Liên hệ</div>
                <div class="footer-contact-item">
                    <span class="footer-contact-label">Địa chỉ</span>
                    <span>Vũ Trọng Khánh - Phường Hà Đông - Thành Phố Hà Nội</span>
                </div>
                <div class="footer-contact-item">
                    <span class="footer-contact-label">Hotline</span>
                    <span>1800 1234 &mdash; T2–T7: 8:00–20:00</span>
                </div>
                <div class="footer-contact-item">
                    <span class="footer-contact-label">Email</span>
                    <span>support@HanoiFlorist.vn</span>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> HanoiFlorist &mdash; Bản quyền thuộc về dth.</span>
            <div class="footer-bottom-links">
                <a href="#">Chính sách bảo mật</a>
                <a href="#">Điều khoản sử dụng</a>
            </div>
        </div>
    </div>
</footer>
</body>

</html>