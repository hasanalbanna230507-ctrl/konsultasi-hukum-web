-- Buat database
CREATE DATABASE konsultasi_hukum_ptun;
USE konsultasi_hukum_ptun;

-- Tabel admin
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password) VALUES ('cabang sby', '4527');

-- Tabel konsultasi
CREATE TABLE konsultasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(200) NOT NULL,
    nik VARCHAR(16) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    alamat TEXT NOT NULL,
    jenis_kasus VARCHAR(100) NOT NULL,
    detail_kasus TEXT NOT NULL,
    tanggal_daftar DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('baru', 'diproses', 'fase_1', 'fase_2', 'fase_3', 'fase_4', 
                'fase_5', 'fase_6', 'fase_7', 'fase_8', 'fase_9', 'fase_10', 'selesai') DEFAULT 'baru',
    catatan_admin TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel log aktivitas
CREATE TABLE log_aktivitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_username VARCHAR(50),
    aksi VARCHAR(200),
    waktu DATETIME DEFAULT CURRENT_TIMESTAMP
);