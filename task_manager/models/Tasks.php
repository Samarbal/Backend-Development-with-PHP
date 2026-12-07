<?php
// models/Task.php

class Task {
    private $conn;
    private $table_name = "tasks";

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    // 1.get all tasks from the database
    public function getAll() {
        try {
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Task Model [getAll] Error: " . $e->getMessage());
            throw new Exception("فشل في جلب قائمة المهام من قاعدة البيانات.");
        }
    }

    // 2. get a single task by its ID
    public function getById($id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Task Model [getById] Error: " . $e->getMessage());
            throw new Exception("فشل في جلب تفاصيل المهمة المطلوب.");
        }
    }

    // 3. create a new task
    public function create($title, $description) {
        try {
            $query = "INSERT INTO " . $this->table_name . " (title, description) VALUES (:title, :description)";
            $stmt = $this->conn->prepare($query);

            // connect to the database to prevent SQL injection attacks by binding parameters
            $stmt->bindParam(':title', $title, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Task Model [create] Error: " . $e->getMessage());
            throw new Exception("فشل في إضافة المهمة الجديدة.");
        }
    }

    // 4. update an existing task
    public function update($id, $title, $description, $status) {
        try {
            $query = "UPDATE " . $this->table_name . " 
                      SET title = :title, description = :description, status = :status 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':title', $title, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Task Model [update] Error: " . $e->getMessage());
            throw new Exception("فشل في تحديث المهمة.");
        }
    }

    // 5. delete a task
    public function delete($id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Task Model [delete] Error: " . $e->getMessage());
            throw new Exception("فشل في حذف المهمة.");
        }
    }
}