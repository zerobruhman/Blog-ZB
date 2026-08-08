<?php
require_once __DIR__ . "/../app/controllers/AuthController.php";

$AuthController = new AuthController();

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case "login":
        $AuthController->Login();
        break;
    case "register":
        $AuthController->Register();
        break;
    case "main":
        require __DIR__ . "/../app/views/main/home.php";
    default:
        $AuthController->Login();
        break;
}
?>