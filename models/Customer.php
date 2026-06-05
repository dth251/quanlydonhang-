<?php
class Customer
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getCustomerInfo($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getPurchaseHistory($customerId)
    {
        $sql = "SELECT id, total_amount, status, order_date, shipping_fee 
                FROM orders 
                WHERE customer_id = ? 
                ORDER BY order_date DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }
}
?>