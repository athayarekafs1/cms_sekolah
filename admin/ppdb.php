<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PPDB / Pendaftaran Siswa Baru - SMA Mentari 1</title>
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
        /* MENU SAMPING KIRI MERAH */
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
        /* KONTEN KANAN */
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .kotak-judul {
            background: #fef2f2;
            border-left: 4px solid #b71c1c;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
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
        .pengaturan {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 4px;
        }
        .pengaturan h4 {
            color: #b71c1c;
            margin-bottom: 15px;
            font-size: 15px;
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
        input[type="text"], select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-simpan:hover {
            background-color: #9a1414;
        }
        .btn-kembali {
            background: #ffffff;
            color: #b71c1c !important;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 3px;
            font-weight: bold;
            font-size: 13px;
        }
        .btn-kembali:hover {
            background: #fef2f2;
        }
        .footer-teks {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>

<!-- ✅ MENU SAMPING KIRI -->
<div class="sidebar">
    <div class="judul-panel">PANEL ADMIN<br>SMA MENTARI 1</div>
    <a href="index.php">🏠 Beranda Admin</a>
    <a href="profil.php">🏫 Profil Sekolah</a>
    <a href="sambutan.php">📜 Sambutan Kepsek</a>
    <a href="berita.php">📰 Berita</a>
    <a href="pesan.php">✉️ Pesan Masuk</a>
    <a href="pengaturan.php">⚙️ Pengaturan</a>
    <a href="login.php?keluar=1">🚪 Keluar</a>
</div>

<!-- ✅ KONTEN KANAN -->
<div class="konten">
    <div class="header-merah">
        <h3>PPDB / Pendaftaran Siswa Baru</h3>
        <a href="index.php" class="btn-kembali">⬅ Kembali Menu Utama</a>
    </div>

    <div class="kotak-judul">
        <h2>PPDB / Pendaftaran Siswa Baru</h2>
        <p>Atur informasi pendaftaran, jadwal, dan kelola data calon siswa yang mendaftar secara online.</p>
    </div>

    <div class="pengaturan">
        <h4>Pengaturan Informasi Pendaftaran</h4>
        <form method="post" action="proses_ppdb.php">
            <div class="form-grup">
                <label>Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" value="2026 / 2027" required>
            </div>
            <div class="form-grup">
                <label>Status Pendaftaran</label>
                <select name="status">
                    <option value="dibuka" selected>Sedang Dibuka</option>
                    <option value="ditutup">Ditutup</option>
                    <option value="segera">Segera Dibuka</option>
                </select>
            </div>
            <div class="form-grup">
                <label>Jadwal Penting</label>
                <textarea name="jadwal" placeholder="Masukkan jadwal pendaftaran...">Pendaftaran: 1 Juni - 15 Juli 2026
Tes Masuk: 20 Juli 2026
Pengumuman Hasil: 25 Juli 2026
Daftar Ulang: 26 - 30 Juli 2026</textarea>
            </div>
            <button type="submit" name="simpan" class="btn-simpan">💾 Simpan Pengaturan</button>
        </form>
    </div>

    <p class="footer-teks">SMA Mentari 1 - Sistem Manajemen Konten © 2026</p>
</div>

</body>
</html>