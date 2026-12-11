<?php
$judul_halaman = "Edit Karyawan";
include 'includes/header.php';
include 'includes/sidebar.php';

// Ambil id dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil data karyawan yang akan diedit
$q = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan = '$id'");
$data = mysqli_fetch_assoc($q);

// Kalau data tidak ditemukan, tampilkan pesan
if (!$data) {
    echo "<div class='alert alert-danger'>
            <i class='bi bi-exclamation-triangle'></i> Data karyawan tidak ditemukan!
          </div>
          <a href='karyawan.php' class='btn btn-secondary'>
            <i class='bi bi-arrow-left'></i> Kembali
          </a>";
    include 'includes/footer.php';
    exit;
}

// Ambil daftar departemen untuk dropdown
$dept = mysqli_query($koneksi, "SELECT * FROM departemen ORDER BY nama_departemen");

// Proses update saat tombol ditekan
if (isset($_POST['update'])) {
    $nip       = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama_karyawan']);
    $jk        = $_POST['jenis_kelamin'];
    $telp      = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $alamat    = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $id_dept   = $_POST['id_departemen'];
    $jabatan   = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $tgl_masuk = $_POST['tanggal_masuk'];
    $status    = $_POST['status'];

    $sql = "UPDATE karyawan SET 
                nip='$nip', 
                nama_karyawan='$nama', 
                jenis_kelamin='$jk', 
                no_telp='$telp', 
                alamat='$alamat', 
                id_departemen='$id_dept', 
                jabatan='$jabatan', 
                tanggal_masuk='$tgl_masuk', 
                status='$status'
            WHERE id_karyawan='$id'";
    
    if (mysqli_query($koneksi, $sql)) {
        header("Location: karyawan.php?pesan=sukses");
        exit;
    } else {
        $error = "Gagal update: " . mysqli_error($koneksi);
    }
}
?>

<h2 class="mb-3"><i class="bi bi-pencil-square"></i> Edit Karyawan</h2>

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
                    <input type="text" name="nip" class="form-control" 
                           value="<?= htmlspecialchars($data['nip']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_karyawan" class="form-control" 
                           value="<?= htmlspecialchars($data['nama_karyawan']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L" <?= $data['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= $data['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telp" class="form-control" 
                           value="<?= htmlspecialchars($data['no_telp']) ?>">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($data['alamat']) ?></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Departemen <span class="text-danger">*</span></label>
                    <select name="id_departemen" class="form-select" required>
                        <option value="">-- Pilih Departemen --</option>
                        <?php while ($d = mysqli_fetch_assoc($dept)): ?>
                            <option value="<?= $d['id_departemen'] ?>" 
                                <?= $d['id_departemen'] == $data['id_departemen'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['nama_departemen']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" 
                           value="<?= htmlspecialchars($data['jabatan']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" 
                           value="<?= $data['tanggal_masuk'] ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Aktif" <?= $data['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="Nonaktif" <?= $data['status'] == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>
            <hr>
            <button type="submit" name="update" class="btn btn-warning">
                <i class="bi bi-save"></i> Update
            </button>
            <a href="karyawan.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>