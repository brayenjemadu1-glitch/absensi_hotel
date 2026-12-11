<?php
// ============================================
// FILE: config/koneksi.php
// Fungsi: Menghubungkan PHP dengan database MySQL
// ============================================

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_absensi_hotel";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("❌ Koneksi database gagal: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Jakarta');
mysqli_set_charset($koneksi, "utf8mb4");
?>