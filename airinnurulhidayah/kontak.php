<?php
session_start();
include 'koneksi.php';

// === JIKA FORM DIKIRIM ===
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

    $query = "INSERT INTO pesan_kontak (nama, email, pesan) 
              VALUES ('$nama', '$email', '$pesan')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pesan berhasil dikirim!'); window.location='kontak.php';</script>";
    } else {
        echo "<script>alert('Gagal mengirim pesan!'); window.location='kontak.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kontak - Roséra Beauty</title>
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
      <li><a href="tentang.php">Tentang Kami</a></li>
      <li><a href="kontak.php" class="active">Kontak</a></li>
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

<!-- Kontak Section -->
<section class="contact">
  <h2>Hubungi Kami</h2>
  <div class="contact-container">
    
    <!-- Info Kontak -->
    <div class="contact-info">
      <h3>Informasi Kontak</h3>
      <p><strong>Alamat:</strong> Jl. Mawar No. 123, Jakarta</p>
      <p><strong>Telepon:</strong> +62 812 3456 7890</p>
      <p><strong>Email:</strong> info@rosera-beauty.com</p>
      <p><strong>Website:</strong> www.rosera-beauty.com</p>
      <p><strong>Sosial Media:</strong></p>
      <ul class="social-media">
        <li><a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i>Instagram: @rosera_beauty</a></li>
        <li><a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook"></i> Facebook: Roséra Beauty</a></li>
        <li><a href="https://www.tiktok.com" target="_blank"><i class="fab fa-tiktok"></i> TikTok: @rosera_beauty</a></li>
      </ul>

    </div>

    <!-- Form Kotak Saran -->
    <div class="contact-form">
      <h3>Kotak Saran</h3>
      <form action="kontak.php" method="post">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="pesan">Pesan:</label>
        <textarea id="pesan" name="pesan" rows="5" required></textarea>

        <button type="submit">Kirim</button>
      </form>
    </div>

  </div>
</section>



<!-- Footer -->
<footer>
  <p>Contact Us: +123 456 789 | © 2025 Roséra Beauty. All rights reserved.</p>
</footer>

<script src="script.js"></script>
</body>
</html>
