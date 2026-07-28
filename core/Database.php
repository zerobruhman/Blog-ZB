<?php
require __DIR__ . "/../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/../");
$dotenv->load();

class Database {
    private $host;
    private $username;
    private $password;
    private $db;

    public $conn;

    public function __construct()
    {
        $this->host = $_ENV['DB_HOST'];
        $this->username = $_ENV['DB_USERNAME'];
        $this->password = $_ENV['DB_PASSWORD'];
        $this->db = $_ENV['DB_NAME'];

        $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];
        try {
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            echo "Koneksi berhasil!";
        }
        catch (PDOException $error) {
            die("Koneksi Gagal: " . $error->getMessage());
        }
    }
}
$db = new Database();
?>