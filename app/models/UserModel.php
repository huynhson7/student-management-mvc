<?php
// app/models/UserModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class UserModel {
    public $username;
    public $password;
    public $role;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function authenticate($username, $password) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    // Tìm kiếm người dùng theo tên đăng nhập và/hoặc vai trò (không lấy cột mật khẩu)
    public function search($keyword = '', $role = '') {
        $pdo = $this->db->getConnection();
        $sql = "SELECT username, role FROM users WHERE 1 = 1";
        if ($keyword !== '') {
            $sql .= " AND username LIKE :kw";
        }
        if ($role !== '') {
            $sql .= " AND role = :role";
        }
        $sql .= " ORDER BY role ASC, username ASC";
        $stmt = $pdo->prepare($sql);
        if ($keyword !== '') {
            $stmt->bindValue(':kw', '%' . $keyword . '%', PDO::PARAM_STR);
        }
        if ($role !== '') {
            $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($username) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT username, role FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    // Thêm người dùng: mật khẩu được mã hóa bằng password_hash()
    public function create($username, $password, $role) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->bindValue(':password', password_hash($password, PASSWORD_DEFAULT), PDO::PARAM_STR);
        $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Cập nhật vai trò; nếu nhập mật khẩu mới thì đổi luôn mật khẩu
    public function update($username, $role, $newPassword = '') {
        $pdo = $this->db->getConnection();
        if ($newPassword !== '') {
            $stmt = $pdo->prepare("UPDATE users SET role = :role, password = :password WHERE username = :username");
            $stmt->bindValue(':password', password_hash($newPassword, PASSWORD_DEFAULT), PDO::PARAM_STR);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET role = :role WHERE username = :username");
        }
        $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Xóa người dùng
    public function delete($username) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM users WHERE username = :username");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
