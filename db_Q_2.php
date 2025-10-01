<?php
class DbEmployeeClass {
    private $pdo;
    public function __construct() {
        $host = 'localhost';
        $db = 'company_db';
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
    public function insertEmployee($name, $email, $designation) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO employees (name, email, designation) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $designation]);
            return true;
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }
    public function updateEmployee($id, $name, $designation) {
        try {
            $stmt = $this->pdo->prepare("UPDATE employees SET name=?, designation=? WHERE id=?");
            $stmt->execute([$name, $designation, $id]);
            if ($stmt->rowCount() > 0) {
                return true;
            } else {
                return "No record updated. Check ID.";
            }
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }
    public function getAllEmployees() {
        $stmt = $this->pdo->query("SELECT * FROM employees ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
