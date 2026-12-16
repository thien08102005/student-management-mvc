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
    // Lấy giá trị POST đã cắt khoảng trắng, không có thì trả về chuỗi rỗng
    private function post($key) {
        return isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }
    // Lưu thông báo để hiển thị ở trang danh sách sau khi chuyển hướng
    private function flash($type, $msg) {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
    }
    // ===== HIỂN THỊ DANH SÁCH + TÌM KIẾM =====
    public function index() {
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $classList = $this->classModel->all($keyword);
        $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
        unset($_SESSION['flash']);
        require_once __DIR__ . '/../views/classes/index.php';
    }
    // ===== THÊM LỚP =====
    public function create() {
        $this->requireAdmin();
        $error = '';
        $majors = $this->majorModel->all();
        $old = ['class_code' => '', 'class_name' => '', 'major_code' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old['class_code'] = strtoupper($this->post('class_code'));
            $old['class_name'] = $this->post('class_name');
            $old['major_code'] = $this->post('major_code');
            if ($old['class_code'] === '' || $old['class_name'] === '' || $old['major_code'] === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif (mb_strlen($old['class_code']) > 15) {
                $error = "Mã lớp tối đa 15 ký tự!";
            } elseif (mb_strlen($old['class_name']) > 100) {
                $error = "Tên lớp tối đa 100 ký tự!";
            } elseif (!in_array($old['major_code'], array_column($majors, 'major_code'))) {
                $error = "Ngành đào tạo không hợp lệ!";
            } elseif ($this->classModel->findById($old['class_code'])) {
                $error = "Mã lớp này đã tồn tại!";
            } else {
                try {
                    $this->classModel->insert($old['class_code'], $old['class_name'], $old['major_code']);
                    $this->flash('success', "Đã thêm lớp " . $old['class_code'] . " thành công!");
                    header("Location: index.php?action=classes");
                    exit();
                } catch (PDOException $e) {
                    $error = "Thêm mới lớp thất bại!";
                }
            }
        }
        require_once __DIR__ . '/../views/classes/create.php';
    }
    // ===== SỬA LỚP =====
    public function edit($id = null) {
        $this->requireAdmin();
        $class = $this->classModel->findById($id);
        if (!$class) {
            $this->flash('danger', "Không tìm thấy lớp cần sửa!");
            header("Location: index.php?action=classes");
            exit();
        }
        $error = '';
        $majors = $this->majorModel->all();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class['class_name'] = $this->post('class_name');
            $class['major_code'] = $this->post('major_code');
            if ($class['class_name'] === '' || $class['major_code'] === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif (mb_strlen($class['class_name']) > 100) {
                $error = "Tên lớp tối đa 100 ký tự!";
            } elseif (!in_array($class['major_code'], array_column($majors, 'major_code'))) {
                $error = "Ngành đào tạo không hợp lệ!";
            } else {
                try {
                    $this->classModel->update($class['class_code'], $class['class_name'], $class['major_code']);
                    $this->flash('success', "Đã cập nhật lớp " . $class['class_code'] . " thành công!");
                    header("Location: index.php?action=classes");
                    exit();
                } catch (PDOException $e) {
                    $error = "Cập nhật lớp thất bại!";
                }
            }
        }
        require_once __DIR__ . '/../views/classes/edit.php';
    }
    // ===== XÓA LỚP =====
    public function delete($id = null) {
        $this->requireAdmin();
        // Xóa phải gửi bằng POST (form trong trang danh sách), gõ thẳng URL sẽ không xóa
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=classes");
            exit();
        }
        $class = $this->classModel->findById($id);
        if (!$class) {
            $this->flash('danger', "Không tìm thấy lớp cần xóa!");
        } else {
            $count = $this->classModel->countStudents($id);
            if ($count > 0) {
                // CSDL đặt ON DELETE CASCADE nên xóa lớp sẽ xóa luôn sinh viên => chặn lại
                $this->flash('danger', "Không thể xóa lớp " . $class['class_code'] . " vì còn " . $count . " sinh viên. Hãy chuyển hoặc xóa sinh viên trước.");
            } else {
                try {
                    $this->classModel->delete($id);
                    $this->flash('success', "Đã xóa lớp " . $class['class_code'] . " thành công!");
                } catch (PDOException $e) {
                    $this->flash('danger', "Xóa lớp thất bại!");
                }
            }
        }
        header("Location: index.php?action=classes");
        exit();
    }
}
