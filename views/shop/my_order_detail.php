<?php
$pageTitle = 'Chi tiết đơn hàng #' . str_pad($order['id'], 4, '0', STR_PAD_LEFT);
require_once __DIR__ . '/partials/header.php';

$statusMap = [
    'PENDING'    => ['label' => 'Chờ xử lý',  'class' => 'badge-pending'],
    'PROCESSING' => ['label' => 'Đang xử lý', 'class' => 'badge-processing'],
    'SHIPPED'    => ['label' => 'Đang giao',  'class' => 'badge-shipped'],
    'SUCCESS'    => ['label' => 'Thành công', 'class' => 'badge-success'],
    'CANCELLED'  => ['label' => 'Đã hủy',     'class' => 'badge-cancelled'],
];
$s = $statusMap[$order['status']] ?? ['label' => $order['status'], 'class' => 'badge-pending'];
?>

<div class="shop-page-title">
    <h1>Chi tiết đơn hàng</h1>
    <p>Mã đơn hàng: #<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></p>
</div>

<div style="max-width: 900px; margin: 0 auto; padding: 0 24px;">
    <div style="margin-bottom: 24px;">
        <a href="index.php?page=my_orders" class="btn-secondary">← Quay lại danh sách</a>
    </div>

    <div class="checkout-layout">
        <div class="cart-card">
            <div class="cart-card-header" style="display:flex; justify-content:space-between; align-items:center;">
                <span>Thông tin giao hàng</span>
                <span class="status-badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
            </div>
            <div style="padding: 24px;">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 16px;">
                    <div>
                        <div style="font-size:13px; color:var(--gray-500); margin-bottom:4px;">Người nhận</div>
                        <div style="font-weight:600; color:var(--gray-900);"><?= htmlspecialchars($customer['full_name'] ?? '') ?></div>
                    </div>
                    <div>
                        <div style="font-size:13px; color:var(--gray-500); margin-bottom:4px;">Số điện thoại</div>
                        <div style="font-weight:500; color:var(--gray-900);"><?= htmlspecialchars($customer['phone'] ?? '') ?></div>
                    </div>
                </div>
                <div style="margin-bottom: 16px;">
                    <div style="font-size:13px; color:var(--gray-500); margin-bottom:4px;">Địa chỉ giao hàng</div>
                    <div style="color:var(--gray-900); line-height:1.5;"><?= htmlspecialchars($order['shipping_address']) ?></div>
                </div>
                <div style="margin-bottom: 16px;">
                    <div style="font-size:13px; color:var(--gray-500); margin-bottom:4px;">Ngày đặt hàng</div>
                    <div style="color:var(--gray-900);"><?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></div>
                </div>
                <?php if (!empty($order['note'])): ?>
                <div>
                    <div style="font-size:13px; color:var(--gray-500); margin-bottom:4px;">Ghi chú</div>
                    <div style="color:var(--gray-900); font-style:italic; padding:12px; background:var(--gray-50); border-radius:6px;"><?= htmlspecialchars($order['note']) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-title">Sản phẩm đã đặt</div>
            <?php foreach ($orderDetails as $item): ?>
            <div class="checkout-item" style="display:flex; justify-content:space-between; margin-bottom:12px; padding-bottom:12px; border-bottom:1px solid var(--gray-100);">
                <div style="flex:1;">
                    <div style="font-weight:500; color:var(--gray-900); margin-bottom:4px;"><?= htmlspecialchars($item['product_name']) ?></div>
                    <div style="font-size:13px; color:var(--gray-500);">Mã: <?= htmlspecialchars($item['sku']) ?></div>
                </div>
                <div style="text-align:right;">
                    <div style="font-weight:500; color:var(--gray-900); margin-bottom:4px;"><?= number_format($item['unit_price']) ?>đ</div>
                    <div style="font-size:13px; color:var(--gray-500);">SL: <?= $item['quantity'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <div style="margin-top: 16px;">
                <div class="summary-row">
                    <span>Tạm tính</span>
                    <span><?= number_format($order['total_amount'] - $order['shipping_fee']) ?>đ</span>
                </div>
                <div class="summary-row">
                    <span>Phí vận chuyển</span>
                    <span><?= number_format($order['shipping_fee']) ?>đ</span>
                </div>
                <div class="summary-row total" style="margin-top:12px; padding-top:12px; border-top:1px dashed var(--gray-200);">
                    <span>Tổng cộng</span>
                    <span style="color:var(--primary); font-size:20px;"><?= number_format($order['total_amount']) ?>đ</span>
                </div>
            </div>
        </div>

        <?php if ($order['status'] === 'SUCCESS'): ?>
        <div class="cart-card" style="grid-column: 1 / -1; margin-top: 20px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05); border-radius: 16px;">
            <div class="cart-card-header" style="background: #f8fafc; border-bottom: 1px solid var(--gray-100);">
                <span>Dịch vụ Đổi / Trả hàng</span>
            </div>
            <div style="padding: 24px;">
                <?php if (empty($returnRequest)): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 250px;">
                            <h4 style="margin: 0 0 6px 0; color: var(--gray-900); font-size: 16px; font-weight: 600;">Bạn cần đổi sản phẩm khác hoặc hoàn trả hàng?</h4>
                            <p style="margin: 0; font-size: 13px; color: var(--gray-500); line-height: 1.5;">
                                HanoiFlorist cam kết hoa tươi chất lượng cao. Nếu hoa bị lỗi héo úa dập nát do khâu vận chuyển, quý khách có thể gửi yêu cầu đổi sản phẩm mới hoặc hoàn trả hàng hoàn tiền nhanh chóng.
                            </p>
                        </div>
                        <a href="index.php?page=request_return&id=<?= $order['id'] ?>" class="btn-primary" style="padding: 12px 24px; font-weight: 600; text-decoration: none; border-radius: 8px; font-size: 14px; background: #5b5ce6; color: white; display: inline-block; transition: all 0.2s ease;">Yêu cầu Đổi / Trả</a>
                    </div>
                <?php else: ?>
                    <?php
                    $statusMapReq = [
                        'PENDING'  => ['label' => 'Chờ xử lý',  'color' => '#f59e0b', 'bg' => '#fef3c7'],
                        'APPROVED' => ['label' => 'Đã phê duyệt (Đã hoàn kho)', 'color' => '#10b981', 'bg' => '#d1fae5'],
                        'REJECTED' => ['label' => 'Đã từ chối',  'color' => '#ef4444', 'bg' => '#fee2e2'],
                    ];
                    $typeMapReq = [
                        'RETURN'   => 'Hoàn trả hàng (Hoàn tiền)',
                        'EXCHANGE' => 'Đổi sản phẩm mới',
                    ];
                    $reqS = $statusMapReq[$returnRequest['status']] ?? ['label' => $returnRequest['status'], 'color' => '#64748b', 'bg' => '#f1f5f9'];
                    ?>
                    <div style="background-color: var(--gray-50); border: 1px solid var(--gray-200); border-radius: 12px; padding: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid var(--gray-200); padding-bottom: 12px;">
                            <span style="font-weight: 700; color: var(--gray-900); font-size: 15px;">Yêu cầu đổi trả #<?= str_pad($returnRequest['id'], 4, '0', STR_PAD_LEFT) ?></span>
                            <span style="font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 20px; color: <?= $reqS['color'] ?>; background-color: <?= $reqS['bg'] ?>; border: 1px solid <?= $reqS['color'] ?>33;"><?= $reqS['label'] ?></span>
                        </div>
                        <div style="font-size: 14px; color: var(--gray-700); line-height: 1.6;">
                            <div style="margin-bottom: 6px;">Loại dịch vụ: <strong style="color: var(--gray-900);"><?= $typeMapReq[$returnRequest['type']] ?? $returnRequest['type'] ?></strong></div>
                            <div style="margin-bottom: 6px;">Lý do đổi trả: <span style="color: var(--gray-900); font-style: italic;">"<?= htmlspecialchars($returnRequest['reason']) ?>"</span></div>
                            <div style="margin-bottom: 6px;">Ngày gửi yêu cầu: <span><?= date('d/m/Y H:i', strtotime($returnRequest['created_at'])) ?></span></div>
                            <?php if (!empty($returnRequest['admin_note'])): ?>
                                <div style="margin-top: 12px; padding-top: 12px; border-top: 1px dashed var(--gray-200); color: var(--gray-800);">
                                    <strong>Phản hồi từ HanoiFlorist:</strong> <span style="color: #4b5563; font-weight: 500;"><?= htmlspecialchars($returnRequest['admin_note']) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
