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

    // Lấy danh sách ngành (kèm số lớp của ngành).
    // Nếu có $keyword thì chỉ lấy các ngành khớp mã ngành hoặc tên ngành.
    public function all($keyword = null) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT m.*,
                       (SELECT COUNT(*) FROM classes c WHERE c.major_code = m.major_code) AS class_count
                FROM majors m";
        $has_keyword = ($keyword !== null && $keyword !== '');
        if ($has_keyword) {
            // Mỗi chỗ dùng một tên tham số khác nhau (:kw1, :kw2) vì PDO không cho dùng lại cùng một tên
            $sql .= " WHERE m.major_code LIKE :kw1 OR m.major_name LIKE :kw2";
        }
        $sql .= " ORDER BY m.major_name ASC";
        $stmt = $pdo->prepare($sql);
        if ($has_keyword) {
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

    // Đếm số lớp thuộc ngành
    public function countClasses($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    // Thêm ngành mới
    public function insert($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO majors (major_code, major_name) VALUES (:code, :name)");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Sửa tên ngành (mã ngành là khóa chính nên không sửa)
    public function update($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE majors SET major_name = :name WHERE major_code = :code");
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Xóa ngành
    public function delete($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
