-- =====================================================
-- SIPERUM - Sistem Pelaporan Fasilitas Umum Rusak
-- Database Setup
-- =====================================================

CREATE DATABASE IF NOT EXISTS pelaporan_fasilitas;
USE pelaporan_fasilitas;

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','masyarakat') DEFAULT 'masyarakat',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel kategori
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100)
);

-- Tabel laporan
CREATE TABLE IF NOT EXISTS laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    kategori_id INT,
    judul VARCHAR(255),
    deskripsi TEXT,
    foto VARCHAR(255),
    latitude VARCHAR(100),
    longitude VARCHAR(100),
    alamat TEXT,
    status ENUM('menunggu','diproses','selesai') DEFAULT 'menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- =====================================================
-- DATA AWAL
-- =====================================================

-- Admin default (password: admin123)
INSERT INTO users (nama, email, password, role) VALUES
('Administrator', 'admin@siperum.com', MD5('admin123'), 'admin');

-- Kategori default
INSERT INTO kategori (nama_kategori) VALUES
('Jalan Berlubang'),
('Lampu Jalan Mati'),
('Jembatan Rusak'),
('Saluran Air Tersumbat'),
('Taman Rusak'),
('Fasilitas Olahraga Rusak'),
('Halte Bus Rusak'),
('Trotoar Rusak');
