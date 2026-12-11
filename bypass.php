<?php
session_start();
$_SESSION['id_user'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['nama_lengkap'] = 'Administrator';
$_SESSION['level'] = 'admin';
header("Location: dashboard.php");
exit;
?>