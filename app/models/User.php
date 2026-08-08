<?php
require_once __DIR__ . "/../../core/Database.php";

class User {
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conn;
    }

    public function Register(string $username, string $paswword) { // Pakai Hash password nya jangan lupa!
        $query = "INSERT INTO Users(username, password) VALUES (:nama, :password)";
        $hash = password_hash($paswword, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nama' => $username,
            ':password' => $hash
        ]);
    }
    public function Delete(int $id) {
        $query = "DELETE FROM Users WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        return $stmt->execute([$id]);
    }
    public function searchUserbyUsername(string $username) {
        $query = "SELECT * FROM Users WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>