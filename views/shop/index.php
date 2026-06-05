<?php
$pageTitle = 'Sản phẩm';
require_once __DIR__ . '/partials/header.php';
$activeCategory = htmlspecialchars($_GET['category'] ?? '');
?>

<div class="shop-page-title">
    <h1>Danh sách sản phẩm</h1>
</div>

<!-- Toolbar -->
<div class="shop-toolbar">
    <div class="shop-search-row">
        <div class="search-input-wrap">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2" />
                <path d="m21 21-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
            <input type="text" id="searchInput" class="shop-search-input" placeholder="Tìm kiếm theo tên sản phẩm..."
                oninput="filterProducts()" autocomplete="off">
        </div>
        <select id="priceFilter" class="shop-price-select" onchange="filterProducts()">
            <option value="">Tất cả mức giá</option>
            <option value="0-200000">Dưới 200.000đ</option>
            <option value="200000-500000">200.000đ – 500.000đ</option>
            <option value="500000-99999999">Trên 500.000đ</option>
        </select>
    </div>
    <div class="category-filter-row">
        <span class="filter-label">Danh mục:</span>
        <button class="filter-pill <?= $activeCategory === '' ? 'active' : '' ?>" data-cat=""
            onclick="setCat(this, '')">Tất cả</button>
        <?php foreach ($categories as $cat): ?>
            <button class="filter-pill <?= $activeCategory === $cat['category'] ? 'active' : '' ?>"
                data-cat="<?= htmlspecialchars($cat['category']) ?>"
                onclick="setCat(this, '<?= htmlspecialchars($cat['category']) ?>')">
                <?= htmlspecialchars($cat['category']) ?>
            </button>
        <?php endforeach; ?>
    </div>
</div>

<div class="search-results-info" id="resultsInfo">
    Hiển thị <strong id="resultCount"><?= count($products) ?></strong> sản phẩm
</div>

<?php if (empty($products)): ?>
    <div class="shop-empty">
        <h3>Chưa có sản phẩm nào</h3>
        <p>Chúng tôi đang cập nhật danh sách sản phẩm. Vui lòng quay lại sau.</p>
    </div>
<?php else: ?>
    <div class="product-grid" id="productGrid">
        <?php foreach ($products as $p): ?>
            <div class="product-card" data-name="<?= mb_strtolower(htmlspecialchars($p['name'])) ?>"
                data-price="<?= (float) $p['price'] ?>" data-category="<?= htmlspecialchars($p['category'] ?? '') ?>">
                <div class="product-thumb">
                    <a href="index.php?page=product_detail&id=<?= $p['id'] ?>"
                        style="display:block;width:100%;height:100%;text-decoration:none;">
                        <?php if (!empty($p['image_url'])): ?>
                            <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php else: ?>
                            <div class="product-thumb-placeholder">
                                <span><?= htmlspecialchars(mb_substr($p['name'], 0, 1)) ?></span>
                            </div>
                        <?php endif; ?>
                    </a>
                    <span class="product-badge-stock">Còn <?= (int) $p['stock_quantity'] ?></span>
                </div>
                <div class="product-info">
                    <div class="product-sku">#<?= (int) $p['id'] ?> &nbsp;|&nbsp; <?= htmlspecialchars($p['sku']) ?></div>
                    <a href="index.php?page=product_detail&id=<?= $p['id'] ?>" style="text-decoration:none;color:inherit;">
                        <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                    </a>
                    <div class="product-footer">
                        <span class="product-price"><?= number_format($p['price']) ?>đ</span>
                        <button class="btn-add-cart" data-product-id="<?= $p['id'] ?>" onclick="addToCart(<?= $p['id'] ?>)">
                            Thêm vào giỏ
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="no-results" id="noResults">
        <h3>Không tìm thấy sản phẩm</h3>
        <p>Thử thay đổi từ khóa tìm kiếm hoặc chọn danh mục khác</p>
    </div>
<?php endif; ?>

<div class="toast" id="toast"></div>

<script>
    let currentCat = '<?= addslashes($activeCategory) ?>';

    function setCat(btn, cat) {
        currentCat = cat;
        document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        filterProducts();
    }

    function filterProducts() {
        const keyword = document.getElementById('searchInput').value.toLowerCase().trim();
        const priceVal = document.getElementById('priceFilter').value;
        const cards = document.querySelectorAll('#productGrid .product-card');

        let minP = 0, maxP = Infinity;
        if (priceVal) {
            const parts = priceVal.split('-');
            minP = parseFloat(parts[0]);
            maxP = parseFloat(parts[1]);
        }

        let visible = 0;
        cards.forEach(card => {
            const matchName = !keyword || card.dataset.name.includes(keyword);
            const matchPrice = parseFloat(card.dataset.price) >= minP && parseFloat(card.dataset.price) <= maxP;
            const matchCat = !currentCat || card.dataset.category === currentCat;
            const show = matchName && matchPrice && matchCat;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('resultCount').textContent = visible;
        const noRes = document.getElementById('noResults');
        if (noRes) noRes.style.display = visible === 0 ? 'block' : 'none';
    }

    async function addToCart(productId) {
        const btn = document.querySelector(`[data-product-id="${productId}"]`);
        const orig = btn.textContent;
        btn.disabled = true; btn.textContent = 'Đang thêm...';
        const fd = new FormData();
        fd.append('product_id', productId); fd.append('quantity', 1);
        try {
            const res = await fetch('index.php?page=add_to_cart', { method: 'POST', body: fd });
            const d = await res.json();
            if (d.success) {
                showToast('Đã thêm vào giỏ hàng');
                const badge = document.getElementById('cartBadge');
                badge.textContent = d.cart_count; badge.style.display = 'flex';
            } else { showToast('Không thể thêm vào giỏ', true); }
        } catch (e) { showToast('Lỗi kết nối', true); }
        btn.textContent = orig; btn.disabled = false;
    }

    function showToast(msg, isError = false) {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.className = 'toast' + (isError ? ' error' : '');
        t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 3000);
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (currentCat) filterProducts();
    });
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>