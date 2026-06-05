<?php require_once __DIR__ . '/../partials/header.php'; ?>

<!-- Customer Info -->
<div class="page-header">
    <div>
        <h2>Hồ sơ Khách hàng</h2>
        <p>Thông tin và lịch sử mua hàng</p>
    </div>
</div>

<div class="card mb-4" style="margin-bottom:16px;">
    <div class="card-body" style="display:flex; gap:40px; flex-wrap:wrap;">
        <div>
            <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.6px; color:var(--gray-500); margin-bottom:4px;">Họ tên</div>
            <div style="font-size:16px; font-weight:700; color:var(--gray-900);"><?= htmlspecialchars($customerInfo['full_name'] ?? '---') ?></div>
        </div>
        <div>
            <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.6px; color:var(--gray-500); margin-bottom:4px;">Số điện thoại</div>
            <div style="font-size:16px; font-weight:700; color:var(--gray-900);"><?= htmlspecialchars($customerInfo['phone'] ?? '---') ?></div>
        </div>
        <div>
            <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.6px; color:var(--gray-500); margin-bottom:4px;">Địa chỉ</div>
            <div style="font-size:14px; color:var(--gray-700);"><?= htmlspecialchars($customerInfo['address'] ?? '---') ?></div>
        </div>
        <div>
            <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.6px; color:var(--gray-500); margin-bottom:4px;">Tổng đơn hàng</div>
            <div style="font-size:16px; font-weight:700; color:var(--primary);"><?= count($historyOrders ?? []) ?></div>
        </div>
    </div>
</div>

<!-- Purchase History -->
<div class="card">
    <div class="card-header">
        <h3>Lịch sử mua hàng</h3>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Phí vận chuyển</th>
                    <th>Giảm giá</th>
                    <th>Tổng thanh toán</th>
                    <th>Trạng thái</th>
                    <th class="td-center">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($historyOrders)): ?>
                    <?php foreach ($historyOrders as $order): ?>
                    <?php
                    $statusMap = [
                        'SUCCESS'    => ['label' => 'Thành công', 'class' => 'badge-success'],
                        'PENDING'    => ['label' => 'Chờ xử lý',  'class' => 'badge-pending'],
                        'PROCESSING' => ['label' => 'Đang xử lý', 'class' => 'badge-process'],
                        'SHIPPED'    => ['label' => 'Đang giao',  'class' => 'badge-ship'],
                        'CANCELLED'  => ['label' => 'Đã hủy',     'class' => 'badge-cancel'],
                    ];
                    $s = $statusMap[$order['status']] ?? ['label' => $order['status'], 'class' => 'badge-pending'];
                    ?>
                    <tr>
                        <td class="td-mono td-strong">#<?= htmlspecialchars($order['id']) ?></td>
                        <td class="td-muted"><?= htmlspecialchars($order['order_date']) ?></td>
                        <td><?= number_format($order['shipping_fee'] ?? 0) ?> đ</td>
                        <td><?= number_format($order['discount_amount'] ?? 0) ?> đ</td>
                        <td class="td-amount"><?= number_format($order['total_amount']) ?> đ</td>
                        <td><span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span></td>
                        <td class="td-center">
                            <a href="index.php?page=order_detail&id=<?= $order['id'] ?>" class="td-link">Xem</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:48px; color:var(--gray-400);">Khách hàng chưa có đơn hàng nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
