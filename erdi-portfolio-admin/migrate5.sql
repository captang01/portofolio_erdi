-- Jalankan sekali pada database lama untuk menambah detail proyek.
USE erdi_portfolio;
ALTER TABLE projects ADD COLUMN github_url VARCHAR(255) AFTER url;
ALTER TABLE projects ADD COLUMN details TEXT AFTER github_url;