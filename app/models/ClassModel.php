<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    // Lấy tất cả lớp (kèm tên ngành)
    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name 
                FROM classes c 
                JOIN majors m ON c.major_code = m.major_code 
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    // Tìm kiếm lớp theo mã lớp, tên lớp hoặc tên ngành; kèm số sinh viên của mỗi lớp
    public function search($keyword = '') {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name, COUNT(s.student_id) AS total_students
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                LEFT JOIN students s ON s.class_code = c.class_code";
        if ($keyword !== '') {
            $sql .= " WHERE c.class_code LIKE :kw1 OR c.class_name LIKE :kw2 OR m.major_name LIKE :kw3";
        }
        $sql .= " GROUP BY c.class_code, c.class_name, c.major_code, m.major_name
                  ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        if ($keyword !== '') {
            $like = '%' . $keyword . '%';
            $stmt->bindValue(':kw1', $like, PDO::PARAM_STR);
            $stmt->bindValue(':kw2', $like, PDO::PARAM_STR);
            $stmt->bindValue(':kw3', $like, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    // Thêm lớp mới
    public function create($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO classes (class_code, class_name, major_code) VALUES (:code, :name, :major)");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Cập nhật tên lớp và ngành (không đổi mã lớp)
    public function update($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE classes SET class_name = :name, major_code = :major WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Đếm số sinh viên đang thuộc lớp
    public function countStudents($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
    // Xóa lớp
    public function delete($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
