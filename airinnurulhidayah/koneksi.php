<?php
$host = "localhost";    // Server database
$user = "root";         // Username default XAMPP
$pass = "";             // Password (kosong kalau belum kamu ubah)
$db   = "rosera_beauty"; // Nama database kamu di phpMyAdmin

// Membuat koneksi
$koneksi = mysqli_connect("localhost", "root", "", "rosera_beauty");

// Mengecek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi berhasil!"; // (Opsional untuk tes)
}
?>
