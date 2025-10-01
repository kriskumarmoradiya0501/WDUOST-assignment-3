<?php
class DbProductClass {
    private $pdo;
    public function __construct() {
        $host = 'localhost';
        $db = 'inventory_db';
        $user = 'root';
        $pass = '';
        $dsn = "mysql:host=$host;dbname=$db;charset=utf8";
        try {
            $this->pdo = new PDO($dsn, $user, $pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    public function insertProduct($product_name, $price, $quantity, $category) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO products (product_name, price, quantity, category) VALUES (?, ?, ?, ?)");
            $stmt->execute([$product_name, $price, $quantity, $category]);
            return true;
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }
    public function deleteProduct($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM products WHERE id=?");
            $stmt->execute([$id]);
            if ($stmt->rowCount() > 0) {
                return true;
            } else {
                return "No record deleted. Check ID.";
            }
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }
    public function getAllProducts() {
        $stmt = $this->pdo->query("SELECT * FROM products ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
