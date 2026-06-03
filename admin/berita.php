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
    <title>Berita & Pengumuman - SMA Mentari 1</title>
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
        .kotak-form {
            background: #ffffff;
            padding: 20px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .kotak-form h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: normal;
        }
        .form-grup {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #333;
        }
        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 2px;
            font-size: 14px;
            background: #fff;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        .btn-simpan {
            background-color: #b71c1c;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 2px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        .daftar-berita {
            background: #ffffff;
            padding: 20px;
            border-radius: 4px;
            margin-top: 10px;
            border: 1px solid #ddd;
        }
        .daftar-berita h4 {
            color: #333;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: normal;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: white;
        }
        table th {
            background: #f9f9f9;
            color: #333;
            padding: 10px 8px;
            text-align: left;
            font-size: 13px;
            border: 1px solid #eee;
        }
        table td {
            padding: 10px 8px;
            border: 1px solid #eee;
            font-size: 13px;
            color: #333;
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
    <a href="berita.php" class="active">📰 Berita</a>
    <a href="pesan.php">✉️ Pesan Masuk</a>
    <a href="pengaturan.php">⚙️ Pengaturan</a>
    <a href="login.php?keluar=1">🚪 Keluar</a>
</div>

<div class="konten">
    <div class="header-merah">
        Berita & Pengumuman
    </div>

    <div class="kotak-form">
        <h2>+ Tambah Berita Baru</h2>
        <form method="post" action="">
            <div class="form-grup">
                <label>Judul Berita</label>
                <input type="text" name="judul">
            </div>
            <div class="form-grup">
                <label>Isi Berita</label>
                <textarea name="isi"></textarea>
            </div>
            <div class="form-grup">
                <label>Unggah Foto Berita</label>
                <input type="file" name="foto">
            </div>
            <button type="submit" name="simpan" class="btn-simpan">💾 Simpan</button>
        </form>
    </div>

    <div class="daftar-berita">
        <h4>Daftar Berita</h4>
        <table>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Foto</th>
            </tr>
            <tr>
                <td colspan="4" style="text-align:center; color:#888; padding:15px;">Belum ada berita</td>
            </tr>
        </table>
    </div>

</div>

</body>
</html>