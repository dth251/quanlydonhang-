<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="page-header">
    <div>
        <h2>Quản lý Đổi trả hàng</h2>
        <p>Danh sách các yêu cầu hoàn trả hoặc đổi hàng mới trong hệ thống</p>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card mb-4" style="margin-bottom:16px;">
    <div class="card-body">
        <form method="GET" action="index.php" class="form-row" style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
            <input type="hidden" name="page" value="admin_returns">
            
            <div class="form-group" style="flex: 2; min-width: 250px; margin-bottom: 0;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-weight: 500;">Tìm kiếm</label>
                <input type="text" name="search" class="form-control"
                    placeholder="Tìm theo mã yêu cầu, tên khách, SĐT..."
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>

            <div class="form-group" style="flex: 1; min-width: 150px; margin-bottom: 0;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-weight: 500;">Trạng thái</label>
                <select name="status" class="form-control" style="width: 100%;">
                    <option value="">-- Tất cả --</option>
                    <option value="PENDING" <?= ($_GET['status'] ?? '') === 'PENDING' ? 'selected' : '' ?>>Chờ xử lý</option>
                    <option value="APPROVED" <?= ($_GET['status'] ?? '') === 'APPROVED' ? 'selected' : '' ?>>Đã phê duyệt</option>
                    <option value="REJECTED" <?= ($_GET['status'] ?? '') === 'REJECTED' ? 'selected' : '' ?>>Đã từ chối</option>
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" style="height: 40px;">Lọc kết quả</button>
                <?php if (!empty($_GET['search']) || !empty($_GET['status'])): ?>
                    <a href="index.php?page=admin_returns" class="btn btn-outline" style="height: 40px; display: flex; align-items: center; justify-content: center; padding: 0 16px; text-decoration: none;">Xóa bộ lọc</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Table Card -->
<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 90px;">Mã Đổi/Trả</th>
                    <th>Khách hàng</th>
                    <th>Số điện thoại</th>
                    <th style="width: 90px;">Đơn gốc</th>
                    <th>Loại dịch vụ</th>
                    <th>Ngày yêu cầu</th>
                    <th>Trạng thái</th>
                    <th class="td-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($requests)): ?>
                    <?php foreach ($requests as $req): ?>
                        <?php
                        $statusMap = [
                            'PENDING'  => ['label' => 'Chờ xử lý',  'class' => 'badge-pending'],
                            'APPROVED' => ['label' => 'Đã phê duyệt', 'class' => 'badge-success'],
                            'REJECTED' => ['label' => 'Đã từ chối',  'class' => 'badge-cancel'],
                        ];
                        $s = $statusMap[$req['status']] ?? ['label' => $req['status'], 'class' => 'badge-pending'];

                        $typeMap = [
                            'RETURN'   => ['label' => 'Hoàn trả', 'class' => 'badge-return'],
                            'EXCHANGE' => ['label' => 'Đổi hàng', 'class' => 'badge-exchange'],
                        ];
                        $t = $typeMap[$req['type']] ?? ['label' => $req['type'], 'class' => ''];
                        ?>
                        <tr>
                            <td class="td-mono td-strong">#REQ<?= str_pad($req['id'], 4, '0', STR_PAD_LEFT) ?></td>
                            <td class="td-strong"><?= htmlspecialchars($req['customer_name']) ?></td>
                            <td><?= htmlspecialchars($req['phone']) ?></td>
                            <td class="td-mono td-strong">
                                <a href="index.php?page=order_detail&id=<?= $req['order_id'] ?>" style="color: var(--primary); text-decoration: none;">#<?= $req['order_id'] ?></a>
                            </td>
                            <td>
                                <span class="badge-type <?= $t['class'] ?>"><?= $t['label'] ?></span>
                            </td>
                            <td class="td-muted"><?= date('d/m/Y H:i', strtotime($req['created_at'])) ?></td>
                            <td><span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span></td>
                            <td class="td-center">
                                <a href="index.php?page=admin_return_detail&id=<?= $req['id'] ?>" class="td-link">Xử lý</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:48px; color:var(--gray-400);">
                            Không tìm thấy yêu cầu đổi trả nào phù hợp.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    /* Styling badges loại dịch vụ đổi trả */
    .badge-type {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 6px;
        letter-spacing: 0.2px;
        display: inline-block;
    }
    .badge-return {
        color: #2563eb;
        background-color: #dbeafe;
    }
    .badge-exchange {
        color: #7c3aed;
        background-color: #ede9fe;
    }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
