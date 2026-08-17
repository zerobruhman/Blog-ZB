<?php
require_once __DIR__ . "/../models/User.php";

class AuthController {
    private $modeluser;

    public function __construct()
    {
        $this->modeluser = new User();
    }
    public function Login() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            CSRF::VerifyToken();
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $error = $this->verifyLogin($username, $password);

            if (!$error) {
                header("Location: index.php?action=main");
                exit();
            }
        }
        require __DIR__ . "/../views/auth/login.php";
    }
    public function Register() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            CSRF::VerifyToken();
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $error = $this->verifyRegister($username, $password);
            if (!$error) {
                $this->modeluser->Register($username, $password);

                header("Location: index.php?action=login");
                exit();
            }
        }
        require __DIR__ . "/../views/auth/register.php";
    }
    public function Logout() {
        session_destroy();
        header("Location: index.php?action=login");
    }
    private function verifyLogin($username, $password) {
        $username = trim($username);

        if (empty($username)) 
            return "Username tidak boleh kosong";
        if (empty($password)) 
            return "Password tidak boleh kosong";

        $user = $this->modeluser->searchUserbyUsername($username);
        if (!$user) 
            return "User tidak terdaftar!";
        if (password_verify($password, $user['password'])) { 
            $_SESSION['login'] = true;
            $_SESSION['username'] = $user["username"];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user_id'] = $user['id'];

            return null;
        }   
        return "Username atau Password salah!";    
    }
    private function verifyRegister($username, $password) {
        $username = trim($username);
        $password = trim($password);

        if (empty($username)) 
            return "Username tidak boleh kosong";
        if (empty($password)) 
            return "Password tidak boleh kosong";
        if (strlen($password) < 8)
            return "Password harus lebih dari 8 karakter!";
    }
}
?>