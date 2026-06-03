<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Siswa Baru - SMA Mentari 1</title>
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

        /* ✅ ANIMASI SAMA PERSIS BERANDA */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .scroll-animation {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease;
        }
        .scroll-animation.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* ✅ NAVIGASI SAMA PERSIS */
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
        .menu a:hover, .menu a.active {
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
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }

        /* ✅ BANNER HALAMAN - WARNA MERAH */
        .page-header {
            background-color: #b71c1c;
            color: white;
            padding: 30px 20px;
            text-align: center;
            animation: fadeUp 0.8s ease forwards;
        }
        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .page-header p {
            font-size: 16px;
            opacity: 0.9;
        }

        /* ✅ KONTEN */
        .container {
            width: 100%;
            max-width: 700px; /* ✅ FORM TIDAK LEBAR TIDAK SEMPUT */
            margin: 40px auto;
            padding: 0 20px;
        }

        /* ✅ TOMBOL KEMBALI */
        .btn-kembali {
            display: inline-block;
            background: #fef2f2;
            color: #b71c1c;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            border: 1px solid #fecaca;
        }
        .btn-kembali:hover {
            background: #b71c1c;
            color: white;
            transform: translateX(-5px);
        }

        /* ✅ KOTAK FORM - SAMA GAYA VISI MISI */
        .kotak-form {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            border-left: 5px solid #b71c1c;
            transition: all 0.4s ease;
        }
        .kotak-form:hover {
            transform: translateY(-5px) scale(1.01);
            box-shadow: 0 15px 30px rgba(183, 28, 28, 0.15);
        }

        /* ✅ FORMULIR */
        .form-group {
            margin-bottom: 22px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 15px;
        }
        label span {
            color: #b71c1c;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            transition: 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #b71c1c;
            box-shadow: 0 0 0 3px rgba(183, 28, 28, 0.1);
            outline: none;
        }

        /* ✅ TOMBOL DAFTAR - MERAH SESUAI TEMA */
        .btn-daftar {
            background: #b71c1c;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.4s ease;
        }
        .btn-daftar:hover {
            background: #9a1414;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }

        /* ✅ INFO SYARAT */
        .info-syarat {
            background: #fef2f2;
            border-left: 4px solid #b71c1c;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: justify;
        }
        .info-syarat h4 {
            color: #b71c1c;
            margin-bottom: 10px;
        }

        /* ✅ FOOTER */
        footer {
            background: #b71c1c;
            color: white;
            text-align: center;
            padding: 25px;
            width: 100%;
            margin-top: 50px;
        }

        /* ✅ RESPONSIVE HP */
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
            .page-header h1 { font-size: 24px; }
            .kotak-form { padding: 20px; }
        }
    </style>
</head>
<body>

<!-- ✅ NAVIGASI -->
<nav>
    <div class="nav-container">
        <a href="index.php" class="logo">SMA Mentari 1</a>
        
        <ul class="menu">
            <li><a href="index.php">Beranda</a></li>
            <li>
                <a href="#" class="active">Media ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="ppdb.php" class="active">📝 Pendaftaran Siswa</a></li>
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

<!-- ✅ HEADER MERAH -->
<section class="page-header">
    <h1>Penerimaan Peserta Didik Baru</h1>
    <p>SMA Mentari 1 - Tahun Ajaran 2026/2027</p>
</section>

<!-- ✅ KONTEN UTAMA -->
<div class="container">

    <!-- ✅ TOMBOL KEMBALI -->
    <a href="index.php" class="btn-kembali">← Kembali ke Beranda</a>

    <!-- ✅ INFORMASI SYARAT -->
    <div class="info-syarat scroll-animation">
        <h4>📋 Persyaratan Pendaftaran</h4>
        <p>Berikut berkas yang harus disiapkan sebelum mengisi formulir: <br>
        • Fotokopi Ijazah/SKL SMP yang dilegalisir <br>
        • Fotokopi Kartu Keluarga <br>
        • Pas foto berwarna ukuran 3x4 (2 lembar) <br>
        • Fotokopi rapor semester 1 s.d. 5</p>
    </div>

    <!-- ✅ FORMULIR -->
    <div class="kotak-form scroll-animation">
        <?php
        if(isset($_POST['daftar'])){
            $nama = $_POST['nama_lengkap'];
            $nisn = $_POST['nisn'];
            $tempat_lahir = $_POST['tempat_lahir'];
            $tgl_lahir = $_POST['tgl_lahir'];
            $jenis_kelamin = $_POST['jenis_kelamin'];
            $alamat = $_POST['alamat_lengkap'];
            $telepon = $_POST['telepon'];
            $asal_sekolah = $_POST['asal_sekolah'];
            $waktu = date('Y-m-d H:i:s');

            $simpan = mysqli_query($koneksi, "INSERT INTO pendaftaran VALUES 
            (NULL, '$nama', '$nisn', '$tempat_lahir', '$tgl_lahir', '$jenis_kelamin', '$alamat', '$telepon', '$asal_sekolah', '$waktu')");

            if($simpan){
                echo "<p style='color:green; text-align:center; font-weight:bold; background:#f0fdf4; padding:15px; border-radius:8px;'>✅ Pendaftaran berhasil dikirim! Terima kasih.</p>";
            } else {
                echo "<p style='color:red; text-align:center; font-weight:bold; background:#fef2f2; padding:15px; border-radius:8px;'>❌ Gagal mendaftar, silakan coba lagi.</p>";
            }
        }
        ?>

        <form method="post">
            <div class="form-group">
                <label>Nama Lengkap <span>*</span></label>
                <input type="text" name="nama_lengkap" required placeholder="Masukkan nama sesuai ijazah">
            </div>

            <div class="form-group">
                <label>NIS / NISN</label>
                <input type="text" name="nisn" placeholder="Nomor Induk Siswa Nasional">
            </div>

            <div class="form-group">
                <label>Tempat Lahir <span>*</span></label>
                <input type="text" name="tempat_lahir" required placeholder="Contoh: Jakarta">
            </div>

            <div class="form-group">
                <label>Tanggal Lahir <span>*</span></label>
                <input type="date" name="tgl_lahir" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin <span>*</span></label>
                <select name="jenis_kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Alamat Lengkap <span>*</span></label>
                <textarea name="alamat_lengkap" rows="3" required placeholder="Jalan, RT/RW, Desa/Kecamatan, Kabupaten"></textarea>
            </div>

            <div class="form-group">
                <label>Nomor Telepon / WhatsApp <span>*</span></label>
                <input type="tel" name="telepon" required placeholder="08xxxxxxxxxx">
            </div>

            <div class="form-group">
                <label>Asal Sekolah <span>*</span></label>
                <input type="text" name="asal_sekolah" required placeholder="Nama SMP/MTs asal">
            </div>

            <button type="submit" name="daftar" class="btn-daftar">📝 DAFTAR SEKARANG</button>
        </form>
    </div>

</div>

<!-- ✅ FOOTER -->
<footer class="scroll-animation">
    <p>&copy; <?php echo date('Y'); ?> SMA Mentari 1 - Semua Hak Dilindungi</p>
</footer>

<!-- ✅ SCRIPT ANIMASI SCROLL -->
<script>
    const scrollElements = document.querySelectorAll('.scroll-animation');
    const elementInView = (el, offset = 0) => {
        const elementTop = el.getBoundingClientRect().top;
        return (elementTop <= (window.innerHeight || document.documentElement.clientHeight) - offset);
    };
    const displayScrollElement = (element) => { element.classList.add('active'); };
    const handleScrollAnimation = () => {
        scrollElements.forEach((el) => { if (elementInView(el, 100)) displayScrollElement(el); })
    };
    window.addEventListener('scroll', handleScrollAnimation);
    handleScrollAnimation();
</script>

</body>
</html>