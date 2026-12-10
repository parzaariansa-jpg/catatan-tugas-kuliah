CREATE DATABASE IF NOT EXISTS catatan_tugas_kuliah
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catatan_tugas_kuliah;

CREATE TABLE IF NOT EXISTS tugas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  mata_kuliah VARCHAR(120) NOT NULL,
  tenggat DATE NOT NULL,
  status ENUM('Belum','Selesai') NOT NULL DEFAULT 'Belum',
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tugas (judul, mata_kuliah, tenggat, status) VALUES
('Tugas akhir website kelompok', 'Komputer dan Pemrograman', '2026-12-15', 'Belum'),
('Makalah analisis UAS', 'Pengantar Ilmu Politik', '2026-12-18', 'Belum'),
('Laporan praktikum', 'Pancasila', '2026-12-10', 'Selesai');
