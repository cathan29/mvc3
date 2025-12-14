<?php
class EnrollmentModel {
    private $db;
    private $table = 'enrollments';

    public function __construct(DbHelper $dbHelper) { $this->db = $dbHelper; }

    public function getStudentInfo($student_id) {
        return $this->db->fetch("SELECT id, student_id, course_id, year_level, CONCAT(first_name, ' ', last_name) as fullname FROM students WHERE id = ?", [$student_id]);
    }

    public function getSubjectsToEnroll($course_id, $year, $sem) {
        return $this->db->fetchAll("SELECT * FROM curriculums WHERE course_id = ? AND year_level = ? AND semester = ? AND status = 'Active'", [$course_id, $year, $sem]);
    }

    public function enrollStudent($student_id, $subjects, $sy, $sem) {
        foreach ($subjects as $subject_id) {
            $exists = $this->db->fetch("SELECT id FROM enrollments WHERE student_id=? AND curriculum_id=? AND school_year=? AND semester=?", [$student_id, $subject_id, $sy, $sem]);
            if (!$exists) {
                $this->db->insert($this->table, ['student_id'=>$student_id, 'curriculum_id'=>$subject_id, 'school_year'=>$sy, 'semester'=>$sem, 'status'=>'Enrolled']);
            }
        }
        return true;
    }

    // ⭐ SEARCH STUDENT (AUTOCOMPLETE)
    public function searchStudents($keyword) {
        return $this->db->fetchAll("
            SELECT id, student_id, CONCAT(last_name, ', ', first_name) as fullname 
            FROM students 
            WHERE student_id LIKE ? OR last_name LIKE ? OR first_name LIKE ?
            ORDER BY last_name ASC LIMIT 10
        ", ["%$keyword%", "%$keyword%", "%$keyword%"]);
    }

    // ⭐ SEARCH MASTERLIST (ENROLLED)
    public function searchMasterlist($keyword) {
        return $this->db->fetchAll("
            SELECT DISTINCT s.id, s.student_id, CONCAT(s.last_name, ', ', s.first_name) as fullname, c.code as course_code, s.year_level
            FROM enrollments e
            JOIN students s ON e.student_id = s.id
            JOIN courses c ON s.course_id = c.id
            WHERE s.student_id LIKE ? OR s.last_name LIKE ? OR s.first_name LIKE ?
            ORDER BY s.last_name ASC
        ", ["%$keyword%", "%$keyword%", "%$keyword%"]);
    }

    public function getStudentSubjects($student_id) {
        return $this->db->fetchAll("SELECT e.id, sub.name, sub.description, e.school_year, e.semester, e.status FROM enrollments e JOIN curriculums sub ON e.curriculum_id = sub.id WHERE e.student_id = ? ORDER BY e.school_year DESC, e.semester DESC", [$student_id]);
    }
}
?>