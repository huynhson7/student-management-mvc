<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    // Lấy tất cả ngành
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    // Tìm kiếm ngành theo mã hoặc tên; kèm số lớp và số sinh viên của ngành
    public function search($keyword = '') {
        $pdo = $this->db->getConnection();
        $sql = "SELECT m.*,
                       COUNT(DISTINCT c.class_code) AS total_classes,
                       COUNT(s.student_id) AS total_students
                FROM majors m
                LEFT JOIN classes c ON c.major_code = m.major_code
                LEFT JOIN students s ON s.class_code = c.class_code";
        if ($keyword !== '') {
            $sql .= " WHERE m.major_code LIKE :kw1 OR m.major_name LIKE :kw2";
        }
        $sql .= " GROUP BY m.major_code, m.major_name
                  ORDER BY m.major_code ASC";
        $stmt = $pdo->prepare($sql);
        if ($keyword !== '') {
            $like = '%' . $keyword . '%';
            $stmt->bindValue(':kw1', $like, PDO::PARAM_STR);
            $stmt->bindValue(':kw2', $like, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors WHERE major_code = :code LIMIT 1");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    // Thêm ngành mới
    public function create($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO majors (major_code, major_name) VALUES (:code, :name)");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Cập nhật tên ngành (không đổi mã ngành)
    public function update($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE majors SET major_name = :name WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Đếm số lớp đang thuộc ngành
    public function countClasses($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
    // Xóa ngành
    public function delete($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
