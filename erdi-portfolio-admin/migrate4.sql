-- Jalankan sekali jika database erdi_portfolio sudah ada.
-- File ini menambahkan isi identitas untuk kartu profil interaktif.

USE erdi_portfolio;

ALTER TABLE profile ADD COLUMN identity TEXT AFTER about;