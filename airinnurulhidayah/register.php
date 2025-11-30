<?php
include 'koneksi.php';
session_start(); // untuk menyimpan session user

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $telepon = $_POST['telepon'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        // Jika email sudah digunakan → arahkan ke halaman login
        echo "<script>alert('Email sudah terdaftar! Silakan login.'); window.location='login.php';</script>";
        exit();
    } else {
        // Cek konfirmasi password
        if ($password !== $confirm) {
            echo "<script>alert('Konfirmasi password tidak sesuai!'); window.history.back();</script>";
            exit();
        }

        // Enkripsi password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Simpan ke database
        $query = "INSERT INTO users (nama, telepon, email, password, role) 
                  VALUES ('$nama', '$telepon', '$email', '$hashed_password', 'user')";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            // Ambil data user yang baru saja dibuat
            $user_id = mysqli_insert_id($koneksi);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['nama'] = $nama;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'user';

            // Arahkan langsung ke halaman user (ubah sesuai nama file dashboard kamu)
            echo "<script>alert('Registrasi berhasil! Selamat datang, $nama'); window.location='user.php';</script>";
            exit();
        } else {
            echo "<script>alert('Terjadi kesalahan: " . mysqli_error($koneksi) . "');</script>";
        }
        if (!preg_match("/^[0-9]{10,15}$/", $telepon)) {
            $error = "Nomor telepon tidak valid! Gunakan hanya angka (10-15 digit).";
        }

    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Daftar - Roséra Beauty</title>
  <link rel="stylesheet" href="style.css"/>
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

  <!-- Register Section -->
  <section class="login-section">
    <div class="login-card">
      <a href="login.php" class="btn-back-edit">
        <i class="fa-solid fa-arrow-left"></i> Kembali </a>
      <h2>Buat Akun Baru</h2>
      <form method="POST" action="">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="form-group">
          <label for="telepon">Nomor Telepon:</label>
          <input type="text" id="telepon" name="telepon" placeholder="Masukkan nomor telepon" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" placeholder="Masukkan email" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="Buat kata sandi" required>
        </div>
        <div class="form-group">
          <label>Konfirmasi Password</label>
          <input type="password" name="confirm_password" placeholder="Ulangi kata sandi" required>
        </div>
        <button type="submit" name="register" class="btn-primary">Daftar</button>
        <p class="register-link">Sudah punya akun? <a href="login.php">Login</a></p>
      </form>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>Contact Us: +123 456 789 | © 2025 Roséra Beauty. All rights reserved.</p>
  </footer>

</body>
</html>
