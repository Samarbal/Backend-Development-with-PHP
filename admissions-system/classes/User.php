<?php

class User{
    // properties
    private $conn; 
    private $table = 'users';

    // constructor with DB
    public function __construct($db){
        $this->conn = $db;
    }

    //  register method 
    public function register($first_name, $last_name, $email, $password) {

    //  first check if the email already exists in the database
        $checkQuery = "SELECT id FROM {$this->table}  WHERE email = :email LIMIT 1";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->execute();
        if ($checkStmt->rowCount() > 0) {
            return false; // Email already exists
        }

    
        // hashed password 
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // insert the new user into the database as a student by default
        $query = "INSERT INTO {$this->table} (first_name, last_name, email, password, role) 
                 VALUES (:first_name, :last_name, :email, :password, 'student')";
        $stmt = $this->conn->prepare($query);



        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        return $stmt->execute();
    
    }

// login  method 
//  search in the user table using email , verfiy passport , and if all true , it saves the user_id, role in the $session 
   public function login($email, $password) {
    $query = "SELECT id, password, role FROM {$this->table} WHERE email = :email LIMIT 1";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
    }
    return false;
}

// logout method
 public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = []; // destroy all session variables
        session_destroy(); // destroy the session
        return true;
    }

//  update password method
    public function changePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $query = "UPDATE {$this->table} SET password = :password  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':id', $userId);
        
        return $stmt->execute();
    }   

        // جلب بيانات المستخدم لعرضها في البروفايل
    public function getUserById($id) {
        $query = "SELECT id, first_name, last_name, email, role, created_at FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}



