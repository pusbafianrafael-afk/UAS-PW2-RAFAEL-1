-- =====================================================
-- Database untuk Aplikasi Manajemen Data Karyawan
-- UAS Pemrograman Web II
-- Nama  : Rafael Muhamad Pusbafian
-- NIM   : 251011700347
-- =====================================================

CREATE DATABASE IF NOT EXISTS db_uas_karyawan;
USE db_uas_karyawan;

-- Tabel Users (untuk Login & Registrasi)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Karyawan (Data utama yang dikelola / CRUD)
-- id baris pertama sengaja diisi dengan NIM mahasiswa sesuai ketentuan soal
CREATE TABLE IF NOT EXISTS karyawan (
    id BIGINT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL,
    departemen VARCHAR(50) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    no_telepon VARCHAR(20) DEFAULT NULL,
    tanggal_masuk DATE DEFAULT NULL,
    status ENUM('Aktif','Tidak Aktif') DEFAULT 'Aktif',
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Data awal (minimal 5 baris, baris pertama id = NIM)
INSERT INTO karyawan (id, nama_lengkap, jabatan, departemen, email, no_telepon, tanggal_masuk, status, foto) VALUES
(251011700347, 'Rafael Muhamad Pusbafian', 'Staff IT', 'Teknologi Informasi', 'rafael@company.com', '081234567890', '2024-01-15', 'Aktif', NULL),
(2, 'Siti Nurhaliza', 'Staff HRD', 'Sumber Daya Manusia', 'siti@company.com', '081234567891', '2024-02-10', 'Aktif', NULL),
(3, 'Budi Santoso', 'Manager Keuangan', 'Keuangan', 'budi@company.com', '081234567892', '2023-11-05', 'Aktif', NULL),
(4, 'Dewi Lestari', 'Staff Marketing', 'Marketing', 'dewi@company.com', '081234567893', '2024-03-20', 'Tidak Aktif', NULL),
(5, 'Ahmad Fauzi', 'Supervisor Produksi', 'Produksi', 'ahmad@company.com', '081234567894', '2023-08-12', 'Aktif', NULL);
