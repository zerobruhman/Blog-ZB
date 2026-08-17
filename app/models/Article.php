<?php
require_once __DIR__ . "/../../core/Database.php";

class Article {
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conn;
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
}
$Article = new Article();
echo $Article->Insert("Sugionno", "No way", "Kucing", 1)
?>