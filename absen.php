<?php
include 'config/koneksi.php'; 
$halaman_aktif = 'absen';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="col-md-10 p-4">
    <h3>Form Absensi Karyawan</h3>
    <hr>
    
    <form method="POST" action="">
        <div class="mb-3">
            <label>Pilih Nama Kamu:</label>
            <select name="id_karyawan" class="form-control" required>
                <option value="">-- Pilih Nama --</option>
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM karyawan");
                while($data = mysqli_fetch_array($query)){
                    echo "<option value='".$data['id_karyawan']."'>".$data['nama']."</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" name="absen_masuk" class="btn btn-success">Klik Untuk Absen Masuk</button>
    </form>

    <?php
    if(isset($_POST['absen_masuk'])){
        $id_karyawan = $_POST['id_karyawan'];
        $tanggal_hari_ini = date('Y-m-d'); 
        $jam_sekarang = date('H:i:s');    
        
        // Cek jadwal hari ini
        $cek_jadwal = mysqli_query($koneksi, "SELECT * FROM jadwal_shift WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal_hari_ini'");
        $data_jadwal = mysqli_fetch_array($cek_jadwal);

        if($data_jadwal){
            if($data_jadwal['shift'] == 'OFF'){
                echo "<div class='alert alert-info mt-3'>Hari ini kamu OFF (Libur), tidak perlu absen.</div>";
            } else {
                // Logika Terlambat
                $status = 'Hadir';
                if($data_jadwal['shift'] == 'ME' && $jam_sekarang > '07:10:00') {
                    $status = 'Terlambat';
                }

                $insert = mysqli_query($koneksi, "INSERT INTO absensi (id_karyawan, tanggal, jam_masuk, status) VALUES ('$id_karyawan', '$tanggal_hari_ini', '$jam_sekarang', '$status')");
                
                if($insert){
                    echo "<div class='alert alert-success mt-3'>Absen Masuk Berhasil! Status: <b>$status</b> (Jam: $jam_sekarang)</div>";
                }
            }
        } else {
            echo "<div class='alert alert-danger mt-3'>Kamu tidak punya jadwal hari ini!</div>";
        }
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>