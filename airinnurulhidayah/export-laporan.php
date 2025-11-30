<?php
require 'vendor/autoload.php';
include 'koneksi.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Query ambil semua transaksi
$query = mysqli_query($koneksi, "SELECT * FROM pesanan ORDER BY tanggal DESC");

// Buat Spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header tabel Excel
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Nama Pelanggan');
$sheet->setCellValue('C1', 'Layanan');
$sheet->setCellValue('D1', 'Tanggal');
$sheet->setCellValue('E1', 'Total Bayar');
$sheet->setCellValue('F1', 'Status');

// Isi data
$no = 1;
$row = 2;

while ($data = mysqli_fetch_assoc($query)) {
    $sheet->setCellValue('A' . $row, $no++);
    $sheet->setCellValue('B' . $row, $data['nama_pelanggan']);
    $sheet->setCellValue('C' . $row, $data['layanan']);
    $sheet->setCellValue('D' . $row, $data['tanggal']);
    $sheet->setCellValue('E' . $row, $data['total_bayar']);
    $sheet->setCellValue('F' . $row, $data['status']);

    $row++;
}

// Nama File
$filename = "laporan_rosera_" . date('Y-m-d') . ".xlsx";

header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Cache-Control: max-age=0");

// Generate file
$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;
