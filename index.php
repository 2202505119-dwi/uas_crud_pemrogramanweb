<?php 
// Menyertakan file koneksi database
include_once("config.php"); 

// Inisialisasi variabel pencarian
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($mysqli, $_GET['search']);
}

// Menyesuaikan query: Jika ada pencarian, cari berdasarkan nama_alat, merek, atau lokasi
if ($search != "") {
    $query_str = "SELECT * FROM alat WHERE 
                  nama_alat LIKE '%$search%' OR 
                  merek LIKE '%$search%' OR 
                  lokasi LIKE '%$search%' 
                  ORDER BY id DESC";
} else {
    $query_str = "SELECT * FROM alat ORDER BY id DESC";
}

$result = mysqli_query($mysqli, $query_str); 
?> 
 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM RS - DATA ALAT MEDIS</title> 
    <style> 
        /* Gaya Dasar Halaman & Background Dark Blue */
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
            max-width: 1200px;
            background-color: #1c2541;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }

        /* Header Judul (Huruf Kapital Semua) */
        h2 { 
            margin-top: 0;
            color: #48cae4; 
            font-size: 24px;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-transform: uppercase;
        }
        
        hr {
            border: 0;
            height: 1px;
            background: #3a506b;
            margin-bottom: 25px;
        }

        /* Baris Kontrol: Penyelarasan Tombol & Form Cari */
        .control-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Tombol Tambah Alat */
        .btn-tambah { 
            display: inline-flex; 
            align-items: center;
            gap: 8px;
            padding: 10px 20px; 
            background: linear-gradient(135deg, #00b4d8, #0077b6); 
            color: white; 
            text-decoration: none; 
            border-radius: 6px; 
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 180, 216, 0.2);
        }
        .btn-tambah:hover { 
            background: linear-gradient(135deg, #00c4ec, #0088ce);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 180, 216, 0.4);
        }

        /* Form Pencarian Tema Dark */
        .search-form {
            display: flex;
            gap: 8px;
        }
        .search-input {
            padding: 10px 15px;
            width: 250px;
            background-color: #0b132b;
            border: 1px solid #3a506b;
            border-radius: 6px;
            color: white;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }
        .search-input:focus {
            border-color: #48cae4;
        }
        .btn-search {
            padding: 10px 18px;
            background-color: #3a506b;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: background-color 0.2s;
        }
        .btn-search:hover {
            background-color: #48cae4;
            color: #0b132b;
        }
        .btn-reset {
            padding: 10px 12px;
            background-color: #ef476f;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
        }

        /* Styling Tabel Tema Alkes Dark */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background-color: #1c2541; 
            overflow: hidden;
            border-radius: 8px;
            border: 1px solid #3a506b;
        } 
        
        th { 
            background-color: #0b132b; 
            color: #48cae4; 
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            text-align: left;
            border-bottom: 2px solid #3a506b;
        } 
        
        td { 
            padding: 14px 16px; 
            text-align: left; 
            color: #e0e1dd;
            font-size: 14px;
            border-bottom: 1px solid #3a506b;
        } 

        /* Efek Baris Tabel */
        tr:nth-child(even) {
            background-color: #232f54;
        }
        tr:hover {
            background-color: #2a3a68;
            transition: background 0.2s ease;
        }

        /* Tombol Aksi (Edit & Delete) */
        .btn-action { 
            text-decoration: none; 
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s ease;
            display: inline-block;
        }
        .btn-edit { 
            background-color: rgba(72, 202, 228, 0.15);
            color: #48cae4; 
            border: 1px solid #48cae4;
            margin-right: 5px;
        }
        .btn-edit:hover { 
            background-color: #48cae4;
            color: #0b132b;
        }
        .btn-delete { 
            background-color: rgba(239, 71, 111, 0.15);
            color: #ef476f; 
            border: 1px solid #ef476f;
        }
        .btn-delete:hover { 
            background-color: #ef476f;
            color: white;
        }

        /* Identitas Mahasiswa di Bawah Tabel Tengah */
        .footer-identity {
            text-align: center;
            margin-top: 30px;
            font-size: 15px;
            font-weight: bold;
            color: #48cae4;
            letter-spacing: 1px;
            background-color: #0b132b;
            padding: 12px;
            border-radius: 6px;
            border: 1px dashed #3a506b;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #ef476f;
            font-style: italic;
        }
    </style> 
</head> 
<body> 

    <div class="container">
        <h2>🏥 SISTEM INFORMASI MANAJEMEN ALAT MEDIS (SIM-ALKES)</h2>
        <hr>

        <!-- Baris Kontrol Atas (Tombol Tambah & Form Pencarian) -->
        <div class="control-row">
            <a href="add.php" class="btn-tambah">➕ Tambah Alat Baru</a>
            
            <form action="index.php" method="GET" class="search-form">
                <input type="text" name="search" class="search-input" placeholder="Cari nama alat, merek, lokasi..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn-search">🔍 Cari</button>
                <?php if($search != ""): ?>
                    <a href="index.php" class="btn-reset" title="Reset Pencarian">✖</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Tabel Data -->
        <table> 
            <thead>
                <tr> 
                    <th>NAMA ALAT</th>
                    <th>TAHUN</th>
                    <th>MEREK</th>
                    <th>LOKASI</th>
                    <th>AKSI</th> 
                </tr> 
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result) > 0) {
                    // Melakukan perulangan data dari database jika ditemukan
                    while($user_data = mysqli_fetch_array($result)) { 
                        echo "<tr>"; 
                        echo "<td>💼 ".$user_data['nama_alat']."</td>"; 
                        echo "<td>📅 ".$user_data['tahun']."</td>"; 
                        echo "<td>🏷️ ".$user_data['merek']."</td>"; 
                        echo "<td>📍 ".$user_data['lokasi']."</td>"; 
                        echo "<td>
                                <a class='btn-action btn-edit' href='edit.php?id=".$user_data['id']."'>Edit</a>
                                <a class='btn-action btn-delete' href='delete.php?id=".$user_data['id']."' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Delete</a>
                              </td>";
                        echo "</tr>"; 
                    } 
                } else {
                    echo "<tr><td colspan='5' class='no-data'>⚠️ Data tidak ditemukan atau masih kosong.</td></tr>";
                }
                ?> 
            </tbody>
        </table> 

        <!-- Bagian Nama di Bawah Tabel Tengah -->
        <div class="footer-identity">
            DWI RIZQIANA (2202505119)
        </div>
    </div>

</body> 
</html>