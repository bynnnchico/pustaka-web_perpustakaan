<?php
require 'config.php'; require_staff();
$title='Buku Terlambat'; $page='overdue';
$rows=$pdo->query("SELECT p.id_pinjam,p.tanggal_kembali,a.nama anggota,a.kelas,b.judul,
 DATEDIFF(CURDATE(),p.tanggal_kembali) hari,
 GREATEST(DATEDIFF(CURDATE(),p.tanggal_kembali),0)*1000 denda
 FROM peminjaman p JOIN anggota a ON a.id_anggota=p.id_anggota
 JOIN detail_pinjam d ON d.id_pinjam=p.id_pinjam JOIN buku b ON b.id_buku=d.id_buku
 WHERE p.status='dipinjam' AND p.tanggal_kembali<CURDATE()
 ORDER BY p.tanggal_kembali ASC")->fetchAll();
$total=array_sum(array_column($rows,'denda'));
require 'partials/header.php'; ?>
<div class="page-heading"><div><div class="eyebrow">PEMANTAUAN SIRKULASI</div><h1>Buku Terlambat</h1><p>Daftar pinjaman yang melewati batas tanggal pengembalian.</p></div><span class="count-pill"><?=count($rows)?> transaksi</span></div>
<div class="stat-grid three">
<div class="stat-card"><div class="stat-icon orange">!</div><div><span>Transaksi terlambat</span><strong><?=count($rows)?></strong><small>Perlu ditindaklanjuti</small></div></div>
<div class="stat-card"><div class="stat-icon blue">◷</div><div><span>Estimasi total denda</span><strong class="money"><?=rupiah($total)?></strong><small>Rp1.000 per hari</small></div></div>
<div class="stat-card"><div class="stat-icon green">✓</div><div><span>Aturan pinjam</span><strong>7 hari</strong><small>Masa pinjam standar</small></div></div></div>
<div class="section-head"><div><h2>Daftar keterlambatan</h2><p class="muted">Estimasi denda dihitung Rp1.000 per hari.</p></div><input class="search-input" data-filter="#lateTable" placeholder="Cari nama atau judul buku..."></div>
<div class="panel table-wrap"><table id="lateTable"><thead><tr><th>Anggota</th><th>Buku</th><th>Batas kembali</th><th>Terlambat</th><th>Estimasi denda</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><b><?=e($r['anggota'])?></b><small class="cell-sub"><?=e($r['kelas'])?></small></td><td><?=e($r['judul'])?></td><td><?=e($r['tanggal_kembali'])?></td><td><span class="status warning"><?=$r['hari']?> hari</span></td><td><b><?=rupiah($r['denda'])?></b></td><td><a class="btn tiny primary" href="loans.php">Proses pengembalian</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="empty">Tidak ada buku yang terlambat. Semua pengembalian aman!</td></tr><?php endif; ?>
</tbody></table></div><?php require 'partials/footer.php'; ?>