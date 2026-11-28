-- Jalankan di phpMyAdmin (tab SQL) atau lewat terminal MySQL.
CREATE DATABASE IF NOT EXISTS db_toko;
USE db_toko;

-- Struktur tabel sama persis dengan soal; hanya ditambah ENGINE dan CHARSET
-- supaya nama mahasiswa dengan karakter khusus tersimpan dengan benar.
CREATE TABLE IF NOT EXISTS absensi_ukri (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_mahasiswa VARCHAR(100) NOT NULL,
    npm VARCHAR(20) NOT NULL,
    kelas VARCHAR(10) NOT NULL,
    status_kehadiran ENUM('Hadir', 'Sakit', 'Izin') NOT NULL,
    bukti_foto VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
