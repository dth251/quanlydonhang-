<?php
$pageTitle = 'Đơn hàng của tôi';
require_once __DIR__ . '/partials/header.php';

$statusMap = [
    'PENDING'    => ['label' => 'Chờ xử lý',  'class' => 'badge-pending'],
    'PROCESSING' => ['label' => 'Đang xử lý', 'class' => 'badge-processing'],
    'SHIPPED'    => ['label' => 'Đang giao',  'class' => 'badge-shipped'],
    'SUCCESS'    => ['label' => 'Thành công', 'class' => 'badge-success'],
    'CANCELLED'  => ['label' => 'Đã hủy',     'class' => 'badge-cancelled'],
];
?>

<div class="shop-page-title">
    <h1>Đơn hàng của tôi</h1>
    <p>Theo dõi trạng thái tất cả đơn hàng bạn đã đặt</p>
</div>

<?php if (empty($orders)): ?>
<div class="shop-empty">
    <h3>Chưa có đơn hàng nào</h3>
    <p>Bắt đầu mua sắm và đặt đơn hàng đầu tiên của bạn!</p>
    <a href="index.php?page=shop" class="btn-go-shop">Mua sắm ngay</a>
</div>
<?php else: ?>
<div class="order-list">
    <?php foreach ($orders as $order):
        $s = $statusMap[$order['status']] ?? ['label' => $order['status'], 'class' => 'badge-pending'];
    ?>
    <div class="order-item-card">
        <div class="order-item-header">
            <div>
                <span class="order-item-id">#<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></span>
                <span class="status-badge <?= $s['class'] ?>" style="margin-left:12px;"><?= $s['label'] ?></span>
            </div>
            <span class="order-item-date"><?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></span>
        </div>
        <div class="order-item-body">
            <div class="order-item-meta">
                <div>Số lượng: <?= (int)$order['item_count'] ?> sản phẩm</div>
                <div style="margin-top:4px;">Giao đến: <?= htmlspecialchars($order['shipping_address']) ?></div>
                <?php if (!empty($order['note'])): ?>
                <div style="margin-top:4px; font-style:italic;">Ghi chú: <?= htmlspecialchars($order['note']) ?></div>
                <?php endif; ?>
            </div>
            <div class="order-item-total">
                <div style="margin-bottom: 8px; font-size: 16px; font-weight: 600; color: var(--primary);"><?= number_format($order['total_amount']) ?>đ</div>
                <a href="index.php?page=my_order_detail&id=<?= $order['id'] ?>" class="btn-secondary" style="padding: 6px 12px; font-size: 13px;">Xem chi tiết</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
