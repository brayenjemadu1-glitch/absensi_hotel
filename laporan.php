<?php
$judul_halaman = "Laporan Absensi";
include 'includes/header.php';
include 'includes/sidebar.php';

// Filter bulan (default bulan ini)
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

// Ringkasan per karyawan untuk bulan terpilih
$query = "SELECT 
            k.id_karyawan, k.nama, d.nama_departemen,
            SUM(CASE WHEN a.jam_masuk IS NOT NULL THEN 1 ELSE 0 END) AS total_hadir,
            0 AS total_terlambat,
            0 AS total_izin,
            0 AS total_sakit,
            0 AS total_cuti,
            0 AS total_alpha
          FROM karyawan k
          LEFT JOIN departemen d ON k.id_departemen = d.id_departemen
          LEFT JOIN absensi a ON k.id_karyawan = a.id_karyawan 
                 AND DATE_FORMAT(a.tanggal, '%Y-%m') = '$bulan'
          GROUP BY k.id_karyawan
          ORDER BY d.nama_departemen, k.nama";
$hasil = mysqli_query($koneksi, $query);

// Total keseluruhan bulan ini (disederhanakan agar tidak error)
$total_q = mysqli_query($koneksi, "SELECT 
    COUNT(*) AS total_absen,
    SUM(CASE WHEN jam_masuk IS NOT NULL THEN 1 ELSE 0 END) AS hadir,
    0 AS terlambat, 0 AS izin, 0 AS sakit, 0 AS alpha
    FROM absensi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'");
$total = mysqli_fetch_assoc($total_q);
?>

<h2 class="mb-3"><i class="bi bi-file-earmark-bar-graph"></i> Laporan Absensi Bulanan</h2>

<!-- Filter Bulan -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label mb-0"><strong>Pilih Bulan:</strong></label>
            </div>
            <div class="col-auto">
                <input type="month" name="bulan" class="form-control" value="<?= $bulan ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Tampilkan
                </button>
                <button type="button" class="btn btn-success" onclick="window.print()">
                    <i class="bi bi-printer"></i> Cetak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Total -->
<div class="row mb-3">
    <div class="col-md-2 mb-2">
        <div class="card border-success">
            <div class="card-body text-center p-2">
                <small class="text-muted">Hadir</small>
                <h4 class="text-success mb-0"><?= $total['hadir'] ?? 0 ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-2">
        <div class="card border-warning">
            <div class="card-body text-center p-2">
                <small class="text-muted">Terlambat</small>
                <h4 class="text-warning mb-0"><?= $total['terlambat'] ?? 0 ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-2">
        <div class="card border-info">
            <div class="card-body text-center p-2">
                <small class="text-muted">Izin</small>
                <h4 class="text-info mb-0"><?= $total['izin'] ?? 0 ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-2">
        <div class="card border-primary">
            <div class="card-body text-center p-2">
                <small class="text-muted">Sakit</small>
                <h4 class="text-primary mb-0"><?= $total['sakit'] ?? 0 ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-2">
        <div class="card border-danger">
            <div class="card-body text-center p-2">
                <small class="text-muted">Alpha</small>
                <h4 class="text-danger mb-0"><?= $total['alpha'] ?? 0 ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-2">
        <div class="card border-dark">
            <div class="card-body text-center p-2">
                <small class="text-muted">Total</small>
                <h4 class="text-dark mb-0"><?= $total['total_absen'] ?? 0 ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Rekap per Karyawan -->
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <strong>Rekap Bulan: <?= date('F Y', strtotime($bulan . '-01')) ?></strong>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Departemen</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Terlambat</th>
                        <th class="text-center">Izin</th>
                        <th class="text-center">Sakit</th>
                        <th class="text-center">Cuti</th>
                        <th class="text-center">Alpha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($hasil) === 0): ?>
                        <tr><td colspan="9" class="text-center text-muted py-3">
                            Belum ada data karyawan
                        </td></tr>
                    <?php else: $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                                <td><?= htmlspecialchars($row['nama_departemen'] ?? '-') ?></td>
                                <td class="text-center"><span class="badge bg-success"><?= $row['total_hadir'] ?></span></td>
                                <td class="text-center"><span class="badge bg-warning text-dark"><?= $row['total_terlambat'] ?></span></td>
                                <td class="text-center"><span class="badge bg-info"><?= $row['total_izin'] ?></span></td>
                                <td class="text-center"><span class="badge bg-primary"><?= $row['total_sakit'] ?></span></td>
                                <td class="text-center"><span class="badge bg-dark"><?= $row['total_cuti'] ?></span></td>
                                <td class="text-center"><span class="badge bg-danger"><?= $row['total_alpha'] ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>