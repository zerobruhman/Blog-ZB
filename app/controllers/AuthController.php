<?php
require_once __DIR__ . "/../models/User.php";

class AuthController {
    private $modeluser;

    function __construct()
    {
        $this->modeluser = new User();
    }
    function Login() {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->modeluser->searchUserbyUsername($username);
            if (password_verify($password, $user['password'])) { 
                $_SESSION['login'] = true;
                $_SESSION['username'] = $user["username"];
                $_SESSION['role'] = $user['role'];
                $_SESSION['user_id'] = $user['id'];
                
                header("Location: index.php?action=main");
                exit();
        }
        }
        require __DIR__ . "/../views/auth/login.php";
    }
}
?>