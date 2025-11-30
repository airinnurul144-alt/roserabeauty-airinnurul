<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// === PROSES SIMPAN BOOKING ===
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_user = $_SESSION['id'];
    $nama = $_POST['nama'];
    $telepon = $_POST['telepon'];
    $layanan = $_POST['layanan'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $metode = $_POST['metode_pembayaran'];
    $catatan = $_POST['catatan'];

    // Bersihkan "Rp" dan titik agar harga bisa disimpan sebagai angka
    $harga_num = preg_replace("/[^0-9]/", "", $harga);

    $sql = "INSERT INTO booking (id_user, nama, telepon, layanan, harga, tanggal, waktu, metode_pembayaran, catatan, status_pembayaran)
            VALUES ('$id_user', '$nama', '$telepon', '$layanan', '$harga_num', '$tanggal', '$waktu', '$metode', '$catatan', 'Belum Bayar')";

    if (mysqli_query($koneksi, $sql)) {
        $berhasil = true;
    } else {
        $error = "Terjadi kesalahan: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Booking - Roséra Beauty</title>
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

  <!-- Booking Section -->
<?php if (!empty($berhasil)) : ?>

<div class="success-overlay">
  <div class="receipt-box">

      <h2 class="receipt-title">Struk Booking</h2>
      <p class="receipt-subtitle">Roséra Beauty</p>

      <div class="receipt-row">
          <span>Nama</span>
          <span><?= $nama ?></span>
      </div>

      <div class="receipt-row">
          <span>Telepon</span>
          <span><?= $telepon ?></span>
      </div>

      <div class="receipt-row">
          <span>Layanan</span>
          <span>
             <?php
                 $lay = mysqli_fetch_assoc(mysqli_query($koneksi,
                 "SELECT nama_layanan FROM layanan WHERE id_layanan='$layanan'"));
                 echo $lay['nama_layanan'];
             ?>
          </span>
      </div>

      <div class="receipt-row">
          <span>Harga</span>
          <span>Rp <?= number_format($harga_num, 0, ',', '.') ?></span>
      </div>

      <div class="receipt-row">
          <span>Tanggal</span>
          <span><?= $tanggal ?></span>
      </div>

      <div class="receipt-row">
          <span>Jam</span>
          <span><?= $waktu ?></span>
      </div>

      <div class="receipt-row">
          <span>Metode Bayar</span>
          <span><?= $metode ?></span>
      </div>

      <?php if (!empty($catatan)) : ?>
      <div class="receipt-row">
          <span>Catatan</span>
          <span><?= $catatan ?></span>
      </div>
      <?php endif; ?>

      <p class="thanks">Terima kasih telah mempercayai Roséra Beauty</p>

      <a href="index.php" class="success-btn">Kembali</a>
  </div>
</div>


<?php else : ?>
  <!-- Form Booking -->
  <section class="booking-section">
    <a href="index.php" class="btn-back-edit">
        <i class="fa-solid fa-arrow-left"></i> Kembali
      </a>
    <h2>Formulir Booking</h2>
    <p>Silakan isi data di bawah ini untuk melakukan pemesanan layanan di Roséra Beauty.</p>

    <?php if (!empty($error)) : ?>
      <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <form class="booking-form" method="POST">
      <!-- Semua input form di sini -->
      <label for="nama">Nama Lengkap:</label>
      <input type="text" id="nama" name="nama" required>

      <label for="telepon">Nomor Telepon:</label>
      <input type="tel" id="telepon" name="telepon" required>

      <label for="layanan">Pilih Layanan:</label>
<select id="layanan" name="layanan" required>
  <option value="">-- Pilih Layanan --</option>
  <?php
  include 'koneksi.php'; // pastikan file koneksi dipanggil

  // Ambil data layanan dari tabel
  $result = mysqli_query($koneksi, "SELECT id_layanan, nama_layanan, harga FROM layanan ORDER BY nama_layanan ASC");

  // Cek jika query berhasil
  if (!$result) {
      die("Gagal mengambil data layanan: " . mysqli_error($koneksi));
  }

  // Loop data hasil query untuk isi dropdown
  while ($row = mysqli_fetch_assoc($result)) {
      echo "<option value='{$row['id_layanan']}' data-harga='{$row['harga']}'>
              {$row['nama_layanan']} - Rp " . number_format($row['harga'], 0, ',', '.') . "
            </option>";
  }
  ?>
</select>


      <label for="harga">Harga:</label>
      <input type="text" id="harga" name="harga" readonly>

      <label for="tanggal">Tanggal Booking:</label>
      <input type="date" id="tanggal" name="tanggal" required>

      <label for="waktu">Jam Booking:</label>
      <select id="waktu" name="waktu" required>
        <option value="">-- Pilih Jam Booking --</option>
      </select>

      <script>
      // Buat waktu dari 09:00 sampai 20:00 setiap 30 menit
      const selectWaktu = document.getElementById('waktu');
      for (let jam = 9; jam <= 20; jam++) {
        for (let menit of [0, 30]) {
          if (jam === 20 && menit > 0) break; // jangan lewat 20:00
          const j = jam.toString().padStart(2, '0');
          const m = menit.toString().padStart(2, '0');
          const waktu = `${j}:${m}`;
          const option = document.createElement('option');
          option.value = waktu;
          option.textContent = waktu;
          selectWaktu.appendChild(option);
        }
      }
      </script>
      <label for="metode_pembayaran">Metode Pembayaran:</label>
        <select id="metode_pembayaran" name="metode_pembayaran" required>
        <option value="Bayar di Tempat" selected>Bayar di Tempat</option>
      </select>

      <label for="catatan">Catatan Tambahan:</label>
      <textarea id="catatan" name="catatan" rows="4" placeholder="Tulis catatan jika ada..."></textarea>

      <button type="submit" class="btn-primary">Kirim Booking</button>
    </form>
  </section>
<?php endif; ?>

<script>
document.getElementById('layanan').addEventListener('change', function() {
  const hargaField = document.getElementById('harga');
  const selectedOption = this.options[this.selectedIndex];
  const harga = selectedOption.getAttribute('data-harga');
  
  if (harga) {
    hargaField.value = "Rp " + parseInt(harga).toLocaleString('id-ID');
  } else {
    hargaField.value = '';
  }
});
</script>


<footer>
  <p>Contact Us: +123 456 789 | © 2025 Roséra Beauty. All rights reserved.</p>
</footer>

</body>
</html>
