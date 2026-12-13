CREATE DATABASE IF NOT EXISTS erdi_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE erdi_portfolio;

CREATE TABLE IF NOT EXISTS admins(
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS profile(
  id INT PRIMARY KEY,
  name VARCHAR(100),
  headline VARCHAR(150),
  tagline VARCHAR(150),
  location VARCHAR(100),
  education VARCHAR(150),
  status_text VARCHAR(100),
  status_badge VARCHAR(100),
  cv_url VARCHAR(255),
  short_bio TEXT,
  about TEXT,
  identity TEXT,
  photo VARCHAR(255),
  email VARCHAR(150),
  github VARCHAR(255),
  linkedin VARCHAR(255),
  instagram VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS experiences(
  id INT AUTO_INCREMENT PRIMARY KEY,
  role VARCHAR(150),
  company VARCHAR(150),
  period VARCHAR(100),
  description TEXT,
  logo VARCHAR(255),
  sort_order INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS skills(
  id INT AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(100),
  name VARCHAR(100),
  logo VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS projects(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  description TEXT,
  tags VARCHAR(255),
  url VARCHAR(255),
  github_url VARCHAR(255),
  details TEXT,
  image VARCHAR(255),
  sort_order INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS certificates(
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150),
  issuer VARCHAR(150),
  issued_date VARCHAR(50),
  image VARCHAR(255),
  url VARCHAR(255),
  sort_order INT DEFAULT 0
);

INSERT INTO admins(username,password) VALUES ('admin', '$2y$10$92IXUNp9bJQ9fWQjJQYlAOHwG5j4mQw8VJQW8h3wqQm1fY4nF1c1K') ON DUPLICATE KEY UPDATE username=username;

INSERT INTO profile (id,name,headline,tagline,location,education,status_text,status_badge,cv_url,short_bio,about,identity,photo,email,github,linkedin,instagram) VALUES(
  1,
  'Erdi Erlangga',
  'Web Developer & Technical Support',
  'Teknologi Itu Indah.',
  '',
  'SMK Negeri 1 Adiwerna — TJKT',
  'Pelajar',
  'Terbuka untuk Peluang',
  '',
  'Saya tertarik pada Web Development, System Administration, Networking, Cloud Computing, dan Graphic Design. Saya senang membangun solusi digital melalui proyek nyata dan terus belajar teknologi baru.',
  'Saya adalah pelajar SMK Negeri 1 Adiwerna dengan latar belakang Teknik Komputer dan Jaringan. Saya memiliki pengalaman praktik di Technical Support, pengembangan website WordPress, administrasi Linux, jaringan komputer, Docker, dan desain grafis. Saya terbiasa belajar melalui praktik langsung, proyek pribadi, kursus, dan platform pembelajaran teknis.',
  'Pelajar TJKT yang berfokus pada web development, technical support, administrasi sistem, networking, dan desain digital.',
  '',
  'erdierlangga1975@gmail.com',
  'https://github.com/captang01',
  'https://www.linkedin.com/in/erdi-erlangga-5328b5380/',
  'https://www.instagram.com/anggawoy._/'
)
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO experiences(role,company,period,description,sort_order) VALUES
('Technical Support Engineer','Vodeco','Jul 2026 — Sekarang','Mendukung kebutuhan teknis dan website, termasuk pengelolaan serta revisi website berbasis WordPress. Terlibat dalam pembuatan dan pengembangan website untuk kebutuhan digital.','1'),
('Student — Red Hat','Red Hat','Jul 2025 — Sekarang','Mempelajari administrasi sistem Linux Enterprise, termasuk konfigurasi, pengelolaan user dan permission, service, proses, serta dasar otomasi dan pengelolaan server berbasis RHEL.','2'),
('Student — Cybersecurity','TryHackMe','Okt 2025 — Sekarang','Mendalami fundamental keamanan siber dan ethical hacking melalui pembelajaran berbasis praktik, termasuk analisis, troubleshooting, keamanan sistem, dan jaringan.','3'),
('Student — Teknik Komputer dan Jaringan','SMK Negeri 1 Adiwerna','Jul 2024 — 2026','Mempelajari jaringan komputer, administrasi sistem, Linux, web development, troubleshooting, virtualisasi, serta teknologi infrastruktur IT.','4'),
('Desainer Pengalaman Pengguna','Canva','Mei 2021 — Sekarang','Membuat desain visual untuk personal branding, media sosial, presentasi, dan konten digital dengan memperhatikan tipografi, komposisi, warna, dan hierarki visual.','5');

INSERT INTO skills(category,name) VALUES
('Web Development','HTML & CSS'),('Web Development','JavaScript'),('Web Development','PHP & MySQL'),('Web Development','WordPress'),('Web Development','Laravel — dasar'),
('System & Server','Linux: Debian, Ubuntu, Red Hat'),('System & Server','Apache / Nginx'),('System & Server','Docker & Docker Compose'),('System & Server','SSH & Server Administration'),('System & Server','Virtualisasi'),
('Networking','TCP/IP & Subnetting'),('Networking','VLAN & DHCP'),('Networking','MikroTik'),('Networking','Cisco Packet Tracer'),('Networking','UTP & Fiber Optic — dasar'),
('Design & Soft Skills','Canva & Graphic Design'),('Design & Soft Skills','Time Management'),('Design & Soft Skills','Problem Solving'),('Design & Soft Skills','Teamwork');

INSERT INTO projects(name,description,tags,url,image,sort_order) VALUES
('Erdi Finance','Dashboard keuangan berbasis PHP dan MySQL untuk mencatat pemasukan, pengeluaran, transaksi, dan visualisasi data.','PHP, MySQL, JavaScript, Chart.js','',NULL,1),
('AnggaDigitaru','Website layanan IT dan produk digital dengan halaman layanan, produk, kontak, serta rencana pengelolaan konten melalui admin.','PHP, MySQL, HTML/CSS','',NULL,2),
('DockerLearn','Website pembelajaran Docker berbasis multi-container dengan PHP Apache, MySQL, phpMyAdmin, dan Nginx reverse proxy.','Docker, Compose, PHP, MySQL, Nginx','',NULL,3),
('Server Monitoring Dashboard','Dashboard monitoring server berbasis web untuk menampilkan status dan metrik sistem serta pengelolaan server.','PHP, MySQL, JavaScript, Monitoring','',NULL,4);
