<?php
$pageTitle = 'Trang chủ';
require_once __DIR__ . '/partials/header.php';
?>

<!-- ═══ HERO ═══ -->
<section class="hero-section">
    <div class="hero-content">
        <div class="hero-text">
            <div class="hero-eyebrow">Hoa tươi cao cấp — Giao hàng tận nhà</div>
            <h1 class="hero-title">
                Gửi yêu thương<br>qua từng <em>đóa hoa</em>
            </h1>
            <p class="hero-desc">
                HanoiFlorist cung cấp hoa tươi chất lượng cao, được tuyển chọn kỹ càng mỗi ngày.
                Đặt hàng online — giao tận nơi trong ngày, bảo đảm độ tươi.
            </p>
            <div class="hero-actions">
                <a href="index.php?page=shop" class="hero-btn-primary">Mua sắm ngay</a>
                <a href="#categories" class="hero-btn-outline">Xem danh mục</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-value">500+</div>
                    <div class="hero-stat-label">Khách hàng tin tưởng</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-value">100%</div>
                    <div class="hero-stat-label">Hoa tươi đảm bảo</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-value">2 giờ</div>
                    <div class="hero-stat-label">Giao hàng nhanh nhất</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-visual-card">
                <div class="hero-visual-header">HanoiFlorist</div>
                <div class="hero-visual-body">
                    <div class="hero-visual-row">
                        <span class="hero-visual-dot dot-rose"></span>
                        <span>Hoa hồng nhập khẩu Đà Lạt</span>
                    </div>
                    <div class="hero-visual-row">
                        <span class="hero-visual-dot dot-white"></span>
                        <span>Lẵng hoa khai trương</span>
                    </div>
                    <div class="hero-visual-row">
                        <span class="hero-visual-dot dot-yellow"></span>
                        <span>Hoa cúc tươi mỗi ngày</span>
                    </div>
                    <div class="hero-visual-row">
                        <span class="hero-visual-dot dot-blue"></span>
                        <span>Hoa tulip nhập khẩu</span>
                    </div>
                </div>
                <div class="hero-visual-footer">Giao hàng trong ngày &mdash; Miễn phí thiệp</div>
            </div>
        </div>
    </div>
</section>

<!-- ═══ FEATURES ═══ -->
<section class="section section-alt">
    <div class="shop-container">
        <div class="section-center-header">
            <div class="section-title">Tại sao chọn HanoiFlorist?</div>
            <div class="section-subtitle">Cam kết mang lại trải nghiệm mua hoa tốt nhất</div>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon-box">
                    <span class="feature-icon-text">01</span>
                </div>
                <div class="feature-title">Hoa tươi mỗi ngày</div>
                <div class="feature-desc">Hoa được nhập về mỗi sáng từ vườn ươm uy tín. Cam kết tươi ít nhất 5–7 ngày
                    sau khi nhận hàng.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon-box">
                    <span class="feature-icon-text">02</span>
                </div>
                <div class="feature-title">Giao hàng tận nơi</div>
                <div class="feature-desc">Đặt trước 14:00 nhận trong ngày. Đặt sau 14:00 giao sáng hôm sau. Phí vận
                    chuyển cố định 30.000đ.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon-box">
                    <span class="feature-icon-text">03</span>
                </div>
                <div class="feature-title">Đóng gói chuyên nghiệp</div>
                <div class="feature-desc">Hoa được bọc gói đẹp mắt, kèm thiệp viết tay và nước dưỡng hoa. Phù hợp làm
                    quà tặng mọi dịp.</div>
            </div>
        </div>
    </div>
</section>

<!-- Cần chèn đoạn CSS này vào file style của bạn hoặc trong thẻ <style> -->
<style>
    /* Bố cục khu vực Categories */
    #categories {
        padding: 60px 0;
        background-color: #f8fafc;
        font-family: 'Inter', sans-serif;
    }

    .shop-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Tiêu đề khu vực */
    .section-header-inner {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 40px;
    }

    .section-title {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
        letter-spacing: -0.5px;
    }

    .section-subtitle {
        font-size: 15px;
        color: #64748b;
    }

    .view-all-link {
        color: #5b5ce6;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        padding: 8px 16px;
        background: #eef2ff;
        border-radius: 20px;
        transition: all 0.2s ease;
    }

    .view-all-link:hover {
        background: #5b5ce6;
        color: #ffffff;
    }

    /* Lưới danh mục */
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 24px;
    }

    /* Thẻ danh mục (Card) */
    .category-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px -5px rgba(91, 92, 230, 0.15);
        border-color: #c7d2fe;
    }

    /* Icon minh họa */
    .cat-icon {
        width: 56px;
        height: 56px;
        background: #eef2ff;
        color: #5b5ce6;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .category-card:hover .cat-icon {
        background: #5b5ce6;
        color: #ffffff;
        transform: scale(1.05) rotate(-5deg);
    }

    /* Nội dung text */
    .cat-content {
        flex-grow: 1;
    }

    .category-name {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 6px 0;
        transition: color 0.3s ease;
    }

    .category-card:hover .category-name {
        color: #5b5ce6;
    }

    .category-count {
        font-size: 13.5px;
        color: #64748b;
        font-weight: 500;
    }

    /* Mũi tên bên phải */
    .cat-arrow {
        color: #cbd5e1;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .category-card:hover .cat-arrow {
        color: #5b5ce6;
        transform: translateX(6px);
    }

    /* Responsive cho màn hình điện thoại */
    @media (max-width: 640px) {
        .section-header-inner {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .category-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- ═══ CATEGORIES HTML ═══ -->
<section class="section" id="categories">
    <div class="shop-container">
        <div class="section-header">
            <div class="section-header-inner">
                <div>
                    <div class="section-title">Danh mục sản phẩm</div>
                    <div class="section-subtitle">Chọn loại hoa bạn yêu thích</div>
                </div>
                <a href="index.php?page=shop" class="view-all-link">Xem tất cả</a>
            </div>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?page=shop&category=<?= urlencode($cat['category']) ?>" class="category-card">
                    <!-- Icon minh họa (Có thể dùng mã SVG để vẽ hình hoa cỏ) -->
                    <div class="cat-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22c4.97-4.97 8-9.2 8-13a8 8 0 0 0-16 0c0 3.8 3.03 8.03 8 13z"></path>
                            <path d="M12 22V12"></path>
                        </svg>
                    </div>

                    <div class="cat-content">
                        <h3 class="category-name"><?= htmlspecialchars($cat['category']) ?></h3>
                        <div class="category-count"><?= (int) $cat['total'] ?> sản phẩm</div>
                    </div>

                    <!-- Mũi tên trỏ sang phải -->
                    <div class="cat-arrow">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══ FEATURED PRODUCTS ═══ -->
<section class="section section-alt">
    <div class="shop-container">
        <div class="section-header">
            <div class="section-header-inner">
                <div>
                    <div class="section-title">Sản phẩm nổi bật</div>
                    <div class="section-subtitle">Được khách hàng yêu thích nhất</div>
                </div>
                <a href="index.php?page=shop" class="view-all-link">Xem thêm</a>
            </div>
        </div>
        <?php if (!empty($featuredProducts)): ?>
            <div class="product-grid">
                <?php foreach ($featuredProducts as $p): ?>
                    <div class="product-card">
                        <div class="product-thumb">
                            <a href="index.php?page=product_detail&id=<?= $p['id'] ?>"
                                style="display:block;width:100%;height:100%;text-decoration:none;">
                                <?php if (!empty($p['image_url'])): ?>
                                    <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                                <?php else: ?>
                                    <div class="product-thumb-placeholder">
                                        <span><?= htmlspecialchars(mb_substr($p['name'], 0, 1)) ?></span>
                                    </div>
                                <?php endif; ?>
                            </a>
                            <span class="product-badge-stock">Còn <?= (int) $p['stock_quantity'] ?></span>
                        </div>
                        <div class="product-info">
                            <div class="product-sku">#<?= (int) $p['id'] ?> &nbsp;|&nbsp; <?= htmlspecialchars($p['sku']) ?>
                            </div>
                            <a href="index.php?page=product_detail&id=<?= $p['id'] ?>"
                                style="text-decoration:none;color:inherit;">
                                <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                            </a>
                            <div class="product-footer">
                                <span class="product-price"><?= number_format($p['price']) ?>đ</span>
                                <button class="btn-add-cart" data-product-id="<?= $p['id'] ?>"
                                    onclick="addToCart(<?= $p['id'] ?>)">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ═══ CTA ═══ -->
<section class="cta-section">
    <div class="shop-container">
        <div class="cta-inner">
            <div>
                <div class="cta-title">Đặt hàng ngay hôm nay</div>
                <div class="cta-desc">Miễn phí thiệp viết tay cho mọi đơn hàng. Giao hàng tận nhà, đảm bảo hoa tươi hoặc
                    hoàn tiền 100%.</div>
            </div>
            <a href="index.php?page=shop" class="btn-cta-white">Khám phá sản phẩm &rarr;</a>
        </div>
    </div>
</section>

<div class="toast" id="toast"></div>

<script>
    async function addToCart(productId) {
        const btn = document.querySelector(`[data-product-id="${productId}"]`);
        const orig = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Đang thêm...';

        const fd = new FormData();
        fd.append('product_id', productId);
        fd.append('quantity', 1);

        try {
            const res = await fetch('index.php?page=add_to_cart', { method: 'POST', body: fd });

            // BƯỚC QUAN TRỌNG: Đọc dữ liệu dưới dạng text thô trước
            const rawText = await res.text();
            let d;

            try {
                // Thử ép kiểu sang JSON
                d = JSON.parse(rawText);
            } catch (parseErr) {
                // Nếu PHP trả về text bình thường (không phải JSON) hoặc dính cảnh báo PHP
                // Ta lấy luôn đoạn text đó làm câu báo lỗi
                d = { success: false, message: rawText };
            }

            if (res.ok && d.success) {
                showToast('Đã thêm vào giỏ hàng');
                const badge = document.getElementById('cartBadge');
                if (badge) {
                    badge.textContent = d.cart_count;
                    badge.style.display = 'flex';
                }
            } else {
                // Hiển thị trực tiếp câu thông báo lỗi (dù nó là Text thường hay JSON)
                showToast(d.message || 'Không đủ số lượng sản phẩm trong kho', true);
            }
        } catch (e) {
            // Chỉ hiển thị "Lỗi kết nối" khi mất mạng thật sự
            console.error('Lỗi mạng/hệ thống:', e);
            showToast('Lỗi kết nối mạng', true);
        }

        btn.textContent = orig;
        btn.disabled = false;
    }

    function showToast(msg, isError = false) {
        const t = document.getElementById('toast');
        if (!t) return;
        t.textContent = msg;
        t.className = 'toast' + (isError ? ' error' : '');
        t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 3000);
    }
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>