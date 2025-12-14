<?php
class StudentModel {
    private $db;
    private $table = 'students';
    public function __construct(DbHelper $dbHelper) { $this->db = $dbHelper; }
    
    public function create($data) { return $this->db->insert($this->table, $data); }
    public function update($id, $data) { return $this->db->update($this->table, $data, ['id' => $id]); }
    public function delete($id) { return $this->db->delete($this->table, ['id' => $id]); }
    
    public function getCourseCode($id) {
        $row = $this->db->fetch("SELECT code FROM courses WHERE id=?", [$id]);
        return $row ? $row['code'] : 'UN';
    }

    public function generateId($course_code) {
        $year = date('Y');
        $prefix = "$course_code-$year-";
        $sql = "SELECT student_id FROM {$this->table} WHERE student_id LIKE ? ORDER BY id DESC LIMIT 1";
        $latest = $this->db->fetch($sql, [$prefix . '%']);
        $num = $latest ? ((int)end(explode('-', $latest['student_id'])) + 1) : 1;
        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }

    // UPDATE: Search sa First at Last name, tapos pagsamahin sa result
    public function paginate($search='', $page=1) {
        $sql = "SELECT s.*, c.code as course_code,
                CONCAT(s.last_name, ', ', s.first_name, ' ', COALESCE(s.suffix, '')) as full_display_name
                FROM students s 
                LEFT JOIN courses c ON s.course_id = c.id 
                WHERE s.first_name LIKE ? OR s.last_name LIKE ? 
                ORDER BY s.id DESC LIMIT 10";
        return ['data' => $this->db->fetchAll($sql, ["%$search%", "%$search%"])];
    }
}
?>