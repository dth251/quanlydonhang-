<?php require_once __DIR__ . '/../partials/header.php'; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h2><?= isset($product['id']) ? 'Chỉnh sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h2>
        <p><?= isset($product['id']) ? 'Cập nhật thông tin sản phẩm «' . htmlspecialchars($product['name']) . '»' : 'Điền thông tin để thêm sản phẩm hoa mới vào danh mục' ?></p>
    </div>
    <a href="index.php?page=products" class="btn btn-outline">← Quay lại danh sách</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-error show mb-4" style="display:block;">
    <strong>Có lỗi xảy ra:</strong>
    <ul style="margin-top:6px;padding-left:20px;">
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3>Thông tin sản phẩm</h3>
    </div>
    <div class="card-body">
        <form method="POST"
              action="index.php?page=<?= isset($product['id']) ? 'product_update' : 'product_store' ?>"
              enctype="multipart/form-data">
            <?php if (isset($product['id'])): ?>
                <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
            <?php endif; ?>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <!-- SKU -->
                <div class="form-group">
                    <label class="form-label">Mã SKU <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="sku" class="form-control"
                           placeholder="VD: HOA001"
                           value="<?= htmlspecialchars($product['sku'] ?? '') ?>"
                           required>
                    <span class="text-sm text-muted" style="display:block;margin-top:4px;">Mã định danh duy nhất cho sản phẩm</span>
                </div>

                <!-- Tên sản phẩm -->
                <div class="form-group">
                    <label class="form-label">Tên sản phẩm <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="name" class="form-control"
                           placeholder="VD: Hoa Hồng Đỏ Cao Cấp"
                           value="<?= htmlspecialchars($product['name'] ?? '') ?>"
                           required>
                </div>

                <!-- Giá bán -->
                <div class="form-group">
                    <label class="form-label">Giá bán (VNĐ) <span style="color:var(--danger);">*</span></label>
                    <input type="number" name="price" class="form-control"
                           placeholder="VD: 150000"
                           min="0" step="1000"
                           value="<?= htmlspecialchars($product['price'] ?? '') ?>"
                           required>
                </div>

                <!-- Tồn kho -->
                <div class="form-group">
                    <label class="form-label">Số lượng tồn kho <span style="color:var(--danger);">*</span></label>
                    <input type="number" name="stock_quantity" class="form-control"
                           placeholder="VD: 50"
                           min="0"
                           value="<?= htmlspecialchars($product['stock_quantity'] ?? 0) ?>"
                           required>
                </div>
            </div>

            <!-- Mô tả -->
            <div class="form-group">
                <label class="form-label">Mô tả sản phẩm</label>
                <textarea name="description" class="form-control" rows="4"
                          placeholder="Mô tả chi tiết về sản phẩm hoa..."
                          style="resize:vertical;"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>

            <!-- Upload ảnh -->
            <div class="form-group">
                <label class="form-label">Ảnh sản phẩm</label>
                <input type="file" name="image" class="form-control" accept="image/*"
                       id="imageInput" onchange="previewImage(event)">
                <span class="text-sm text-muted" style="display:block;margin-top:4px;">Chấp nhận: JPG, PNG, GIF, WEBP. Tối đa 5MB.</span>

                <!-- Preview -->
                <div id="imagePreview" style="margin-top:12px;display:<?= !empty($product['image_url']) ? 'block' : 'none' ?>;">
                    <img id="previewImg"
                         src="<?= htmlspecialchars($product['image_url'] ?? '') ?>"
                         alt="Preview"
                         style="max-width:200px;max-height:200px;object-fit:cover;border-radius:10px;border:2px solid var(--gray-200);">
                </div>
            </div>

            <!-- Trạng thái -->
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1"
                           <?= (!isset($product['is_active']) || $product['is_active'] == 1) ? 'checked' : '' ?>
                           style="width:16px;height:16px;cursor:pointer;">
                    <span class="form-label" style="margin:0;">Hiển thị sản phẩm (đang bán)</span>
                </label>
            </div>

            <!-- Actions -->
            <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:16px;border-top:1px solid var(--gray-100);">
                <a href="index.php?page=products" class="btn btn-outline">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary">
                    <?= isset($product['id']) ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('imagePreview').style.display = 'block';
    };
    reader.readAsDataURL(file);
}
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
