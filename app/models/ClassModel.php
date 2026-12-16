<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    // Lấy danh sách lớp (kèm tên ngành và số sinh viên của lớp).
    // Nếu có $keyword thì chỉ lấy các lớp khớp mã lớp, tên lớp hoặc tên ngành.
    public function all($keyword = null) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name,
                       (SELECT COUNT(*) FROM students s WHERE s.class_code = c.class_code) AS student_count
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code";
        $has_keyword = ($keyword !== null && $keyword !== '');
        if ($has_keyword) {
            // Mỗi chỗ dùng một tên tham số khác nhau (:kw1, :kw2, :kw3) vì PDO không cho dùng lại cùng một tên
            $sql .= " WHERE c.class_code LIKE :kw1 OR c.class_name LIKE :kw2 OR m.major_name LIKE :kw3";
        }
        $sql .= " ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        if ($has_keyword) {
            $like = '%' . $keyword . '%';
            $stmt->bindValue(':kw1', $like, PDO::PARAM_STR);
            $stmt->bindValue(':kw2', $like, PDO::PARAM_STR);
            $stmt->bindValue(':kw3', $like, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Đếm số sinh viên đang học trong lớp
    public function countStudents($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    // Thêm lớp mới
    public function insert($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO classes (class_code, class_name, major_code) VALUES (:code, :name, :major)");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Sửa tên lớp và ngành (mã lớp là khóa chính nên không sửa)
    public function update($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE classes SET class_name = :name, major_code = :major WHERE class_code = :code");
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Xóa lớp
    public function delete($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
