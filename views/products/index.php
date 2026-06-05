<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="page-header">
    <div class="page-header-left">
        <h2>Quản lý Sản phẩm Hoa</h2>
        <p>Thêm, chỉnh sửa và quản lý danh mục sản phẩm hoa của cửa hàng</p>
    </div>
    <a href="index.php?page=product_create" class="btn btn-primary">
        Thêm sản phẩm mới
    </a>
</div>

<?php if (!empty($flash)): ?>
<div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'warning' ? 'warning' : 'error') ?> show mb-4">
    <?= htmlspecialchars($flash['msg']) ?>
</div>
<?php endif; ?>

<!-- Filter bar -->
<div class="card mb-4" style="padding: 16px 20px;">
    <form method="GET" action="index.php" class="form-row" style="align-items:flex-end; gap:12px;">
        <input type="hidden" name="page" value="products">
        <div class="form-group" style="flex:1; margin:0;">
            <label class="form-label">Tìm kiếm sản phẩm</label>
            <div class="search-input-wrap">
                <input type="text" name="search" class="form-control" placeholder="Nhập tên hoặc SKU..." value="<?= htmlspecialchars($search) ?>" style="padding-left:12px;">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        <?php if ($search): ?>
            <a href="index.php?page=products" class="btn btn-outline">Xóa bộ lọc</a>
        <?php endif; ?>
    </form>
</div>

<!-- Products table -->
<div class="card">
    <div class="card-header">
        <h3>Danh sách sản phẩm <span class="badge badge-info" style="margin-left:8px;"><?= $total ?> sản phẩm</span></h3>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>SKU</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th class="td-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td style="width:60px;">
                            <?php if (!empty($p['image_url'])): ?>
                                <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
                                     style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--gray-200);">
                            <?php else: ?>
                            <div style="width:48px;height:48px;background:var(--gray-100);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;color:var(--gray-400);">—</div>
                            <?php endif; ?>
                        </td>
                        <td class="td-mono"><?= htmlspecialchars($p['sku']) ?></td>
                        <td class="td-strong"><?= htmlspecialchars($p['name']) ?></td>
                        <td class="td-amount"><?= number_format($p['price']) ?> đ</td>
                        <td>
                        <?php if ((int)$p['stock_quantity'] <= 5): ?>
                                <span style="color:var(--danger);font-weight:600;"><?= (int)$p['stock_quantity'] ?></span>
                            <?php else: ?>
                                <?= (int)$p['stock_quantity'] ?>
                            <?php endif; ?>
                        </td>
                        <?php
                            $isActive = isset($p['is_active']) ? (int)$p['is_active'] : 1;
                        ?>
                        <td>
                            <form method="POST" action="index.php?page=product_toggle_status" style="display:inline;">
                                <input type="hidden" name="id"     value="<?= $p['id'] ?>">
                                <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                                <input type="hidden" name="p"      value="<?= $page ?>">
                                <button type="submit"
                                        class="badge <?= $isActive === 1 ? 'badge-success' : 'badge-cancel' ?>"
                                        style="border:none; cursor:pointer; font-size:11px; font-weight:600;
                                               padding:4px 10px; border-radius:20px; letter-spacing:0.2px;
                                               transition:opacity .15s;"
                                        title="Nhấn để <?= $isActive === 1 ? 'ẩn' : 'hiện lại' ?> sản phẩm">
                                    <?= $isActive === 1 ? 'Đang bán' : 'Đã ẩn' ?>
                                </button>
                            </form>
                        </td>
                        <td class="td-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="index.php?page=product_edit&id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Sửa</a>
                                <form method="POST" action="index.php?page=product_delete" style="display:inline;"
                                      onsubmit="return confirm('Bạn chắc chắn muốn xóa sản phẩm &laquo;<?= addslashes($p['name']) ?>&raquo;?')">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty-row" style="text-align:center;padding:48px;color:var(--gray-400);">
                            Chưa có sản phẩm nào. <a href="index.php?page=product_create" style="color:var(--primary);">Thêm sản phẩm đầu tiên</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div style="padding:16px 20px;display:flex;justify-content:center;gap:6px;border-top:1px solid var(--gray-100);">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="index.php?page=products&p=<?= $i ?>&search=<?= urlencode($search) ?>"
               class="btn btn-sm <?= $i === $page ? 'btn-primary' : 'btn-outline' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
