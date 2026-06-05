<?php
class ProductController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // -------------------------------------------------------
    // Danh sách sản phẩm
    // -------------------------------------------------------
    public function index()
    {
        $search = trim($_GET['search'] ?? '');
        $page   = max(1, (int)($_GET['p'] ?? 1));
        $limit  = 10;
        $offset = ($page - 1) * $limit;

        if ($search !== '') {
            $like = "%$search%";
            $stmtTotal = $this->pdo->prepare("SELECT COUNT(*) FROM products WHERE name LIKE ? OR sku LIKE ?");
            $stmtTotal->execute([$like, $like]);
            $total = (int)$stmtTotal->fetchColumn();

            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR sku LIKE ? ORDER BY id DESC LIMIT $limit OFFSET $offset");
            $stmt->execute([$like, $like]);
        } else {
            $stmtTotal = $this->pdo->query("SELECT COUNT(*) FROM products");
            $total = (int)$stmtTotal->fetchColumn();

            $stmt = $this->pdo->prepare("SELECT * FROM products ORDER BY id DESC LIMIT $limit OFFSET $offset");
            $stmt->execute();
        }

        $products   = $stmt->fetchAll();
        $totalPages = (int)ceil($total / $limit);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        require_once __DIR__ . '/../views/products/index.php';
    }

    // -------------------------------------------------------
    // Form thêm mới
    // -------------------------------------------------------
    public function create()
    {
        require_once __DIR__ . '/../views/products/form.php';
    }

    // -------------------------------------------------------
    // Lưu sản phẩm mới
    // -------------------------------------------------------
    public function store()
    {
        $errors = $this->validate($_POST);

        if (!empty($errors)) {
            $product = $_POST;
            require_once __DIR__ . '/../views/products/form.php';
            return;
        }

        $imageUrl = $this->handleUpload();

        $stmt = $this->pdo->prepare(
            "INSERT INTO products (sku, name, description, price, stock_quantity, image_url, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            trim($_POST['sku']),
            trim($_POST['name']),
            trim($_POST['description'] ?? ''),
            (float)$_POST['price'],
            (int)$_POST['stock_quantity'],
            $imageUrl,
            isset($_POST['is_active']) ? 1 : 0,
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Thêm sản phẩm thành công!'];
        header('Location: index.php?page=products');
        exit;
    }

    // -------------------------------------------------------
    // Form sửa
    // -------------------------------------------------------
    public function edit()
    {
        $id      = (int)($_GET['id'] ?? 0);
        $product = $this->findOrFail($id);
        $errors  = [];
        require_once __DIR__ . '/../views/products/form.php';
    }

    // -------------------------------------------------------
    // Cập nhật sản phẩm
    // -------------------------------------------------------
    public function update()
    {
        $id      = (int)($_POST['id'] ?? 0);
        $product = $this->findOrFail($id);
        $errors  = $this->validate($_POST, $id);

        if (!empty($errors)) {
            require_once __DIR__ . '/../views/products/form.php';
            return;
        }

        $imageUrl = $this->handleUpload($product['image_url']);

        $stmt = $this->pdo->prepare(
            "UPDATE products SET sku=?, name=?, description=?, price=?, stock_quantity=?, image_url=?, is_active=?
             WHERE id=?"
        );
        $stmt->execute([
            trim($_POST['sku']),
            trim($_POST['name']),
            trim($_POST['description'] ?? ''),
            (float)$_POST['price'],
            (int)$_POST['stock_quantity'],
            $imageUrl,
            isset($_POST['is_active']) ? 1 : 0,
            $id,
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Cập nhật sản phẩm thành công!'];
        header('Location: index.php?page=products');
        exit;
    }

    // -------------------------------------------------------
    // Xóa sản phẩm
    // -------------------------------------------------------
    public function delete()
    {
        $id = (int)($_POST['id'] ?? 0);

        // Kiểm tra xem sản phẩm có đơn hàng liên kết không
        $stmtCheck = $this->pdo->prepare("SELECT COUNT(*) FROM order_details WHERE product_id = ?");
        $stmtCheck->execute([$id]);
        $linked = (int)$stmtCheck->fetchColumn();

        if ($linked > 0) {
            // Nếu có đơn hàng, chỉ ẩn sản phẩm (is_active = 0) thay vì xóa
            $stmt = $this->pdo->prepare("UPDATE products SET is_active = 0 WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Sản phẩm đã có đơn hàng liên kết nên đã được ẩn thay vì xóa.'];
        } else {
            $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Đã xóa sản phẩm thành công!'];
        }

        header('Location: index.php?page=products');
        exit;
    }

    // -------------------------------------------------------
    // Toggle trạng thái Đang bán / Đã ẩn nhanh
    // -------------------------------------------------------
    public function toggleStatus()
    {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?page=products');
            exit;
        }

        $stmt = $this->pdo->prepare("SELECT is_active FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            header('Location: index.php?page=products');
            exit;
        }

        $newStatus = ((int)$row['is_active'] === 1) ? 0 : 1;
        $label     = $newStatus === 1 ? 'Đang bán' : 'Đã ẩn';

        $upd = $this->pdo->prepare("UPDATE products SET is_active = ? WHERE id = ?");
        $upd->execute([$newStatus, $id]);

        // Giữ lại tham số tìm kiếm và trang hiện tại khi redirect
        $qs = '';
        if (!empty($_POST['search'])) $qs .= '&search=' . urlencode($_POST['search']);
        if (!empty($_POST['p']))      $qs .= '&p=' . (int)$_POST['p'];

        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã chuyển trạng thái sản phẩm thành «{$label}»."];
        header('Location: index.php?page=products' . $qs);
        exit;
    }

    private function findOrFail(int $id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if (!$product) {
            http_response_code(404);
            die('Không tìm thấy sản phẩm.');
        }
        return $product;
    }

    private function validate(array $data, int $excludeId = 0): array
    {
        $errors = [];

        if (empty(trim($data['sku'] ?? ''))) {
            $errors[] = 'Mã SKU không được để trống.';
        } else {
            // Kiểm tra SKU trùng
            $stmt = $this->pdo->prepare("SELECT id FROM products WHERE sku = ? AND id != ?");
            $stmt->execute([trim($data['sku']), $excludeId]);
            if ($stmt->fetch()) {
                $errors[] = 'Mã SKU đã tồn tại, vui lòng dùng mã khác.';
            }
        }

        if (empty(trim($data['name'] ?? ''))) {
            $errors[] = 'Tên sản phẩm không được để trống.';
        }

        if (!isset($data['price']) || (float)$data['price'] < 0) {
            $errors[] = 'Giá sản phẩm không hợp lệ.';
        }

        if (!isset($data['stock_quantity']) || (int)$data['stock_quantity'] < 0) {
            $errors[] = 'Số lượng tồn kho không hợp lệ.';
        }

        return $errors;
    }

    private function handleUpload(?string $currentUrl = null): ?string
    {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir  = __DIR__ . '/../assets/uploads/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $ext       = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed   = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($ext, $allowed)) {
                return $currentUrl; // giữ ảnh cũ nếu định dạng không hợp lệ
            }

            $filename  = uniqid('flower_', true) . '.' . $ext;
            $destPath  = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destPath)) {
                return '/quanlydonhang/assets/uploads/products/' . $filename;
            }
        }
        return $currentUrl;
    }
}
?>
