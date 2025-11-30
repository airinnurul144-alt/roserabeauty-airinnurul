<?php
include 'koneksi.php';

if (isset($_GET['email'])) {
    $email = $_GET['email'];
} else {
    echo "<script>alert('Email tidak ditemukan!'); window.location='forget_password.php';</script>";
    exit;
}

if (isset($_POST['ubah'])) {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $update = mysqli_query($koneksi, "UPDATE users SET password='$password' WHERE email='$email'");

    if ($update) {
        echo "<script>alert('Password berhasil diubah! Silakan login kembali.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah password!');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Reset Password - Roséra Beauty</title>
<link rel="stylesheet" href="style.css">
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
    <div class="form-box">
       <a href="login.php" class="btn-back-edit">
        <i class="fa-solid fa-arrow-left"></i> Kembali </a>
        </button>

        <h2>Atur Ulang Password</h2>

        <?php if (!empty($email)) { ?>
        <p class="email-info">Mengatur ulang password untuk: <strong><?php echo htmlspecialchars($email); ?></strong></p>
        <?php } ?>

        <form method="POST">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <label for="password">Password Baru</label>
            <input type="password" name="password" id="password" placeholder="Masukkan password baru" required>
            <button type="submit" name="ubah">Simpan Password</button>
        </form>
        <div class="info-text">
            Pastikan password baru Anda mudah diingat namun tetap aman.
        </div>
    </div>
</div>
</body>
</html>
