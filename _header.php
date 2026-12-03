<?php
require_once __DIR__ . '/../includes/functions.php';
$flash = get_flash();
$cur = basename($_SERVER['SCRIPT_NAME']);
$menu = [
    'index.php'      => ['📊', 'Dashboard'],
    'pesanan.php'    => ['📅', 'Pesanan'],
    'layanan.php'    => ['💄', 'Layanan & Harga'],
    'pengaturan.php' => ['⚙️', 'Info Salon'],
    'password.php'   => ['🔒', 'Ganti Password'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Admin') ?> - Admin Queen Salon</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="layout">
  <aside class="sidebar" id="sidebar">
    <div class="logo"><?= crown(30) ?><span>Queen Salon<small>Panel Admin</small></span></div>
    <nav>
      <?php foreach ($menu as $file => [$ic, $label]): ?>
        <a href="<?= e($file) ?>" class="<?= $cur === $file ? 'active' : '' ?>"><span><?= $ic ?></span><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="../index.php" target="_blank"><span>🌐</span>Lihat Website</a>
      <a href="logout.php" class="out"><span>🚪</span>Keluar</a>
    </nav>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="menu-btn" id="menuBtn" type="button" aria-label="Menu">&#9776;</button>
      <h1><?= e($judul ?? 'Admin') ?></h1>
      <span class="who">👤 <?= e($_SESSION['admin_user'] ?? 'admin') ?></span>
    </header>
    <main class="content">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><linearGradient id="goldGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#b8862b"/><stop offset=".5" stop-color="#f1d98a"/><stop offset="1" stop-color="#c9a13b"/></linearGradient></defs></svg>
    <?php if ($flash): ?><div class="alert <?= $flash['t'] === 'ok' ? 'ok' : 'err' ?>"><?= e($flash['m']) ?></div><?php endif; ?>
