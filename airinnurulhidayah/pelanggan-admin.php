<?php
include 'koneksi.php';

// === QUERY DATA PELANGGAN ===
$result = mysqli_query($koneksi, 
    "SELECT id, nama, email, telepon FROM users WHERE role = 'user'"
);

if (!$result) {
    die("Query error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kelola Pelanggan - Roséra Beauty</title>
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
      <li class="active"><a href="pelanggan-admin.php">Pelanggan</a></li>
      <li><a href="laporan-admin.php">Laporan</a></li>
      <li><a href="pesan-admin.php">Pesan Kontak</a></li>
    </ul>

    <div class="logout-container">
      <a href="login.php" class="logout">Keluar</a>
    </div>
  </aside>

  <main class="main-content">
    <header class="admin-header">
      <h1>Kelola Pelanggan</h1>
    </header>

    <!-- Search Bar -->
    <div class="search-bar">
      <input type="text" placeholder="Cari nama pelanggan..." id="searchInput">
      <button>Cari</button>
    </div>

    <!-- Tabel Pelanggan -->
    <section class="order-table">
      <table id="tabelPelanggan">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Email</th>
            <th>Nomor Telepon</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while($row=mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['telepon']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </section>

  </main>
</div>

<script>
// Pencarian nama pelanggan
document.getElementById("searchInput").addEventListener("keyup", function () {
    const keyword = this.value.toLowerCase();
    const rows = document.querySelectorAll("#tabelPelanggan tbody tr");

    rows.forEach(row => {
        const nama = row.querySelector("td:nth-child(2)").textContent.toLowerCase();

        // tampilkan jika nama mengandung keyword
        if (keyword === "" || nama.includes(keyword)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>
