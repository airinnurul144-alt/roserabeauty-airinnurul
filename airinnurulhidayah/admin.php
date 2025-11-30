<?php 
session_start(); 
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: login.php"); 
exit; 
} 
include 'koneksi.php';

// Total Booking Hari Ini
$today = date('Y-m-d');
$booking_today = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COUNT(*) AS total FROM booking WHERE tanggal = '$today'"
))['total'];

// Pendapatan Bulan Ini
$month = date('Y-m');
$income = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT SUM(harga) AS total FROM booking 
     WHERE metode_pembayaran='Sudah Bayar' AND tanggal LIKE '$month%'"
))['total'];
$income = $income ? $income : 0;

// 5 Booking Terbaru
$latest = mysqli_query($koneksi,
    "SELECT nama, layanan, tanggal, waktu, status_pesanan 
     FROM booking ORDER BY tanggal DESC LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - Roséra Beauty</title>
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
      <li class="active"><a href="admin.php">Dashboard</a></li>
      <li><a href="layanan-admin.php">Kelola Layanan</a></li>
      <li><a href="pesanan-admin.php">Pesanan</a></li>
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
    <header>
      <h1>Dashboard Admin</h1>
    </header>

       <!-- Kartu Statistik -->
    <section class="dashboard-cards">
      <div class="card">
        <h3>Total Booking Hari Ini</h3>
        <p><?= $booking_today ?></p>
      </div>
      <div class="card">
        <h3>Pendapatan Bulan Ini</h3>
        <p>Rp <?= number_format($income, 0, ',', '.') ?></p>
      </div>
    </section>

    <!-- Booking Terbaru -->
    <section class="latest-order">
      <h2>Booking Terbaru</h2>

      <table class="latest-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Layanan</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1;
          while($row = mysqli_fetch_assoc($latest)): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $row['nama'] ?></td>
              <td><?= $row['layanan'] ?></td>
              <td><?= $row['tanggal'] ?></td>
              <td><?= $row['waktu'] ?></td>
              <td><?= $row['status_pesanan'] ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </section>


</body>
</html>
