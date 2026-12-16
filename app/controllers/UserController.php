<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
class UserController {
    private $db;
    private $userModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        // Cả nhóm chức năng quản lý người dùng chỉ dành cho admin
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $this->db = new DataBase();
        $this->userModel = new UserModel($this->db);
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
        $userList = $this->userModel->all($keyword);
        $currentUsername = $_SESSION['user']['username'];
        $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
        unset($_SESSION['flash']);
        require_once __DIR__ . '/../views/users/index.php';
    }
    // ===== THÊM NGƯỜI DÙNG =====
    public function create() {
        $error = '';
        $old = ['username' => '', 'role' => 'user'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old['username'] = $this->post('username');
            $old['role']     = $this->post('role');
            // Mật khẩu cũng được cắt khoảng trắng hai đầu, giống như lúc đăng nhập (AuthController)
            $password        = $this->post('password');
            if ($old['username'] === '' || $password === '') {
                $error = "Vui lòng nhập tên đăng nhập và mật khẩu!";
            } elseif (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $old['username'])) {
                $error = "Tên đăng nhập gồm 3-50 ký tự: chữ không dấu, số, dấu chấm, gạch dưới hoặc gạch ngang!";
            } elseif (strlen($password) < 6 || strlen($password) > 72) {
                $error = "Mật khẩu phải từ 6 đến 72 ký tự!";
            } elseif (!in_array($old['role'], ['admin', 'user'], true)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($this->userModel->findById($old['username'])) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } else {
                try {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $this->userModel->insert($old['username'], $hash, $old['role']);
                    $this->flash('success', "Đã thêm tài khoản " . $old['username'] . " thành công!");
                    header("Location: index.php?action=users");
                    exit();
                } catch (PDOException $e) {
                    $error = "Thêm mới tài khoản thất bại!";
                }
            }
        }
        require_once __DIR__ . '/../views/users/create.php';
    }
    // ===== SỬA NGƯỜI DÙNG (đổi vai trò, đặt lại mật khẩu) =====
    public function edit($id = null) {
        $user = $this->userModel->findById($id);
        if (!$user) {
            $this->flash('danger', "Không tìm thấy tài khoản cần sửa!");
            header("Location: index.php?action=users");
            exit();
        }
        // Không cho admin tự đổi vai trò của chính mình (tránh khóa mất quyền quản trị)
        $isSelf = ($user['username'] === $_SESSION['user']['username']);
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $role        = $isSelf ? $user['role'] : $this->post('role');
            $newPassword = $this->post('password');
            if (!in_array($role, ['admin', 'user'], true)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($newPassword !== '' && (strlen($newPassword) < 6 || strlen($newPassword) > 72)) {
                $error = "Mật khẩu mới phải từ 6 đến 72 ký tự (để trống nếu không đổi)!";
            } else {
                try {
                    // Để trống mật khẩu thì giữ nguyên mật khẩu cũ
                    $hash = ($newPassword !== '') ? password_hash($newPassword, PASSWORD_DEFAULT) : null;
                    $this->userModel->update($user['username'], $role, $hash);
                    $this->flash('success', "Đã cập nhật tài khoản " . $user['username'] . " thành công!");
                    header("Location: index.php?action=users");
                    exit();
                } catch (PDOException $e) {
                    $error = "Cập nhật tài khoản thất bại!";
                }
            }
            $user['role'] = $role;
        }
        require_once __DIR__ . '/../views/users/edit.php';
    }
    // ===== XÓA NGƯỜI DÙNG =====
    public function delete($id = null) {
        // Xóa phải gửi bằng POST (form trong trang danh sách), gõ thẳng URL sẽ không xóa
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=users");
            exit();
        }
        $user = $this->userModel->findById($id);
        if (!$user) {
            $this->flash('danger', "Không tìm thấy tài khoản cần xóa!");
        } elseif ($user['username'] === $_SESSION['user']['username']) {
            $this->flash('danger', "Bạn không thể xóa tài khoản đang đăng nhập!");
        } else {
            try {
                $this->userModel->delete($user['username']);
                $this->flash('success', "Đã xóa tài khoản " . $user['username'] . " thành công!");
            } catch (PDOException $e) {
                $this->flash('danger', "Xóa tài khoản thất bại!");
            }
        }
        header("Location: index.php?action=users");
        exit();
    }
}
