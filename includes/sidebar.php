<?php
$halaman_aktif = basename($_SERVER['PHP_SELF']);
?>
<div class="col-md-2 sidebar p-0">
    <a href="dashboard.php" class="<?= $halaman_aktif == 'dashboard.php' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="karyawan.php" class="<?= $halaman_aktif == 'karyawan.php' ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Data Karyawan
    </a>
    
    <!-- Menu Absensi Biasa (Melihat Data) -->
    <a href="absensi.php" class="<?= $halaman_aktif == 'absensi.php' ? 'active' : '' ?>">
        <i class="bi bi-clock-history"></i> Absensi
    </a>
    
    <!-- Menu Check-in Absen (Form Input Karyawan) -->
    <a href="absen.php" class="<?= $halaman_aktif == 'absen.php' ? 'active' : '' ?>">
        <i class="bi bi-fingerprint"></i> Check-in Absen
    </a>

    <!-- Menu Jadwal Shift -->
    <a href="jadwal.php" class="<?= $halaman_aktif == 'jadwal.php' ? 'active' : '' ?>">
        <i class="bi bi-calendar-event"></i> Jadwal Shift
    </a>

    <!-- Menu Laporan -->
    <a href="laporan.php" class="<?= $halaman_aktif == 'laporan.php' ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
    </a>
</div>
<div class="col-md-10 p-4">