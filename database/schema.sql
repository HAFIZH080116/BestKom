-- SQL DATABASE DDL FOR BESTKOM
-- Database Name: bestkom

CREATE DATABASE IF NOT EXISTS `bestkom` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `bestkom`;

-- 1. Pembuatan Tabel user
CREATE TABLE IF NOT EXISTS `user` (
    `id_user` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `no` VARCHAR(20) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'user') NOT NULL,
    CONSTRAINT `uni_user_email` UNIQUE (`email`),
    CONSTRAINT `uni_user_username` UNIQUE (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Pembuatan Tabel produk
CREATE TABLE IF NOT EXISTS `produk` (
    `id_produk` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_produk` VARCHAR(150) NOT NULL,
    `harga_satuan` DECIMAL(15,2) NOT NULL,
    `deskripsi` TEXT NULL,
    `stock` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Pembuatan Tabel transaksi
CREATE TABLE IF NOT EXISTS `transaksi` (
    `id_transaksi` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_user` BIGINT UNSIGNED NOT NULL,
    `tanggal_transaksi` DATETIME NOT NULL,
    CONSTRAINT `fk_transaksi_user` 
        FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) 
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Pembuatan Tabel detail_transaksi
CREATE TABLE IF NOT EXISTS `detail_transaksi` (
    `id_transaksi` BIGINT UNSIGNED NOT NULL,
    `id_produk` BIGINT UNSIGNED NOT NULL,
    `jumlah` INT NOT NULL,
    `harga_satuan` DECIMAL(15,2) NOT NULL,
    `total_pembayaran` DECIMAL(15,2) NOT NULL,
    `metode_pembayaran` VARCHAR(50) NOT NULL,
    `status_pembayaran` ENUM('Pending', 'Proses', 'Lunas') DEFAULT 'Pending',
    PRIMARY KEY (`id_transaksi`, `id_produk`),
    CONSTRAINT `fk_detail_transaksi_transaksi` 
        FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) 
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_detail_transaksi_produk` 
        FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) 
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
