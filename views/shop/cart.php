<?php
$pageTitle = 'Giỏ hàng';
require_once __DIR__ . '/partials/header.php';

$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shippingFee = 30000;
$total = $subtotal + $shippingFee;
?>

<div class="shop-page-title">
    <h1>Giỏ hàng</h1>
    <p><?= count($cart) ?> sản phẩm trong giỏ</p>
</div>

<?php if (empty($cart)): ?>
<div class="shop-empty">
    <h3>Giỏ hàng trống</h3>
    <p>Hãy thêm sản phẩm vào giỏ để tiếp tục mua sắm.</p>
    <a href="index.php?page=shop" class="btn-go-shop">Xem sản phẩm</a>
</div>
<?php else: ?>
<div class="cart-layout">
    <!-- Danh sách sản phẩm -->
    <div class="cart-card" id="cartList">
        <div class="cart-card-header">Chi tiết giỏ hàng</div>
        <?php foreach ($cart as $productId => $item): ?>
        <div class="cart-item" id="cartItem-<?= $productId ?>">
            <div class="cart-item-info">
                <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
                <div class="cart-item-price"><?= number_format($item['price']) ?>đ / sản phẩm</div>
            </div>
            <div class="cart-item-controls">
                <button class="qty-btn" onclick="changeQty(<?= $productId ?>, -1)">−</button>
                <span class="qty-display" id="qty-<?= $productId ?>"><?= $item['quantity'] ?></span>
                <button class="qty-btn" onclick="changeQty(<?= $productId ?>, 1)">+</button>
            </div>
            <div class="cart-item-subtotal" id="sub-<?= $productId ?>">
                <?= number_format($item['price'] * $item['quantity']) ?>đ
            </div>
            <button class="btn-remove" onclick="removeItem(<?= $productId ?>)" title="Xóa">×</button>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Tóm tắt đơn hàng -->
    <div class="summary-card">
        <div class="summary-title">Tóm tắt đơn hàng</div>
        <div class="summary-row">
            <span>Tạm tính</span>
            <span id="summarySubtotal"><?= number_format($subtotal) ?>đ</span>
        </div>
        <div class="summary-row">
            <span>Phí vận chuyển</span>
            <span><?= number_format($shippingFee) ?>đ</span>
        </div>
        <div class="summary-row total">
            <span>Tổng cộng</span>
            <span id="summaryTotal"><?= number_format($total) ?>đ</span>
        </div>
        <a href="index.php?page=checkout" class="btn-checkout" style="display:block; text-align:center; text-decoration:none;">
            Tiến hành đặt hàng →
        </a>
        <a href="index.php?page=shop" style="display:block; text-align:center; margin-top:12px; font-size:12px; color:var(--gray-400);">
            ← Tiếp tục mua sắm
        </a>
    </div>
</div>
<?php endif; ?>

<script>
const prices = <?= json_encode(array_combine(
    array_keys($cart),
    array_map(fn($i) => $i['price'], $cart)
)) ?>;
const shippingFee = 30000;

async function changeQty(productId, delta) {
    const qtyEl = document.getElementById('qty-' + productId);
    let qty = parseInt(qtyEl.textContent) + delta;
    if (qty < 1) { removeItem(productId); return; }

    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', qty);
    await fetch('index.php?page=update_cart', { method: 'POST', body: formData });

    qtyEl.textContent = qty;
    document.getElementById('sub-' + productId).textContent = formatVND(prices[productId] * qty) + 'đ';
    recalcTotal();
}

async function removeItem(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', 0);
    await fetch('index.php?page=update_cart', { method: 'POST', body: formData });
    document.getElementById('cartItem-' + productId).remove();
    delete prices[productId];
    recalcTotal();
}

function recalcTotal() {
    let sub = 0;
    for (const pid in prices) {
        const qty = parseInt(document.getElementById('qty-' + pid)?.textContent || '0');
        sub += prices[pid] * qty;
    }
    document.getElementById('summarySubtotal').textContent = formatVND(sub) + 'đ';
    document.getElementById('summaryTotal').textContent = formatVND(sub + shippingFee) + 'đ';
}

function formatVND(n) {
    return n.toLocaleString('vi-VN');
}
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
