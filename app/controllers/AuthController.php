<?php
require_once __DIR__ . "/../models/User.php";

class AuthController {
    private $modeluser;

    public function __construct()
    {
        $this->modeluser = new User();
    }
    public function Login() {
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
    public function Register() {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $error = $this->verifyRegister($username, $password);
            if (!$error) {
                $this->modeluser->Register($username, $password);
            }
        }
        require __DIR__ . "/../views/auth/register.php";
    }
    private function verifyRegister($username, $password) {
        $trimusername = trim($username);
        $trimpassword = trim($password);
        if (empty($trimusername)) 
            return "Username tidak boleh kosong";
        if (empty($trimpassword)) 
            return "Password tidak boleh kosong";
        if (strlen($trimpassword) < 8)
            return "Password harus lebih dari 8 karakter!";
    }
}
?>