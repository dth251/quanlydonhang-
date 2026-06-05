<?php
$pageTitle = htmlspecialchars($product['name']);
require_once __DIR__ . '/partials/header.php';

// Map emoji theo tên sản phẩm
function getProductEmojiDetail($name)
{
    $name = mb_strtolower($name);
    if (strpos($name, 'hồng') !== false)
        return '🌹';
    if (strpos($name, 'cúc') !== false)
        return '🌼';
    if (strpos($name, 'tulip') !== false)
        return '🌷';
    if (strpos($name, 'hoa') !== false && strpos($name, 'trái') !== false)
        return '🧺';
    if (strpos($name, 'lẵng') !== false || strpos($name, 'khai') !== false)
        return '💐';
    return '🌸';
}
?>

<style>
    /* CSS cho phần chọn số lượng và nút Thêm vào giỏ hàng */
    .action-group {
        display: flex;
        gap: 16px;
        align-items: flex-end;
        margin-top: 24px;
    }

    .qty-wrapper {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .qty-label {
        font-size: 13px;
        color: var(--gray-500);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .qty-input {
        width: 80px;
        height: 52px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        text-align: center;
        color: #1e293b;
        outline: none;
        transition: border-color 0.2s ease;
        background: var(--surface);
    }

    .qty-input:focus {
        border-color: #5b5ce6;
    }

    .add-to-cart-btn {
        flex: 1;
        height: 52px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px -10px rgba(99, 102, 241, 0.6);
    }

    .add-to-cart-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px -10px rgba(99, 102, 241, 0.8);
    }

    .add-to-cart-btn:active:not(:disabled) {
        transform: translateY(0);
    }

    .add-to-cart-btn:disabled {
        background: #cbd5e1;
        box-shadow: none;
        cursor: not-allowed;
        color: #f1f5f9;
    }
</style>

<div class="shop-page-title">
    <h1>Chi tiết sản phẩm</h1>
    <p><a href="index.php?page=shop" style="color:var(--primary); text-decoration:none;">← Quay lại cửa hàng</a></p>
</div>

<div style="max-width: 1000px; margin: 0 auto; padding: 0 24px;">
    <div class="checkout-layout">
        <!-- Image Section -->
        <div
            style="background:#fff; border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow-sm); border:1px solid var(--gray-200); display:flex; align-items:center; justify-content:center; min-height:400px; background: linear-gradient(135deg, var(--primary-50), var(--primary-100));">
            <?php if (!empty($product['image_url'])): ?>
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>"
                    style="width:100%; height:100%; object-fit:cover; max-height: 500px;">
            <?php else: ?>
                <div style="font-size: 120px;"><?= getProductEmojiDetail($product['name']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Info Section -->
        <div
            style="background:#fff; border-radius:var(--radius); padding:32px; box-shadow:var(--shadow-sm); border:1px solid var(--gray-200);">
            <div
                style="font-size:13px; color:var(--gray-500); margin-bottom:8px; font-family:monospace; display:flex; align-items:center; gap:8px;">
                <span style="font-size:15px; font-weight:700; color:var(--primary);">ID
                    #<?= (int) $product['id'] ?></span>
                <span style="color:var(--gray-300);">|</span>
                <span style="font-size:12px; color:var(--gray-400);"><?= htmlspecialchars($product['sku']) ?></span>
            </div>
            <h1
                style="font-size:28px; font-weight:700; color:var(--gray-900); margin-bottom:16px; letter-spacing:-0.5px;">
                <?= htmlspecialchars($product['name']) ?></h1>

            <div style="font-size:32px; font-weight:800; color:var(--primary); margin-bottom:24px;">
                <?= number_format($product['price']) ?>đ
            </div>

            <div style="display:flex; align-items:center; gap:12px; margin-bottom:32px;">
                <span
                    style="background:var(--success-bg); color:var(--success); padding:4px 12px; border-radius:100px; font-size:14px; font-weight:600; border:1px solid #a7f3d0;">Còn
                    <?= (int) $product['stock_quantity'] ?> sản phẩm</span>
            </div>

            <?php if (!empty($product['description'])): ?>
                <div style="margin-bottom:32px;">
                    <h3 style="font-size:16px; font-weight:600; color:var(--gray-900); margin-bottom:12px;">Mô tả sản phẩm
                    </h3>
                    <div style="color:var(--gray-600); line-height:1.6; font-size:15px; white-space:pre-wrap;">
                        <?= nl2br(htmlspecialchars($product['description'])) ?></div>
                </div>
            <?php endif; ?>

            <!-- Action Group (Chọn số lượng & Thêm vào giỏ) -->
            <div class="action-group">
                <div class="qty-wrapper">
                    <label class="qty-label" for="qty_<?= $product['id'] ?>">Số lượng</label>
                    <input type="number" class="qty-input" id="qty_<?= $product['id'] ?>" value="1" min="1"
                        max="<?= $product['stock_quantity'] ?>">
                </div>

                <button class="add-to-cart-btn" onclick="addToCartDetail(<?= $product['id'] ?>)"
                    <?= $product['stock_quantity'] <= 0 ? 'disabled' : '' ?>>
                    <!-- Icon xe đẩy SVG -->
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>Thêm vào giỏ hàng</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast" id="toast"></div>

<script>
    async function addToCartDetail(productId) {
        const qtyInput = document.getElementById(`qty_${productId}`);
        let qty = parseInt(qtyInput.value) || 1;
        if (qty < 1) qty = 1;

        const btn = document.querySelector('button[onclick^="addToCartDetail"]');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span>Đang xử lý...</span>';

        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', qty);

        try {
            const res = await fetch('index.php?page=add_to_cart', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.success) {
                showToast('Đã thêm vào giỏ hàng!');
                const badge = document.getElementById('cartBadge');
                if (badge) {
                    badge.textContent = data.cart_count;
                    badge.style.display = 'flex';
                }
            } else {
                showToast(data.message || 'Không thể thêm vào giỏ', true);
            }
        } catch (e) {
            showToast('Lỗi kết nối', true);
        }

        btn.innerHTML = originalText;
        btn.disabled = false;
    }

    function showToast(msg, isError = false) {
        const toast = document.getElementById('toast');
        if (!toast) return;
        toast.textContent = msg;
        toast.className = 'toast' + (isError ? ' error' : '');
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    }
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>