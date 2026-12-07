<?php
// index.php
// its the Single Entry Point for the application, handling all incoming requests and routing them to the appropriate controller actions.

require_once __DIR__ . '/controllers/TaskController.php';

// run the controller to handle the request and render the view
$controller = new TaskController();
$controller->handleRequest();