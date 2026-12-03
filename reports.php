<?php
require 'config.php'; require_staff(); $title='Laporan'; $page='reports';
$from=$_GET['from']??date('Y-m-01');$to=$_GET['to']??date('Y-m-d');
$q=$pdo->prepare("SELECT p.*,a.nama anggota,b.judul FROM peminjaman p JOIN anggota a ON a.id_anggota=p.id_anggota JOIN detail_pinjam d ON d.id_pinjam=p.id_pinjam JOIN buku b ON b.id_buku=d.id_buku WHERE p.tanggal_pinjam BETWEEN ? AND ? ORDER BY p.tanggal_pinjam DESC");$q->execute([$from,$to]);$rows=$q->fetchAll();$total=array_sum(array_column($rows,'denda'));
if(($_GET['export']??'')==='csv'){
 header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="laporan-perpustakaan.csv"');
 $out=fopen('php://output','w'); fwrite($out,"\xEF\xBB\xBF"); fputcsv($out,['ID','Anggota','Buku','Tanggal Pinjam','Batas Kembali','Status','Denda']);
 foreach($rows as $r) fputcsv($out,[$r['id_pinjam'],$r['anggota'],$r['judul'],$r['tanggal_pinjam'],$r['tanggal_kembali'],$r['status'],$r['denda']]);
 fclose($out); exit;
}
require 'partials/header.php';?>
<div class="page-heading"><div><div class="eyebrow">ANALISIS DATA</div><h1>Laporan Transaksi</h1><p>Rekap peminjaman dan denda berdasarkan periode tanggal.</p></div><div class="heading-actions"><a class="btn ghost" href="?from=<?=e($from)?>&to=<?=e($to)?>&export=csv">Unduh CSV ↓</a><button class="btn primary" onclick="window.print()">Cetak laporan ↗</button></div></div>
<form class="filter-bar" method="get"><div><label>Dari tanggal</label><input type="date" name="from" value="<?=e($from)?>"></div><div><label>Sampai tanggal</label><input type="date" name="to" value="<?=e($to)?>"></div><button class="btn primary">Tampilkan</button></form>
<div class="stat-grid three"><div class="stat-card"><div class="stat-icon blue">⇄</div><div><span>Total transaksi</span><strong><?=count($rows)?></strong><small>Dalam periode terpilih</small></div></div><div class="stat-card"><div class="stat-icon green">✓</div><div><span>Dikembalikan</span><strong><?=count(array_filter($rows,fn($r)=>$r['status']==='dikembalikan'))?></strong><small>Transaksi selesai</small></div></div><div class="stat-card"><div class="stat-icon orange">Rp</div><div><span>Total denda</span><strong class="money"><?=rupiah($total)?></strong><small>Denda tercatat</small></div></div></div>
<div class="panel table-wrap"><table><thead><tr><th>ID</th><th>Anggota</th><th>Buku</th><th>Tanggal Pinjam</th><th>Status</th><th>Denda</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td>#<?=$r['id_pinjam']?></td><td><?=e($r['anggota'])?></td><td><?=e($r['judul'])?></td><td><?=$r['tanggal_pinjam']?></td><td><?=e(ucfirst($r['status']))?></td><td><?=rupiah($r['denda'])?></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="6" class="empty">Tidak ada transaksi pada periode ini.</td></tr><?php endif;?></tbody></table></div>
<?php require 'partials/footer.php';?>