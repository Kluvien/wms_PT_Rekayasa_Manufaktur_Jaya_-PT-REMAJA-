<?php
/**
 * Class induk untuk semua jenis spare part
 */
abstract class SparePart {
    protected $id;
    protected $kode;
    protected $nama;
    protected $stok;
    protected $harga;
    protected $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Getter dan Setter
    public function getId() { return $this->id; }
    public function getKode() { return $this->kode; }
    public function getNama() { return $this->nama; }
    public function getStok() { return $this->stok; }
    public function getHarga() { return $this->harga; }

    public function setId($id) { $this->id = $id; }
    public function setKode($kode) { $this->kode = $kode; }
    public function setNama($nama) { $this->nama = $nama; }
    public function setStok($stok) { $this->stok = $stok; }
    public function setHarga($harga) { $this->harga = $harga; }

    // Method abstract yang harus diimplementasi oleh class turunan
    abstract public function getJenis();
    abstract public function getKategori();

    // Method CRUD dasar
    public function create() {
        $query = "INSERT INTO spare_parts 
                  (kode, nama, jenis, kategori, stok, harga) 
                  VALUES 
                  (:kode, :nama, :jenis, :kategori, :stok, :harga)";
        
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(":kode", $this->kode);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":jenis", $this->getJenis());
        $stmt->bindParam(":kategori", $this->getKategori());
        $stmt->bindParam(":stok", $this->stok);
        $stmt->bindParam(":harga", $this->harga);

        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE spare_parts 
                  SET kode = :kode, 
                      nama = :nama, 
                      jenis = :jenis, 
                      kategori = :kategori, 
                      stok = :stok, 
                      harga = :harga 
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":kode", $this->kode);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":jenis", $this->getJenis());
        $stmt->bindParam(":kategori", $this->getKategori());
        $stmt->bindParam(":stok", $this->stok);
        $stmt->bindParam(":harga", $this->harga);

        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM spare_parts WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public static function readAll($db) {
        $query = "SELECT * FROM spare_parts ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne($id) {
        $query = "SELECT * FROM spare_parts WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>