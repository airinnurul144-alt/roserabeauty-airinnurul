<?php
session_start();
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM layanan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Layanan - Roséra Beauty</title>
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

<!-- Section Layanan Roséra -->
<section class="layanan-favorit">
  <h2>Layanan Kami</h2>
  
  <div class="layanan-container">
  <div class="layanan-grid">
  <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="layanan-card">
      <img src="uploads/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama_layanan']; ?>">
      <h3><?php echo $row['nama_layanan']; ?></h3>
      <p><?php echo $row['deskripsi']; ?></p>
      <p><strong>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></strong></p>
      <a href="booking.php?id=<?php echo $row['id_layanan']; ?>" class="btn-primary">Booking Sekarang</a>
    </div>
  <?php endwhile; ?>
</div>

  </div>
</section>

<!-- Footer -->
<footer>
  <p>Contact Us: +123 456 789 | © 2025 Roséra Beauty. All rights reserved.</p>
</footer>

</body>
</html>
