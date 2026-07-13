<?php
/**
 * Proyek: CRUD Data Alat SIM RS
 * File: delete.php (Proses Hapus Data)
 */

// Menyertakan file koneksi database
include_once("config.php");

// Mengambil ID dari URL yang dikirim oleh index.php
$id = $_GET['id'];

// Menghapus baris data berdasarkan ID alat
$result = mysqli_query($mysqli, "DELETE FROM alat WHERE id=$id");

// Setelah berhasil menghapus, langsung dialihkan kembali ke halaman utama (index.php)
if ($result) {
    header("Location: index.php");
    exit();
} else {
    echo "Gagal menghapus data: " . mysqli_error($mysqli);
}
?>