<?php
include 'koneksi.php';

// Ambil semua pesan dari database
$query = "SELECT * FROM pesan_kontak ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesan Masuk - Roséra Beauty</title>
  <link rel="stylesheet" href="admin.css">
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
      <li><a href="laporan-admin.php">Laporan</a></li>
      <li class="active"><a href="pesan-admin.php">Pesan Kontak</a></li>
    </ul>

    <div class="logout-container">
      <a href="login.php" class="logout">Keluar</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <header class="admin-header">
      <h1>Pesan dari Pengguna</h1>
    </header>

    <section class="order-table">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Pesan</th>
            <th>Tanggal</th>
          </tr>
        </thead>

        <tbody>
          <?php 
          $no = 1;
          if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
          ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= nl2br(htmlspecialchars($row['pesan'])) ?></td>
              <td><?= $row['tanggal'] ?></td>
            </tr>
          <?php endwhile; else: ?>
            <tr>
              <td colspan="5" style="text-align:center;">Belum ada pesan masuk.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </main>

</div>

</body>
</html>
