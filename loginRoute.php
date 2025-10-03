<?php
require_once '../config/db_connection.php';
require_once '../controller/login.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // print_r($data);    
    // exit;
    if (isset($data['username']) && isset($data['password'])) {
        $userController = new loginController();
        $response = $userController->login($data['username'], $data['password']);
        echo json_encode($response);
    } else {
        echo json_encode(['error' => 'Username and password are required.']);
    }
} else {
    echo json_encode(['error' => 'Invalid request method.']);
}
?>