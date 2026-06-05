<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="page-header">
    <div>
        <h2>Quản lý Đơn hàng</h2>
        <p>Danh sách tất cả đơn hàng trong hệ thống</p>
    </div>
</div>

<!-- Search -->
<div class="card mb-4" style="margin-bottom:16px;">
    <div class="card-body">
        <form method="GET" action="index.php" class="form-row">
            <input type="hidden" name="page" value="orders">
            <div class="form-group" style="flex:1; margin-bottom:0;">
                <input type="text" name="search" class="form-control"
                    placeholder="Tìm theo mã đơn, tên, số điện thoại..."
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <?php if (!empty($_GET['search'])): ?>
                <a href="index.php?page=orders" class="btn btn-outline">Xóa bộ lọc</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Số điện thoại</th>
                    <th>Tổng tiền</th>
                    <th>Ngày đặt</th>
                    <th>Trạng thái</th>
                    <th class="td-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $statusMap = [
                            'SUCCESS' => ['label' => 'Thành công', 'class' => 'badge-success'],
                            'PENDING' => ['label' => 'Chờ xử lý', 'class' => 'badge-pending'],
                            'PROCESSING' => ['label' => 'Đang xử lý', 'class' => 'badge-process'],
                            'SHIPPED' => ['label' => 'Đang giao', 'class' => 'badge-ship'],
                            'CANCELLED' => ['label' => 'Đã hủy', 'class' => 'badge-cancel'],
                        ];
                        $s = $statusMap[$order['status']] ?? ['label' => $order['status'], 'class' => 'badge-pending'];
                        ?>
                        <tr>
                            <td class="td-mono td-strong">#<?= htmlspecialchars($order['id']) ?></td>
                            <td class="td-strong"><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td><?= htmlspecialchars($order['phone']) ?></td>
                            <td class="td-amount"><?= number_format($order['total_amount']) ?> đ</td>
                            <td class="td-muted"><?= htmlspecialchars($order['order_date']) ?></td>
                            <td><span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span></td>
                            <td class="td-center">
                                <a href="index.php?page=order_detail&id=<?= $order['id'] ?>" class="td-link">Chi tiết</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:48px; color:var(--gray-400);">
                            <?= !empty($_GET['search']) ? 'Không tìm thấy đơn hàng phù hợp.' : 'Chưa có đơn hàng nào trong hệ thống.' ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>