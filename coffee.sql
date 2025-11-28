-- 1. Buat Database
CREATE DATABASE IF NOT EXISTS db_coffeeshop;
USE db_coffeeshop;

-- 2. Tabel Menu (Manajemen Data)
CREATE TABLE menu (
    id_menu INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nama_menu VARCHAR(100) NOT NULL,
    harga_satuan DECIMAL(10, 2) NOT NULL,
    kategori VARCHAR(50) NOT NULL
);

-- 3. Tabel Transaksi (Sistem Penjualan - Master)
CREATE TABLE transaksi (
    id_transaksi INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    tanggal_waktu DATETIME NOT NULL,
    total_bayar DECIMAL(10, 2) NOT NULL,
    uang_bayar DECIMAL(10, 2) NOT NULL,
    kembalian DECIMAL(10, 2) NOT NULL
);

-- 4. Tabel Rincian Transaksi (Sistem Penjualan - Detail)
CREATE TABLE rincian_transaksi (
    id_rincian INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    id_transaksi INT(11) NOT NULL,
    id_menu INT(11) NOT NULL,
    jumlah_beli INT(5) NOT NULL,
    subtotal_item DECIMAL(10, 2) NOT NULL,
    -- Menambahkan Foreign Key (Kunci Asing)
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
    FOREIGN KEY (id_menu) REFERENCES menu(id_menu) ON DELETE CASCADE
);