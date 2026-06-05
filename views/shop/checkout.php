<?php
$pageTitle = 'Thanh toán';
require_once __DIR__ . '/partials/header.php';

$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shippingFee = 30000;
$total = $subtotal + $shippingFee;
$defaultAddress = htmlspecialchars($customer['address'] ?? '');
?>

<div class="shop-page-title">
    <h1>Xác nhận đơn hàng</h1>
    <p>Kiểm tra lại thông tin và hoàn tất đặt hàng</p>
</div>

<div id="checkoutView">
<div class="checkout-layout">
    <!-- Form thông tin -->
    <div class="cart-card">
        <div class="cart-card-header">Thông tin giao hàng</div>
        <div style="padding: 24px;">
            <div class="checkout-form-group">
                <label class="checkout-label">Họ và tên người nhận</label>
                <input class="checkout-input" type="text" id="recipientName"
                       value="<?= htmlspecialchars($customer['full_name'] ?? '') ?>"
                       placeholder="Tên người nhận hàng">
            </div>
            <div class="checkout-form-group">
                <label class="checkout-label">Số điện thoại <span style="color:var(--danger)">*</span></label>
                <input class="checkout-input" type="tel" id="recipientPhone"
                       value="<?= htmlspecialchars($customer['phone'] ?? '') ?>"
                       placeholder="Số điện thoại liên hệ" required>
            </div>
            <div class="checkout-form-group">
                <label class="checkout-label">Email <span style="color:var(--danger)">*</span></label>
                <input class="checkout-input" type="email" id="recipientEmail"
                       value="<?= htmlspecialchars($customer['email'] ?? '') ?>"
                       placeholder="Địa chỉ email liên hệ" required>
            </div>
            <div class="checkout-form-group">
                <label class="checkout-label">Địa chỉ giao hàng <span style="color:var(--danger)">*</span></label>
                <input class="checkout-input" type="text" id="shippingAddress"
                       value="<?= $defaultAddress ?>"
                       placeholder="Số nhà, đường, phường, quận, thành phố" required>
            </div>
            <div class="checkout-form-group">
                <label class="checkout-label">Ghi chú cho người giao hàng</label>
                <textarea class="checkout-input" id="orderNote" rows="3"
                          placeholder="VD: Giao buổi sáng, gọi trước khi đến..."
                          style="resize:vertical; min-height:80px;"></textarea>
            </div>
            <div id="checkoutError" style="display:none; background:var(--danger-bg); border:1px solid #fecaca; color:var(--danger); padding:10px 14px; border-radius:8px; font-size:13px; margin-top:8px;"></div>
        </div>
    </div>

    <!-- Tóm tắt đơn hàng -->
    <div class="summary-card">
        <div class="summary-title">Đơn hàng của bạn</div>
        <?php foreach ($cart as $item): ?>
        <div class="checkout-item">
            <span class="checkout-item-name">
                <?= htmlspecialchars($item['name']) ?>
                <span class="checkout-item-qty">x<?= $item['quantity'] ?></span>
            </span>
            <span class="checkout-item-price"><?= number_format($item['price'] * $item['quantity']) ?>đ</span>
        </div>
        <?php endforeach; ?>
        <div style="border-top: 1px solid var(--gray-100); margin-top: 8px; padding-top: 8px;">
            <div class="summary-row">
                <span>Tạm tính</span>
                <span><?= number_format($subtotal) ?>đ</span>
            </div>
            <div class="summary-row">
                <span>Phí vận chuyển</span>
                <span><?= number_format($shippingFee) ?>đ</span>
            </div>
            <div class="summary-row total">
                <span>Tổng cộng</span>
                <span><?= number_format($total) ?>đ</span>
            </div>
        </div>
        <button class="btn-checkout" id="placeOrderBtn" onclick="placeOrder()">
            Đặt hàng ngay
        </button>
        <a href="index.php?page=cart" style="display:block; text-align:center; margin-top:12px; font-size:12px; color:var(--gray-400);">
            ← Quay lại giỏ hàng
        </a>
    </div>
</div>
</div>

<!-- Success view (ẩn ban đầu) -->
<div id="successView" style="display:none;" class="order-success">
    <h2>Đặt hàng thành công!</h2>
    <p>Cảm ơn bạn đã mua hàng. Chúng tôi sẽ liên hệ xác nhận và giao hàng sớm nhất.</p>
    <div class="order-id-display" id="successOrderId">#---</div>
    <div class="success-actions">
        <a href="index.php?page=my_orders" class="btn-go-shop">Xem đơn hàng của tôi</a>
        <a href="index.php?page=shop" class="btn-secondary">Tiếp tục mua sắm</a>
    </div>
</div>

<script>
async function placeOrder() {
    const address = document.getElementById('shippingAddress').value.trim();
    const phone   = document.getElementById('recipientPhone').value.trim();
    const email   = document.getElementById('recipientEmail').value.trim();
    const note    = document.getElementById('orderNote').value.trim();
    const errEl   = document.getElementById('checkoutError');
    const btn     = document.getElementById('placeOrderBtn');

    if (!phone) {
        errEl.textContent = 'Vui lòng nhập số điện thoại liên hệ';
        errEl.style.display = 'block';
        document.getElementById('recipientPhone').focus();
        return;
    }
    if (!email) {
        errEl.textContent = 'Vui lòng nhập địa chỉ email';
        errEl.style.display = 'block';
        document.getElementById('recipientEmail').focus();
        return;
    }
    if (!address) {
        errEl.textContent = 'Vui lòng nhập địa chỉ giao hàng';
        errEl.style.display = 'block';
        document.getElementById('shippingAddress').focus();
        return;
    }
    errEl.style.display = 'none';
    btn.textContent = 'Đang xử lý...';
    btn.disabled = true;

    const formData = new FormData();
    formData.append('shipping_address', address);
    formData.append('phone', phone);
    formData.append('email', email);
    formData.append('note', note);

    try {
        const res = await fetch('index.php?page=checkout', { method: 'POST', body: formData });
        const text = await res.text();
        if (res.ok) {
            const data = JSON.parse(text);
            document.getElementById('checkoutView').style.display = 'none';
            document.getElementById('successView').style.display = 'block';
            document.getElementById('successOrderId').textContent = '#' + String(data.order_id).padStart(4, '0');
        } else {
            errEl.textContent = text;
            errEl.style.display = 'block';
            btn.textContent = 'Đặt hàng ngay';
            btn.disabled = false;
        }
    } catch (e) {
        errEl.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
        errEl.style.display = 'block';
        btn.textContent = 'Đặt hàng ngay';
        btn.disabled = false;
    }
}
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
