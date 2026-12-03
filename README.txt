SISTEM MANAJEMEN PERPUSTAKAAN & E-CATALOG
Dibuat berdasarkan laporan project minggu 1 dan minggu 2.

CARA MENJALANKAN DI LARAGON
1. Ekstrak folder perpustakaan_web ke C:\laragon\www\
2. Jalankan Laragon, lalu klik Start All.
3. Buka http://localhost/phpmyadmin
4. Import file database.sql.
5. Buka http://localhost/perpustakaan_web/login.php

AKUN DEMO
Petugas: username admin | password admin123
Anggota: username anggota | password anggota123

FITUR
- Login multi-role dan session guard.
- Dashboard petugas.
- CRUD buku, kategori, dan anggota.
- E-Catalog dengan pencarian judul/penulis dan filter kategori.
- Peminjaman dengan masa 7 hari, maksimal 3 buku aktif per anggota.
- Pengembalian dan denda otomatis Rp1.000 per hari keterlambatan.
- Riwayat peminjaman anggota.
- Laporan transaksi berdasarkan rentang tanggal dan cetak.

CATATAN
- Database menggunakan MySQL/MariaDB dengan nama database `perpustakaan`.
- Konfigurasi database ada di config.php (default Laragon: user root, password kosong).
- Akun demo memakai password sederhana agar mudah dicoba di lingkungan lokal. Untuk penggunaan nyata, gunakan password_hash/password_verify dan pengelolaan akun yang aman.
- Sesuaikan aturan denda, durasi, dan batas pinjam dengan kebijakan perpustakaan sekolah.

FITUR TAMBAHAN
- Dashboard menampilkan jumlah pinjaman terlambat dan peringatan stok rendah.
- Halaman Buku Terlambat menampilkan hari keterlambatan serta estimasi denda.
- Laporan transaksi dapat dicetak atau diunduh sebagai CSV.
- Password demo akan otomatis diubah menjadi hash setelah login pertama.

ROLE SUPERADMIN (FITUR BARU)
- Login sebagai Superadmin: pilih role Superadmin, username `superadmin`, password `superadmin123`.
- Superadmin dapat mengakses menu Kelola Akun untuk membuat, mengubah, dan menghapus akun Admin/Petugas serta Anggota.
- Akun anggota harus dihubungkan dengan data anggota yang sudah dibuat pada menu Data Anggota.
- Admin/Petugas tetap dapat mengelola operasional perpustakaan, tetapi tidak dapat membuka Kelola Akun.
- Untuk database baru, import database.sql seperti biasa.
- Untuk database lama, jalankan seluruh isi `upgrade_superadmin.sql` melalui tab SQL di phpMyAdmin. Script ini juga memperbaiki akun Superadmin yang sudah ada dengan password demo di atas.
- Password akun baru disimpan menggunakan password_hash. Password demo Superadmin otomatis di-hash saat login pertama.
