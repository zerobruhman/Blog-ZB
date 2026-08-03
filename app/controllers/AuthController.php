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
            echo "Login";
        }
        require __DIR__ . "/../views/auth/login.php";
    }
}
?>