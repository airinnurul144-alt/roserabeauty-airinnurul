<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek data user
    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // Verifikasi password
        if (password_verify($password, $row['password'])) {
            $_SESSION['id'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['email'] = $row['email'];


            // Arahkan sesuai role
            if ($row['role'] == 'admin') {
              header("Location: admin.php");
              exit;
              } 
              else {
              // Cek apakah ada halaman tujuan sebelum login
              if (isset($_SESSION['redirect_after_login'])) {
                  $redirect = $_SESSION['redirect_after_login'];
                  unset($_SESSION['redirect_after_login']);
                  header("Location: $redirect");
                  exit;
              } 
              else {
                  header("Location: index.php");
                  exit;
              }
          }

        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - Roséra Beauty</title>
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

  <!-- Login Section -->
  <section class="login-section">
    <div class="login-card">
      <a href="index.php" class="btn-back-edit">
        <i class="fa-solid fa-arrow-left"></i> Kembali </a>
      <h2>Masuk ke Akun</h2>

      <form method="POST" action="">
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Masukkan email" required>
        </div>
        <div class="form-group">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
        </div>
        <button type="submit" class="btn-primary">Login</button>
        <p class="register-link"><a href="forgot_password.php">Lupa Password?</a></p>
        <p class="register-link">Belum punya akun? <a href="register.php">Daftar</a></p>
      </form>

      <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>Contact Us: +123 456 789 | © 2025 Roséra Beauty. All rights reserved.</p>
  </footer>

</body>
</html>
