<?php
// classes/TicketReply.php
class TicketReply {
    private $connection;
    private $table = "ticket_replies";

    public $id;
    public $ticket_id;
    public $user_id;
    public $message;
    public $created_at;

    public function __construct($db) {
        $this->connection = $db;
    }

    public function create() {
        $query = "INSERT INTO {$this->table} (ticket_id, user_id, message)
                  VALUES (:ticket_id, :user_id, :message)";
        $stmt = $this->connection->prepare($query);

        $this->ticket_id = (int) $this->ticket_id;
        $this->user_id = (int) $this->user_id;
        $this->message = trim($this->message);

        $stmt->bindParam(':ticket_id', $this->ticket_id);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':message', $this->message);
        return $stmt->execute();
    }

    public function getByTicket($ticket_id) {
        $query = "SELECT r.*, CONCAT(u.first_name, ' ', u.last_name) AS author_name, u.role AS author_role
                  FROM {$this->table} r
                  JOIN users u ON r.user_id = u.id
                  WHERE r.ticket_id = :ticket_id
                  ORDER BY r.created_at ASC";
        $stmt = $this->connection->prepare($query);

        $ticket_id = (int) $ticket_id;
        $stmt->bindParam(':ticket_id', $ticket_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}