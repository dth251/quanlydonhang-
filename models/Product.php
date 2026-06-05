<?php
class Product
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Truy vấn Top sản phẩm bán chạy
    public function getTopSellingProducts($limit = 5)
    {
        try {
            $sql = "SELECT p.sku, p.name, 
                           SUM(od.quantity) as total_sold, 
                           SUM(od.subtotal) as total_revenue
                    FROM order_details od
                    JOIN products p ON od.product_id = p.id
                    JOIN orders o ON od.order_id = o.id
                    WHERE o.status = 'SUCCESS' AND p.is_active = 1
                    GROUP BY p.id, p.sku, p.name
                    ORDER BY total_sold DESC
                    LIMIT " . (int) $limit;

            $stmt = $this->pdo->query($sql);

            // Trả về mảng dữ liệu (trả về mảng rỗng nếu không có dữ liệu)
            return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

        } catch (PDOException $e) {
            // Ghi log lỗi vào file hệ thống thay vì in ra màn hình cho user thấy
            error_log("Lỗi truy vấn TopSellingProducts: " . $e->getMessage());
            return []; // Trả về mảng rỗng để không làm gãy giao diện UI
        }
    }
}
?>