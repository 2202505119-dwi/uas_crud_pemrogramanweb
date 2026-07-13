<?php 
// Menyertakan file koneksi database
include_once("config.php"); 

// Mengambil semua data alat dan diurutkan dari yang terbaru (id terbesar)
$result = mysqli_query($mysqli, "SELECT * FROM alat ORDER BY id DESC"); 
?> 
 
<!DOCTYPE html> 
<html> 
<head> 
    <meta charset="UTF-8">
    <title>Sim Rs - Data Alat</title> 
    <style> 
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f9f9f9; }
        h2 { color: #333; }
        .header { background-color: orange; color: white; } 
        table { width: 80%; border-collapse: collapse; margin-top: 15px; background-color: #fff; } 
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; } 
        .btn-tambah { 
            display: inline-block; 
            padding: 8px 15px; 
            background-color: #28a745; 
            color: white; 
            text-decoration: none; 
            border-radius: 4px; 
            font-weight: bold;
        }
        .btn-tambah:hover { background-color: #218838; }
        .btn-action { text-decoration: none; color: #007bff; }
        .btn-action:hover { text-decoration: underline; }
        .btn-delete { color: #dc3545; }
    </style> 
</head> 
<body> 

    <h2>Daftar Data Alat Medis</h2>
    <hr>

    <!-- Tombol menuju halaman add.php -->
    <a href="add.php" class="btn-tambah">➕ Tambah Alat Baru</a>

    <table> 
        <tr class="header"> 
            <th>Nama Alat</th>
            <th>Tahun</th>
            <th>Merek</th>
            <th>Lokasi</th>
            <th>Aksi</th> 
        </tr> 
        <?php 
        // Melakukan perulangan untuk menampilkan data dari database
        while($user_data = mysqli_fetch_array($result)) { 
            echo "<tr>"; 
            echo "<td>".$user_data['nama_alat']."</td>"; 
            echo "<td>".$user_data['tahun']."</td>"; 
            echo "<td>".$user_data['merek']."</td>"; 
            echo "<td>".$user_data['lokasi']."</td>"; 
            echo "<td>
                    <a class='btn-action' href='edit.php?id=".$user_data['id']."'>Edit</a> | 
                    <a class='btn-action btn-delete' href='delete.php?id=".$user_data['id']."' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Delete</a>
                  </td>";
            echo "</tr>"; 
        } 
        ?> 
    </table> 
</body> 
</html>