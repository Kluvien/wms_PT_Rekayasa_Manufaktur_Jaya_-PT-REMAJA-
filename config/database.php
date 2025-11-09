<?php
/**
 * Konfigurasi koneksi database menggunakan PDO
 */
class Database {
    private $host = "localhost";
    private $db_name = "wms";
    private $username = "root";
    private $password = "";
    public $conn;

    /**
     * Membuat koneksi ke database
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Koneksi error: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>