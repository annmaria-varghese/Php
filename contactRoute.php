<?php
require_once('../controller/contacts.php');

header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';
$data = json_decode(file_get_contents('php://input'), true);



switch ($action) {
    case 'getAll':
        $controller = new ContactsController();
        echo json_encode($controller->getAllContacts());
        break;
    
    case 'editContacts':
        $controller = new ContactsController();
        echo json_encode($controller->editContacts($data));
        break;
    
    case 'deleteContacts':
        $controller = new ContactsController();        
        echo json_encode($controller->deleteContacts($data));
        break;
        
    case 'addContacts':
        $controller = new ContactsController();
        echo json_encode($controller->addContacts($data));
        break;
   
    
   
   default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}