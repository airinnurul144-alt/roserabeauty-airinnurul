<?php
include 'koneksi.php';

// Pastikan koneksi berhasil
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ===== Filter Bulan & Tahun =====
// Ambil bulan & tahun dari GET, default ke bulan & tahun sekarang
$filter_bulan = $_GET['bulan'] ?? date('n');   // 1-12
$filter_tahun = $_GET['tahun'] ?? date('Y');  // 2025 misal

// ===== Ambil Data Pesanan Sesuai Bulan & Tahun =====
$query = "SELECT id, nama, layanan, tanggal, waktu, status_pembayaran, status_pesanan 
          FROM booking 
          WHERE MONTH(tanggal) = '$filter_bulan' AND YEAR(tanggal) = '$filter_tahun'
          ORDER BY id DESC";

$result = mysqli_query($koneksi, $query);

// Cek jika query error
if (!$result) {
    die("Query error: " . mysqli_error($koneksi));
}

// ===== Fungsi Status =====
function allowedStatus($current) {
    switch($current){
        case 'Menunggu Konfirmasi':
            return ['Dikonfirmasi', 'Dibatalkan'];
        case 'Dikonfirmasi':
            return ['Selesai', 'Dibatalkan'];
        default:
            return []; // Selesai atau Dibatalkan tidak boleh berubah
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kelola Pesanan - Roséra Beauty</title>
  <link rel="stylesheet" href="admin.css" />
</head>
<body>

<div class="admin-container">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="logo">
      <img src="uploads/logo rosera beauty.jfif" alt="Roséra Beauty">
      <h2>Roséra Admin</h2>
    </div>

    <ul class="menu">
      <li><a href="admin.php">Dashboard</a></li>
      <li><a href="layanan-admin.php">Kelola Layanan</a></li>
      <li class="active"><a href="pesanan-admin.php">Pesanan</a></li>
      <li><a href="pelanggan-admin.php">Pelanggan</a></li>
      <li><a href="laporan-admin.php">Laporan</a></li>
      <li><a href="pesan-admin.php">Pesan Kontak</a></li>
    </ul>

    <div class="logout-container">
      <a href="login.php" class="logout">Keluar</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <header class="admin-header">
      <h1>Kelola Pesanan</h1>
    </header>

    <!-- Notifikasi -->
    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil'): ?>
      <div style="background: #c8ffc8; padding: 10px; margin-bottom: 10px;">
        ✅ Status pesanan berhasil diperbarui!
      </div>
    <?php endif; ?>

    <!-- Filter Bulan & Tahun -->
    <form method="GET" style="margin-bottom:15px;">
        <label for="bulan">Bulan:</label>
        <select name="bulan" id="bulan" onchange="this.form.submit()">
            <?php 
            for($i=1; $i<=12; $i++){
                $selected = ($i == $filter_bulan) ? 'selected' : '';
                echo "<option value='$i' $selected>" . date("F", mktime(0,0,0,$i,1)) . "</option>";
            }
            ?>
        </select>

        <label for="tahun">Tahun:</label>
        <select name="tahun" id="tahun" onchange="this.form.submit()">
            <?php 
            for($i = date('Y'); $i >= 2020; $i--){
                $selected = ($i == $filter_tahun) ? 'selected' : '';
                echo "<option value='$i' $selected>$i</option>";
            }
            ?>
        </select>
    </form>

    <!-- Pencarian -->
    <div class="search-bar">
      <input type="text" placeholder="Cari pesanan..." id="searchInput">
      <button>Cari</button>
    </div>

    <!-- Tabel Pesanan -->
    <section class="order-table">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Layanan</th>
            <th>Tanggal Booking</th>
            <th>Waktu</th>
            <th>Pembayaran</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody id="pesananTable">
          <?php 
          $no = 1;
          if (mysqli_num_rows($result) > 0):
            while($row = mysqli_fetch_assoc($result)):
          ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['layanan']) ?></td>
              <td><?= htmlspecialchars($row['tanggal']) ?></td>
              <td><?= htmlspecialchars($row['waktu']) ?></td>
              <td><?= htmlspecialchars($row['status_pembayaran']) ?></td>
              <td><?= htmlspecialchars($row['status_pesanan']) ?></td>
              <td>
                <form method="POST" action="pesanan-admin.php">
                  <input type="hidden" name="update_id" value="<?= $row['id'] ?>">
                  <select name="status_pesanan" 
                    <?= ($row['status_pesanan']=='Selesai' || $row['status_pesanan']=='Dibatalkan') ? 'disabled' : '' ?>>

                    <?php 
                      $options = allowedStatus($row['status_pesanan']); 
                      foreach ($options as $opt):
                    ?>
                        <option value="<?= $opt ?>"><?= $opt ?></option>
                    <?php endforeach; ?>
                    </select>
                  <?php if (!empty($options)): ?>
                  <button type="submit">Update</button>
                  <?php else: ?>
                  <span style="color:gray;">Status final</span>
                  <?php endif; ?>

                </form>
              </td>
            </tr>
          <?php 
            endwhile; 
          else:
          ?>
            <tr><td colspan='8' style='text-align:center;'>Belum ada pesanan di bulan ini.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </main>
</div>

<script>
// Pencarian pesanan berdasarkan nama pelanggan
document.getElementById("searchInput").addEventListener("keyup", function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll("#pesananTable tr");

    rows.forEach(row => {
        const nama = row.children[1].textContent.toLowerCase();
        if (nama.includes(filter)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>

<?php
// ===== Proses update status di halaman yang sama =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $id = intval($_POST['update_id']);
    $newStatus = mysqli_real_escape_string($koneksi, $_POST['status_pesanan']);

    // Ambil status lama
    $cek = mysqli_query($koneksi, "SELECT status_pesanan FROM booking WHERE id=$id");
    $data = mysqli_fetch_assoc($cek);
    $current = $data['status_pesanan'];

    // Dapatkan status yang diizinkan
    $allowed = allowedStatus($current);

    // Cegah manipulasi
    if (!in_array($newStatus, $allowed)) {
        die("❌ ERROR: Status tidak valid!");
    }

    // Update status
    $update = "UPDATE booking SET status_pesanan='$newStatus' WHERE id=$id";
    if (mysqli_query($koneksi, $update)) {
        header("Location: pesanan-admin.php?pesan=berhasil&bulan=$filter_bulan&tahun=$filter_tahun");
        exit;
    } 
    else {
        echo "<script>alert('Gagal memperbarui status: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
