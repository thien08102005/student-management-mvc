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

    // Đăng nhập (giữ nguyên như bản gốc)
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

    // Lấy danh sách người dùng (không lấy mật khẩu).
    // Nếu có $keyword thì chỉ lấy các tài khoản khớp tên đăng nhập hoặc vai trò.
    public function all($keyword = null) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT username, role FROM users";
        $has_keyword = ($keyword !== null && $keyword !== '');
        if ($has_keyword) {
            $sql .= " WHERE username LIKE :kw1 OR role LIKE :kw2";
        }
        $sql .= " ORDER BY role ASC, username ASC";
        $stmt = $pdo->prepare($sql);
        if ($has_keyword) {
            $like = '%' . $keyword . '%';
            $stmt->bindValue(':kw1', $like, PDO::PARAM_STR);
            $stmt->bindValue(':kw2', $like, PDO::PARAM_STR);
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

    // Thêm tài khoản mới ($password_hash là mật khẩu đã mã hóa bằng password_hash)
    public function insert($username, $password_hash, $role) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->bindValue(':password', $password_hash, PDO::PARAM_STR);
        $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Sửa vai trò; nếu truyền $password_hash thì đổi luôn mật khẩu, để null thì giữ mật khẩu cũ
    public function update($username, $role, $password_hash = null) {
        $pdo = $this->db->getConnection();
        if ($password_hash !== null) {
            $stmt = $pdo->prepare("UPDATE users SET role = :role, password = :password WHERE username = :username");
            $stmt->bindValue(':password', $password_hash, PDO::PARAM_STR);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET role = :role WHERE username = :username");
        }
        $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Xóa tài khoản
    public function delete($username) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM users WHERE username = :username");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
