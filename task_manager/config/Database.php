<?php
// config/Database.php

class Database {
    private $host = "localhost";
    private $db_name = "task_db";
    private $username = "root";
    private $password = "";
    private $conn = null;

    // create a database connection
    public function getConnection() {
        if ($this->conn === null) {
            try {
                // construct the DSN (Data Source Name) for the PDO connection
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
                
                // set PDO options for error handling and fetch mode
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // raise exceptions on errors
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // fetch results as associative arrays
                    PDO::ATTR_EMULATE_PREPARES => false, // disable emulation of prepared statements for better security
                ];

                // create a new PDO instance for the database connection
                $this->conn = new PDO($dsn, $this->username, $this->password, $options);

            } catch (PDOException $exception) {
                // log the error message for debugging purposes
                error_log("Database Connection Error: " . $exception->getMessage());
                throw new Exception("عذراً، تعذر الاتصال بقاعدة البيانات حالياً.");
            }
        }

        return $this->conn;
    }
}