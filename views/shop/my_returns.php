<?php
$pageTitle = 'Lịch sử đổi trả hàng';
require_once __DIR__ . '/partials/header.php';

$statusMap = [
    'PENDING'  => ['label' => 'Chờ xử lý',  'class' => 'badge-pending',  'color' => '#f59e0b', 'bg' => '#fef3c7'],
    'APPROVED' => ['label' => 'Đã phê duyệt', 'class' => 'badge-success',  'color' => '#10b981', 'bg' => '#d1fae5'],
    'REJECTED' => ['label' => 'Đã từ chối',  'class' => 'badge-cancelled','color' => '#ef4444', 'bg' => '#fee2e2'],
];

$typeMap = [
    'RETURN'   => ['label' => 'Hoàn trả hàng',  'color' => '#3b82f6', 'bg' => '#dbeafe'],
    'EXCHANGE' => ['label' => 'Đổi hàng mới',   'color' => '#8b5cf6', 'bg' => '#ede9fe'],
];
?>

<div class="shop-page-title">
    <h1>Yêu cầu Đổi / Trả hàng của tôi</h1>
    <p>Theo dõi tiến độ xử lý và lịch sử các yêu cầu đổi trả hàng</p>
</div>

<?php if (empty($requests)): ?>
<div class="shop-empty">
    <div style="font-size: 48px; margin-bottom: 16px; color: var(--gray-400);"></div>
    <h3>Chưa có yêu cầu đổi trả nào</h3>
    <p>Chỉ những đơn hàng ở trạng thái <strong>Thành công</strong> mới có thể tạo yêu cầu đổi trả.</p>
    <a href="index.php?page=my_orders" class="btn-go-shop" style="margin-top: 12px; display: inline-block;">Xem đơn hàng của tôi</a>
</div>
<?php else: ?>
<div class="order-list" style="max-width: 900px; margin: 0 auto; padding: 0 24px 48px;">
    <?php foreach ($requests as $req):
        $s = $statusMap[$req['status']] ?? ['label' => $req['status'], 'color' => '#64748b', 'bg' => '#f1f5f9'];
        $t = $typeMap[$req['type']] ?? ['label' => $req['type'], 'color' => '#64748b', 'bg' => '#f1f5f9'];
    ?>
    <div class="order-item-card" style="border: 1px solid var(--gray-200); border-radius: 16px; padding: 24px; margin-bottom: 20px; background: white; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05); transition: transform 0.2s ease;">
        <div class="order-item-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--gray-100); padding-bottom: 16px; margin-bottom: 16px;">
            <div>
                <span style="font-weight: 700; color: var(--gray-900); font-size: 16px;">Yêu cầu #<?= str_pad($req['id'], 4, '0', STR_PAD_LEFT) ?></span>
                <span style="margin-left: 12px; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 20px; color: <?= $t['color'] ?>; background-color: <?= $t['bg'] ?>;"><?= $t['label'] ?></span>
            </div>
            <span style="font-size: 13px; color: var(--gray-500);"><?= date('d/m/Y H:i', strtotime($req['created_at'])) ?></span>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: 16px;">
            <!-- Chi tiết đơn hàng -->
            <div style="font-size: 14px; color: var(--gray-700);">
                <div style="margin-bottom: 8px;">
                    Đơn hàng gốc: <a href="index.php?page=my_order_detail&id=<?= $req['order_id'] ?>" style="font-weight: 600; color: #5b5ce6; text-decoration: none;">#<?= str_pad($req['order_id'], 4, '0', STR_PAD_LEFT) ?></a>
                </div>
                <div style="margin-bottom: 8px;">
                    Số lượng loại hoa đổi trả: <strong><?= $req['item_count'] ?> sản phẩm</strong>
                </div>
                <div>
                    Lý do gửi yêu cầu: <span style="color: var(--gray-900); font-style: italic;">"<?= htmlspecialchars($req['reason']) ?>"</span>
                </div>
            </div>

            <!-- Ghi chú phản hồi từ Admin -->
            <?php if (!empty($req['admin_note'])): ?>
            <div style="background-color: var(--gray-50); border-left: 4px solid #5b5ce6; padding: 12px 16px; border-radius: 4px; font-size: 13px;">
                <strong style="color: var(--gray-800); display: block; margin-bottom: 4px;">Phản hồi từ HanoiFlorist:</strong>
                <span style="color: var(--gray-600);"><?= htmlspecialchars($req['admin_note']) ?></span>
            </div>
            <?php endif; ?>

            <!-- Trạng thái xử lý và Actions -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--gray-100); padding-top: 16px; margin-top: 8px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 13px; color: var(--gray-500);">Trạng thái xử lý:</span>
                    <span style="font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 20px; color: <?= $s['color'] ?>; background-color: <?= $s['bg'] ?>; border: 1px solid <?= $s['color'] ?>33;"><?= $s['label'] ?></span>
                </div>
                <div>
                    <!-- Link xem chi tiết đơn hàng hoặc yêu cầu đổi trả -->
                    <a href="index.php?page=my_order_detail&id=<?= $req['order_id'] ?>" class="btn-secondary" style="padding: 6px 14px; font-size: 13px; border-radius: 8px;">Xem đơn hàng gốc</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
