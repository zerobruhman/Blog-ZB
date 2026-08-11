<?php
class Csrf {
    public static function GenerateToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] == bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    public static function Field() {
        $token = self::GenerateToken();
        return '<input type="hidden" name="csrf_token" value="'. $token .'">';
    }
    public static function VerifyToken() {
        $token = $_POST['csrf_token'] ?? '';
        $session_token = $_SESSION['csrf_token'];
        if (!hash_equals($session_token, $token))
            http_response_code(405);
            die("CSRF token invalid!");
    }
}
?>