<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tentang Kami - Roséra Beauty</title>
  <link rel="stylesheet" href="style.css"/>
  <script src="script.js"></script>
</head>
<body>

<!-- Navbar -->
<header>
  <div class="logo">
    <img src="uploads/logo rosera beauty.jfif" alt="Salon Logo">
    <h1>Roséra Beauty</h1>
  </div>
  <nav>
    <ul>
      <li><a href="index.php">Beranda</a></li>
      <li><a href="layanan.php">Layanan</a></li>
      <li><a href="tentang.php" class="active">Tentang Kami</a></li>
      <li><a href="kontak.php">Kontak</a></li>
    </ul>
  </nav>

  <!-- Profile Dropdown -->
  <div class="profile-dropdown">
    <div class="profile-icon">&#9776;</div>
    <ul class="profile-menu">
      <?php if (!isset($_SESSION['id'])): ?>
        <!-- Belum login -->
        <li><a href="login.php">Masuk</a></li>
      <?php else: ?>
        <!-- Sudah login -->
        <li><a href="profil.php">Profil</a></li>
        <li><a href="pesanan.php">Pesanan Saya</a></li>
        <li><a href="logout.php">Keluar</a></li>
      <?php endif; ?>
    </ul>
  </div>
</header>

<!-- Tentang Kami -->
<section class="about">
  <div class="about-intro">
    <h2>Tentang Roséra Beauty</h2>
    <p>
      Roséra Beauty adalah salon kecantikan premium yang hadir untuk memberikan pengalaman perawatan rambut dan tubuh terbaik bagi setiap pelanggan. 
      Dengan suasana yang nyaman, layanan profesional, serta produk berkualitas tinggi, kami berkomitmen untuk membuat Anda tampil percaya diri setiap hari.
    </p>
  </div>

  <div class="about-vision-mission">
    <div class="vision">
      <h3>Visi Kami</h3>
      <p>
        Menjadi salon kecantikan pilihan utama dengan pelayanan yang berkualitas, ramah, dan penuh inovasi.
      </p>
    </div>
    <div class="mission">
      <h3>Misi Kami</h3>
      <ul>
        <li>Mengutamakan kepuasan pelanggan dengan layanan terbaik.</li>
        <li>Menyediakan produk dan perawatan yang aman serta berkualitas.</li>
        <li>Menciptakan suasana salon yang nyaman dan menyenangkan.</li>
        <li>Selalu berinovasi mengikuti tren kecantikan terkini.</li>
      </ul>
    </div>
  </div>

  <h2>Tim Kami</h2>
  <div class="about-image">
    <img src="uploads/karyawan salon.png" alt="Tim Roséra Beauty">
  </div>
</section>

<!-- Footer -->
<footer>
  <p>Contact Us: +123 456 789 | © 2025 Roséra Beauty. All rights reserved.</p>
</footer>

</body>
</html>
