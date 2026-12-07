-- Database: servis_komputer
-- Jalankan di phpMyAdmin (XAMPP)

CREATE DATABASE IF NOT EXISTS servis_komputer CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE servis_komputer;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT 'default.jpg',
    role ENUM('admin','teknisi','pelanggan') DEFAULT 'pelanggan',
    google_id VARCHAR(100) DEFAULT NULL,
    facebook_id VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20),
    alamat TEXT,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Servis
CREATE TABLE IF NOT EXISTS servis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_servis VARCHAR(20) UNIQUE NOT NULL,
    pelanggan_id INT,
    jenis_perangkat ENUM('Laptop','PC Desktop','Printer','Monitor','Lainnya') DEFAULT 'Laptop',
    merek VARCHAR(50),
    model VARCHAR(50),
    keluhan TEXT NOT NULL,
    status ENUM('Masuk','Diagnosa','Proses','Selesai','Diambil','Dibatalkan') DEFAULT 'Masuk',
    biaya DECIMAL(12,2) DEFAULT 0,
    teknisi_id INT DEFAULT NULL,
    tanggal_masuk DATE,
    tanggal_selesai DATE DEFAULT NULL,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE SET NULL
);

-- Tabel Sparepart
CREATE TABLE IF NOT EXISTS sparepart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    stok INT DEFAULT 0,
    harga DECIMAL(12,2) DEFAULT 0,
    supplier VARCHAR(100),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Transaksi Sparepart
CREATE TABLE IF NOT EXISTS transaksi_sparepart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    servis_id INT,
    sparepart_id INT,
    qty INT DEFAULT 1,
    harga_satuan DECIMAL(12,2),
    FOREIGN KEY (servis_id) REFERENCES servis(id) ON DELETE CASCADE,
    FOREIGN KEY (sparepart_id) REFERENCES sparepart(id) ON DELETE SET NULL
);

-- Tabel Feedback
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100),
    rating INT CHECK (rating BETWEEN 1 AND 5),
    pesan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Notifikasi
CREATE TABLE IF NOT EXISTS notifikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    judul VARCHAR(150),
    pesan TEXT,
    dibaca TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Riwayat Status
CREATE TABLE IF NOT EXISTS riwayat_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    servis_id INT,
    status_lama VARCHAR(50),
    status_baru VARCHAR(50),
    keterangan TEXT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data dummy
INSERT INTO users (nama, email, password, role) VALUES
('Admin Servis', 'admin@serviskomputer.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Teknisi Budi', 'budi@serviskomputer.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teknisi');

INSERT INTO pelanggan (nama, no_hp, alamat, email) VALUES
('Ahmad Rizki', '081234567890', 'Jl. Merdeka No. 10, Jakarta', 'ahmad@email.com'),
('Siti Nurhaliza', '081298765432', 'Jl. Sudirman No. 25, Bandung', 'siti@email.com');

INSERT INTO sparepart (nama, kategori, stok, harga, supplier) VALUES
('SSD 512GB NVMe', 'Storage', 25, 850000, 'Kingston'),
('RAM DDR4 8GB', 'Memory', 40, 450000, 'Corsair'),
('Keyboard Laptop Universal', 'Peripheral', 15, 150000, 'Logitech'),
('Baterai Laptop', 'Power', 10, 350000, 'OEM'),
('Pasta Thermal', 'Cooling', 50, 25000, 'Arctic');

INSERT INTO servis (kode_servis, pelanggan_id, jenis_perangkat, merek, model, keluhan, status, biaya, tanggal_masuk) VALUES
('SRV-2026-001', 1, 'Laptop', 'ASUS', 'VivoBook 14', 'Tidak bisa menyala, lampu power berkedip', 'Proses', 350000, CURDATE()),
('SRV-2026-002', 2, 'PC Desktop', 'Custom', 'Ryzen 5', 'Overheat dan blue screen', 'Diagnosa', 0, CURDATE());

-- Tabel Verifikasi Email
CREATE TABLE IF NOT EXISTS email_verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL,
    nama VARCHAR(100) DEFAULT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(email)
);

-- Tabel Remember Me (simpan login)
CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    device VARCHAR(150) DEFAULT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(user_id),
    INDEX(token)
);
