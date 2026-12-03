<?php require_once __DIR__.'/../config.php'; require_login(); $page=$page??''; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title??'Pustaka')?> • Pustaka</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="app"><aside class="sidebar"><a class="side-brand" href="index.php"><span class="brand-mark">P</span><span>PUSTAKA<span class="brand-dot">.</span><small>LIBRARY SYSTEM</small></span></a>
<div class="side-label">MENU UTAMA</div>
<a class="nav-link <?=$page==='dashboard'?'active':''?>" href="dashboard.php"><span>▦</span> Dashboard</a>
<a class="nav-link <?=$page==='books'?'active':''?>" href="books.php"><span>▤</span> Data Buku</a>
<a class="nav-link <?=$page==='categories'?'active':''?>" href="categories.php"><span>▧</span> Kategori / Rak</a>
<a class="nav-link <?=$page==='members'?'active':''?>" href="members.php"><span>♙</span> Data Anggota</a>
<?php if(is_superadmin()): ?><a class="nav-link <?=$page==='users'?'active':''?>" href="users.php"><span>♙</span> Kelola Akun</a><?php endif; ?>
<a class="nav-link <?=$page==='loans'?'active':''?>" href="loans.php"><span>⇄</span> Peminjaman</a>
<a class="nav-link <?=$page==='reports'?'active':''?>" href="reports.php"><span>▥</span> Laporan</a>
<div class="side-label second">ANGGOTA</div><a class="nav-link <?=$page==='catalog'?'active':''?>" href="catalog.php"><span>⌕</span> E-Catalog</a>
<a class="nav-link <?=$page==='history'?'active':''?>" href="history.php"><span>◷</span> Riwayat Saya</a>
<div class="sidebar-bottom"><div class="mini-user"><div class="avatar"><?=strtoupper(substr($_SESSION['user']['nama'],0,1))?></div><div><b><?=e($_SESSION['user']['nama'])?></b><small><?=e(ucfirst($_SESSION['user']['role']))?></small></div></div><a class="nav-link logout" href="logout.php"><span>↪</span> Keluar</a></div></aside>
<main class="main"><header class="topbar"><div><span class="crumb">Perpustakaan</span><span class="crumb-sep">/</span><b><?=e($title??'Dashboard')?></b></div><div class="top-user"><span class="online-dot"></span> Sistem aktif <div class="avatar small"><?=strtoupper(substr($_SESSION['user']['nama'],0,1))?></div></div></header><div class="content">
