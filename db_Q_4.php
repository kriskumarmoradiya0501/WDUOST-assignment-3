<?php
class DbCourseClass {
    private $pdo;
    public function __construct() {
        $host = 'localhost';
        $db = 'course_db';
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
    public function insertCourse($course_name, $instructor, $duration) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO courses (course_name, instructor, duration) VALUES (?, ?, ?)");
            $stmt->execute([$course_name, $instructor, $duration]);
            return true;
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }
    public function getCourseById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function updateCourse($id, $course_name, $instructor, $duration) {
        try {
            $stmt = $this->pdo->prepare("UPDATE courses SET course_name=?, instructor=?, duration=? WHERE id=?");
            $stmt->execute([$course_name, $instructor, $duration, $id]);
            if ($stmt->rowCount() > 0) {
                return true;
            } else {
                return "No record updated. Check ID.";
            }
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }
    public function getAllCourses() {
        $stmt = $this->pdo->query("SELECT * FROM courses ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
