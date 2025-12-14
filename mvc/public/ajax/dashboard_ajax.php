<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../app/core/autoload.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    $helper = new DbHelper($pdo);

    // 1. Bilangin ang records
    $students = $helper->fetch("SELECT COUNT(*) as total FROM students")['total'];
    $courses = $helper->fetch("SELECT COUNT(*) as total FROM courses")['total'];
    $curriculums = $helper->fetch("SELECT COUNT(*) as total FROM curriculums")['total'];

    // 2. Kunin ang Recent Students (With Join for Course Name)
    $recent = $helper->fetchAll("
        SELECT s.student_id, s.year_level, c.code as course_code,
        CONCAT(s.first_name, ' ', s.last_name) as fullname
        FROM students s 
        LEFT JOIN courses c ON s.course_id = c.id 
        ORDER BY s.id DESC LIMIT 5
    ");

    echo json_encode([
        'status' => 'success',
        'counts' => [
            'students' => $students,
            'courses' => $courses,
            'curriculums' => $curriculums
        ],
        'recent' => $recent
    ]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>