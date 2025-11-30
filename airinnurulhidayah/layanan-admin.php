<?php
include 'koneksi.php';

// === TAMBAH LAYANAN ===
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if ($gambar) {
        move_uploaded_file($tmp, "uploads/" . $gambar);
        mysqli_query($koneksi, "INSERT INTO layanan (nama_layanan, deskripsi, harga, gambar)
                                VALUES ('$nama', '$deskripsi', '$harga', '$gambar')");
    }
    header("Location: layanan-admin.php");
    exit;
}

// === UPDATE LAYANAN ===
if (isset($_POST['update'])) {
    $id = $_POST['id_layanan'];
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $gambarBaru = $_FILES['gambar']['name'];

    if ($gambarBaru) {
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "uploads/" . $gambarBaru);
        mysqli_query($koneksi, "UPDATE layanan SET nama_layanan='$nama', deskripsi='$deskripsi', harga='$harga', gambar='$gambarBaru' WHERE id_layanan='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE layanan SET nama_layanan='$nama', deskripsi='$deskripsi', harga='$harga' WHERE id_layanan='$id'");
    }
    header("Location: layanan-admin.php");
    exit;
}

// === HAPUS LAYANAN ===
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $get = mysqli_query($koneksi, "SELECT gambar FROM layanan WHERE id_layanan=$id");
    $data = mysqli_fetch_assoc($get);
    if ($data['gambar'] && file_exists("uploads/" . $data['gambar'])) {
        // unlink("uploads/" . $data['gambar']);
    }
    mysqli_query($koneksi, "DELETE FROM layanan WHERE id_layanan=$id");
    header("Location: layanan-admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kelola Layanan - Roséra Beauty</title>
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
      <li class="active"><a href="layanan-admin.php">Kelola Layanan</a></li>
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
      <header class="admin-header">
        <h1>Kelola Layanan</h1>
        <button type="button" class="openTambah">+ Tambah Layanan</button>
      </header>

    <!-- Search Bar -->
    <div class="search-bar">
      <input type="text" placeholder="Cari layanan..." id="searchInput">
      <button>Cari</button>
    </div>

     <!-- TABLE DATA -->
      <section class="service-table">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Gambar</th>
              <th>Nama Layanan</th>
              <th>Deskripsi</th>
              <th>Harga</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <!-- ganti bagian <tbody> loop dengan ini -->
<tbody id="layananTable">
<?php
$no = 1;
$result = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY id_layanan DESC");
while ($row = mysqli_fetch_assoc($result)) :
    // gunakan ENT_QUOTES agar aman untuk attribute HTML
    $safe_nama = htmlspecialchars($row['nama_layanan'], ENT_QUOTES);
    $safe_deskripsi = htmlspecialchars($row['deskripsi'], ENT_QUOTES);
?>
<tr>
  <td><?= $no++ ?></td>
  <td><img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="" style="max-width:80px;"></td>
  <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
  <td><?= htmlspecialchars($row['deskripsi']) ?></td>
  <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
  <td>
    <!-- pake data-* attribute, bukan onclick inline -->
    <button
      class="edit-btn"
      data-id="<?= $row['id_layanan'] ?>"
      data-nama="<?= $safe_nama ?>"
      data-deskripsi="<?= $safe_deskripsi ?>"
      data-harga="<?= $row['harga'] ?>"
    >Edit</button>

    <a href="?hapus=<?= $row['id_layanan'] ?>" class="delete" onclick="return confirm('Yakin ingin hapus layanan ini?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</tbody>

        </table>
      </section>
    </main>
  </div>

  <!-- POPUP TAMBAH -->
  <div class="modal" id="addModal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('addModal')">&times;</span>
      <h3>Tambah Layanan</h3>
      <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="Nama Layanan" required>
        <textarea name="deskripsi" placeholder="Deskripsi" required></textarea>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="file" name="gambar" accept="image/*" required>
        <button type="submit" name="tambah">Tambah</button>
      </form>
    </div>
  </div>

  <!-- POPUP EDIT -->
  <div class="modal" id="editModal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('editModal')">&times;</span>
      <h3>Edit Layanan</h3>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_layanan" id="edit_id">
        <input type="text" name="nama" id="edit_nama" required>
        <textarea name="deskripsi" id="edit_deskripsi" required></textarea>
        <input type="number" name="harga" id="edit_harga" required>
        <input type="file" name="gambar" accept="image/*">
        <button type="submit" name="update">Update</button>
      </form>
    </div>
  </div>

 <script>
// pastikan modal punya style display:flex ketika dibuka
function openModalById(id) {
  const m = document.getElementById(id);
  if (!m) return;
  m.style.display = "flex";
  // beri kelas show jika CSS menggunakan .modal.show
  m.classList.add('show');
}
function closeModalById(id) {
  const m = document.getElementById(id);
  if (!m) return;
  m.style.display = "none";
  m.classList.remove('show');
}

// tombol tambah
document.querySelectorAll(".openTambah").forEach(btn=>{
  btn.addEventListener("click", ()=> openModalById("addModal"));
});

// event delegation untuk tombol edit (karena tombol dibuat dinamis)
document.addEventListener("click", function(e){
  const target = e.target;
  // klik tombol Edit
  if (target.matches(".edit-btn")) {
    const id = target.dataset.id;
    const nama = target.dataset.nama || "";
    const deskripsi = target.dataset.deskripsi || "";
    const harga = target.dataset.harga || "";

    // isi form edit
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_nama").value = nama;
    document.getElementById("edit_deskripsi").value = deskripsi;
    document.getElementById("edit_harga").value = harga;

    openModalById("editModal");
  }

  // klik close (x)
  if (target.matches(".modal .close")) {
    const modal = target.closest(".modal");
    if (modal) closeModalById(modal.id);
  }
});

// tutup modal saat klik area overlay di luar content
document.querySelectorAll(".modal").forEach(modal => {
  modal.addEventListener("click", function(e) {
    // jika klik element modal (overlay) — bukan anaknya (.modal-content)
    if (e.target === modal) {
      closeModalById(modal.id);
    }
  });
});

// optional: ESC untuk tutup modal
document.addEventListener("keydown", function(e){
  if (e.key === "Escape") {
    document.querySelectorAll(".modal").forEach(m => closeModalById(m.id));
  }
});

// Fungsi pencarian layanan
document.getElementById("searchInput").addEventListener("keyup", function () {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll("#layananTable tr");

    rows.forEach(row => {
        const namaLayanan = row.children[2].textContent.toLowerCase(); // kolom nama layanan
        if (namaLayanan.includes(filter)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});

</script>



</body>
</html>