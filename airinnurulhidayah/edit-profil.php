<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['email'];
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

// Simpan perubahan
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $update = mysqli_query($koneksi, "UPDATE users SET password='$password' WHERE email='$email'");

    if ($update) {
        header("Location: login.php?reset=success");
        exit;
    } else {
        echo "Gagal memperbarui password";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profil</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header>
    <div class="logo">
      <img src="uploads/logo rosera beauty.jfif" alt="Salon Logo">
      <h1>Roséra Beauty</h1>
    </div>
</header>

<div class="card">
<div class="page-center">
  <div class="edit-container">
   <a href="profil.php" class="btn-back-edit">
        <i class="fa-solid fa-arrow-left"></i> Kembali
      </a>
  <h2><i class="fa-solid fa-user-pen"></i> Edit Profil</h2>
  <form action="" method="POST">
      <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

      <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" value="<?php echo $user['nama']; ?>" required>
      </div>

      <div class="form-group">
          <label>Nomor Telepon</label>
          <input type="text" name="telepon" value="<?php echo $user['telepon']; ?>">
      </div>

      <button type="submit" name="simpan" class="btn-save">
        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
      </button>

  </form>
</div>
  </div>
</div>


<footer>
    <p>© 2025 Roséra Beauty</p>
</footer>

</body>
</html>
