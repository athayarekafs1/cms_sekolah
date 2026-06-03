<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Guru & Staf - SMA Mentari 1</title>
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
            background: white; min-width: 220px;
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

        .btn-kembali {
            display: inline-block;
            background: #eee;
            color: #333;
            padding: 8px 20px;
            border-radius: 4px;
            text-decoration: none;
            margin-bottom: 25px;
            transition: 0.3s;
        }
        .btn-kembali:hover {
            background: #ddd;
        }

        .guru-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .guru-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.4s ease;
            transform: translateY(0);
        }
        .guru-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        .guru-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }
        .guru-info {
            padding: 20px 15px;
        }
        .guru-info h3 {
            color: #b71c1c;
            font-size: 17px;
            margin-bottom: 5px;
        }
        .guru-info p {
            color: #666;
            font-size: 14px;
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
    <h1>Data Guru & Staf</h1>
    <p>Daftar tenaga pendidik dan kependidikan SMA Mentari 1</p>
</section>

<div class="container">
    <a href="index.php" class="btn-kembali">← Kembali ke Beranda</a>

    <div class="guru-grid">

        <!-- 1. KEPALA SEKOLAH -->
        <div class="guru-card">
            <img src="gambar/guru/kepalasekolah.jpeg" alt="Amelia Putri Ayu, S.Pd., M.M.">
            <div class="guru-info">
                <h3>Amelia Putri Ayu, S.Pd., M.M.</h3>
                <p><strong>Kepala Sekolah</strong></p>
                <p>Memimpin seluruh kegiatan sekolah, bertanggung jawab atas kualitas pendidikan, pembinaan tenaga pendidik, dan pengembangan sekolah agar semakin maju dan berprestasi.</p>
            </div>
        </div>

        <!-- 2. WAKIL KEPSEK SARANA PRASARANA -->
        <div class="guru-card">
            <img src="gambar/guru/guruathaya.jpeg" alt="Athaya Reka, S.Pd.">
            <div class="guru-info">
                <h3>Athaya Reka, S.Pd.</h3>
                <p><strong>Wakil Kepala Sekolah (Sarana & Prasarana)</strong></p>
                <p>Mengelola, merawat, dan melengkapi fasilitas sekolah, gedung, perpustakaan, laboratorium, serta alat pembelajaran agar selalu lengkap, aman, dan nyaman digunakan.</p>
            </div>
        </div>

        <!-- 3. GURU BAHASA INGGRIS -->
        <div class="guru-card">
            <img src="gambar/guru/guru dian.jpeg" alt="Dian Puspitasari, S.Pd.">
            <div class="guru-info">
                <h3>Dian Puspitasari, S.Pd.</h3>
                <p><strong>Guru Mata Pelajaran Bahasa Inggris</strong></p>
                <p>Mengembangkan kemampuan bahasa asing siswa secara aktif, percaya diri, dan mampu berkomunikasi global dengan baik dan benar.</p>
            </div>
        </div>

        <!-- 4. GURU MATEMATIKA -->
        <div class="guru-card">
            <img src="gambar/guru/gurusulisowati.jpeg" alt="Dra. Hj. Sri Wahyuni">
            <div class="guru-info">
                <h3>Dra. Hj. Sri Wahyuni</h3>
                <p><strong>Guru Mata Pelajaran Matematika</strong></p>
                <p>Pengajar Matematika dengan metode yang mudah dipahami, berdedikasi tinggi meningkatkan logika dan kemampuan berhitung siswa.</p>
            </div>
        </div>

        <!-- 5. GURU PENJASKES -->
        <div class="guru-card">
            <img src="gambar/guru/gurubudi.jpeg" alt="Drs. H. Budi Santoso, M.Pd.">
            <div class="guru-info">
                <h3>Drs. H. Budi Santoso, M.Pd.</h3>
                <p><strong>Guru Mata Pelajaran Penjaskes</strong></p>
                <p>Membina kesehatan fisik, olahraga, sportivitas, dan kedisiplinan gerak serta karakter siswa di sekolah.</p>
            </div>
        </div>

        <!-- 6. STAF TATA USAHA -->
        <div class="guru-card">
            <img src="gambar/guru/gurunurul.jpeg" alt="Nurul Hidayah, S.Pd.">
            <div class="guru-info">
                <h3>Nurul Hidayah, S.Pd.</h3>
                <p><strong>Staf Tata Usaha & Administrasi</strong></p>
                <p>Mengelola arsip, dokumen, data siswa, kepegawaian, serta pelayanan administrasi sekolah agar tertib, rapi, dan cepat.</p>
            </div>
        </div>

        <!-- 7. WAKIL KEPSEK KURIKULUM -->
        <div class="guru-card">
            <img src="gambar/guru/guruwakilkepseksalsa.jpeg" alt="Salsabila, S.Pd.">
            <div class="guru-info">
                <h3>Salsabila, S.Pd.</h3>
                <p><strong>Wakil Kepala Sekolah (Kurikulum & Kesiswaan)</strong></p>
                <p>Menyusun jadwal, mengawasi proses belajar, mengembangkan kurikulum, serta membina kedisiplinan dan kegiatan siswa.</p>
            </div>
        </div>

        <!-- 8. GURU IPA / SAINS -->
        <div class="guru-card">
            <img src="gambar/guru/gurusri.jpeg" alt="Sri Wahyuni, S.Pd.">
            <div class="guru-info">
                <h3>Sri Wahyuni, S.Pd.</h3>
                <p><strong>Guru Mata Pelajaran IPA / Sains</strong></p>
                <p>Mengajarkan sains dan pengetahuan alam dengan pendekatan praktik dan eksperimen agar mudah dipahami siswa.</p>
            </div>
        </div>

    </div>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> SMA Mentari 1 - Semua Hak Dilindungi</p>
</footer>

</body>
</html>