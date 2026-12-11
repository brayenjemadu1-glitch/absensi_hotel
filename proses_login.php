<?php
session_start();
include 'config/koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header("Location: login.php?error=Username dan password wajib diisi");
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($hasil);

if (!$user) {
    header("Location: login.php?error=Username tidak ditemukan");
    exit;
}

// ========================================================
// BAGIAN CEK PASSWORD DINONAKTIFKAN SEMENTARA (BYPASS)
// ========================================================
// if (!password_verify($password, $user['password'])) {
//     header("Location: login.php?error=Password salah");
//     exit;
// }

session_regenerate_id(true);

$_SESSION['id_user'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['nama_lengkap'] = $user['username'];
$_SESSION['level'] = $user['role'];

mysqli_stmt_close($stmt);

header("Location: dashboard.php");
exit;
?>