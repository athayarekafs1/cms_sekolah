<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak Kami - SMA Mentari 1</title>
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
        .scroll-animation {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease;
        }
        .scroll-animation.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* ✅ NAVIGASI */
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
            max-width: 100%;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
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

        /* ✅ DROPDOWN MENU */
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
            opacity: 1 !important;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }

        /* ✅ BANNER */
        .banner {
            width: 100%;
            height: 50vh;
            background: linear-gradient(rgba(183, 28, 28, 0.75), rgba(183, 28, 28, 0.75)),
            url('gambar/sekolah.jpeg') no-repeat center center;
            background-size: cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 20px;
            animation: fadeUp 1s ease 0.2s forwards;
            opacity: 0;
        }
        .banner h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .banner p {
            font-size: 18px;
            max-width: 700px;
            opacity: 0.95;
        }

        /* ✅ KONTEN KONTAK */
        .konten-kontak {
            width: 100%;
            padding: 60px 80px;
            background: #ffffff;
        }
        .konten-kontak h2 {
            text-align: center;
            color: #b71c1c;
            margin-bottom: 50px;
            font-size: 28px;
            position: relative;
        }
        .konten-kontak h2::after {
            content: '';
            width: 180px;
            height: 3px;
            background: #b71c1c;
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
        }

        .kontak-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .info-kontak {
            background: #fef2f2;
            padding: 30px;
            border-radius: 12px;
            border-left: 5px solid #b71c1c;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .info-kontak h3 {
            color: #b71c1c;
            margin-bottom: 20px;
            font-size: 22px;
        }
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 16px;
        }
        .info-item i {
            font-size: 20px;
            color: #b71c1c;
            margin-top: 3px;
        }

        .form-kontak {
            background: #fef2f2;
            padding: 30px;
            border-radius: 12px;
            border-left: 5px solid #b71c1c;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .form-kontak h3 {
            color: #b71c1c;
            margin-bottom: 20px;
            font-size: 22px;
        }
        .form-grup {
            margin-bottom: 20px;
        }
        .form-grup label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        .form-grup input,
        .form-grup textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
        }
        .form-grup input:focus,
        .form-grup textarea:focus {
            outline: none;
            border-color: #b71c1c;
            box-shadow: 0 0 0 3px rgba(183, 28, 28, 0.1);
        }
        .btn-kirim {
            background: #b71c1c;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-kirim:hover {
            background: #9a1414;
            transform: translateY(-2px);
        }

        .peta {
            max-width: 1200px;
            margin: 40px auto 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-left: 5px solid #b71c1c;
        }
        .peta iframe {
            width: 100%;
            height: 350px;
            border: 0;
        }

        /* ✅ FOOTER */
        footer {
            background: #b71c1c;
            color: white;
            text-align: center;
            padding: 25px;
            width: 100%;
            margin-top: 40px;
        }

        /* ✅ RESPONSIVE HP */
        @media (max-width: 768px) {
            .nav-container {
                padding: 0 20px;
                flex-direction: column;
                gap: 15px;
            }
            .menu {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            .banner h1 { font-size: 28px; }
            .konten-kontak { padding: 40px 20px; }
            .kontak-wrapper { grid-template-columns: 1fr; }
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

<section class="banner scroll-animation">
    <h1>Hubungi Kami</h1>
    <p>Selalu terbuka untuk pertanyaan, saran, dan kunjungan dari Anda</p>
</section>

<section class="konten-kontak scroll-animation">
    <h2>Informasi Kontak & Lokasi</h2>

    <div class="kontak-wrapper">
        <!-- INFO KONTAK -->
        <div class="info-kontak">
            <h3>Informasi Sekolah</h3>
            <div class="info-item">
                <span>📍</span>
                <div>
                    <strong>Alamat:</strong><br>
                    Jl. Pendidikan No. 1, Kelurahan Harapan, Kecamatan Sukses,<br>
                    Kota Jakarta, Kode Pos 12345
                </div>
            </div>
            <div class="info-item">
                <span>📞</span>
                <div>
                    <strong>Telepon:</strong><br>
                    (021) 12345678
                </div>
            </div>
            <div class="info-item">
                <span>📧</span>
                <div>
                    <strong>Email:</strong><br>
                    info@smamentari1.sch.id
                </div>
            </div>
            <div class="info-item">
                <span>⏰</span>
                <div>
                    <strong>Jam Operasional:</strong><br>
                    Senin - Jumat: 07.00 - 16.00 WIB<br>
                    Sabtu: 07.00 - 12.00 WIB<br>
                    Minggu & Hari Libur: Tutup
                </div>
            </div>
        </div>

        <!-- FORM PESAN -->
        <div class="form-kontak">
            <h3>Kirim Pesan</h3>
            <form action="#" method="post">
                <div class="form-grup">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                <div class="form-grup">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-grup">
                    <label for="subjek">Subjek Pesan</label>
                    <input type="text" id="subjek" name="subjek" required>
                </div>
                <div class="form-grup">
                    <label for="pesan">Isi Pesan</label>
                    <textarea id="pesan" name="pesan" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn-kirim">Kirim Pesan</button>
            </form>
        </div>
    </div>

    <!-- PETA LOKASI -->
    <div class="peta">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.542743490442!2d106.81656147497673!3d-6.208763993782532!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e641bd5627%3A0x1c4f9a9e4f84b70e!2sMonas!5e0!3m2!1sid!2sid!4v1717471234567!5m2!1sid!2sid" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

</section>

<footer class="scroll-animation">
    <p>&copy; <?php echo date('Y'); ?> SMA Mentari 1 - Semua Hak Dilindungi</p>
</footer>

<script>
const scrollElements = document.querySelectorAll('.scroll-animation');
const elementInView = (el, offset = 0) => {
    const elementTop = el.getBoundingClientRect().top;
    return (elementTop <= (window.innerHeight || document.documentElement.clientHeight) - offset);
};
const displayScrollElement = (element) => { element.classList.add('active'); };
const handleScrollAnimation = () => {
    scrollElements.forEach(el => { if (elementInView(el, 100)) displayScrollElement(el); });
};
window.addEventListener('scroll', handleScrollAnimation);
handleScrollAnimation();
</script>

</body>
</html>