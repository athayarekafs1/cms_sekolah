<?php
$host = 'localhost';
$user = 'root';
$pass = '';
// ✅ NAMA DATABASE DIKOREKSI JADI db_sekolah (sesuai yang ada di gambar)
$db   = 'db_sekolah'; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
?>