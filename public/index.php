<?php
require_once __DIR__ . "/../app/controllers/AuthController.php";

$AuthController = new AuthController();

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case "login":
        $AuthController->Login();
        break;
    default:
        $AuthController->Login();
        break;
}
?>