<?php
require_once 'models/SparePartTypes.php';
require_once 'config/database.php';

/**
 * Controller untuk menangani operasi CRUD spare part
 */
class SparePartController {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Membuat instance spare part sesuai jenisnya
     */
    private function createSparePartInstance($jenis) {
        switch ($jenis) {
            case 'Mesin':
                return new MesinPart($this->db);
            case 'Elektronik':
                return new ElektronikPart($this->db);
            case 'Hidrolik':
                return new HidrolikPart($this->db);
            case 'Pelumas':
                return new PelumasPart($this->db);
            default:
                return new LainnyaPart($this->db);
        }
    }

    /**
     * Menampilkan semua data spare part
     */
    public function index() {
        $data = SparePart::readAll($this->db);
        include 'views/spare_part/index.php';
    }

    /**
     * Menampilkan form tambah spare part
     */
    public function create() {
        include 'views/spare_part/create.php';
    }

    /**
     * Menyimpan data spare part baru
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $sparePart = $this->createSparePartInstance($_POST['jenis']);
            $sparePart->setKode($_POST['kode']);
            $sparePart->setNama($_POST['nama']);
            $sparePart->setStok($_POST['stok']);
            $sparePart->setHarga($_POST['harga']);

            if ($sparePart->create()) {
                header("Location: index.php");
            }
        }
    }

    /**
     * Menampilkan form edit spare part
     */
    public function edit($id) {
        $sparePart = new LainnyaPart($this->db);
        $data = $sparePart->readOne($id);
        include 'views/spare_part/edit.php';
    }

    /**
     * Mengupdate data spare part
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $sparePart = $this->createSparePartInstance($_POST['jenis']);
            $sparePart->setId($_POST['id']);
            $sparePart->setKode($_POST['kode']);
            $sparePart->setNama($_POST['nama']);
            $sparePart->setStok($_POST['stok']);
            $sparePart->setHarga($_POST['harga']);

            if ($sparePart->update()) {
                header("Location: index.php");
            }
        }
    }

    /**
     * Menghapus data spare part
     */
    public function delete($id) {
        $sparePart = new LainnyaPart($this->db);
        if ($sparePart->delete($id)) {
            header("Location: index.php");
        }
    }
}
?>