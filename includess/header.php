<?php
$menu = [
  'dashboard.php' => ['Dashboard', '📊'],
  'kendaraan.php'  => ['Data Kendaraan', '🚗'],
  'kategori.php'   => ['Kategori Kendaraan', '🏷️'],
  'pelanggan.php'  => ['Data Pelanggan', '👥'],
  'penyewaan.php'  => ['Booking & Penyewaan', '📝'],
  'pembayaran.php' => ['Pembayaran', '💳'],
  'laporan.php'    => ['Laporan Penyewaan', '📄'],
];
$aktif = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Rental') ?> - Sistem Penyewaan Kendaraan</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<aside class="sidebar" id="sidebar">
  <div class="brand">🚘 <span>RentalKu</span></div>
  <nav>
    <?php foreach ($menu as $file => [$nama, $ikon]): ?>
      <a href="<?= $file ?>" class="<?= $aktif === $file ? 'active' : '' ?>"><span class="ico"><?= $ikon ?></span><?= $nama ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="sidebar-foot"><a href="logout.php" style="color:inherit;text-decoration:none">Keluar dari Admin ↗</a></div>
</aside>
<div class="overlay" id="overlay"></div>
<main class="main">
  <header class="topbar">
    <button class="burger" id="burger" aria-label="Menu">☰</button>
    <h1><?= e($judul ?? '') ?></h1>
  </header>
  <section class="content">
  <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= e($f['tipe']) ?>"><?= e($f['pesan']) ?></div>
  <?php endif; ?>
