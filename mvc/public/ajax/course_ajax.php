<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../app/core/autoload.php';

try {
    // 1. Setup Dependencies
    $db = new Database();
    $pdo = $db->connect();
    $dbHelper = new DbHelper($pdo);
    $validator = new Validator($dbHelper);
    $model = new CourseModel($dbHelper);
    $controller = new CourseController($model, $validator);

    // 2. Handle Requests
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        echo json_encode($controller->paginate($_GET));
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? null;
        $id = $_POST['id'] ?? null;

        if ($action === 'create') echo json_encode($controller->store($_POST));
        elseif ($action === 'update') echo json_encode($controller->update($id, $_POST));
        elseif ($action === 'delete') echo json_encode($controller->destroy($id));
        else echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>