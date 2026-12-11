<?php
// ============================================
// FILE: includes/header.php
// Fungsi: Bagian atas semua halaman + cek login
// ============================================

// Mulai session kalau belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ MUAT KONEKSI DATABASE
// Pakai __DIR__ supaya path selalu benar
include __DIR__ . '/../config/koneksi.php';

// Kalau belum login, tendang ke halaman login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Absensi Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .navbar-brand { font-weight: bold; }
        .sidebar { min-height: 100vh; background-color: #2c3e50; }
        .sidebar a { color: #ecf0f1; text-decoration: none; display: block; padding: 12px 20px; border-bottom: 1px solid #34495e; }
        .sidebar a:hover { background-color: #34495e; color: #fff; }
        .sidebar a.active { background-color: #3498db; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand mb-0 h1">
        <i class="bi bi-building"></i> Sistem Absensi Hotel
    </span>
    <div class="text-white">
        <i class="bi bi-person-circle"></i>
        <?= $_SESSION['nama_lengkap']; ?>
        <span class="badge bg-info ms-1"><?= $_SESSION['level']; ?></span>
        <a href="logout.php" class="btn btn-sm btn-danger ms-3"
           onclick="return confirm('Yakin mau logout?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">