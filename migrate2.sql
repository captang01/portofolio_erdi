-- Jalankan file ini SEKALI jika database kamu sudah pernah dipakai
-- sebelumnya (sudah pernah import database.sql atau migrate.sql).
-- File ini menambahkan kolom baru yang dipakai tampilan terbaru:
-- tagline, lokasi, pendidikan singkat, status, dan link CV.
-- Semua kolom ini OPSIONAL — kalau dikosongkan, elemen terkait di
-- halaman depan otomatis disembunyikan, tidak akan merusak tampilan.

USE erdi_portfolio;

ALTER TABLE profile
  ADD COLUMN tagline VARCHAR(150) AFTER headline,
  ADD COLUMN location VARCHAR(100) AFTER tagline,
  ADD COLUMN education VARCHAR(150) AFTER location,
  ADD COLUMN status_text VARCHAR(100) AFTER education,
  ADD COLUMN status_badge VARCHAR(100) AFTER status_text,
  ADD COLUMN cv_url VARCHAR(255) AFTER status_badge;

-- Contoh isi (silakan ubah lewat menu Profil di admin, bukan lewat SQL):
-- UPDATE profile SET
--   tagline='Teknologi Itu Indah.',
--   location='Tegal, Jawa Tengah',
--   education='SMK Negeri 1 Adiwerna — TJKT',
--   status_text='Pelajar',
--   status_badge='Terbuka untuk Peluang',
--   cv_url=''
-- WHERE id=1;
