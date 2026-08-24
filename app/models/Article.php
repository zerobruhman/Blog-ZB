<?php
require_once __DIR__ . "/../../core/Database.php";

class Article {
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conn;
    }
    public function getAll(): array 
    {
        $query = "SELECT * FROM Artikel ORDER BY created_at DESC";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll();
    }
    public function Insert(string $judul, string $isi, string $gambar, int $user_id) : string {
        $query = "INSERT INTO Artikel (judul, isi, gambar, user_id, created_at) VALUES (:judul, :isi, :gambar, :user_id, NOW())";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ":judul" => $judul,
            ":isi" => $isi,
            ":gambar" => $gambar,
            ":user_id" => $user_id
        ]);
        return $this->conn->lastInsertId();
    }
    public function Delete(int $id) {
        $query = "DELETE FROM Artikel WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }   
}
?>