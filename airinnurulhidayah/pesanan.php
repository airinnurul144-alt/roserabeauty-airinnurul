<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id'];

// Hapus atau ubah jadwal pesanan
if (isset($_POST['aksi'])) {
    $id_booking = $_POST['id_booking'];
    if ($_POST['aksi'] == 'batalkan') {
        mysqli_query($koneksi, "UPDATE booking SET status_pesanan='Dibatalkan' WHERE id='$id_booking'");
    } elseif ($_POST['aksi'] == 'ubah_jadwal') {
        $tanggal_baru = $_POST['tanggal_baru'];
        $waktu_baru = $_POST['waktu_baru'];
        mysqli_query($koneksi, "UPDATE booking SET tanggal='$tanggal_baru', waktu='$waktu_baru' WHERE id='$id_booking'");
    }
}

// Ambil semua pesanan user
$result = mysqli_query($koneksi,
  "SELECT b.*, l.nama_layanan 
   FROM booking b
   JOIN layanan l ON b.layanan = l.id_layanan
   WHERE b.id_user='$id_user'"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pesanan Saya - Roséra Beauty</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header>
  <div class="logo">
    <img src="uploads/logo rosera beauty.jfif" alt="Logo">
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


<section class="orders-section">
  <a href="index.php" class="btn-back-edit">
        <i class="fa-solid fa-arrow-left"></i> Kembali
      </a>
  <h2>Pesanan Saya</h2>
  <div class="orders-grid">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="order-card">
        <h3><?= htmlspecialchars($row['nama_layanan']) ?></h3>
        <p><strong>Tanggal:</strong> <?= $row['tanggal'] ?></p>
        <p><strong>Jam:</strong> <?= $row['waktu'] ?></p>
        <p><strong>Metode Pembayaran:</strong> <?= $row['metode_pembayaran'] ?></p>
        <p><strong>Status:</strong> <span class="status"><?= $row['status_pesanan'] ?></span></p>

        <?php if ($row['status_pesanan'] == 'Menunggu Konfirmasi' || $row['status_pesanan'] == 'Dikonfirmasi'): ?>
          <?php if ($row['metode_pembayaran'] == 'Bayar di Tempat'): ?>
            <form method="POST">
              <input type="hidden" name="id_booking" value="<?= $row['id'] ?>">
              <button type="submit" name="aksi" value="batalkan" class="btn btn-cancel">Batalkan Pesanan</button>
            </form>
          <?php elseif ($row['status_pembayaran'] == 'Sudah Bayar'): ?>
            <button class="btn btn-edit" onclick="toggleForm('ubah<?= $row['id'] ?>')">Ubah Jadwal</button>
            <form id="ubah<?= $row['id'] ?>" class="ubah-form" style="display:none;" method="POST">
              <input type="hidden" name="id_booking" value="<?= $row['id'] ?>">
              <label>Tanggal Baru:</label>
              <input type="date" name="tanggal_baru" required>
              <label>Waktu Baru:</label>
              <input type="time" name="waktu_baru" required>
              <button type="submit" name="aksi" value="ubah_jadwal" class="btn btn-secondary">Simpan</button>
            </form>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>
</section>

<footer>
  <p>© 2025 Roséra Beauty</p>
</footer>

<script>
function toggleForm(id) {
  const form = document.getElementById(id);
  form.style.display = form.style.display === 'none' ? 'block' : 'none';
}
</script>

</body>
</html>
