<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dasbor Admin - SMA Mentari 1</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background: #f4f4f4;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 220px;
            background-color: #b71c1c;
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar .judul-panel {
            font-size: 16px;
            font-weight: bold;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #9a1414;
            border-left: 4px solid #ffffff;
        }
        .konten {
            flex: 1;
            margin-left: 220px;
            padding: 30px;
            background: #ffffff;
            min-height: 100vh;
        }
        .atas {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .atas h2 {
            font-size: 16px;
            color: #333;
            font-weight: normal;
        }
        .btn-merah {
            background-color: #b71c1c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 2px;
            text-decoration: none;
            font-size: 13px;
        }
        .kotak-selamat {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 30px;
            background: #fef2f2;
        }
        .kotak-selamat h3 {
            color: #b71c1c;
            margin-bottom: 8px;
            font-size: 15px;
        }
        .kotak-selamat p {
            color: #555;
            font-size: 13px;
            line-height: 1.5;
        }
        .grid-menu {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 20px;
        }
        .card-menu {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
            text-align: center;
            background: #f9f9f9;
        }
        .card-menu h4 {
            font-size: 14px;
            color: #333;
            margin-bottom: 10px;
        }
        .card-menu p {
            font-size: 12px;
            color: #666;
            margin-bottom: 15px;
        }
        .btn-buka {
            font-size: 13px;
            color: #b71c1c;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-buka:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- ✅ MENU: IKON + TULISAN KELUAR, LANGSUNG LOGOUT -->
<div class="sidebar">
    <div class="judul-panel">PANEL ADMIN<br>SMA MENTARI 1</div>
    <a href="dashboard.php" class="active">🏠 Beranda Admin</a>
    <a href="identitas.php">🏫 Profil Sekolah</a>
    <a href="sambutan_kepsek.php">📜 Sambutan Kepsek</a>
    <a href="berita.php">📰 Berita</a>
    <a href="pesan.php">✉️ Pesan Masuk</a>
    <a href="pengaturan.php">⚙️ Pengaturan</a>
    <a href="../index.php" target="_blank">🌐 Lihat Tampilan Web</a>
    <a href="logout.php">🚪 Keluar</a> <!-- ✅ IKON + KELUAR, LANGSUNG JALAN -->
</div>

<div class="konten">
    <div class="atas">
        <h2>Selamat Datang di Halaman Pengelolaan Website</h2>
        <a href="logout.php" class="btn-merah">Keluar</a> <!-- ✅ TOMBOL ATAS JUGA SAMA -->
    </div>

    <div class="kotak-selamat">
        <h3>📢 Halo, Admin!</h3>
        <p>Anda sudah masuk ke sistem pengelolaan website SMA Mentari 1. Di sini Anda bisa mengubah profil sekolah, mengedit sambutan kepala sekolah, mengelola berita, dan membaca pesan dari pengunjung.</p>
    </div>

    <div class="grid-menu">
        <div class="card-menu">
            <h4>Profil Sekolah</h4>
            <p>Ubah sejarah, visi, misi, tujuan, dan data sekolah</p>
            <a href="identitas.php" class="btn-buka">Buka →</a>
        </div>
        <div class="card-menu">
            <h4>Sambutan Kepsek</h4>
            <p>Edit isi sambutan dan ganti foto kepala sekolah</p>
            <a href="sambutan_kepsek.php" class="btn-buka">Buka →</a>
        </div>
        <div class="card-menu">
            <h4>Kelola Berita</h4>
            <p>Tambah, ubah, atau hapus berita & pengumuman</p>
            <a href="berita.php" class="btn-buka">Buka →</a>
        </div>
        <div class="card-menu">
            <h4>Pesan Masuk</h4>
            <p>Lihat dan baca pesan yang dikirim pengunjung</p>
            <a href="pesan.php" class="btn-buka">Buka →</a>
        </div>
    </div>
</div>

</body>
</html>