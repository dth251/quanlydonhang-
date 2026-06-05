<?php require_once __DIR__ . '/../partials/header.php'; ?>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="index.php?page=orders">Đơn hàng</a>
    <span class="breadcrumb-sep">/</span>
    <span>Chi tiết #<?= htmlspecialchars($order['id'] ?? '') ?></span>
</div>

<!-- Info Grid -->
<?php if (!empty($returnRequest)): ?>
    <?php
    $statusMapReq = [
        'PENDING'  => ['label' => 'Chờ xử lý',  'color' => '#f59e0b', 'bg' => '#fef3c7', 'border' => '#fde68a'],
        'APPROVED' => ['label' => 'Đã phê duyệt (Đã hoàn kho)', 'color' => '#10b981', 'bg' => '#d1fae5', 'border' => '#a7f3d0'],
        'REJECTED' => ['label' => 'Đã từ chối',  'color' => '#ef4444', 'bg' => '#fee2e2', 'border' => '#fecaca'],
    ];
    $typeMapReq = [
        'RETURN'   => 'Hoàn trả hàng (Hoàn tiền)',
        'EXCHANGE' => 'Đổi sản phẩm mới',
    ];
    $reqS = $statusMapReq[$returnRequest['status']] ?? ['label' => $returnRequest['status'], 'color' => '#64748b', 'bg' => '#f1f5f9', 'border' => '#cbd5e1'];
    ?>
    <div style="background-color: <?= $reqS['bg'] ?>; border: 1px solid <?= $reqS['border'] ?>; border-radius: 8px; padding: 16px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                <span style="font-weight: 700; color: #1f2937; font-size: 15px;">ĐƠN HÀNG CÓ YÊU CẦU ĐỔI TRẢ LIÊN KẾT</span>
                <span style="font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 12px; color: <?= $reqS['color'] ?>; background-color: white; border: 1px solid <?= $reqS['color'] ?>44;"><?= $reqS['label'] ?></span>
            </div>
            <p style="margin: 0; font-size: 13px; color: #4b5563; line-height: 1.4;">
                Dịch vụ: <strong><?= $typeMapReq[$returnRequest['type']] ?></strong> &mdash; Lý do: <em>"<?= htmlspecialchars($returnRequest['reason']) ?>"</em>
            </p>
        </div>
        <a href="index.php?page=admin_return_detail&id=<?= $returnRequest['id'] ?>" class="btn btn-primary" style="background-color: #4b5563; border-color: #4b5563; padding: 8px 16px; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; height: 36px;">Xem Yêu cầu Đổi trả</a>
    </div>
<?php endif; ?>

<div class="info-grid">
    <div class="info-card">
        <h4>Thông tin khách hàng</h4>
        <div class="info-row">
            <span>Họ tên</span>
            <span><?= htmlspecialchars($order['customer_name'] ?? '---') ?></span>
        </div>
        <div class="info-row">
            <span>Số điện thoại</span>
            <span><?= htmlspecialchars($order['phone'] ?? '---') ?></span>
        </div>
        <div class="info-row">
            <span>Địa chỉ giao hàng</span>
            <span><?= htmlspecialchars($order['shipping_address'] ?? '---') ?></span>
        </div>
    </div>

    <div class="info-card green">
        <h4>Thông tin thanh toán</h4>
        <div class="info-row">
            <span>Phí vận chuyển</span>

            <span><?= number_format($order['shipping_fee'] ?? 0) ?> đ</span>
        </div>
        <div class="info-row">
            <span>Trạng thái</span>
            <span>
                <?php
                $statusMap = [
                    'SUCCESS' => ['label' => 'Thành công', 'class' => 'badge-success'],
                    'PENDING' => ['label' => 'Chờ xử lý', 'class' => 'badge-pending'],
                    'PROCESSING' => ['label' => 'Đang xử lý', 'class' => 'badge-process'],
                    'SHIPPED' => ['label' => 'Đang giao', 'class' => 'badge-ship'],
                    'CANCELLED' => ['label' => 'Đã hủy', 'class' => 'badge-cancel'],
                ];
                $s = $statusMap[$order['status'] ?? ''] ?? ['label' => ($order['status'] ?? 'N/A'), 'class' => 'badge-pending'];
                ?>
                <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
            </span>
        </div>
        <div class="info-row total">
            <span>Tổng thanh toán</span>
            <span><?= number_format($order['total_amount'] ?? 0) ?> đ</span>
        </div>
    </div>
</div>

<!-- Order Details Table -->
<div class="card">
    <div class="card-header">
        <h3>Danh sách sản phẩm trong đơn</h3>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:50px;">STT</th>
                    <th>Mã SP (SKU)</th>
                    <th>Tên sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orderDetails)): ?>
                    <?php $stt = 1;
                    foreach ($orderDetails as $item): ?>
                        <tr>
                            <td class="td-muted"><?= $stt++ ?></td>
                            <td class="td-mono"><?= htmlspecialchars($item['sku']) ?></td>
                            <td class="td-strong"><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= number_format($item['unit_price']) ?> đ</td>
                            <td><?= (int) $item['quantity'] ?></td>
                            <td class="td-amount"><?= number_format($item['subtotal']) ?> đ</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:48px; color:var(--gray-400);">
                            Không có sản phẩm nào trong đơn hàng này.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Update Status Form -->
<div class="card mt-4">
    <div class="card-header">
        <h3>Cập nhật trạng thái đơn hàng</h3>
    </div>
    <div class="card-body">
        <form id="updateStatusForm" class="form-row">
            <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id'] ?? '') ?>">
            <div class="form-group">
                <label class="form-label">Trạng thái mới</label>
                <select name="status" class="form-control">
                    <option value="PENDING" <?= ($order['status'] ?? '') === 'PENDING' ? 'selected' : '' ?>>Chờ xử lý
                    </option>
                    <option value="PROCESSING" <?= ($order['status'] ?? '') === 'PROCESSING' ? 'selected' : '' ?>>Đang xử
                        lý</option>
                    <option value="SHIPPED" <?= ($order['status'] ?? '') === 'SHIPPED' ? 'selected' : '' ?>>Đang giao hàng
                    </option>
                    <option value="SUCCESS" <?= ($order['status'] ?? '') === 'SUCCESS' ? 'selected' : '' ?>>Thành công
                    </option>
                    <option value="CANCELLED" <?= ($order['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Đã hủy
                    </option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        </form>
        <div id="statusMsg" style="margin-top:10px; font-size:13px; display:none;"></div>
    </div>
</div>

<script>
    document.getElementById('updateStatusForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        const msgEl = document.getElementById('statusMsg');
        const formData = new FormData(this);
        try {
            const res = await fetch('index.php?page=update_status', { method: 'POST', body: formData });
            const text = await res.text();
            msgEl.style.display = 'block';
            msgEl.style.color = res.ok ? 'var(--success)' : 'var(--danger)';
            msgEl.textContent = text;
        } catch (err) {
            msgEl.style.display = 'block';
            msgEl.style.color = 'var(--danger)';
            msgEl.textContent = 'Lỗi kết nối.';
        }
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>