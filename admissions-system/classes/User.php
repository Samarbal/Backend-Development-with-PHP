<?php

class User {
    // class properties
    private $conn;
    private $table = 'users';

    // constructor to initialize the database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    //logic for registering a new user with role 'student' by default
    public function register($first_name, $last_name, $email, $password) {
        // make sure the email is unique before registering
        $checkQuery = "SELECT id FROM {$this->table} WHERE email = :email LIMIT 1";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->execute();
        if ($checkStmt->rowCount() > 0) {
            return false;
        }

        // hash the password before storing it in the database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // insert the new user into the database with role 'student'
        $query = "INSERT INTO {$this->table} (first_name, last_name, email, password, role)
                  VALUES (:first_name, :last_name, :email, :password, 'student')";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);

        return $stmt->execute();
    }

    // login logic for authenticating a user and starting a session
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

    // logout logic for ending the user session
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();
        return true;
    }

    // verify the current password before allowing a password change
    public function verifyPassword($userId, $currentPassword) {
        $query = "SELECT password FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($currentPassword, $user['password'])) {
            return true;
        }
        return false;
    }

    // change the user's password after verifying the current password
    public function changePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $query = "UPDATE {$this->table} SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':id', $userId);

        return $stmt->execute();
    }

    // get user details by ID for profile display or other purposes
    public function getUserById($id) {
        $query = "SELECT id, first_name, last_name, email, role, created_at
                  FROM {$this->table}
                  WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
