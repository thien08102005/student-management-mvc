<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';
class MajorController {
    private $db;
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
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
        $majorList = $this->majorModel->all($keyword);
        $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
        unset($_SESSION['flash']);
        require_once __DIR__ . '/../views/majors/index.php';
    }
    // ===== THÊM NGÀNH =====
    public function create() {
        $this->requireAdmin();
        $error = '';
        $old = ['major_code' => '', 'major_name' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old['major_code'] = strtoupper($this->post('major_code'));
            $old['major_name'] = $this->post('major_name');
            if ($old['major_code'] === '' || $old['major_name'] === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif (mb_strlen($old['major_code']) > 5) {
                $error = "Mã ngành tối đa 5 ký tự!";
            } elseif (mb_strlen($old['major_name']) > 100) {
                $error = "Tên ngành tối đa 100 ký tự!";
            } elseif ($this->majorModel->findById($old['major_code'])) {
                $error = "Mã ngành này đã tồn tại!";
            } else {
                try {
                    $this->majorModel->insert($old['major_code'], $old['major_name']);
                    $this->flash('success', "Đã thêm ngành " . $old['major_code'] . " thành công!");
                    header("Location: index.php?action=majors");
                    exit();
                } catch (PDOException $e) {
                    $error = "Thêm mới ngành thất bại!";
                }
            }
        }
        require_once __DIR__ . '/../views/majors/create.php';
    }
    // ===== SỬA NGÀNH =====
    public function edit($id = null) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if (!$major) {
            $this->flash('danger', "Không tìm thấy ngành cần sửa!");
            header("Location: index.php?action=majors");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major['major_name'] = $this->post('major_name');
            if ($major['major_name'] === '') {
                $error = "Vui lòng nhập tên ngành!";
            } elseif (mb_strlen($major['major_name']) > 100) {
                $error = "Tên ngành tối đa 100 ký tự!";
            } else {
                try {
                    $this->majorModel->update($major['major_code'], $major['major_name']);
                    $this->flash('success', "Đã cập nhật ngành " . $major['major_code'] . " thành công!");
                    header("Location: index.php?action=majors");
                    exit();
                } catch (PDOException $e) {
                    $error = "Cập nhật ngành thất bại!";
                }
            }
        }
        require_once __DIR__ . '/../views/majors/edit.php';
    }
    // ===== XÓA NGÀNH =====
    public function delete($id = null) {
        $this->requireAdmin();
        // Xóa phải gửi bằng POST (form trong trang danh sách), gõ thẳng URL sẽ không xóa
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=majors");
            exit();
        }
        $major = $this->majorModel->findById($id);
        if (!$major) {
            $this->flash('danger', "Không tìm thấy ngành cần xóa!");
        } else {
            $count = $this->majorModel->countClasses($id);
            if ($count > 0) {
                // CSDL đặt ON DELETE CASCADE nên xóa ngành sẽ xóa luôn lớp và sinh viên => chặn lại
                $this->flash('danger', "Không thể xóa ngành " . $major['major_code'] . " vì còn " . $count . " lớp. Hãy xóa hoặc chuyển các lớp trước.");
            } else {
                try {
                    $this->majorModel->delete($id);
                    $this->flash('success', "Đã xóa ngành " . $major['major_code'] . " thành công!");
                } catch (PDOException $e) {
                    $this->flash('danger', "Xóa ngành thất bại!");
                }
            }
        }
        header("Location: index.php?action=majors");
        exit();
    }
}
