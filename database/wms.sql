-- Buat database
CREATE DATABASE IF NOT EXISTS wms;
USE wms;

-- Buat tabel spare_parts
CREATE TABLE IF NOT EXISTS spare_parts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(50) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jenis ENUM('Mesin', 'Elektronik', 'Hidrolik', 'Pelumas', 'Lainnya') NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    harga DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tambah data contoh
INSERT INTO spare_parts (kode, nama, jenis, kategori, stok, harga) VALUES
('MSN001', 'Gear Box Type A', 'Mesin', 'Mechanical', 10, 1500000),
('ELK001', 'Control Panel V2', 'Elektronik', 'Electrical', 5, 2500000),
('HYD001', 'Hydraulic Pump 500cc', 'Hidrolik', 'Hydraulic', 8, 3000000),
('LUB001', 'Oil Type SAE 40', 'Pelumas', 'Lubricant', 20, 250000),
('OTH001', 'Safety Valve', 'Lainnya', 'Others', 15, 750000);