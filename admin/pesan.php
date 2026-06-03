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
    <title>Kotak Masuk Pesan Pengunjung</title>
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
        .header-merah {
            background-color: #b71c1c;
            color: white;
            padding: 12px 20px;
            margin: -30px -30px 30px -30px;
            font-size: 18px;
            font-weight: bold;
        }
        .kotak-judul {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
            background: #fef2f2;
        }
        .kotak-judul h2 {
            color: #b71c1c;
            margin-bottom: 8px;
            font-size: 18px;
        }
        .kotak-judul p {
            color: #555;
            font-size: 14px;
        }
        .daftar-pesan {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
        }
        .daftar-pesan h4 {
            color: #b71c1c;
            margin-bottom: 15px;
            font-size: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        table th {
            background: #f9f9f9;
            color: #333;
            padding: 12px 10px;
            text-align: left;
            font-size: 13px;
            border: 1px solid #eee;
        }
        table td {
            padding: 12px 10px;
            border: 1px solid #eee;
            font-size: 13px;
            color: #333;
        }
        .kosong {
            text-align: center;
            color: #888;
            padding: 30px !important;
        }
    </style>
</head>
<body>

<!-- ✅ LINK SESUAI NAMA FILE -->
<div class="sidebar">
    <div class="judul-panel">PANEL ADMIN<br>SMA MENTARI 1</div>
    <a href="dashboard.php">🏠 Beranda Admin</a>
    <a href="identitas.php">🏫 Profil Sekolah</a>
    <a href="sambutan_kepsek.php">📜 Sambutan Kepsek</a>
    <a href="berita.php">📰 Berita</a>
    <a href="pesan.php" class="active">✉️ Pesan Masuk</a>
    <a href="pengaturan.php">⚙️ Pengaturan</a>
    <a href="login.php?keluar=1">🚪 Keluar</a>
</div>

<div class="konten">
    <div class="header-merah">
        Kotak Masuk Pesan Pengunjung
    </div>

    <div class="kotak-judul">
        <h2>Daftar Semua Pesan Masuk</h2>
        <p>Lihat, baca, dan kelola pesan yang dikirimkan oleh pengunjung melalui halaman kontak website.</p>
    </div>

    <div class="daftar-pesan">
        <table>
            <tr>
                <th>Waktu Kirim</th>
                <th>Nama Pengirim</th>
                <th>Email</th>
                <th>Isi Pesan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <tr>
                <td colspan="6" class="kosong">Belum ada pesan masuk dari pengunjung</td>
            </tr>
        </table>
    </div>

</div>

</body>
</html>