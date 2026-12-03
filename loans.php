<?php
require 'config.php'; require_staff(); $title='Peminjaman'; $page='loans'; $msg='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['pinjam'])){
 $aid=(int)$_POST['id_anggota'];$bid=(int)$_POST['id_buku'];$today=date('Y-m-d');$due=date('Y-m-d',strtotime('+7 days'));
 $pdo->beginTransaction();try{
  $q=$pdo->prepare("SELECT * FROM anggota WHERE id_anggota=? FOR UPDATE");$q->execute([$aid]);$a=$q->fetch();
  $q=$pdo->prepare("SELECT * FROM buku WHERE id_buku=? FOR UPDATE");$q->execute([$bid]);$b=$q->fetch();
  $q=$pdo->prepare("SELECT COALESCE(SUM(dp.jumlah),0) FROM peminjaman p JOIN detail_pinjam dp ON p.id_pinjam=dp.id_pinjam WHERE p.id_anggota=? AND p.status='dipinjam'");$q->execute([$aid]);$active=(int)$q->fetchColumn();
  if(!$a||$a['status']!=='aktif')throw new Exception('Anggota tidak aktif atau tidak ditemukan.');
  if(!$b||$b['stok']<1)throw new Exception('Stok buku tidak tersedia.');
  if($active>=3)throw new Exception('Batas maksimal 3 buku yang dipinjam bersamaan telah tercapai.');
  // id_petugas harus merujuk ke tabel petugas, bukan users.id_user.
  // Superadmin dan akun petugas yang belum memiliki pasangan di tabel petugas dicatat dengan NULL.
  $idPetugas=null;
  if (($_SESSION['user']['role'] ?? '') === 'petugas') {
   $staff=$pdo->prepare("SELECT id_petugas FROM petugas WHERE username=? LIMIT 1");
   $staff->execute([$_SESSION['user']['username'] ?? '']);
   $staffId=$staff->fetchColumn();
   if ($staffId !== false) $idPetugas=(int)$staffId;
  }
  $q=$pdo->prepare("INSERT INTO peminjaman(id_anggota,id_petugas,tanggal_pinjam,tanggal_kembali,status) VALUES(?,?,?,?,'dipinjam')");$q->execute([$aid,$idPetugas,$today,$due]);$pid=$pdo->lastInsertId();
  $q=$pdo->prepare("INSERT INTO detail_pinjam(id_pinjam,id_buku,jumlah) VALUES(?,?,1)");$q->execute([$pid,$bid]);$pdo->prepare("UPDATE buku SET stok=stok-1 WHERE id_buku=?")->execute([$bid]);$pdo->commit();$msg='Peminjaman berhasil dicatat. Batas pengembalian '.$due.'.';
 }catch(Throwable $e){$pdo->rollBack();$error=$e->getMessage();}
}
if(isset($_GET['kembali'])){$id=(int)$_GET['kembali'];$q=$pdo->prepare("SELECT * FROM peminjaman WHERE id_pinjam=? AND status='dipinjam'");$q->execute([$id]);$p=$q->fetch();if($p){$today=date('Y-m-d');$late=max(0,(int)floor((strtotime($today)-strtotime($p['tanggal_kembali']))/86400));$fine=$late*1000;$pdo->beginTransaction();$pdo->prepare("UPDATE peminjaman SET status='dikembalikan',tanggal_dikembalikan=?,denda=? WHERE id_pinjam=?")->execute([$today,$fine,$id]);$pdo->prepare("UPDATE buku b JOIN detail_pinjam d ON b.id_buku=d.id_buku SET b.stok=b.stok+d.jumlah WHERE d.id_pinjam=?")->execute([$id]);$pdo->commit();$msg='Buku berhasil dikembalikan. Denda: '.rupiah($fine);}}
$members=$pdo->query("SELECT * FROM anggota WHERE status='aktif' ORDER BY nama")->fetchAll();$books=$pdo->query("SELECT * FROM buku WHERE stok>0 ORDER BY judul")->fetchAll();
$rows=$pdo->query("SELECT p.*,a.nama anggota,b.judul FROM peminjaman p JOIN anggota a ON a.id_anggota=p.id_anggota JOIN detail_pinjam d ON d.id_pinjam=p.id_pinjam JOIN buku b ON b.id_buku=d.id_buku ORDER BY p.id_pinjam DESC")->fetchAll();
require 'partials/header.php';?>
<div class="page-heading"><div><div class="eyebrow">SIRKULASI</div><h1>Peminjaman & Pengembalian</h1><p>Catat transaksi dan pantau status peminjaman buku.</p></div></div><?php if($msg):?><div class="alert success"><?=e($msg)?></div><?php endif;?><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<div class="panel form-panel"><h3>Catat peminjaman baru</h3><p class="muted">Masa peminjaman 7 hari • Maksimal 3 buku aktif per anggota.</p><form method="post" class="form-grid"><div><label>Anggota</label><select name="id_anggota" required><option value="">Pilih anggota</option><?php foreach($members as $m):?><option value="<?=$m['id_anggota']?>"><?=e($m['nama'])?> — <?=e($m['kelas'])?></option><?php endforeach;?></select></div><div><label>Buku</label><select name="id_buku" required><option value="">Pilih buku</option><?php foreach($books as $b):?><option value="<?=$b['id_buku']?>"><?=e($b['judul'])?> (stok <?=$b['stok']?>)</option><?php endforeach;?></select></div><div class="form-actions"><button class="btn primary" name="pinjam" value="1">＋ Catat peminjaman</button></div></form></div>
<div class="section-head"><div><h2>Daftar transaksi</h2><p class="muted">Denda dihitung Rp1.000 per hari keterlambatan.</p></div></div><div class="panel table-wrap"><table><thead><tr><th>ID</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td>#<?=$r['id_pinjam']?></td><td><b><?=e($r['anggota'])?></b></td><td><?=e($r['judul'])?></td><td><?=$r['tanggal_pinjam']?></td><td><?=$r['tanggal_kembali']?></td><td><span class="status <?=$r['status']==='dipinjam'?'warning':'success'?>"><?=e(ucfirst($r['status']))?></span></td><td><?php if($r['status']==='dipinjam'):?><a class="btn tiny primary" data-confirm="Konfirmasi pengembalian buku?" href="?kembali=<?=$r['id_pinjam']?>">Kembalikan</a><?php else:?><?=rupiah($r['denda'])?><?php endif;?></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="7" class="empty">Belum ada transaksi.</td></tr><?php endif;?></tbody></table></div>
<?php require 'partials/footer.php';?>