-- Jalankan file ini SEKALI saja jika database "erdi_portfolio" sudah pernah
-- dibuat sebelumnya (sudah ada isinya) dan hanya perlu ditambahkan
-- kolom/tabel baru untuk fitur foto proyek & sertifikat.
--
-- Kalau kamu install dari NOL, tidak perlu menjalankan file ini —
-- cukup import database.sql saja (sudah termasuk semuanya).

USE erdi_portfolio;

-- Tambah kolom foto ke tabel proyek (aman dijalankan sekali;
-- jika kolom sudah ada, hapus baris ini sebelum menjalankan ulang)
ALTER TABLE projects ADD COLUMN image VARCHAR(255) AFTER tags;

-- Tambah kolom logo ke tabel keahlian
ALTER TABLE skills ADD COLUMN logo VARCHAR(255) AFTER name;

-- Tabel baru untuk sertifikat
CREATE TABLE IF NOT EXISTS certificates(
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150),
  issuer VARCHAR(150),
  issued_date VARCHAR(50),
  image VARCHAR(255),
  url VARCHAR(255),
  sort_order INT DEFAULT 0
);
