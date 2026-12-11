<?php
$judul_halaman = "Tambah Karyawan";
include 'includes/header.php';
include 'includes/sidebar.php';

// Ambil daftar departemen untuk dropdown
$dept = mysqli_query($koneksi, "SELECT * FROM departemen ORDER BY nama_departemen");

// Kalau tombol Simpan ditekan
if (isset($_POST['simpan'])) {
    $nip      = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_karyawan']);
    $jk       = $_POST['jenis_kelamin'];
    $telp     = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $id_dept  = $_POST['id_departemen'];
    $jabatan  = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $tgl_masuk = $_POST['tanggal_masuk'];

    $sql = "INSERT INTO karyawan 
            (nip, nama_karyawan, jenis_kelamin, no_telp, alamat, id_departemen, jabatan, tanggal_masuk) 
            VALUES 
            ('$nip', '$nama', '$jk', '$telp', '$alamat', '$id_dept', '$jabatan', '$tgl_masuk')";
    
    if (mysqli_query($koneksi, $sql)) {
        header("Location: karyawan.php?pesan=sukses");
        exit;
    } else {
        $error = "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}
?>

<h2 class="mb-3"><i class="bi bi-person-plus"></i> Tambah Karyawan</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIP <span class="text-danger">*</span></label>
                    <input type="text" name="nip" class="form-control" required 
                           placeholder="Contoh: HTL012">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_karyawan" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telp" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Departemen <span class="text-danger">*</span></label>
                    <select name="id_departemen" class="form-select" required>
                        <option value="">-- Pilih Departemen --</option>
                        <?php while ($d = mysqli_fetch_assoc($dept)): ?>
                            <option value="<?= $d['id_departemen'] ?>">
                                <?= htmlspecialchars($d['nama_departemen']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
            </div>
            <hr>
            <button type="submit" name="simpan" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>
            <a href="karyawan.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>