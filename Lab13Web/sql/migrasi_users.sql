-- Jalankan di phpMyAdmin (tab SQL) pada database project Praktikum 10.
-- Cocok untuk tabel users yang BELUM berisi data.
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Pastikan email unik (lewati jika sudah ada index UNIQUE di email)
ALTER TABLE users ADD UNIQUE (email);

-- Pengayaan role: jadikan satu akun uji sebagai admin
-- (daftar dulu lewat form registrasi, lalu jalankan ini)
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
