CREATE DATABASE IF NOT EXISTS perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan;

CREATE TABLE IF NOT EXISTS kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
);
CREATE TABLE IF NOT EXISTS anggota (
  id_anggota INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(30) UNIQUE,
  nama VARCHAR(100) NOT NULL,
  kelas VARCHAR(30),
  kontak VARCHAR(30),
  status ENUM('aktif','nonaktif') DEFAULT 'aktif'
);
CREATE TABLE IF NOT EXISTS petugas (
  id_petugas INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  role ENUM('superadmin','petugas','anggota') NOT NULL,
  id_anggota INT NULL,
  FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS buku (
  id_buku INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  penerbit VARCHAR(100),
  tahun YEAR,
  rak VARCHAR(30),
  stok INT NOT NULL DEFAULT 0,
  sampul VARCHAR(255),
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS peminjaman (
  id_pinjam INT AUTO_INCREMENT PRIMARY KEY,
  id_anggota INT NOT NULL,
  id_petugas INT NULL,
  tanggal_pinjam DATE NOT NULL,
  tanggal_kembali DATE NOT NULL,
  tanggal_dikembalikan DATE NULL,
  status ENUM('dipinjam','dikembalikan') DEFAULT 'dipinjam',
  denda INT DEFAULT 0,
  FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota),
  FOREIGN KEY (id_petugas) REFERENCES petugas(id_petugas) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS detail_pinjam (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_pinjam INT NOT NULL,
  id_buku INT NOT NULL,
  jumlah INT NOT NULL DEFAULT 1,
  FOREIGN KEY (id_pinjam) REFERENCES peminjaman(id_pinjam) ON DELETE CASCADE,
  FOREIGN KEY (id_buku) REFERENCES buku(id_buku)
);

INSERT IGNORE INTO kategori (id_kategori,nama_kategori) VALUES
(1,'Pemrograman'),(2,'Novel'),(3,'Sains'),(4,'Sejarah');
INSERT IGNORE INTO anggota (id_anggota,nis,nama,kelas,kontak,status) VALUES
(1,'112233','Galih Pratama','XI PPLG 1','081234567890','aktif'),
(2,'112244','Nadia Putri','XI PPLG 2','081234567891','aktif');
INSERT IGNORE INTO petugas (id_petugas,nama,username,password) VALUES
(1,'Administrator','admin','admin123');
INSERT IGNORE INTO users (id_user,username,password,nama,role,id_anggota) VALUES
(1,'admin','admin123','Administrator','petugas',NULL),
(2,'anggota','anggota123','Galih Pratama','anggota',1);
INSERT IGNORE INTO buku (id_buku,id_kategori,judul,penulis,penerbit,tahun,rak,stok) VALUES
(1,1,'Dasar-Dasar Pemrograman Web','Budi Raharjo','Informatika',2024,'A-01',8),
(2,1,'Belajar PHP dan MySQL','Madcoms','Andi',2023,'A-02',5),
(3,2,'Laskar Pelangi','Andrea Hirata','Bentang',2022,'B-01',4),
(4,3,'Ensiklopedia Sains','Tim Edukasi','Erlangga',2021,'C-01',6),
(5,4,'Sejarah Indonesia','E. Kosasih','Yudhistira',2020,'D-01',3);

-- Akun Superadmin awal (password akan di-hash otomatis saat login pertama).
INSERT IGNORE INTO users (username,password,nama,role,id_anggota) VALUES
('superadmin','superadmin123','Super Administrator','superadmin',NULL);
