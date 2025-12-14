<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../app/core/autoload.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    $dbHelper = new DbHelper($pdo);
    $validator = new Validator($dbHelper);
    $model = new EnrollmentModel($dbHelper);
    $controller = new EnrollmentController($model, $validator);

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        echo json_encode($controller->handleRequest($_GET));
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo json_encode($controller->store($_POST));
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>