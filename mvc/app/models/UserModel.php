<?php
class UserModel {
    private $db;
    private $table = 'users';

    public function __construct(DbHelper $dbHelper) {
        $this->db = $dbHelper;
    }

    // 🧩 Find user by email
    public function findByEmail($email) {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE email = ?", [$email]);
    }

    // 🧩 Find user by ID
    public function findById($id) {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
    }

    // The 'create' method (signup) has been removed.
    // The 'updateFace' method (face enroll) has been removed.
    // The 'findAllFaces' method (face login) has been removed.
}
?>