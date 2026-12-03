CREATE DATABASE IF NOT EXISTS perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan;

-- Perluas daftar role agar Superadmin diterima oleh database lama.
ALTER TABLE users MODIFY role ENUM('superadmin','petugas','anggota') NOT NULL;

-- Buat akun Superadmin, atau pulihkan kredensialnya jika username sudah ada.
-- Password demo ini akan diubah menjadi password hash saat login pertama.
INSERT INTO users (username,password,nama,role,id_anggota)
VALUES ('superadmin','superadmin123','Super Administrator','superadmin',NULL)
ON DUPLICATE KEY UPDATE
  password=VALUES(password),
  nama=VALUES(nama),
  role='superadmin',
  id_anggota=NULL;
