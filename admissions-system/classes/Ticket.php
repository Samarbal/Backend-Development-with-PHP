<?php

require_once __DIR__ . '/Logger.php';

class Ticket {
    // Properties
    private $conn;
    private $table = 'tickets';
    private $logger;

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
        $this->logger = new Logger(); // prepare the logger automatically 
    }

    // open new ticket function 
    public function open($studentId, $subject, $category, $question) {
        $query = "INSERT INTO {$this->table} (student_id, subject, category, question, status) 
                  VALUES (:student_id, :subject, :category, :question, 'open')";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':question', $question);

        if ($stmt->execute()) {
            // get the ticket id 
            $ticketId = $this->conn->lastInsertId();

            // add it to the logger
            $this->logger->log('OPENED', $ticketId, $studentId);

            return $ticketId; // return the new ticket id 
        }

        return false;
    }

    // get the ticket by student id
    // 

    public function getByStudent($studentId) {
        $query = "SELECT id, subject, category, status, created_at 
                  FROM {$this->table} 
                  WHERE student_id = :student_id 
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
