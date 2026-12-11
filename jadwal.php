<?php
include 'config/koneksi.php'; 
$halaman_aktif = 'jadwal';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="col-md-10 p-4">
    <h3>Input Jadwal Karyawan</h3>
    <hr>

    <form method="POST" action="">
        <div class="mb-3">
            <label>Pilih Karyawan:</label>
            <select name="id_karyawan" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM karyawan");
                while($data = mysqli_fetch_array($query)){
                    echo "<option value='".$data['id_karyawan']."'>".$data['nama']."</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="mb-3">
            <label>Tanggal:</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Shift:</label>
            <select name="shift" class="form-control" required>
                <option value="ME">ME (Pagi: 07:00 - 19:00)</option>
                <option value="EN">EN (Malam: 19:00 - 07:00)</option>
                <option value="OFF">OFF (Libur)</option>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Simpan Jadwal</button>
    </form>

    <?php
    if(isset($_POST['simpan'])){
        $id_karyawan = $_POST['id_karyawan'];
        $tanggal = $_POST['tanggal'];
        $shift = $_POST['shift'];
        
        // Simpan ke database
        $simpan = mysqli_query($koneksi, "INSERT INTO jadwal_shift (id_karyawan, tanggal, shift) VALUES ('$id_karyawan', '$tanggal', '$shift')");
        
        if($simpan){
            echo "<div class='alert alert-success mt-3'>Jadwal berhasil disimpan!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Gagal menyimpan jadwal.</div>";
        }
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>