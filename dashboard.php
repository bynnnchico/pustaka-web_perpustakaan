<?php
require 'config.php'; require_login();
if (!is_staff()) { header('Location: catalog.php'); exit; }
$title='Dashboard'; $page='dashboard';
$stats=[
 ['Total Buku',$pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn(),'▤','blue'],
 ['Total Anggota',$pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn(),'♙','purple'],
 ['Sedang Dipinjam',$pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status='dipinjam'")->fetchColumn(),'⇄','orange'],
 ['Kategori Buku',$pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn(),'▧','green'], ['Buku Terlambat',$pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status='dipinjam' AND tanggal_kembali<CURDATE()")->fetchColumn(),'!','red']
];
$recent=$pdo->query("SELECT p.*,a.nama anggota FROM peminjaman p JOIN anggota a ON a.id_anggota=p.id_anggota ORDER BY p.id_pinjam DESC LIMIT 5")->fetchAll();
require 'partials/header.php'; ?>
<div class="welcome"><div><div class="eyebrow light">RINGKASAN PERPUSTAKAAN</div><h1>Selamat datang, <?=e($_SESSION['user']['nama'])?> 👋</h1><p>Berikut ringkasan aktivitas perpustakaan hari ini.</p></div><div class="welcome-art">▤</div></div>
<div class="stat-grid"><?php foreach($stats as $s): ?><div class="stat-card"><div class="stat-icon <?=$s[3]?>"><?=$s[2]?></div><div><span><?=$s[0]?></span><strong><?=$s[1]?></strong><small>Data tersimpan</small></div></div><?php endforeach; ?></div>
<?php $lowStock=$pdo->query("SELECT judul,stok FROM buku WHERE stok<=2 ORDER BY stok ASC,judul ASC LIMIT 5")->fetchAll(); ?>
<?php if($lowStock): ?><div class="notice-panel"><div><b>Perhatian: stok buku menipis</b><p class="muted">Beberapa koleksi memiliki stok 2 atau kurang.</p></div><div class="notice-books"><?php foreach($lowStock as $book): ?><span><?=e($book['judul'])?> <b>(<?=$book['stok']?>)</b></span><?php endforeach; ?></div></div><?php endif; ?>
<div class="section-head"><div><h2>Menu pengelolaan</h2><p class="muted">Akses fitur utama perpustakaan dengan cepat.</p></div></div>
<div class="quick-grid">
<a class="quick-card" href="books.php"><div class="quick-icon blue">▤</div><div><b>Data Buku</b><small>Tambah dan kelola koleksi buku</small></div><span>→</span></a>
<a class="quick-card" href="members.php"><div class="quick-icon purple">♙</div><div><b>Data Anggota</b><small>Kelola data anggota perpustakaan</small></div><span>→</span></a>
<?php if(is_superadmin()): ?><a class="quick-card" href="users.php"><div class="quick-icon purple">♙</div><div><b>Kelola Akun</b><small>Atur akun admin dan anggota</small></div><span>→</span></a><?php endif; ?>
<a class="quick-card" href="overdue.php"><div class="quick-icon orange">!</div><div><b>Buku Terlambat</b><small>Pantau pinjaman yang melewati batas</small></div><span>→</span></a><a class="quick-card" href="loans.php"><div class="quick-icon orange">⇄</div><div><b>Peminjaman</b><small>Catat pinjam dan pengembalian</small></div><span>→</span></a>
<a class="quick-card" href="catalog.php"><div class="quick-icon green">⌕</div><div><b>Katalog Buku</b><small>Cari koleksi buku yang tersedia</small></div><span>→</span></a></div>
<div class="section-head"><div><h2>Transaksi terbaru</h2><p class="muted">Aktivitas peminjaman terakhir.</p></div><a class="text-link" href="loans.php">Lihat semua →</a></div>
<div class="panel table-wrap"><table><thead><tr><th>ID</th><th>Anggota</th><th>Tanggal Pinjam</th><th>Batas Kembali</th><th>Status</th></tr></thead><tbody>
<?php if(!$recent): ?><tr><td colspan="5" class="empty">Belum ada transaksi peminjaman.</td></tr><?php endif; ?>
<?php foreach($recent as $r): ?><tr><td>#<?=e($r['id_pinjam'])?></td><td><b><?=e($r['anggota'])?></b></td><td><?=e($r['tanggal_pinjam'])?></td><td><?=e($r['tanggal_kembali'])?></td><td><span class="status <?=$r['status']==='dipinjam'?'warning':'success'?>"><?=e(ucfirst($r['status']))?></span></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require 'partials/footer.php'; ?>
