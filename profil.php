<?php include 'koneksi.php';
$ambil = mysqli_query($koneksi, "SELECT * FROM profil");
$p = mysqli_fetch_assoc($ambil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Sekolah - SMA Mentari 1</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }
        body {
            background-color: #f0f4f8;
            color: #2d3748;
            line-height: 1.6;
        }
        /* ✅ HEADER DENGAN FOTO SEKOLAH SENDIRI ✅ */
        .header {
            background: linear-gradient(rgba(22, 93, 255, 0.75), rgba(54, 207, 201, 0.75)), 
                        url('gambar/sekolah.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 60px 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(22, 93, 255, 0.15);
        }
        .header h1 {
            font-size: 36px;
            margin-bottom: 10px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .header p {
            font-size: 18px;
            opacity: 0.95;
        }
        /* === MENU NAVIGASI === */
        .nav {
            background: white;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .nav a {
            color: #165DFF;
            text-decoration: none;
            font-weight: bold;
            margin: 0 15px;
            transition: color 0.3s;
        }
        .nav a:hover {
            color: #36CFC9;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .btn-kembali {
            display: inline-block;
            background: #165DFF;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 30px;
            transition: background 0.3s;
        }
        .btn-kembali:hover {
            background: #0F48C0;
        }
        /* === KOTAK PROFIL CANTIK === */
        .profil-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-left: 5px solid #36CFC9;
            transition: transform 0.3s;
        }
        .profil-card:hover {
            transform: translateY(-5px);
        }
        .profil-card h2 {
            color: #165DFF;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px dashed #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .profil-card p, .profil-card ul {
            color: #4a5568;
            font-size: 16px;
            text-align: justify;
        }
        .profil-card ul {
            padding-left: 20px;
        }
        .profil-card li {
            margin-bottom: 8px;
        }
        /* === FOOTER === */
        footer {
            background: linear-gradient(135deg, #165DFF 0%, #0F48C0 100%);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            border-radius: 30px 30px 0 0;
        }
        /* Responsif HP */
        @media (max-width: 768px) {
            .header h1 { font-size: 26px; }
            .profil-card { padding: 20px; }
        }
    </style>
</head>
<body>

<!-- ✅ HEADER DENGAN FOTO SEKOLAH SENDIRI -->
<section class="header">
    <h1>🏫 Profil SMA Mentari 1</h1>
    <p>Sejarah, Visi Misi, dan Tujuan Pendidikan Kami</p>
</section>

<!-- ✅ MENU NAVIGASI -->
<div class="nav">
    <div class="container">
        <a href="index.php">🏠 Beranda</a>
        <a href="profil.php">👤 Profil Sekolah</a>
        <a href="galeri.php">📸 Galeri Kegiatan</a>
        <a href="berita.php">📰 Berita & Pengumuman</a>
        <a href="admin/login.php">🔑 Masuk Admin</a>
    </div>
</div>

<div class="container">

    <a href="index.php" class="btn-kembali">← Kembali ke Beranda</a>

    <!-- ✅ SEJARAH -->
    <div class="profil-card">
        <h2>📜 Sejarah Singkat</h2>
        <p><?php echo nl2br($p['sejarah']); ?></p>
    </div>

    <!-- ✅ VISI MISI -->
    <div class="profil-card">
        <h2>🎯 Visi & Misi</h2>
        <p><strong>Visi:</strong><br><?php echo nl2br($p['visi']); ?></p>
        <br>
        <p><strong>Misi:</strong></p>
        <ul>
            <?php 
            $misi = explode("\n", $p['misi']);
            foreach($misi as $m){
                if(!empty(trim($m))) echo "<li>".trim($m)."</li>";
            }
            ?>
        </ul>
    </div>

    <!-- ✅ TUJUAN -->
    <div class="profil-card">
        <h2>🚀 Tujuan Sekolah</h2>
        <p><?php echo nl2br($p['tujuan']); ?></p>
    </div>

</div>

<!-- ✅ FOOTER -->
<footer>
    <p>&copy; <?php echo date('Y'); ?> SMA Mentari 1 - Semua Hak Dilindungi</p>
</footer>

</body>
</html>