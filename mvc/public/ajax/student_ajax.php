<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../app/core/autoload.php';

// 1. Setup Dependencies
try {
    $db = new Database();
    $pdo = $db->connect();
    $dbHelper = new DbHelper($pdo);
    $validator = new Validator($dbHelper);
    $model = new StudentModel($dbHelper);
    $controller = new StudentController($model, $validator);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
    exit;
}

$response = null;

// 2. Route the request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // This is a GET request, so it's for pagination/listing
    try {
        $response = $controller->paginate($_GET);
    } catch (Exception $e) {
        $response = ['status' => 'error', 'message' => $e->getMessage()];
    }
} 
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // This is a POST request, so it's a C-U-D action
    $action = $_POST['action'] ?? null;
    $id = $_POST['id'] ?? null;

    try {
        switch ($action) {
            case 'create':
                $response = $controller->store($_POST);
                break;
            case 'update':
                if (!$id) throw new Exception('Missing ID for update.');
                $response = $controller->update($id, $_POST);
                break;
            case 'delete':
                if (!$id) throw new Exception('Missing ID for delete.');
                $response = $controller->destroy($id);
                break;
            default:
                $response = ['status' => 'error', 'message' => 'Invalid action.'];
        }
    } catch (Exception $e) {
        $response = ['status' => 'error', 'message' => $e->getMessage()];
    }
} 
else {
    $response = ['status' => 'error', 'message' => 'Invalid request method.'];
}

// 3. Send the final JSON response
echo json_encode($response);
exit;
?>