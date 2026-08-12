<?php
session_start();

require_once __DIR__ . "/../core/Csrf.php";

require_once __DIR__ . "/../app/controllers/AuthController.php";
require_once __DIR__ . "/../app/controllers/ArticleController.php";

$AuthController = new AuthController();
$ArticleController = new ArticleController();

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case "login":
        $AuthController->Login();
        break;
    case "register":
        $AuthController->Register();
        break;
    case "logout":
        $AuthController->Logout();
        break;
    case "main":
        $ArticleController->index();
        break;
    default:
        $AuthController->Login();
        break;
}
?>