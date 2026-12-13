-- Jalankan sekali jika database erdi_portfolio sudah ada.
-- File ini menambahkan media untuk Riwayat & Pengalaman.

USE erdi_portfolio;

ALTER TABLE experiences ADD COLUMN logo VARCHAR(255) AFTER description;