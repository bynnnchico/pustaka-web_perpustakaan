<?php
require 'config.php'; require_superadmin();
$title='Kelola Akun'; $page='users'; $msg=''; $error='';
// Akun anggota harus terhubung dengan data anggota yang sudah terdaftar.
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $id=(int)($_POST['id_user']??0); $nama=trim($_POST['nama']??''); $username=trim($_POST['username']??'');
  $role=$_POST['role']??'anggota'; $password=(string)($_POST['password']??'');
  $idAnggota=$role==='anggota' ? (int)($_POST['id_anggota']??0) : null;
  if ($nama==='' || $username==='' || !in_array($role,['petugas','anggota'],true)) $error='Lengkapi data akun dengan benar.';
  elseif (!$id && strlen($password)<6) $error='Password minimal 6 karakter.';
  elseif ($role==='anggota' && !$idAnggota) $error='Pilih data anggota untuk akun anggota.';
  else {
    try {
      if ($id) {
        $q=$pdo->prepare("SELECT role FROM users WHERE id_user=?"); $q->execute([$id]); $old=$q->fetch();
        if (!$old || $old['role']==='superadmin' || $id===(int)$_SESSION['user']['id']) throw new RuntimeException('Akun ini tidak dapat diubah.');
        if ($password!=='') {
          if(strlen($password)<6) throw new RuntimeException('Password minimal 6 karakter.');
          $sql="UPDATE users SET nama=?,username=?,role=?,id_anggota=?,password=? WHERE id_user=?";
          $args=[$nama,$username,$role,$idAnggota,password_hash($password,PASSWORD_DEFAULT),$id];
        } else { $sql="UPDATE users SET nama=?,username=?,role=?,id_anggota=? WHERE id_user=?"; $args=[$nama,$username,$role,$idAnggota,$id]; }
        $pdo->prepare($sql)->execute($args);
      } else {
        $pdo->prepare("INSERT INTO users(username,password,nama,role,id_anggota) VALUES(?,?,?,?,?)")->execute([$username,password_hash($password,PASSWORD_DEFAULT),$nama,$role,$idAnggota]);
      }
      $msg='Akun berhasil disimpan.';
    } catch(Throwable $e) { $error=$e instanceof PDOException ? 'Username sudah digunakan atau data tidak valid.' : $e->getMessage(); }
  }
}
if(isset($_GET['hapus'])) {
  $id=(int)$_GET['hapus'];
  if($id!==(int)$_SESSION['user']['id']) {
    $q=$pdo->prepare("DELETE FROM users WHERE id_user=? AND role IN ('petugas','anggota')"); $q->execute([$id]);
    $msg=$q->rowCount()?'Akun berhasil dihapus.':'Akun tidak ditemukan atau tidak dapat dihapus.';
  } else $error='Anda tidak dapat menghapus akun yang sedang digunakan.';
}
$edit=null;
if(isset($_GET['edit'])) { $q=$pdo->prepare("SELECT * FROM users WHERE id_user=? AND role IN ('petugas','anggota')"); $q->execute([(int)$_GET['edit']]); $edit=$q->fetch(); }
$members=$pdo->query("SELECT id_anggota,nis,nama,kelas FROM anggota ORDER BY nama")->fetchAll();
$rows=$pdo->query("SELECT u.id_user,u.nama,u.username,u.role,u.id_anggota,a.nis,a.nama AS nama_anggota FROM users u LEFT JOIN anggota a ON a.id_anggota=u.id_anggota WHERE u.role IN ('petugas','anggota') ORDER BY u.role,u.nama")->fetchAll();
require 'partials/header.php'; ?>
<div class="page-heading"><div><div class="eyebrow">AKSES KHUSUS SUPERADMIN</div><h1>Kelola Akun</h1><p>Buat dan atur akun admin/petugas serta anggota perpustakaan.</p></div><span class="count-pill"><?=count($rows)?> akun</span></div>
<?php if($msg): ?><div class="alert success"><?=e($msg)?></div><?php endif; ?><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<div class="panel form-panel"><h3><?=$edit?'Ubah akun':'Tambah akun baru'?></h3><form method="post" class="form-grid"><input type="hidden" name="id_user" value="<?=e($edit['id_user']??'')?>"><div><label>Nama lengkap</label><input name="nama" required value="<?=e($edit['nama']??'')?>"></div><div><label>Username</label><input name="username" required value="<?=e($edit['username']??'')?>"></div><div><label>Role</label><select name="role" id="accountRole"><option value="petugas" <?=($edit['role']??'petugas')==='petugas'?'selected':''?>>Admin / Petugas</option><option value="anggota" <?=($edit['role']??'')==='anggota'?'selected':''?>>Anggota</option></select></div><div id="memberSelect"><label>Hubungkan ke data anggota</label><select name="id_anggota"><option value="">Pilih anggota</option><?php foreach($members as $m): ?><option value="<?=$m['id_anggota']?>" <?=($edit['id_anggota']??'')==$m['id_anggota']?'selected':''?>><?=e($m['nama'])?> — <?=e($m['nis'])?></option><?php endforeach; ?></select></div><div><label>Password <?=$edit?'(kosongkan jika tidak diubah)':''?></label><input type="password" name="password" <?=$edit?'':'required'?> minlength="6" autocomplete="new-password"></div><div class="form-actions"><button class="btn primary">Simpan akun</button><?php if($edit): ?><a class="btn ghost" href="users.php">Batal</a><?php endif; ?></div></form></div>
<div class="panel table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Data Anggota</th><th>Aksi</th></tr></thead><tbody><?php if(!$rows): ?><tr><td colspan="5" class="empty">Belum ada akun admin atau anggota.</td></tr><?php endif; ?><?php foreach($rows as $r): ?><tr><td><b><?=e($r['nama'])?></b></td><td><?=e($r['username'])?></td><td><span class="status <?=$r['role']==='petugas'?'warning':'success'?>"><?=e($r['role']==='petugas'?'Admin/Petugas':'Anggota')?></span></td><td><?=e($r['nama_anggota']?($r['nama_anggota'].' · '.$r['nis']):'-')?></td><td><a class="action-link" href="?edit=<?=$r['id_user']?>">Edit</a> <a class="action-link danger-text" data-confirm="Hapus akun ini?" href="?hapus=<?=$r['id_user']?>">Hapus</a></td></tr><?php endforeach; ?></tbody></table></div>
<script>const roleSelect=document.getElementById('accountRole'),memberSelect=document.getElementById('memberSelect');function toggleMember(){memberSelect.style.display=roleSelect.value==='anggota'?'block':'none';}roleSelect.addEventListener('change',toggleMember);toggleMember();</script>
<?php require 'partials/footer.php'; ?>
