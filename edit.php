<?php
// Menyertakan file koneksi database
include_once("config.php");

// Mengecek apakah form edit telah di-submit untuk proses update data
if(isset($_POST['update'])) {	
    $id = $_POST['id'];
    $nama_alat = $_POST['nama_alat'];
    $tahun = $_POST['tahun'];
    $merek = $_POST['merek'];
    $lokasi = $_POST['lokasi'];
	
    // Update data alat ke database
    $result = mysqli_query($mysqli, "UPDATE alat SET nama_alat='$nama_alat', tahun='$tahun', merek='$merek', lokasi='$lokasi' WHERE id=$id");
	
    // Setelah sukses update, alihkan kembali ke halaman utama
    if($result) {
        echo "<script>alert('Data alat berhasil diperbarui!'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($mysqli);
    }
}
?>

<?php
// Mengambil ID alat dari URL (contoh: edit.php?id=3)
$id = $_GET['id'];

// Mengambil data alat spesifik berdasarkan ID tersebut
$result = mysqli_query($mysqli, "SELECT * FROM alat WHERE id=$id");

// Memasukkan data ke dalam array agar bisa ditampilkan di form
while($user_data = mysqli_fetch_array($result)) {
    $nama_alat = $user_data['nama_alat'];
    $tahun = $user_data['tahun'];
    $merek = $user_data['merek'];
    $lokasi = $user_data['lokasi'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM RS - EDIT DATA ALAT</title>
    <style>
        /* Gaya Dasar & Background Dark Blue */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 40px 20px; 
            background-color: #0b132b; 
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Container Utama */
        .container {
            width: 85%;
            max-width: 600px;
            background-color: #1c2541;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }

        /* Header Judul */
        h2 { 
            margin-top: 0;
            color: #48cae4; 
            font-size: 22px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        hr {
            border: 0;
            height: 1px;
            background: #3a506b;
            margin-bottom: 25px;
        }

        /* Styling Form */
        .form-table { 
            width: 100%; 
            border: 0; 
        }
        .form-table td { 
            padding: 12px 0; 
            vertical-align: middle;
        }
        .form-table td:first-child {
            width: 25%;
            color: #48cae4;
            font-weight: 600;
        }
        
        /* Input Field */
        input[type="text"], input[type="number"] { 
            width: 95%; 
            padding: 10px; 
            background-color: #0b132b;
            border: 1px solid #3a506b; 
            border-radius: 6px; 
            color: white;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #48cae4;
        }

        /* Tombol */
        .btn-submit { 
            padding: 10px 20px; 
            background: linear-gradient(135deg, #00b4d8, #0077b6); 
            color: white; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .btn-submit:hover { 
            background: linear-gradient(135deg, #00c4ec, #0088ce);
            transform: translateY(-1px);
        }
        .btn-back { 
            padding: 10px 15px; 
            background-color: #3a506b; 
            color: white; 
            text-decoration: none; 
            border-radius: 6px; 
            display: inline-block; 
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: 600;
        }
        .btn-back:hover { 
            background-color: #48cae4;
            color: #0b132b;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>🛠️ EDIT DATA ALAT MEDIS</h2>
        <hr>
        
        <a href="index.php" class="btn-back">⬅ Kembali ke Utama</a>

        <form name="update_alat" method="post" action="edit.php">
            <table class="form-table">
                <tr> 
                    <td>Nama Alat</td>
                    <td><input type="text" name="nama_alat" value="<?php echo $nama_alat;?>" required></td>
                </tr>
                <tr> 
                    <td>Tahun</td>
                    <td><input type="number" name="tahun" value="<?php echo $tahun;?>" required></td>
                </tr>
                <tr> 
                    <td>Merek</td>
                    <td><input type="text" name="merek" value="<?php echo $merek;?>" required></td>
                </tr>
                <tr> 
                    <td>Lokasi</td>
                    <td><input type="text" name="lokasi" value="<?php echo $lokasi;?>" required></td>
                </tr>
                <tr>
                    <td><!-- Hidden input untuk menyimpan ID alat yang sedang diedit -->
                        <input type="hidden" name="id" value="<?php echo $_GET['id'];?>">
                    </td>
                    <td><input type="submit" name="update" value="Perbarui Data" class="btn-submit"></td>
                </tr>
            </table>
        </form>
    </div>

</body>
</html>