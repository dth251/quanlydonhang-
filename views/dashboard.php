<?php require_once __DIR__ . '/partials/header.php'; ?>

<!-- Stat Cards -->
<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));">
    <div class="stat-card blue">
        <div class="stat-card-label">Doanh thu hôm nay</div>
        <div class="stat-card-value"><?= number_format($todayRevenue ?? 0) ?> đ</div>
        <div class="stat-card-sub">Chỉ tính đơn Thành công</div>
    </div>
    <div class="stat-card green">
        <div class="stat-card-label">Doanh thu tháng <?= date('n') ?></div>
        <div class="stat-card-value"><?= number_format($monthRevenue ?? 0) ?> đ</div>
        <div class="stat-card-sub">Tháng hiện tại</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-card-label">Doanh thu năm <?= date('Y') ?></div>
        <div class="stat-card-value"><?= number_format($yearRevenue ?? 0) ?> đ</div>
        <div class="stat-card-sub">Toàn bộ năm <?= date('Y') ?></div>
    </div>
    <div class="stat-card red">
        <div class="stat-card-label">Đơn chờ xử lý</div>
        <div class="stat-card-value"><?= (int)($pendingCount ?? 0) ?></div>
        <div class="stat-card-sub">Cần xử lý ngay</div>
    </div>
</div>

<!-- Quick link to revenue report -->
<div style="margin-bottom:24px;">
    <a href="index.php?page=revenue" class="btn btn-outline btn-sm">
        Xem thống kê doanh thu chi tiết &rarr;
    </a>
</div>

<!-- Recent Orders Table -->
<div class="card">
    <div class="card-header">
        <h3>Đơn hàng mới nhất</h3>
        <a href="index.php?page=orders" class="btn btn-outline btn-sm">Xem tất cả</a>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Số điện thoại</th>
                    <th>Tổng tiền</th>
                    <th>Ngày tạo</th>
                    <th>Trạng thái</th>
                    <th class="td-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recentOrders)): ?>
                    <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td class="td-mono td-strong">#<?= htmlspecialchars($order['id']) ?></td>
                        <td class="td-strong"><?= htmlspecialchars($order['customer']) ?></td>
                        <td><?= htmlspecialchars($order['phone']) ?></td>
                        <td class="td-amount"><?= number_format($order['total']) ?> đ</td>
                        <td class="td-muted"><?= htmlspecialchars($order['date']) ?></td>
                        <td>
                            <?php
                            $statusMap = [
                                'SUCCESS'    => ['label' => 'Thành công',  'class' => 'badge-success'],
                                'PENDING'    => ['label' => 'Chờ xử lý',   'class' => 'badge-pending'],
                                'PROCESSING' => ['label' => 'Đang xử lý',  'class' => 'badge-process'],
                                'SHIPPED'    => ['label' => 'Đang giao',    'class' => 'badge-ship'],
                                'CANCELLED'  => ['label' => 'Đã hủy',       'class' => 'badge-cancel'],
                            ];
                            $s = $statusMap[$order['status']] ?? ['label' => $order['status'], 'class' => 'badge-pending'];
                            ?>
                            <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
                        </td>
                        <td class="td-center">
                            <a href="index.php?page=order_detail&id=<?= $order['id'] ?>" class="td-link">Chi tiết</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--gray-400);">Chưa có đơn hàng nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Top Selling Products Table -->
<div class="card mt-6">
    <div class="card-header">
        <h3>Sản phẩm bán chạy</h3>
        <a href="index.php?page=products" class="btn btn-outline btn-sm">Quản lý sản phẩm</a>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Tên sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Kho</th>
                    <th>Đã bán</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($topProducts)): ?>
                    <?php foreach ($topProducts as $p): ?>
                    <tr>
                        <td class="td-mono"><?= htmlspecialchars($p['sku']) ?></td>
                        <td class="td-strong"><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= number_format($p['price']) ?> đ</td>
                        <td><?= (int)$p['stock_quantity'] ?></td>
                        <td class="td-strong text-success"><?= (int)$p['total_sold'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="empty-row">Chưa có dữ liệu sản phẩm bán chạy.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
