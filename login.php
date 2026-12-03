<?php
require 'config.php';
if (!empty($_SESSION['user'])) { header('Location: index.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $q=$pdo->prepare("SELECT * FROM users WHERE username=? AND role=? LIMIT 1");
  $q->execute([trim($_POST['username']??''), $_POST['role']??'anggota']);
  $u=$q->fetch();
  $valid = false;
  if ($u) {
    $stored = (string)$u['password'];
    $given = (string)($_POST['password'] ?? '');
    $valid = password_get_info($stored)['algo'] ? password_verify($given, $stored) : hash_equals($stored, $given);
  }
  if ($u && $valid) {
    session_regenerate_id(true);
    if (!password_get_info((string)$u['password'])['algo']) {
      $upgrade = $pdo->prepare("UPDATE users SET password=? WHERE id_user=?");
      $upgrade->execute([password_hash((string)$_POST['password'], PASSWORD_DEFAULT), $u['id_user']]);
    }
    $_SESSION['user']=['id'=>$u['id_user'],'nama'=>$u['nama'],'username'=>$u['username'],'role'=>$u['role'],'id_anggota'=>$u['id_anggota']];
    header('Location: index.php'); exit;
  }
  $error='Username, password, atau role tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login • Pustaka</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-body"><div class="login-wrap"><div class="login-brand"><div class="brand-mark">P</div><span>PUSTAKA<span class="brand-dot">.</span></span></div>
<div class="login-card"><div class="eyebrow">SELAMAT DATANG</div><h1>Masuk ke akun</h1><p class="muted">Kelola dan temukan koleksi perpustakaan sekolah.</p>
<?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post"><label>Masuk sebagai</label><div class="role-choice"><label><input type="radio" name="role" value="superadmin" checked> Superadmin</label><label><input type="radio" name="role" value="petugas"> Admin/Petugas</label><label><input type="radio" name="role" value="anggota"> Anggota</label></div>
<label>Username</label><input name="username" required placeholder="Masukkan username" autocomplete="username">
<label>Password</label><input type="password" name="password" required placeholder="Masukkan password" autocomplete="current-password">
<button class="btn primary full">Login <span>→</span></button></form>
<div class="demo-login"><b>Akun demo</b><br>Superadmin: <code>superadmin / superadmin123</code><br>Petugas: <code>admin / admin123</code><br>Anggota: <code>anggota / anggota123</code></div>
</div><div class="login-foot">© 2026 Pustaka • Sistem Manajemen Perpustakaan</div></div></body></html>
