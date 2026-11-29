CREATE DATABASE IF NOT EXISTS db_futsal_oop;
USE db_futsal_oop;

-- Tabel Users (Menerapkan konsep Inheritance Admin & Pelanggan)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    no_hp VARCHAR(20) DEFAULT NULL,
    role ENUM('admin', 'pelanggan') NOT NULL DEFAULT 'pelanggan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tambahan kolom password untuk kebutuhan login
ALTER TABLE users
    ADD COLUMN password VARCHAR(255) DEFAULT NULL AFTER email;
    

-- Tabel Lapangan (Menerapkan konsep Inheritance Sintetis & Vinyl)
CREATE TABLE lapangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lapangan VARCHAR(100) NOT NULL,
    jenis_lantai ENUM('sintetis', 'vinyl') NOT NULL,
    harga_per_jam DECIMAL(10, 2) NOT NULL,
    status ENUM('tersedia', 'maintenance') DEFAULT 'tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Bookings (Entitas Utama CRUD)
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_booking VARCHAR(20) NOT NULL UNIQUE,
    pelanggan_id INT NOT NULL,
    lapangan_id INT NOT NULL,
    tanggal_main DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    durasi_jam INT NOT NULL,
    total_harga DECIMAL(12, 2) NOT NULL,
    status_booking ENUM('pending', 'confirmed', 'selesai', 'batal') DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lapangan_id) REFERENCES lapangan(id) ON DELETE CASCADE
);

-- Tabel Pembayaran (Relasi Composition dengan Bookings)
CREATE TABLE pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    metode_bayar ENUM('Transfer Bank', 'QRIS', 'Tunai') NOT NULL,
    status_bayar ENUM('Belum Lunas', 'Lunas') DEFAULT 'Lunas',
    tanggal_bayar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);


-- Data Awal (Dummy Data)
INSERT INTO users (nama, email, no_hp, role) VALUES
('Admin Futsal', 'admin@futsalzone.id', '081200000001', 'admin'),
('Anggi Pratama', 'anggi@gmail.com', '081234567890', 'pelanggan'),
('Marcella Agustin', 'marcella@gmail.com', '082298765432', 'pelanggan'),
('Rafiq Saifuddin', 'rafiq@gmail.com', '085711223344', 'pelanggan');

INSERT INTO lapangan (nama_lapangan, jenis_lantai, harga_per_jam) VALUES
('Lapangan A - Champions', 'sintetis', 120000),
('Lapangan B - Premier', 'vinyl', 150000),
('Lapangan C - Arena', 'sintetis', 100000);

INSERT INTO bookings (kode_booking, pelanggan_id, lapangan_id, tanggal_main, jam_mulai, durasi_jam, total_harga, status_booking) VALUES
('BKG-2026001', 2, 1, CURDATE(), '19:00:00', 2, 250000, 'confirmed');

INSERT INTO pembayaran (booking_id, metode_bayar, status_bayar) VALUES
(1, 'QRIS', 'Lunas');
