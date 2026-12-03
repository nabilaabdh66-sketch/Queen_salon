<?php
require_once __DIR__ . '/functions.php';
$P = $page ?? 'home';
$h = ($P === 'home') ? '' : 'index.php';
$namaSalon = st('nama_salon', 'Queen Salon');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? ($namaSalon . ' - ' . st('tagline', 'Tampil Cantik Bak Ratu'))) ?></title>
<meta name="description" content="<?= e($namaSalon) ?> - layanan make up, hair, dan perawatan kecantikan. Pesan online dengan mudah.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<linearGradient id="goldGrad" x1="0" y1="0" x2="1" y2="1">
<stop offset="0" stop-color="#b8862b"/><stop offset=".45" stop-color="#f1d98a"/><stop offset=".75" stop-color="#c9a13b"/><stop offset="1" stop-color="#f7e3a1"/>
</linearGradient></defs></svg>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="<?= $h ?>#beranda"><?= crown(30) ?><span><?= e($namaSalon) ?></span></a>
    <button class="burger" id="burger" type="button" aria-label="Menu"><span></span><span></span><span></span></button>
    <nav id="nav">
      <a href="<?= $h ?>#beranda">Beranda</a>
      <a href="<?= $h ?>#tentang">Tentang</a>
      <a href="<?= $h ?>#layanan">Layanan &amp; Harga</a>
      <a href="<?= $h ?>#cara">Cara Pesan</a>
      <a href="<?= $h ?>#kontak">Kontak</a>
      <a href="cek.php">Cek Pesanan</a>
      <a class="btn btn-sm" href="<?= $h ?>#layanan">Pesan Sekarang</a>
    </nav>
  </div>
</header>
