<?php
class AuthMiddleware {
    public static function Check() {
        if (!isset($_SESSION['login'])) {
            header("Location: index.php?action=login");
            exit();
        }
    }
}
?>