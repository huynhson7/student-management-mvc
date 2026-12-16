<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';
require_once __DIR__ . '/../models/ClassModel.php';
class MajorController {
    private $db;
    private $majorModel;
    private $classModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->majorModel = new MajorModel($this->db);
        $this->classModel = new ClassModel($this->db);
    }
    // Chỉ admin mới được thêm / sửa / xóa
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }
    // Danh sách ngành + tìm kiếm
    public function index() {
        $keyword   = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $majorList = $this->majorModel->search($keyword);
        $classes   = $this->classModel->all(); // dùng cho sidebar "Lọc theo Lớp"
        $message   = isset($_GET['msg']) ? $_GET['msg'] : '';
        require_once __DIR__ . '/../views/majors/index.php';
    }
    // Thêm ngành
    public function create() {
        $this->requireAdmin();
        $error = '';
        $old = ['major_code' => '', 'major_name' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old['major_code'] = strtoupper(trim($_POST['major_code']));
            $old['major_name'] = trim($_POST['major_name']);
            if ($old['major_code'] === '' || $old['major_name'] === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif (strlen($old['major_code']) > 5) {
                $error = "Mã ngành tối đa 5 ký tự!";
            } elseif ($this->majorModel->findById($old['major_code'])) {
                $error = "Mã ngành này đã tồn tại!";
            } elseif ($this->majorModel->create($old['major_code'], $old['major_name'])) {
                header("Location: index.php?action=majors&msg=" . urlencode("Đã thêm ngành " . $old['major_code']));
                exit();
            } else {
                $error = "Thêm ngành thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/create.php';
    }
    // Sửa ngành
    public function edit($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if (!$major) {
            header("Location: index.php?action=majors");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major['major_name'] = trim($_POST['major_name']);
            if ($major['major_name'] === '') {
                $error = "Vui lòng nhập tên ngành!";
            } elseif ($this->majorModel->update($major['major_code'], $major['major_name'])) {
                header("Location: index.php?action=majors&msg=" . urlencode("Đã cập nhật ngành " . $major['major_code']));
                exit();
            } else {
                $error = "Cập nhật ngành thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/edit.php';
    }
    // Xóa ngành (không cho xóa nếu ngành còn lớp)
    public function delete($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if (!$major) {
            header("Location: index.php?action=majors");
            exit();
        }
        $total = $this->majorModel->countClasses($id);
        if ($total > 0) {
            $msg = "Không thể xóa ngành $id vì ngành còn $total lớp!";
        } else {
            $this->majorModel->delete($id);
            $msg = "Đã xóa ngành $id";
        }
        header("Location: index.php?action=majors&msg=" . urlencode($msg));
        exit();
    }
}
