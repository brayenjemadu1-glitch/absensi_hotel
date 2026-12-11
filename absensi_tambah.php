<?php
$judul_halaman = "Input Absensi";
include 'includes/header.php';
include 'includes/sidebar.php';

// Ambil data karyawan & shift untuk dropdown
$karyawan = mysqli_query($koneksi, "SELECT k.*, d.nama_departemen 
    FROM karyawan k LEFT JOIN departemen d ON k.id_departemen = d.id_departemen 
    WHERE k.status='Aktif' ORDER BY k.nama_karyawan");
$shift = mysqli_query($koneksi, "SELECT * FROM shift ORDER BY id_shift");

// Proses simpan
if (isset($_POST['simpan'])) {
    $id_karyawan = $_POST['id_karyawan'];
    $tanggal     = $_POST['tanggal'];
    $id_shift    = $_POST['id_shift'];
    $jam_masuk   = $_POST['jam_masuk'] ?: NULL;
    $jam_keluar  = $_POST['jam_keluar'] ?: NULL;
    $status      = $_POST['status'];
    $keterangan  = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $sql = "INSERT INTO absensi (id_karyawan, tanggal, id_shift, jam_masuk, jam_keluar, status, keterangan) 
            VALUES ('$id_karyawan', '$tanggal', '$id_shift', 
                    " . ($jam_masuk ? "'$jam_masuk'" : "NULL") . ", 
                    " . ($jam_keluar ? "'$jam_keluar'" : "NULL") . ", 
                    '$status', '$keterangan')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: absensi.php?tanggal=$tanggal&pesan=sukses");
        exit;
    } else {
        $error = "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}
?>

<h2 class="mb-3"><i class="bi bi-plus-circle"></i> Input Absensi</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                    <select name="id_karyawan" class="form-select" required>
                        <option value="">-- Pilih Karyawan --</option>
                        <?php while ($k = mysqli_fetch_assoc($karyawan)): ?>
                            <option value="<?= $k['id_karyawan'] ?>">
                                <?= htmlspecialchars($k['nip'] . ' - ' . $k['nama_karyawan'] . ' (' . $k['nama_departemen'] . ')') ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" 
                           value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Shift <span class="text-danger">*</span></label>
                    <select name="id_shift" class="form-select" required>
                        <option value="">-- Pilih Shift --</option>
                        <?php while ($s = mysqli_fetch_assoc($shift)): ?>
                            <option value="<?= $s['id_shift'] ?>">
                                <?= htmlspecialchars($s['nama_shift'] . ' (' . substr($s['jam_masuk'], 0, 5) . ' - ' . substr($s['jam_keluar'], 0, 5) . ')') ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="Hadir">Hadir</option>
                        <option value="Terlambat">Terlambat</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Alpha">Alpha</option>
                        <option value="Cuti">Cuti</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Masuk</label>
                    <input type="time" name="jam_masuk" class="form-control">
                    <small class="text-muted">Kosongkan kalau tidak hadir</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Keluar</label>
                    <input type="time" name="jam_keluar" class="form-control">
                    <small class="text-muted">Kosongkan kalau belum pulang</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" 
                              placeholder="Contoh: Telat 15 menit / Demam / dll"></textarea>
                </div>
            </div>
            <hr>
            <button type="submit" name="simpan" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>
            <a href="absensi.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>