CREATE DATABASE IF NOT EXISTS pbo_lab11
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pbo_lab11;

CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(120) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    status_aktif VARCHAR(20) NOT NULL DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO siswa (nis, nama_lengkap, kelas, status_aktif) VALUES
('2026001', 'Alya Putri', '6A', 'Aktif'),
('2026002', 'Bima Pratama', '6A', 'Aktif'),
('2026003', 'Citra Lestari', '5A', 'Aktif');
