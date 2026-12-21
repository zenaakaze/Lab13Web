-- Instalasi BARU: jalankan di phpMyAdmin (tab SQL).
-- Sudah termasuk kolom password_hash dan role dari Praktikum 11.
CREATE DATABASE IF NOT EXISTS lab10web
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab10web;

CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  isi TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;

INSERT INTO artikel (judul, isi) VALUES
('Belajar PHP OOP', 'Class, object, dan struktur project modular.'),
('Belajar Session', 'Autentikasi dan manajemen sesi pada PHP.'),
('Belajar API', 'REST API, JSON, dan Fetch pada web dinamis.');

-- Jadikan akun uji sebagai admin (daftar dulu lewat form registrasi):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
