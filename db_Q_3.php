<?php
class DbLibraryClass {
    private $pdo;
    public function __construct() {
        $host = 'localhost';
        $db = 'library_db';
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
    public function insertBook($title, $author, $isbn) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO books (title, author, isbn) VALUES (?, ?, ?)");
            $stmt->execute([$title, $author, $isbn]);
            return true;
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }
    public function deleteBook($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM books WHERE id=?");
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
    public function getAllBooks() {
        $stmt = $this->pdo->query("SELECT * FROM books ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
