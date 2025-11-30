<?php
include 'koneksi.php';
session_start();

if (isset($_POST['cari'])) {
    $email = $_POST['email'];
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Akun ditemukan! Silakan atur ulang password.'); window.location='reset_password.php?email=$email';</script>";
    } else {
        echo "<script>alert('Email tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Lupa Password - Roséra Beauty</title>
<link rel="stylesheet" href="style.css">
<!-- Pastikan link Font Awesome ada di <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
        <li><a href="kontak.php">Kontak</a></li>
      </ul>
    </nav>
  </header>

<div class="form-container">
  <div class="back-btn">
    <a href="login.php" class="btn-back-edit">
        <i class="fa-solid fa-arrow-left"></i> Kembali </a>
  </div>

  <h2>Lupa Password</h2>
  <p class="note">Masukkan email akun Anda untuk mencari akun dan mengatur ulang password.</p>

  <form method="POST">
    <label for="email">Email</label>
    <input type="email" name="email" id="email" placeholder="Masukkan email kamu" required>
    <button type="submit" name="cari">Cari Akun</button>
  </form>
</div>

<!-- Footer -->
<footer>
  Contact Us: +123 456 789 | © 2025 Roséra Beauty. All rights reserved.
</footer>

</body>
</html>
