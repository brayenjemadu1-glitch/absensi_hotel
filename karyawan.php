<?php
$judul_halaman = "Data Karyawan";
include 'includes/header.php';
include 'includes/sidebar.php';

// Ambil semua karyawan + nama departemen
$query = "SELECT k.*, d.nama_departemen 
          FROM karyawan k 
          LEFT JOIN departemen d ON k.id_departemen = d.id_departemen 
          ORDER BY k.id_departemen, k.nama";
$hasil = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-people"></i> Data Karyawan</h2>
    <a href="karyawan_tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Karyawan
    </a>
</div>

<?php if (isset($_GET['pesan'])): ?>
    <div class="alert alert-<?= $_GET['pesan'] == 'sukses' ? 'success' : 'danger' ?> alert-dismissible fade show">
        <?= $_GET['pesan'] == 'sukses' ? '✅ Data berhasil diproses!' : '❌ Gagal memproses data!' ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <strong>Total: <?= mysqli_num_rows($hasil) ?> karyawan</strong>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>L/P</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>No. Telp</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($hasil) === 0): ?>
                        <tr><td colspan="9" class="text-center text-muted py-3">Belum ada data karyawan</td></tr>
                    <?php else: $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><code><?= htmlspecialchars($row['nip'] ?? '-') ?></code></td>
                                <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                                <td><?= htmlspecialchars($row['jenis_kelamin'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['nama_departemen'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['jabatan'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['no_telp'] ?? '-') ?></td>
                                <td>
                                    <span class="badge bg-<?= ($row['status'] ?? '') == 'Aktif' ? 'success' : 'secondary' ?>">
                                        <?= htmlspecialchars($row['status'] ?? 'Tidak Diketahui') ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="karyawan_edit.php?id=<?= $row['id_karyawan'] ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="karyawan_hapus.php?id=<?= $row['id_karyawan'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Yakin hapus <?= htmlspecialchars($row['nama']) ?>?')">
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