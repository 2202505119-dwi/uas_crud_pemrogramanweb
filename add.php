<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Alat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f9f9f9; }
        h2 { color: #333; }
        .form-table { width: 40%; border: 0; background-color: #fff; padding: 15px; border-radius: 5px; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        .form-table td { padding: 10px; }
        input[type="text"], input[type="number"] { width: 95%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-submit { padding: 8px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-submit:hover { background-color: #218838; }
        .btn-back { padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 15px; }
        .btn-back:hover { background-color: #5a6268; }
        .alert { margin-top: 15px; padding: 10px; border-radius: 4px; display: inline-block; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <h2>Form Tambah Alat Baru</h2>
    <hr>
    
    <a href="index.php" class="btn-back">⬅ Kembali ke Utama</a>

    <form action="add.php" method="post" name="form1">
        <table class="form-table">
            <tr> 
                <td>Nama Alat</td>
                <td><input type="text" name="nama_alat" required autocomplete="off"></td>
            </tr>
            <tr> 
                <td>Tahun</td>
                <td><input type="number" name="tahun" required min="1900" max="2099"></td>
            </tr>
            <tr> 
                <td>Merek</td>
                <td><input type="text" name="merek" required autocomplete="off"></td>
            </tr>
            <tr> 
                <td>Lokasi</td>
                <td><input type="text" name="lokasi" required autocomplete="off"></td>
            </tr>
            <tr> 
                <td></td>
                <td><input type="submit" name="Submit" value="Simpan Data" class="btn-submit"></td>
            </tr>
        </table>
    </form>

    <?php
    // Mengecek apakah tombol submit form telah diklik
    if(isset($_POST['Submit'])) {
        $nama_alat = $_POST['nama_alat'];
        $tahun = $_POST['tahun'];
        $merek = $_POST['merek'];
        $lokasi = $_POST['lokasi'];
        
        // Memasukkan file koneksi database
        include_once("config.php");
                
        // Menjalankan perintah query SQL Insert
        $result = mysqli_query($mysqli, "INSERT INTO alat(nama_alat, tahun, merek, lokasi) VALUES('$nama_alat','$tahun','$merek','$lokasi')");
        
        // Feedback notifikasi sukses / gagal
        if($result) {
            echo "<div class='alert alert-success'>Alat berhasil ditambahkan! <a href='index.php'>Lihat Data</a></div>";
        } else {
            echo "<div class='alert alert-danger'>Gagal menambahkan data: " . mysqli_error($mysqli) . "</div>";
        }
    }
    ?>
</body>
</html>