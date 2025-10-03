<?php
session_start();
require_once '../config/db_connection.php';

class ContactsController {
    private $conn;

    public function getAllContacts() {
        if (!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $this->conn = getDatabaseConnection();
        $sql = "SELECT id, name, email, phone, user_id FROM contacts WHERE user_id = :user_id";
        $userId = $_SESSION['user_id'];
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $contacts = [];
        if ($result && count($result) > 0) {
            foreach ($result as $row) {
                
                $contacts[] = [
                    'id'    => $row['id'],
                    'name'  => $row['name'],
                    'email' => $row['email'],
                    'phone' => $row['phone']
                ];
            }
        }

        return ['success' => true, 'contacts' => $contacts];
    }

    public function editContacts($request){
        if (!isset($_SESSION['user_id'])) { 
            return ['success' => false, 'message' => 'Unauthorized'];
        }      
        $this->conn = getDatabaseConnection();
        $sql = "UPDATE contacts SET name = :name, email = :email, phone = :phone WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':name', $request['name']);
        $stmt->bindParam(':email', $request['email']);
        $stmt->bindParam(':phone', $request['phone']);
        $stmt->bindParam(':id', $request['id'], PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Contact updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to update contact'];
        }         
    }                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      

    public function deleteContacts($request) {
    if (!isset($_SESSION['user_id'])) {
        return ['success' => false, 'message' => 'Unauthorized'];
    }
    $this->conn = getDatabaseConnection();
    $sql = "DELETE FROM contacts WHERE id = :id AND user_id = :user_id";
    $stmt = $this->conn->prepare($sql);  
    $stmt->bindParam(':id', $request['id'], PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT); 
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Contact deleted successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to delete contact'];
    }
    }

    public function addContacts($request) {
if (!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        $this->conn = getDatabaseConnection();
        $sql = "INSERT INTO contacts (name, email, phone, user_id) VALUES (:name, :email, :phone, :user_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':name', $request['name']);
        $stmt->bindParam(':email', $request['email']);
        $stmt->bindParam(':phone', $request['phone']);
        $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Contact added successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to add contact'];
        }
    }   
}