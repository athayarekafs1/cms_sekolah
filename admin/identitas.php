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
    <title>Profil Sekolah - SMA Mentari 1</title>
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
        input[type="text"], textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 2px;
            font-size: 14px;
            background: #fff;
        }
        textarea {
            height: 120px;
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
    </style>
</head>
<body>

<div class="sidebar">
    <div class="judul-panel">PANEL ADMIN<br>SMA MENTARI 1</div>
    <a href="dashboard.php">🏠 Beranda Admin</a>
    <a href="identitas.php" class="active">🏫 Profil Sekolah</a>
    <a href="sambutan_kepsek.php">📜 Sambutan Kepsek</a>
    <a href="berita.php">📰 Berita</a>
    <a href="pesan.php">✉️ Pesan Masuk</a>
    <a href="pengaturan.php">⚙️ Pengaturan</a>
    <a href="../index.php" target="_blank">🌐 Lihat Tampilan Web</a>
    <a href="logout.php">🚪 Keluar</a> <!-- ✅ IKON + KELUAR -->
</div>

<div class="konten">
    <div class="header-merah">
        Identitas & Profil Sekolah
    </div>

    <div class="kotak-form">
        <h2>Ubah Data Sekolah</h2>
        <form method="post" action="">
            <div class="form-grup">
                <label>Nama Sekolah</label>
                <input type="text" name="nama" value="SMA Mentari 1">
            </div>
            <div class="form-grup">
                <label>Alamat Lengkap</label>
                <textarea name="alamat">Jl. Pendidikan No. 1, Kota Anda, Indonesia</textarea>
            </div>
            <div class="form-grup">
                <label>Sejarah Singkat</label>
                <textarea name="sejarah">SMA Mentari 1 berdiri sejak tahun 1990, berkomitmen mencetak generasi muda yang cerdas, berkarakter, dan berprestasi.</textarea>
            </div>
            <div class="form-grup">
                <label>Visi Sekolah</label>
                <textarea name="visi">Menjadi sekolah unggulan yang berprestasi, berkarakter, dan berwawasan luas.</textarea>
            </div>
            <div class="form-grup">
                <label>Misi Sekolah</label>
                <textarea name="misi">1. Menyelenggarakan pendidikan berkualitas.
2. Mengembangkan potensi siswa secara maksimal.
3. Menanamkan nilai-nilai luhur dan budi pekerti.</textarea>
            </div>
            <button type="submit" name="simpan" class="btn-simpan">💾 Simpan Perubahan</button>
        </form>
    </div>

</div>

</body>
</html>