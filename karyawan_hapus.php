<?php
// ============================================
// FILE: karyawan_hapus.php
// Fungsi: Hapus data karyawan berdasarkan id
// ============================================
include 'config/koneksi.php';

// Ambil id dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Validasi: pastikan id ada
if ($id == 0) {
    header("Location: karyawan.php?pesan=gagal");
    exit;
}

// Proses hapus
$sql = "DELETE FROM karyawan WHERE id_karyawan = '$id'";

if (mysqli_query($koneksi, $sql)) {
    header("Location: karyawan.php?pesan=sukses");
} else {
    header("Location: karyawan.php?pesan=gagal");
}
exit;
?>