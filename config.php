<?php
/**
 * Proyek: CRUD Data Alat SIM RS
 * File: config.php (Koneksi Database)
 */

$databaseHost = 'localhost';
$databaseName = 'simrs'; // <--- Pastikan ini nama database Anda di phpMyAdmin
$databaseUsername = 'root';
$databasePassword = '';

$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName); 

// Cek apakah koneksi berhasil
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>