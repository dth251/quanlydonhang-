<?php require_once __DIR__ . '/../partials/header.php'; ?>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="index.php?page=admin_returns">Đổi trả hàng</a>
    <span class="breadcrumb-sep">/</span>
    <span>Chi tiết #REQ<?= str_pad($request['id'], 4, '0', STR_PAD_LEFT) ?></span>
</div>

<!-- Info Grid -->
<div class="info-grid">
    <!-- Cột 1: Thông tin khách hàng & Yêu cầu -->
    <div class="info-card">
        <h4>Thông tin khách hàng & Yêu cầu</h4>
        <div class="info-row">
            <span>Họ tên</span>
            <span><?= htmlspecialchars($request['customer_name'] ?? '---') ?></span>
        </div>
        <div class="info-row">
            <span>Số điện thoại</span>
            <span><?= htmlspecialchars($request['phone'] ?? '---') ?></span>
        </div>
        <div class="info-row">
            <span>Địa chỉ giao hàng</span>
            <span><?= htmlspecialchars($request['customer_address'] ?? '---') ?></span>
        </div>
        <div class="info-row">
            <span>Đơn hàng gốc</span>
            <span class="td-mono td-strong">
                <a href="index.php?page=order_detail&id=<?= $request['order_id'] ?>" style="color: var(--primary); text-decoration: none;">#<?= $request['order_id'] ?></a>
            </span>
        </div>
        <div class="info-row">
            <span>Loại yêu cầu</span>
            <span>
                <?php if ($request['type'] === 'RETURN'): ?>
                    <strong style="color: #2563eb;">Hoàn trả hàng (Hoàn tiền)</strong>
                <?php else: ?>
                    <strong style="color: #7c3aed;">Đổi sản phẩm mới</strong>
                <?php endif; ?>
            </span>
        </div>
        <div class="info-row" style="flex-direction: column; align-items: flex-start; gap: 4px; border-bottom: none;">
            <span style="font-weight: 500; color: var(--gray-500);">Lý do đổi trả của khách</span>
            <div style="font-style: italic; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: 6px; padding: 12px; width: 100%; box-sizing: border-box; line-height: 1.5; color: var(--gray-800);">
                "<?= htmlspecialchars($request['reason']) ?>"
            </div>
        </div>
    </div>

    <!-- Cột 2: Trạng thái & Xử lý yêu cầu -->
    <div class="info-card green">
        <h4>Trạng thái & Xử lý</h4>
        <div class="info-row">
            <span>Ngày yêu cầu</span>
            <span><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></span>
        </div>
        <div class="info-row">
            <span>Trạng thái hiện tại</span>
            <span>
                <?php
                $statusMap = [
                    'PENDING'  => ['label' => 'Chờ xử lý',  'class' => 'badge-pending'],
                    'APPROVED' => ['label' => 'Đã phê duyệt (Đã hoàn kho)', 'class' => 'badge-success'],
                    'REJECTED' => ['label' => 'Đã từ chối',  'class' => 'badge-cancel'],
                ];
                $s = $statusMap[$request['status'] ?? ''] ?? ['label' => ($request['status'] ?? 'N/A'), 'class' => 'badge-pending'];
                ?>
                <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
            </span>
        </div>

        <?php if ($request['status'] === 'PENDING'): ?>
            <!-- Form Xử lý cho Admin -->
            <form id="updateReturnStatusForm" style="margin-top: 16px; display: flex; flex-direction: column; gap: 12px;">
                <input type="hidden" name="return_id" value="<?= $request['id'] ?>">
                
                <div>
                    <label class="form-label" style="display: block; margin-bottom: 6px; font-weight: 500;">Ghi chú phản hồi cho khách</label>
                    <textarea name="admin_note" class="form-control" rows="3" placeholder="Nhập ghi chú phản hồi, lý do duyệt hoặc từ chối..." style="width: 100%; box-sizing: border-box; resize: vertical;" required></textarea>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 4px;">
                    <button type="button" class="btn btn-primary" onclick="submitStatus('APPROVED')" style="flex: 1; background-color: var(--success); border-color: var(--success);">Phê duyệt & Hoàn kho</button>
                    <button type="button" class="btn btn-outline" onclick="submitStatus('REJECTED')" style="flex: 1; color: var(--danger); border-color: var(--danger); background: none;">Từ chối yêu cầu</button>
                </div>
            </form>
            <div id="statusMsg" style="margin-top:10px; font-size:13px; display:none; padding: 10px; border-radius: 6px;"></div>
        <?php else: ?>
            <!-- Đã xử lý rồi thì chỉ hiển thị ghi chú phản hồi -->
            <div style="margin-top: 16px;">
                <span style="font-weight: 500; color: var(--gray-500); display: block; margin-bottom: 6px;">Ghi chú phản hồi của shop</span>
                <div style="background: white; border: 1px solid var(--gray-200); border-radius: 6px; padding: 12px; line-height: 1.5; color: var(--gray-700);">
                    <?= !empty($request['admin_note']) ? htmlspecialchars($request['admin_note']) : '<span style="color:var(--gray-400);">Không có ghi chú nào.</span>' ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Returned Products Table -->
<div class="card mt-4">
    <div class="card-header">
        <h3>Danh sách sản phẩm yêu cầu đổi/trả</h3>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:50px;">STT</th>
                    <th>Mã SP (SKU)</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá mua lúc đặt</th>
                    <th>Số lượng yêu cầu đổi trả</th>
                    <th>Thành tiền quy đổi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($requestItems)): ?>
                    <?php $stt = 1; $totalRefund = 0;
                    foreach ($requestItems as $item): 
                        $itemSubtotal = $item['purchase_price'] * $item['quantity'];
                        $totalRefund += $itemSubtotal;
                    ?>
                        <tr>
                            <td class="td-muted"><?= $stt++ ?></td>
                            <td class="td-mono"><?= htmlspecialchars($item['sku']) ?></td>
                            <td class="td-strong"><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= number_format($item['purchase_price']) ?> đ</td>
                            <td style="font-weight: 600; color: var(--gray-900);"><?= (int) $item['quantity'] ?></td>
                            <td class="td-amount"><?= number_format($itemSubtotal) ?> đ</td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background: var(--gray-50); font-weight: 700;">
                        <td colspan="4" style="text-align: right; padding: 16px;">Tổng tiền ước tính:</td>
                        <td colspan="2" class="td-amount" style="color: var(--primary); font-size: 16px; padding: 16px;"><?= number_format($totalRefund) ?> đ</td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:48px; color:var(--gray-400);">
                            Không có sản phẩm nào trong yêu cầu này.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($request['status'] === 'PENDING'): ?>
<script>
    async function submitStatus(status) {
        const form = document.getElementById('updateReturnStatusForm');
        const msgEl = document.getElementById('statusMsg');
        
        const noteInput = form.querySelector('textarea[name="admin_note"]');
        if (!noteInput.value.trim()) {
            msgEl.style.display = 'block';
            msgEl.style.backgroundColor = '#fee2e2';
            msgEl.style.color = '#b91c1c';
            msgEl.style.border = '1px solid #fecaca';
            msgEl.textContent = 'Vui lòng nhập ghi chú phản hồi cho khách.';
            noteInput.focus();
            return;
        }

        const formData = new FormData(form);
        formData.append('status', status);

        try {
            msgEl.style.display = 'block';
            msgEl.style.backgroundColor = '#f1f5f9';
            msgEl.style.color = '#475569';
            msgEl.style.border = '1px solid #e2e8f0';
            msgEl.textContent = 'Đang xử lý yêu cầu...';

            const res = await fetch('index.php?page=admin_update_return_status', {
                method: 'POST',
                body: formData
            });
            const text = await res.text();

            if (res.ok) {
                msgEl.style.backgroundColor = '#d1fae5';
                msgEl.style.color = '#065f46';
                msgEl.style.border = '1px solid #a7f3d0';
                msgEl.textContent = 'Thành công! Đang tải lại trang...';
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                msgEl.style.backgroundColor = '#fee2e2';
                msgEl.style.color = '#b91c1c';
                msgEl.style.border = '1px solid #fecaca';
                msgEl.textContent = text || 'Có lỗi xảy ra khi cập nhật.';
            }
        } catch (err) {
            console.error(err);
            msgEl.style.backgroundColor = '#fee2e2';
            msgEl.style.color = '#b91c1c';
            msgEl.style.border = '1px solid #fecaca';
            msgEl.textContent = 'Lỗi kết nối mạng.';
        }
    }
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
