<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Galeri Kegiatan - SMA Mentari 1</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        nav {
            background-color: #b71c1c;
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            animation: fadeUp 0.6s ease forwards;
        }
        .nav-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        .logo {
            color: white;
            font-size: 20px;
            font-weight: 700;
            text-decoration: none;
        }
        .menu {
            display: flex;
            list-style: none;
            gap: 30px;
            position: relative;
        }
        .menu li {
            position: relative;
        }
        .menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            padding: 8px 0;
            transition: 0.3s;
            display: block;
        }
        .menu a:hover {
            opacity: 0.8;
            border-bottom: 2px solid white;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            min-width: 200px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: none;
            list-style: none;
            border-radius: 4px;
            overflow: hidden;
        }
        .dropdown-menu li a {
            color: #333;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            transition: 0.3s;
        }
        .dropdown-menu li a:hover {
            background: #fef2f2;
            color: #b71c1c;
            border-bottom: 1px solid #b71c1c;
        }
        .menu li:hover .dropdown-menu {
            display: block;
        }

        .nav-kanan {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .cari {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            outline: none;
        }
        .btn-admin {
            background: white;
            color: #b71c1c !important;
            padding: 7px 15px !important;
            border-radius: 4px;
            font-weight: 600 !important;
            border-bottom: none !important;
            transition: all 0.4s ease;
        }
        .btn-admin:hover {
            background: #fef2f2;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }

        .page-header {
            background: #b71c1c;
            color: white;
            padding: 40px 20px;
            text-align: center;
            animation: fadeUp 0.8s ease forwards;
        }
        .page-header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .galeri-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .galeri-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            transform: translateY(0) scale(1);
        }
        .galeri-item:hover {
            transform: translateY(-8px) scale(1.04);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        .galeri-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: 0.4s;
        }
        .galeri-item:hover img {
            transform: scale(1.1);
        }
        .galeri-caption {
            padding: 15px;
            text-align: center;
        }
        .galeri-caption h3 {
            color: #b71c1c;
            font-size: 16px;
            margin-bottom: 5px;
        }
        .galeri-caption small {
            color: #666;
        }

        footer {
            background: #b71c1c;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
        }

        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 15px;
            }
            .menu {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            .page-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-container">
        <a href="index.php" class="logo">SMA Mentari 1</a>
        
        <ul class="menu">
            <li><a href="index.php">Beranda</a></li>
            <li>
                <a href="#">Media ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="ppdb.php">📝 Pendaftaran Siswa</a></li>
                    <li><a href="galeri.php">📸 Galeri Kegiatan</a></li>
                </ul>
            </li>
            <li>
        <a href="#">Profil ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="fasilitas.php">🏫 Fasilitas Sekolah</a></li>
                    <li><a href="ekstrakurikuler.php">⚽ Ekstrakurikuler</a></li>
                    <li><a href="guru.php">👨‍🏫 Data Guru & Staf</a></li>
                </ul>
            </li>
            <li><a href="kontak.php">Kontak</a></li>
        </ul>

        <div class="nav-kanan">
            <input type="text" class="cari" placeholder="Cari...">
            <a href="admin/login.php" class="btn-admin">🔐 Masuk Admin</a>
        </div>
    </div>
</nav>

<section class="page-header">
    <h1>Galeri Kegiatan Sekolah</h1>
    <p>Dokumentasi kegiatan dan momen berharga di SMA Mentari 1</p>
</section>

<div class="container">
    <div class="galeri-grid">

        <div class="galeri-item">
            <img src="gambar/galeri/1.sepakbola.jpeg" alt="Ekstrakurikuler Sepak Bola">
            <div class="galeri-caption">
                <h3>Ekstrakurikuler Sepak Bola</h3>
            </div>
        </div>

        <!-- ✅ NAMA SUDAH DIUBAH JADI: volly.jpeg -->
        <div class="galeri-item">
            <img src="gambar/galeri/volly.jpeg" alt="Ekstrakurikuler Bola Volly">
            <div class="galeri-caption">
                <h3>Ekstrakurikuler Bola Volly</h3>
            </div>
        </div>

        <div class="galeri-item">
            <img src="gambar/galeri/3.pramuka.jpeg" alt="Kegiatan Pramuka">
            <div class="galeri-caption">
                <h3>Kegiatan Pramuka</h3>
            </div>
        </div>

        <div class="galeri-item">
            <img src="gambar/galeri/4.karate.jpeg" alt="Ekstrakurikuler Karate">
            <div class="galeri-caption">
                <h3>Ekstrakurikuler Karate</h3>
            </div>
        </div>

        <div class="galeri-item">
            <img src="gambar/galeri/5.olahraga.jpeg" alt="Pekan Olahraga Sekolah">
            <div class="galeri-caption">
                <h3>Pekan Olahraga Sekolah</h3>
            </div>
        </div>

        <div class="galeri-item">
            <img src="gambar/galeri/6.basket.jpeg" alt="Ekstrakurikuler Bola Basket">
            <div class="galeri-caption">
                <h3>Ekstrakurikuler Bola Basket</h3>
            </div>
        </div>

        <div class="galeri-item">
            <img src="gambar/galeri/7.guru.jpeg" alt="Foto Bersama Guru & Staf">
            <div class="galeri-caption">
                <h3>Foto Bersama Guru & Staf</h3>
            </div>
        </div>

        <div class="galeri-item">
            <img src="gambar/galeri/8.siswa.jpeg" alt="Kegiatan Belajar Mengajar">
            <div class="galeri-caption">
                <h3>Kegiatan Belajar Mengajar</h3>
            </div>
        </div>

        <div class="galeri-item">
            <img src="gambar/galeri/sekolah.jpeg" alt="Gedung Sekolah Saat Ini">
            <div class="galeri-caption">
                <h3>Gedung Sekolah Saat Ini</h3>
            </div>
        </div>

        <div class="galeri-item">
            <img src="gambar/galeri/sekolahdulu.jpeg" alt="Gedung Sekolah Dulu">
            <div class="galeri-caption">
                <h3>Gedung Sekolah Dulu</h3>
            </div>
        </div>

    </div>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> SMA Mentari 1 - Semua Hak Dilindungi</p>
</footer>

</body>
</html>