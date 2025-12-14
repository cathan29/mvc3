<?php
class CourseModel {
    private $db;
    private $table = 'courses';

    public function __construct(DbHelper $dbHelper) { $this->db = $dbHelper; }
    
    // CRUD
    public function create($data) { return $this->db->insert($this->table, $data); }
    public function update($id, $data) { return $this->db->update($this->table, $data, ['id' => $id]); }
    public function delete($id) { return $this->db->delete($this->table, ['id' => $id]); }
    
    // ⭐ Get All Departments (Para sa Dropdown)
    public function getDepartments() {
        return $this->db->fetchAll("SELECT * FROM departments ORDER BY name ASC");
    }

    // ⭐ Get All Courses (Para sa Student Module Dropdown)
    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM courses ORDER BY code ASC");
    }

    // Paginate (With Join para makita ang Dept Name sa table)
    public function paginate($search='', $page=1, $perPage=10) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT c.*, d.code as dept_code, d.name as dept_name 
                FROM courses c 
                LEFT JOIN departments d ON c.department_id = d.id 
                WHERE c.code LIKE ? OR c.description LIKE ?
                ORDER BY c.id DESC LIMIT $perPage OFFSET $offset";
                
        return [
            'data' => $this->db->fetchAll($sql, ["%$search%", "%$search%"]),
            'total' => $this->db->fetch("SELECT COUNT(*) as t FROM courses")['t']
        ];
    }
}
?>