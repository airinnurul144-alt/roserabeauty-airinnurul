<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['email'];

// Cek query & data user
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");

if ($query && mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);
} else {
    // Jika data tidak ada, set nilai default agar tidak error
    $user = [
        'nama' => 'Tidak ditemukan',
        'email' => $email,
        'telepon' => 'telepon',
        'tanggal_daftar' => 'tanggal_daftar'
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil - SalonCantik</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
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
  
 <div class="profile-container">
    <div class="profile-box">
      <a href="index.php" class="btn-back-edit">
        <i class="fa-solid fa-arrow-left"></i> Kembali </a>

        <div class="profile-header">
            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" class="profile-photo">
            <h2><?php echo htmlspecialchars($user['nama']); ?></h2>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <div class="profile-info">
            <h3>Informasi Akun</h3>
            <div class="info-row"><span>Nama:</span> <?php echo htmlspecialchars($user['nama']); ?></div>
            <div class="info-row"><span>Email:</span> <?php echo htmlspecialchars($user['email']); ?></div>
            <div class="info-row"><span>No HP:</span> <?php echo $user['telepon'] ?? '-'; ?></div>
            <div class="info-row"><span>Bergabung:</span> <?php echo $user['tanggal_daftar'] ?? '-'; ?></div>

        </div>

        <div class="profile-actions">
            <a href="edit-profil.php" class="btn-primary"><i class="fa-solid fa-pen"></i> Edit Profil</a>
            <a href="reset_password.php?email=<?php echo urlencode($user['email']); ?>" class="btn-secondary"><i class="fa-solid fa-lock"></i> Ubah Password</a>
            <a href="logout.php" class="btn-danger"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
          </div>

    </div>
</div>

  <footer>
    <p>© 2025 Roséra Beauty</p>
  </footer>

  <script>
    function logoutUser() {
      localStorage.removeItem("loggedIn");
      window.location.href = "index.php";
    }
  </script>
</body>
</html>