<?php
// controllers/TaskController.php
// it receices the request from the user and calls the appropriate methods in the Task model to perform the requested action (CRUD operations). It also handles any errors that may occur during these operations and passes the data to the view for rendering.

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Tasks.php';

class TaskController {
    private $taskModel;

    public function __construct() {
        try {
            $database = new Database();
            $dbConnection = $database->getConnection();
            $this->taskModel = new Task($dbConnection);
        } catch (Exception $e) {
            $this->renderViewWithGlobalError($e->getMessage());
            exit;
        }
    }

    // handle the incoming request and determine which action to take based on the request method and parameters. It also handles any errors that may occur during these operations and passes the data to the view for rendering.
    public function handleRequest() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'index';
        $message = '';
        $errorMessage = '';

        try {
            // Handle POST requests for create, update, and delete actions
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if ($action === 'store') {
                    $this->storeTask();
                    $message = "تمت إضافة المهمة بنجاح!";
                } elseif ($action === 'update') {
                    $this->updateTask();
                    $message = "تم تعديل المهمة بنجاح!";
                } elseif ($action === 'delete') {
                    $this->deleteTask();
                    $message = "تم حذف المهمة بنجاح!";
                }
            }
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
        }

        // set the data setting for the view
        try {
            $tasks = $this->taskModel->getAll();
            $editTask = null;

            if (isset($_GET['edit_id'])) {
                $editId = filter_var($_GET['edit_id'], FILTER_VALIDATE_INT);
                if ($editId) {
                    $editTask = $this->taskModel->getById($editId);
                }
            }

            // (View)
            require_once __DIR__ . '/../views/tasks.php';

        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
            $tasks = [];
            require_once __DIR__ . '/../views/tasks.php';
        }
    }

    // Addition logic for creating a new task
    private function storeTask() {
        $title = isset($_POST['title']) ? trim($_POST['title']) : '';
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';

        if (empty($title)) {
            throw new Exception("عنوان المهمة مطلوب ولا يمكن أن يكون فارغاً.");
        }

        $this->taskModel->create($title, $description);
    }

    // Update logic for updating an existing task
    private function updateTask() {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $title = isset($_POST['title']) ? trim($_POST['title']) : '';
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';
        $status = isset($_POST['status']) ? $_POST['status'] : 'pending';

        if (!$id || empty($title)) {
            throw new Exception("بيانات التحديث غير صالحة.");
        }

        $this->taskModel->update($id, $title, $description, $status);
    }

    // Delete logic for deleting a task
    private function deleteTask() {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            throw new Exception("معرف المهمة غير صالح للحذف.");
        }

        $this->taskModel->delete($id);
    }

    private function renderViewWithGlobalError($errorMsg) {
        $errorMessage = $errorMsg;
        $tasks = [];
        $editTask = null;
        $message = '';
        require_once __DIR__ . '/../views/tasks.php';
    }
}