<?php
require_once __DIR__ . "/../../core/Database.php";

class User {
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conn;
    }

    public function Register(string $username, string $paswword) {
        $query = "INSERT INTO Users(username, password) VALUES (:nama, :password)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nama' => $username,
            ':password' => $paswword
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