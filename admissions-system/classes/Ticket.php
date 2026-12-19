<?php

require_once __DIR__ . '/Logger.php';

class Ticket {
    //class properties
    private $conn;
    private $table = 'tickets';
    private $logger;

    // constructor to initialize the database connection and logger
    public function __construct($db) {
        $this->conn = $db;
        $this->logger = new Logger();
    }

    // open a new ticket and log the action
    public function open($studentId, $subject, $category, $question) {
        $query = "INSERT INTO {$this->table} (student_id, subject, category, question, status)
                  VALUES (:student_id, :subject, :category, :question, 'open')";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':question', $question);

        if ($stmt->execute()) {
            $ticketId = $this->conn->lastInsertId();
            $this->logger->log('OPENED', $ticketId, $studentId);
            return $ticketId;
        }

        return false;
    }

    // get all tickets for a specific student (for student dashboard)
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

    //get a specific ticket by its ID and student id (for security)
    public function getById($id) {
        $query = "SELECT t.*, CONCAT(u.first_name, ' ', u.last_name) AS student_name
                  FROM {$this->table} t
                  JOIN users u ON t.student_id = u.id
                  WHERE t.id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $id = (int) $id;
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // get all tickets (for admin) 
    public function getAll() {
        return $this->getFiltered();
    }

    // get all tickets with optional filters for status and category
    public function getFiltered($status = '', $category = '') {
        $query = "SELECT t.*, CONCAT(u.first_name, ' ', u.last_name) AS student_name
                  FROM {$this->table} t
                  JOIN users u ON t.student_id = u.id
                  WHERE 1=1";

        $params = [];

        if (!empty($status)) {
            $query .= " AND t.status = :status";
            $params[':status'] = $status;
        }

        if (!empty($category)) {
            $query .= " AND t.category = :category";
            $params[':category'] = $category;
        }

        $query .= " ORDER BY t.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // update the status of a ticket (for admin) and log the action
    public function updateStatus($id, $status) {
        $query = "UPDATE {$this->table} SET status = :status WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', $status);

        return $stmt->execute();
    }

    //close a ticket by updating its status to 'closed'
    public function close($id) {
        return $this->updateStatus($id, 'closed');
    }
}
