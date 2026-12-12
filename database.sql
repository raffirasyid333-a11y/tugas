CREATE DATABASE IF NOT EXISTS daftar_tugas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE daftar_tugas;

CREATE TABLE IF NOT EXISTS tugas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  mata_kuliah VARCHAR(100) DEFAULT NULL,
  deadline DATE DEFAULT NULL,
  selesai TINYINT(1) NOT NULL DEFAULT 0,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tugas (judul, mata_kuliah, deadline, selesai) VALUES
('Makalah Sistem Informasi', 'Sistem Informasi', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 0),
('Latihan Soal Kalkulus Bab 4', 'Kalkulus', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 1);