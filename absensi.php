<?php
$judul_halaman = "Data Absensi";
include 'includes/header.php';
include 'includes/sidebar.php';

// Filter tanggal (default: hari ini)
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

// Ambil data absensi berdasarkan tanggal - Menggunakan tabel 'jadwal' dan 'shift'
$query = "SELECT a.*, k.nama, d.nama_departemen, s.nama_shift
          FROM absensi a
          JOIN karyawan k ON a.id_karyawan = k.id_karyawan
          LEFT JOIN departemen d ON k.id_departemen = d.id_departemen
          LEFT JOIN jadwal j ON a.id_karyawan = j.id_karyawan AND a.tanggal = j.tanggal
          LEFT JOIN shift s ON j.id_jadwal = s.id_shift
          WHERE a.tanggal = '$tanggal'
          ORDER BY a.jam_masuk ASC";
$hasil = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-clock-history"></i> Data Absensi</h2>
    <a href="absensi_tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Input Absensi
    </a>
</div>

<?php if (isset($_GET['pesan'])): ?>
    <div class="alert alert-<?= $_GET['pesan'] == 'sukses' ? 'success' : 'danger' ?> alert-dismissible fade show">
        <?= $_GET['pesan'] == 'sukses' ? '✅ Data absensi berhasil diproses!' : '❌ Gagal memproses!' ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Filter Tanggal -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label mb-0"><strong>Filter Tanggal:</strong></label>
            </div>
            <div class="col-auto">
                <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Tampilkan
                </button>
                <a href="absensi.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Absensi -->
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Absensi Tanggal: <?= date('d F Y', strtotime($tanggal)) ?></strong>
        <span class="badge bg-primary"><?= mysqli_num_rows($hasil) ?> data</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Departemen</th>
                        <th>Shift</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($hasil) === 0): ?>
                        <tr><td colspan="7" class="text-center text-muted py-3">
                            Belum ada data absensi untuk tanggal ini
                        </td></tr>
                    <?php else: $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                                <td><?= htmlspecialchars($row['nama_departemen'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['nama_shift'] ?? '-') ?></td>
                                <td><?= $row['jam_masuk'] ? substr($row['jam_masuk'], 0, 5) : '-' ?></td>
                                <td><?= $row['jam_keluar'] ? substr($row['jam_keluar'], 0, 5) : '-' ?></td>
                                <td>
                                    <a href="absensi_hapus.php?id=<?= $row['id_absensi'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Yakin hapus data absensi ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>