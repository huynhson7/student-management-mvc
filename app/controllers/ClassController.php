<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
class ClassController {
    private $db;
    private $classModel;
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->classModel = new ClassModel($this->db);
        $this->majorModel = new MajorModel($this->db);
    }
    // Chỉ admin mới được thêm / sửa / xóa
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }
    // Danh sách lớp + tìm kiếm
    public function index() {
        $keyword   = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $classList = $this->classModel->search($keyword);
        $classes   = $this->classModel->all(); // dùng cho sidebar "Lọc theo Lớp"
        $message   = isset($_GET['msg']) ? $_GET['msg'] : '';
        require_once __DIR__ . '/../views/classes/index.php';
    }
    // Thêm lớp
    public function create() {
        $this->requireAdmin();
        $error = '';
        $old = ['class_code' => '', 'class_name' => '', 'major_code' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old['class_code'] = strtoupper(trim($_POST['class_code']));
            $old['class_name'] = trim($_POST['class_name']);
            $old['major_code'] = trim($_POST['major_code']);
            if ($old['class_code'] === '' || $old['class_name'] === '' || $old['major_code'] === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif ($this->classModel->findById($old['class_code'])) {
                $error = "Mã lớp này đã tồn tại!";
            } elseif ($this->classModel->create($old['class_code'], $old['class_name'], $old['major_code'])) {
                header("Location: index.php?action=classes&msg=" . urlencode("Đã thêm lớp " . $old['class_code']));
                exit();
            } else {
                $error = "Thêm lớp thất bại!";
            }
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/create.php';
    }
    // Sửa lớp
    public function edit($id) {
        $this->requireAdmin();
        $class = $this->classModel->findById($id);
        if (!$class) {
            header("Location: index.php?action=classes");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class['class_name'] = trim($_POST['class_name']);
            $class['major_code'] = trim($_POST['major_code']);
            if ($class['class_name'] === '' || $class['major_code'] === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif ($this->classModel->update($class['class_code'], $class['class_name'], $class['major_code'])) {
                header("Location: index.php?action=classes&msg=" . urlencode("Đã cập nhật lớp " . $class['class_code']));
                exit();
            } else {
                $error = "Cập nhật lớp thất bại!";
            }
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/edit.php';
    }
    // Xóa lớp (không cho xóa nếu lớp còn sinh viên)
    public function delete($id) {
        $this->requireAdmin();
        $class = $this->classModel->findById($id);
        if (!$class) {
            header("Location: index.php?action=classes");
            exit();
        }
        $total = $this->classModel->countStudents($id);
        if ($total > 0) {
            $msg = "Không thể xóa lớp $id vì lớp còn $total sinh viên!";
        } else {
            $this->classModel->delete($id);
            $msg = "Đã xóa lớp $id";
        }
        header("Location: index.php?action=classes&msg=" . urlencode($msg));
        exit();
    }
}
