<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="page-header">
    <div>
        <h2>Danh sách Khách hàng</h2>
        <p>Quản lý và tra cứu thông tin khách hàng trong hệ thống</p>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ và tên</th>
                    <th>Số điện thoại</th>
                    <th>Ngày đăng ký</th>
                    <th>Đơn thành công</th>
                    <th>Tổng chi tiêu</th>
                    <th class="td-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $c): ?>
                    <tr>
                        <td class="td-mono td-muted">#<?= $c['id'] ?></td>
                        <td class="td-strong"><?= htmlspecialchars($c['full_name']) ?></td>
                        <td><?= htmlspecialchars($c['phone']) ?></td>
                        <td class="td-muted"><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                        <td class="td-center"><span class="badge badge-success"><?= $c['total_orders'] ?></span></td>
                        <td class="td-amount"><?= number_format($c['total_spent'] ?? 0) ?> đ</td>
                        <td class="td-center">
                            <a href="index.php?page=customer_history&id=<?= $c['id'] ?>" class="btn btn-outline btn-sm">Xem lịch sử</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty-row">Chưa có khách hàng nào trong hệ thống.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
