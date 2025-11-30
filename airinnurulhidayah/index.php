<?php
session_start();
include 'koneksi.php'; // satu kali include koneksi

// Ambil data layanan sekali
$layanan_q = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY id_layanan ASC");
if (!$layanan_q) {
    // debug sederhana jika query gagal
    // die("Query layanan gagal: " . mysqli_error($koneksi));
    $layanan_q = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Roséra Beauty</title>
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
      <li><a href="layanan.php" class="active">Layanan</a></li>
      <li><a href="tentang.php">Tentang Kami</a></li>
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

  <!-- Hero Section -->
<section class="hero">
  <div class="hero-text">
    <h2>Shine & Glow</h2>
    <p>Come and enjoy our premium salon treatments with relaxing vibes and professional stylists.</p>
    <div class="hero-buttons">
      <!-- Tombol Book Now -->
      <?php if (isset($_SESSION['id'])): ?>
          <a href="booking.php" class="btn-primary">Book Now</a>
      <?php else: ?>
          <a href="login.php" class="btn-primary">Book Now</a>
      <?php endif; ?>
      <a href="#tentang" class="btn-secondary">More Info</a>
    </div>
  </div>

  <div class="hero-images">
    <img src="uploads/parkiran.png" alt="Salon Interior" class="img-back">
    <img src="uploads/rambut.png" alt="Hair Treatment" class="img-front">
  </div>
</section>

   <!-- Tentang Salon -->
<section class="about-preview">
  <section id="tentang">
  <h2>Tentang Roséra Beauty</h2>
  <div class="about-container">
    <div class="about-text">
      <p>Roséra Beauty adalah salon kecantikan yang menghadirkan suasana nyaman, elegan, 
      dan penuh kehangatan. Dengan layanan lengkap mulai dari perawatan rambut, wajah, 
      hingga tubuh, kami hadir untuk membuat Anda tampil lebih percaya diri dan bersinar.</p>
      <p>Tim profesional kami siap memberikan pelayanan terbaik dengan produk berkualitas premium.</p>
    </div>
    <div class="about-image">
      <img src="uploads/bangunan dalam salon.png" alt="Salon Interior">
    </div>
  </div>
  </section>
</section>

<!-- Kenapa Pilih Kami -->
<section class="layanan-favorit">
  <h2>Mengapa Memilih Kami</h2>
  <div class="layanan-grid">
    <div class="why-card">
      <div class="why-image">
        <img src="uploads/karyawan salon.png" alt="Profesional">
      </div>
      <div class="why-text">
        <h3>Tim Profesional</h3>
        <p>Dikerjakan oleh tenaga ahli berpengalaman yang ramah.</p>
      </div>
    </div>

    <div class="why-card">
      <div class="why-image">
        <img src="uploads/daftar layanan.jpg" alt="Harga Terjangkau">
      </div>
      <div class="why-text">
        <h3>Harga Terjangkau</h3>
        <p>Layanan terbaik dengan harga bersahabat.</p>
      </div>
    </div>

    <div class="why-card">
      <div class="why-image">
        <img src="uploads/bangunan dalam salon.png" alt="Suasana Nyaman">
      </div>
      <div class="why-text">
        <h3>Suasana Nyaman</h3>
        <p>Salon dengan interior cantik dan suasana santai.</p>
      </div>
    </div>
  </div>
</section>

<!-- Layanan Favorit -->
<section class="layanan-favorit">
  <h2>Layanan Favorit Kami</h2>

  <div class="layanan-grid">

    <?php
    $query = mysqli_query($koneksi, "
      SELECT layanan.*, COUNT(booking.id_layanan) AS total_pesanan
      FROM layanan
      LEFT JOIN booking 
        ON booking.id_layanan = layanan.id_layanan
      GROUP BY layanan.id_layanan
      ORDER BY total_pesanan DESC
    ");

    while ($row = mysqli_fetch_assoc($query)) :
    ?>

      <div class="layanan-card">
        <img src="uploads/<?= $row['gambar']; ?>" alt="<?= $row['nama_layanan']; ?>">
        <div class="layanan-info">
          <h3><?= $row['nama_layanan']; ?></h3>
          <span class="harga">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></span>
          <p><?= $row['deskripsi']; ?></p>
        </div>
      </div>

    <?php endwhile; ?>

  </div>
</section>

<!-- Fasilitas -->
<section class="services">
  <h2>Fasilitas Kami</h2>
  <div class="service-grid">
    <div class="service-card">
      <img src="uploads/ruang tunggu.png" alt="Ruang Tunggu">
      <h3>Ruang Tunggu Nyaman</h3>
      <p>Dilengkapi sofa empuk dan minuman untuk kenyamanan Anda.</p>
    </div>
    <div class="service-card">
      <img src="uploads/free wifi.png" alt="WiFi Gratis">
      <h3>WiFi Gratis</h3>
      <p>Tetap terkoneksi dengan internet selama perawatan berlangsung.</p>
    </div>
    <div class="service-card">
      <img src="uploads/privat room.png" alt="Interior Instagramable">
      <h3>Private Room</h3>
      <p>Ruang pribadi yang nyaman untuk menjaga privasi serta kenyamanan pelanggan selama perawatan.</p>
    </div>
    <div class="service-card">
      <img src="uploads/parkiran.png" alt="Parkir Luas">
      <h3>Parkir Luas</h3>
      <p>Area parkir aman dan cukup untuk kendaraan pelanggan.</p>
    </div>
  </div>
</section>

  <!-- Footer -->
  <footer>
    <p>Contact Us: +123 456 789 | © 2025 Roséra Beauty. All rights reserved.</p>
  </footer>
</body>
</html>