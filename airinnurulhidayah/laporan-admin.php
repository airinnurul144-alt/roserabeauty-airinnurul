<?php
include 'koneksi.php';

// Daftar nama bulan
$nama_bulan = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
];


// ===== FILTER =====
$filter_tanggal = $_GET['tanggal'] ?? '';
$filter_bulan   = $_GET['bulan'] ?? date('n');  // bulan sekarang jika kosong
$filter_tahun   = $_GET['tahun'] ?? date('Y'); // tahun sekarang jika kosong
$filter_layanan = $_GET['layanan'] ?? '';

// ===== QUERY DASAR =====
$query = "SELECT p.*, l.nama_layanan 
          FROM booking p 
          JOIN layanan l ON p.id_layanan = l.id_layanan 
          WHERE 1=1";

// Filter tanggal
if ($filter_tanggal != "") {
    $query .= "AND DATE(p.tanggal) = '$filter_tanggal'";
}

// Filter bulan
if ($filter_bulan != "") {
    $query .= " AND MONTH(p.tanggal) = '$filter_bulan'";
}

// Filter tahun
if ($filter_tahun != "") {
    $query .= " AND YEAR(p.tanggal) = '$filter_tahun'";
}

// Filter layanan
if ($filter_layanan != "") {
    $query .= " AND p.id_layanan = '$filter_layanan'";
}

$query .= " ORDER BY p.tanggal DESC";
$data_pesanan = mysqli_query($koneksi, $query);

// ===== HITUNG TOTAL =====
$total_pendapatan = 0;
$total_transaksi = mysqli_num_rows($data_pesanan);

while ($d = mysqli_fetch_assoc($data_pesanan)) {
    if ($d['status_pesanan'] == "Selesai") {
    $total_pendapatan += $d['harga'];
}

}

// Ambil ulang untuk tabel
$data_pesanan = mysqli_query($koneksi, $query);

// Ambil layanan untuk filter dropdown
$layanan = mysqli_query($koneksi, "SELECT * FROM layanan");

// === REKAP BULANAN DINAMIS (Mengikuti Filter User) ===

// Jika user memilih bulan & tahun → gunakan itu
// Jika tidak memilih → gunakan bulan & tahun sekarang
$rekap_bulan = $filter_bulan != "" ? $filter_bulan : date('m');
$rekap_tahun = $filter_tahun != "" ? $filter_tahun : date('Y');

// Total pemasukan bulan terpilih
$q_total_bulan = mysqli_query($koneksi, "
    SELECT SUM(harga) AS total 
    FROM booking 
    WHERE MONTH(tanggal) = '$rekap_bulan' 
    AND YEAR(tanggal) = '$rekap_tahun'
    AND status_pesanan = 'Selesai'
");
$total_bulan_ini = mysqli_fetch_assoc($q_total_bulan)['total'] ?? 0;

// Total transaksi bulan terpilih
$q_transaksi_bulan = mysqli_query($koneksi, "
    SELECT COUNT(*) AS jumlah
    FROM booking 
    WHERE MONTH(tanggal) = '$rekap_bulan' 
    AND YEAR(tanggal) = '$rekap_tahun'
");
$total_transaksi_bulan = mysqli_fetch_assoc($q_transaksi_bulan)['jumlah'] ?? 0;

// Layanan terlaris bulan terpilih
$q_laris = mysqli_query($koneksi, "
    SELECT l.nama_layanan, COUNT(*) AS jumlah
    FROM booking b
    JOIN layanan l ON b.id_layanan = l.id_layanan
    WHERE MONTH(b.tanggal) = '$rekap_bulan' 
    AND YEAR(b.tanggal) = '$rekap_tahun'
    AND b.status_pesanan = 'Selesai'
    GROUP BY b.id_layanan
    ORDER BY jumlah DESC
    LIMIT 1
");
$layanan_terlaris = mysqli_fetch_assoc($q_laris);


?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laporan - Roséra Beauty</title>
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
      <li><a href="pesanan-admin.php">Pesanan</a></li>
      <li><a href="pelanggan-admin.php">Pelanggan</a></li>
      <li class="active"><a href="laporan-admin.php">Laporan</a></li>
      <li><a href="pesan-admin.php">Pesan Kontak</a></li>
    </ul>

    <div class="logout-container">
      <a href="login.php" class="logout">Keluar</a>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="main-content">

    <header class="admin-header">
      <h1>Laporan Keuangan</h1>
    </header>

    <div class="rekap-container" style="
    background:#ffffff;
    padding:20px;
    border-radius:10px;
    margin-top:10px;
    margin-bottom:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
">

  <h2>
    Rekap Bulan 
    <?= $nama_bulan[$filter_bulan] ?>
    <?= $filter_tahun ?>
</h2>

  <form method="GET" style="margin-bottom:15px;">
    <label for="bulan">Bulan:</label>
    <select name="bulan" id="bulan" onchange="this.form.submit()">
        <?php foreach ($nama_bulan as $angka => $teks): ?>
            <option value="<?= $angka ?>" <?= $filter_bulan == $angka ? 'selected' : '' ?>>
                <?= $teks ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="tahun" onchange="this.form.submit()">
        <?php for ($i = date('Y'); $i >= 2020; $i--): ?>
            <option value="<?= $i ?>" <?= $filter_tahun == $i ? 'selected' : '' ?>>
                <?= $i ?>
            </option>
        <?php endfor; ?>
    </select>
</form>


  <div style="display:flex; gap:20px; flex-wrap:wrap;">

    <div style="flex:1; min-width:250px; background:#f3f3f3; padding:15px; border-radius:8px;">
      <h3>Total Pemasukan Bulan Ini</h3>
      <p style="font-size:22px; font-weight:bold; color:#27ae60;">
        Rp <?= number_format($total_bulan_ini, 0, ',', '.') ?>
      </p>
    </div>

    <div style="flex:1; min-width:250px; background:#f3f3f3; padding:15px; border-radius:8px;">
      <h3>Total Transaksi Bulan Ini</h3>
      <p style="font-size:22px; font-weight:bold;">
        <?= $total_transaksi_bulan ?> transaksi
      </p>
    </div>

    <div style="flex:1; min-width:250px; background:#f3f3f3; padding:15px; border-radius:8px;">
      <h3>Layanan Terlaris</h3>
      <p style="font-size:20px; font-weight:bold; color:#e67e22;">
        <?= $layanan_terlaris['nama_layanan'] ?? 'Belum ada data' ?>
      </p>
    </div>

  </div>
</div>

  </main>
</div>

</body>
</html>
