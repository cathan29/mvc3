<?php
// Set the content type to JSON
header('Content-Type: application/json');

// 1. Autoload all your classes
require_once __DIR__ . '/../../app/core/autoload.php';

// 2. Check for a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// 3. Get the requested action from the form data
$action = $_POST['action'] ?? null;

// 4. Instantiate the controller
$authController = new AuthController();
$response = null;

// 5. Route the action to the correct controller method
switch ($action) {
    case 'login':
        $response = $authController->login($_POST);
        break;
    default:
        $response = ['status' => 'error', 'message' => 'No valid action specified.'];
}

// 6. Echo the final JSON response
echo json_encode($response);
exit;
?>