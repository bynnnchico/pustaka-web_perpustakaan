<?php
session_start();
$host = 'localhost'; $db = 'perpustakaan'; $user = 'root'; $pass = '';
try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
} catch (PDOException $e) {
  die("Koneksi database gagal. Pastikan MySQL Laragon aktif dan database.sql sudah diimpor. Detail: " . htmlspecialchars($e->getMessage()));
}
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function require_login(){
  if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
}
function require_role($role){
  require_login();
  if ($_SESSION['user']['role'] !== $role) { header('Location: index.php'); exit; }
}
function is_superadmin(){ return !empty($_SESSION['user']) && $_SESSION['user']['role']==='superadmin'; }
function require_staff(){
  require_login();
  if (!in_array($_SESSION['user']['role'], ['petugas','superadmin'], true)) { header('Location: index.php'); exit; }
}
function require_superadmin(){ require_login(); if (!is_superadmin()) { header('Location: index.php'); exit; } }
function is_staff(){ return !empty($_SESSION['user']) && in_array($_SESSION['user']['role'], ['petugas','superadmin'], true); }
function rupiah($n){ return 'Rp' . number_format((int)$n,0,',','.'); }
