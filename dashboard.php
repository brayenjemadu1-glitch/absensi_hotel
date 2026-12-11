<?php
$judul_halaman = "Dashboard";
include 'includes/header.php';
include 'includes/sidebar.php';

// ====== Ambil Statistik dari Database ======
// 1. Total karyawan (Tanpa filter status agar tidak error)
$q1 = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM karyawan");
$total_karyawan = mysqli_fetch_assoc($q1)['total'];

// 2. Hadir hari ini
$q2 = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM absensi WHERE tanggal = CURDATE()");
$hadir = mysqli_fetch_assoc($q2)['total'];

// 3. Terlambat (Set 0 karena kolom status tidak ada)
$terlambat = 0;

// 4. Tidak Hadir (Set 0 karena kolom status tidak ada)
$tidak_hadir = 0;

// 5. Total departemen
$q5 = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM departemen");
$total_departemen = mysqli_fetch_assoc($q5)['total'];

// 6. Absensi terbaru (10 record) - Menggunakan tabel 'jadwal' yang ada di database
$q6 = mysqli_query($koneksi, "
    SELECT a.tanggal, k.nama, d.nama_departemen, 
           j.id_jadwal AS shift, a.jam_masuk, a.jam_keluar
    FROM absensi a
    JOIN karyawan k ON a.id_karyawan = k.id_karyawan
    LEFT JOIN departemen d ON k.id_departemen = d.id_departemen
    LEFT JOIN jadwal j ON a.id_karyawan = j.id_karyawan AND a.tanggal = j.tanggal
    ORDER BY a.tanggal DESC, a.jam_masuk DESC
    LIMIT 10
");
?>

<h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h2>

<div class="alert alert-success">
    <h5>🎉 Selamat datang, <strong><?= $_SESSION['nama_lengkap']; ?></strong>!</h5>
    <p class="mb-0">Hari ini: <strong><?= date('d F Y'); ?></strong> | Login sebagai <strong><?= $_SESSION['level']; ?></strong></p>
</div>

<!-- Kartu Statistik -->
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card border-primary shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Karyawan</h6>
                        <h2 class="text-primary mb-0"><?= $total_karyawan ?></h2>
                    </div>
                    <i class="bi bi-people-fill text-primary" style="font-size: 40px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-success shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Hadir Hari Ini</h6>
                        <h2 class="text-success mb-0"><?= $hadir ?></h2>
                    </div>
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 40px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-warning shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Terlambat</h6>
                        <h2 class="text-warning mb-0"><?= $terlambat ?></h2>
                    </div>
                    <i class="bi bi-clock-fill text-warning" style="font-size: 40px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-danger shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Tidak Hadir</h6>
                        <h2 class="text-danger mb-0"><?= $tidak_hadir ?></h2>
                    </div>
                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 40px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Info Tambahan -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Departemen</h6>
                <h3 class="text-info"><?= $total_departemen ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Tabel 10 Absensi Terbaru -->
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> 10 Absensi Terbaru</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Karyawan</th>
                        <th>Departemen</th>
                        <th>Shift</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($q6) === 0): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data absensi</td></tr>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($q6)): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['nama_departemen'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['shift'] ?? '-') ?></td>
                                <td><?= $row['jam_masuk'] ? substr($row['jam_masuk'], 0, 5) : '-' ?></td>
                                <td><?= $row['jam_keluar'] ? substr($row['jam_keluar'], 0, 5) : '-' ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>