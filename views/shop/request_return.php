<?php
$pageTitle = 'Yêu cầu Đổi / Trả hàng #' . str_pad($order['id'], 4, '0', STR_PAD_LEFT);
require_once __DIR__ . '/partials/header.php';
?>

<div class="shop-page-title">
    <h1>Yêu cầu Đổi / Trả hàng</h1>
    <p>Đơn hàng #<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?> &mdash; Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></p>
</div>

<div style="max-width: 900px; margin: 0 auto; padding: 0 24px 48px;">
    <div style="margin-bottom: 24px;">
        <a href="index.php?page=my_order_detail&id=<?= $order['id'] ?>" class="btn-secondary">← Quay lại chi tiết đơn hàng</a>
    </div>

    <form id="returnRequestForm" style="display: grid; grid-template-columns: 1fr; gap: 24px;">
        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">

        <!-- Chọn sản phẩm hoàn trả -->
        <div class="cart-card" style="overflow: hidden;">
            <div class="cart-card-header">
                <span>1. Chọn sản phẩm và số lượng muốn đổi/trả</span>
            </div>
            <div style="padding: 24px;">
                <p style="font-size: 14px; color: var(--gray-500); margin-bottom: 20px;">
                    Tích chọn sản phẩm bạn muốn đổi hoặc hoàn trả, sau đó điều chỉnh số lượng tương ứng.
                </p>

                <div class="return-items-list" style="display: flex; flex-col; gap: 16px;">
                    <?php foreach ($orderDetails as $item): ?>
                        <div class="return-item-row" style="display: flex; align-items: center; justify-content: space-between; padding: 16px; border: 1px solid var(--gray-200); border-radius: 12px; gap: 16px; transition: all 0.2s ease;">
                            <!-- Checkbox -->
                            <div style="display: flex; align-items: center; gap: 16px; flex: 1;">
                                <label class="checkbox-container" style="display: flex; align-items: center; cursor: pointer; position: relative; padding-left: 30px; user-select: none;">
                                    <input type="checkbox" name="selected_items[]" value="<?= $item['product_id'] ?>" class="item-checkbox" style="position: absolute; opacity: 0; cursor: pointer; height: 0; width: 0;">
                                    <span class="checkmark" style="position: absolute; top: 50%; transform: translateY(-50%); left: 0; height: 20px; width: 20px; background-color: #f1f5f9; border: 2px solid #cbd5e1; border-radius: 6px; transition: all 0.2s ease;"></span>
                                    
                                    <div>
                                        <div style="font-weight: 600; color: var(--gray-900); font-size: 15px;"><?= htmlspecialchars($item['product_name']) ?></div>
                                        <div style="font-size: 13px; color: var(--gray-500); margin-top: 2px;">Mã: <?= htmlspecialchars($item['sku']) ?> &mdash; Đã mua: <strong><?= $item['quantity'] ?></strong></div>
                                    </div>
                                </label>
                            </div>

                            <!-- Nhập số lượng đổi trả -->
                            <div class="qty-control-wrapper" style="display: flex; align-items: center; gap: 12px; opacity: 0.5; pointer-events: none; transition: opacity 0.2s ease;">
                                <span style="font-size: 13px; color: var(--gray-500);">Số lượng trả:</span>
                                <input type="number" name="quantities[<?= $item['product_id'] ?>]" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['quantity'] ?>" class="form-control qty-input" style="width: 80px; text-align: center; padding: 8px 12px; border-radius: 8px; border: 1px solid var(--gray-300);">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Phương thức và lý do -->
        <div class="cart-card">
            <div class="cart-card-header">
                <span>2. Chọn phương thức & lý do</span>
            </div>
            <div style="padding: 24px; display: flex; flex-direction: column; gap: 20px;">
                <!-- Loại đổi trả -->
                <div>
                    <label class="form-label" style="font-weight: 600; color: var(--gray-800); display: block; margin-bottom: 8px;">Bạn muốn Đổi hàng hay Trả hàng hoàn tiền?</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <label class="type-radio-card" style="border: 2px solid var(--gray-200); border-radius: 12px; padding: 16px; display: flex; align-items: flex-start; gap: 12px; cursor: pointer; transition: all 0.2s ease;">
                            <input type="radio" name="type" value="RETURN" checked style="margin-top: 4px;">
                            <div>
                                <strong style="display: block; color: var(--gray-900);">Hoàn trả hàng (Hoàn tiền)</strong>
                                <span style="font-size: 13px; color: var(--gray-500); line-height: 1.4;">Bạn trả lại sản phẩm đã nhận và cửa hàng sẽ hoàn trả lại tiền thanh toán cho bạn.</span>
                            </div>
                        </label>
                        <label class="type-radio-card" style="border: 2px solid var(--gray-200); border-radius: 12px; padding: 16px; display: flex; align-items: flex-start; gap: 12px; cursor: pointer; transition: all 0.2s ease;">
                            <input type="radio" name="type" value="EXCHANGE" style="margin-top: 4px;">
                            <div>
                                <strong style="display: block; color: var(--gray-900);">Đổi sản phẩm mới</strong>
                                <span style="font-size: 13px; color: var(--gray-500); line-height: 1.4;">Đổi sản phẩm này lấy sản phẩm hoa tươi mới do bị dập nát, héo hoặc lỗi vận chuyển.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Lý do -->
                <div>
                    <label class="form-label" style="font-weight: 600; color: var(--gray-800); display: block; margin-bottom: 8px;">Lý do đổi trả chi tiết</label>
                    <textarea name="reason" rows="4" class="form-control" placeholder="Vui lòng cung cấp lý do chi tiết (ví dụ: hoa bị héo úa, dập nát khi nhận, sai mẫu so với đặt hàng,...)" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--gray-300); font-family: inherit; resize: vertical;" required></textarea>
                </div>
            </div>
        </div>

        <!-- Thông báo lỗi/thành công -->
        <div id="formMessage" style="display: none; padding: 16px; border-radius: 8px; font-weight: 500;"></div>

        <!-- Button Gửi yêu cầu -->
        <div style="display: flex; justify-content: flex-end; gap: 16px;">
            <a href="index.php?page=my_order_detail&id=<?= $order['id'] ?>" class="btn-secondary" style="padding: 12px 24px;">Hủy bỏ</a>
            <button type="submit" class="btn-primary" style="padding: 12px 32px; border: none; font-weight: 600; font-size: 16px; cursor: pointer; border-radius: 8px;">Gửi yêu cầu đổi trả</button>
        </div>
    </form>
</div>

<style>
    /* Styling cho Checkbox và Radio đặc biệt */
    .checkbox-container:hover input ~ .checkmark {
        background-color: #e2e8f0;
        border-color: #94a3b8;
    }
    .checkbox-container input:checked ~ .checkmark {
        background-color: #ffffff;
        border-color: #000000;
    }
    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }
    .checkbox-container input:checked ~ .checkmark:after {
        display: block;
    }
    .checkbox-container .checkmark:after {
        left: 6px;
        top: 2px;
        width: 5px;
        height: 10px;
        border: solid #000000;
        border-width: 0 3px 3px 0;
        transform: rotate(45deg);
    }

    /* Active States cho rows */
    .return-item-row.active {
        border-color: #5b5ce6 !important;
        background-color: #f8fafc;
    }

    /* Radio Card Active */
    .type-radio-card:hover {
        border-color: #cbd5e1;
    }
    .type-radio-card:has(input:checked) {
        border-color: #5b5ce6 !important;
        background-color: #f5f3ff;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    
    // Bật/tắt số lượng dựa trên checkbox
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const row = this.closest('.return-item-row');
            const qtyWrapper = row.querySelector('.qty-control-wrapper');
            
            if (this.checked) {
                row.classList.add('active');
                qtyWrapper.style.opacity = '1';
                qtyWrapper.style.pointerEvents = 'auto';
            } else {
                row.classList.remove('active');
                qtyWrapper.style.opacity = '0.5';
                qtyWrapper.style.pointerEvents = 'none';
            }
        });
    });

    // Submit form AJAX
    const form = document.getElementById('returnRequestForm');
    const msgEl = document.getElementById('formMessage');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        
        // Kiểm tra xem đã chọn ít nhất 1 sản phẩm chưa
        const checkedCount = document.querySelectorAll('.item-checkbox:checked').length;
        if (checkedCount === 0) {
            msgEl.style.display = 'block';
            msgEl.className = '';
            msgEl.style.backgroundColor = '#fef2f2';
            msgEl.style.color = '#b91c1c';
            msgEl.style.border = '1px solid #fee2e2';
            msgEl.textContent = 'Vui lòng chọn ít nhất một sản phẩm muốn đổi/trả.';
            return;
        }

        const formData = new FormData(form);

        try {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Đang gửi yêu cầu...';

            const res = await fetch('index.php?page=submit_return', {
                method: 'POST',
                body: formData
            });

            const data = await res.json();
            msgEl.style.display = 'block';

            if (data.success) {
                msgEl.style.backgroundColor = '#f0fdf4';
                msgEl.style.color = '#15803d';
                msgEl.style.border = '1px solid #dcfce7';
                msgEl.innerHTML = `<strong style="display:block;margin-bottom:4px;">Thành công!</strong> ${data.message}`;
                
                setTimeout(() => {
                    window.location.href = 'index.php?page=my_returns';
                }, 2000);
            } else {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Gửi yêu cầu đổi trả';
                msgEl.style.backgroundColor = '#fef2f2';
                msgEl.style.color = '#b91c1c';
                msgEl.style.border = '1px solid #fee2e2';
                msgEl.textContent = data.message || 'Có lỗi xảy ra khi gửi yêu cầu.';
            }
        } catch (err) {
            console.error(err);
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Gửi yêu cầu đổi trả';
            msgEl.style.display = 'block';
            msgEl.style.backgroundColor = '#fef2f2';
            msgEl.style.color = '#b91c1c';
            msgEl.style.border = '1px solid #fee2e2';
            msgEl.textContent = 'Lỗi kết nối mạng, vui lòng thử lại sau.';
        }
    });
});
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
