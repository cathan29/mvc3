<?php
class CurriculumModel {
    private $db;
    private $table = 'curriculums';

    public function __construct(DbHelper $dbHelper) { $this->db = $dbHelper; }
    
    // CRUD
    public function create($data) { return $this->db->insert($this->table, $data); }
    public function update($id, $data) { return $this->db->update($this->table, $data, ['id' => $id]); }
    public function delete($id) { return $this->db->delete($this->table, ['id' => $id]); }
    
    // ⭐ Helper: Kunin ang Courses para sa Dropdown
    public function getCourses() {
        return $this->db->fetchAll("SELECT * FROM courses ORDER BY code ASC");
    }

    // Paginate (With Join para makita ang Course Name, hindi ID lang)
    public function paginate($search='', $page=1, $perPage=10) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT cur.*, c.code as course_code, c.description as course_desc
                FROM curriculums cur 
                LEFT JOIN courses c ON cur.course_id = c.id 
                WHERE cur.name LIKE ? OR c.code LIKE ?
                ORDER BY cur.id DESC LIMIT $perPage OFFSET $offset";
                
        return [
            'data' => $this->db->fetchAll($sql, ["%$search%", "%$search%"]),
            'total' => $this->db->fetch("SELECT COUNT(*) as t FROM curriculums")['t']
        ];
    }
}
?>