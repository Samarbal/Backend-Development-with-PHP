<?php

class Database {

//  class properties for database connection
    private $host = 'localhost';
    private $db_name = 'admissions_db';
    private $username = 'root';
    private $password = '';

    public function getConnection() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $pdo = new PDO($dsn, $this->username, $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            return $pdo;
        } catch (PDOException $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
}
