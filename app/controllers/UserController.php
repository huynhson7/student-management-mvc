<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/ClassModel.php';
class UserController {
    private $db;
    private $userModel;
    private $classModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        // Toàn bộ chức năng quản lý người dùng chỉ dành cho admin
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Chỉ admin mới được quản lý người dùng!</h3>");
        }
        $this->db = new DataBase();
        $this->userModel = new UserModel($this->db);
        $this->classModel = new ClassModel($this->db);
    }
    // Danh sách người dùng + tìm kiếm
    public function index() {
        $keyword  = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $role     = isset($_GET['role']) && in_array($_GET['role'], ['admin', 'user']) ? $_GET['role'] : '';
        $userList = $this->userModel->search($keyword, $role);
        $classes  = $this->classModel->all(); // dùng cho sidebar "Lọc theo Lớp"
        $message  = isset($_GET['msg']) ? $_GET['msg'] : '';
        require_once __DIR__ . '/../views/users/index.php';
    }
    // Thêm người dùng
    public function create() {
        $error = '';
        $old = ['username' => '', 'role' => 'user'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old['username'] = trim($_POST['username']);
            $old['role']     = in_array($_POST['role'], ['admin', 'user']) ? $_POST['role'] : 'user';
            $password        = $_POST['password'];
            $confirm         = $_POST['confirm_password'];
            if ($old['username'] === '' || $password === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif (strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
            } elseif ($password !== $confirm) {
                $error = "Mật khẩu nhập lại không khớp!";
            } elseif ($this->userModel->findById($old['username'])) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } elseif ($this->userModel->create($old['username'], $password, $old['role'])) {
                header("Location: index.php?action=users&msg=" . urlencode("Đã thêm người dùng " . $old['username']));
                exit();
            } else {
                $error = "Thêm người dùng thất bại!";
            }
        }
        require_once __DIR__ . '/../views/users/create.php';
    }
    // Sửa người dùng (đổi vai trò, đặt lại mật khẩu)
    public function edit($id) {
        $user = $this->userModel->findById($id);
        if (!$user) {
            header("Location: index.php?action=users");
            exit();
        }
        $isSelf = ($user['username'] === $_SESSION['user']['username']);
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Không cho admin tự hạ quyền của chính mình
            $newRole  = $isSelf ? 'admin' : (in_array($_POST['role'], ['admin', 'user']) ? $_POST['role'] : 'user');
            $password = $_POST['password'];
            $confirm  = $_POST['confirm_password'];
            if ($password !== '' && strlen($password) < 6) {
                $error = "Mật khẩu mới phải có ít nhất 6 ký tự!";
            } elseif ($password !== $confirm) {
                $error = "Mật khẩu nhập lại không khớp!";
            } elseif ($this->userModel->update($user['username'], $newRole, $password)) {
                header("Location: index.php?action=users&msg=" . urlencode("Đã cập nhật người dùng " . $user['username']));
                exit();
            } else {
                $error = "Cập nhật người dùng thất bại!";
            }
            $user['role'] = $newRole;
        }
        require_once __DIR__ . '/../views/users/edit.php';
    }
    // Xóa người dùng (không cho tự xóa tài khoản đang đăng nhập)
    public function delete($id) {
        if ($id === $_SESSION['user']['username']) {
            $msg = "Không thể xóa tài khoản đang đăng nhập!";
        } elseif ($this->userModel->findById($id)) {
            $this->userModel->delete($id);
            $msg = "Đã xóa người dùng $id";
        } else {
            $msg = "Người dùng không tồn tại!";
        }
        header("Location: index.php?action=users&msg=" . urlencode($msg));
        exit();
    }
}
