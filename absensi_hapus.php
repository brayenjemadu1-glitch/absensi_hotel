<?php
include 'config/koneksi.php';

$id = $_GET['id'];

$sql = "DELETE FROM absensi WHERE id_absensi = '$id'";

if (mysqli_query($koneksi, $sql)) {
    header("Location: absensi.php?pesan=sukses");
} else {
    header("Location: absensi.php?pesan=gagal");
}
exit;
?>