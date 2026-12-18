-- =============================================================================
-- Basis Data: simaset
-- Sistem Manajemen Multi-Tabel Sederhana (SIMASET)
-- Sesuai Spesifikasi SRS Bab 5 (Model Data) & Class Diagram
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `simaset`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `simaset`;

-- -----------------------------------------------------------------------------
-- Tabel 1: pengguna
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pengguna` (
    `id_pengguna` INT(11) NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_pengguna`),
    UNIQUE KEY `uq_pengguna_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Tabel 2: produk
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produk` (
    `id_produk` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_produk` VARCHAR(100) NOT NULL,
    `harga` INT(11) NOT NULL,
    `stok` INT(11) NOT NULL,
    PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Data Awal (Opsional)
-- -----------------------------------------------------------------------------
INSERT INTO `pengguna` (`nama`, `email`) VALUES
    ('Andi Pratama', 'andi.pratama@ipwija.ac.id'),
    ('Siti Rahmawati', 'siti.rahma@ipwija.ac.id');

INSERT INTO `produk` (`nama_produk`, `harga`, `stok`) VALUES
    ('Laptop ASUS VivoBook 14', 7500000, 10),
    ('Mouse Wireless Logitech', 250000, 25);
