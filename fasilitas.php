<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Fasilitas Sekolah - SMA Mentari 1</title>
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

        /* ✅ DROPDOWN MENU (SUDAH DIHAPUS SEJARAH & VISI MISI) */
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

        /* ✅ KONTEN FASILITAS */
        .konten-fasilitas {
            width: 100%;
            padding: 60px 80px;
            background: #ffffff;
        }
        .konten-fasilitas h2 {
            text-align: center;
            color: #b71c1c;
            margin-bottom: 50px;
            font-size: 28px;
            position: relative;
        }
        .konten-fasilitas h2::after {
            content: '';
            width: 180px;
            height: 3px;
            background: #b71c1c;
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
        }

        .daftar-fasilitas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .kotak-fasilitas {
            background: #fef2f2;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            border-left: 4px solid #b71c1c;
            transition: all 0.4s ease;
            transform: translateY(0) scale(1);
        }
        .kotak-fasilitas:hover {
            transform: translateY(-10px) scale(1.04);
            box-shadow: 0 15px 30px rgba(183, 28, 28, 0.15);
        }
        .kotak-fasilitas img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 3px solid #b71c1c;
        }
        .kotak-fasilitas h3 {
            color: #b71c1c;
            padding: 15px 20px 5px;
            font-size: 20px;
            text-align: center;
        }
        .kotak-fasilitas p {
            padding: 0 20px 20px;
            color: #444;
            text-align: justify;
            line-height: 1.7;
        }

        /* ✅ FOOTER */
        footer {
            background: #b71c1c;
            color: white;
            text-align: center;
            padding: 25px;
            width: 100%;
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
            .konten-fasilitas { padding: 40px 20px; }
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
    <h1>Fasilitas Sekolah</h1>
    <p>Dukungan sarana prasarana lengkap demi kenyamanan dan kualitas belajar mengajar</p>
</section>

<section class="konten-fasilitas scroll-animation">
    <h2>Sarana & Prasarana Kami</h2>

    <div class="daftar-fasilitas">

        <!-- 1. Ruang Kelas -->
        <div class="kotak-fasilitas">
            <img src="gambar/fasilitas/Kelas.jpeg" alt="Ruang Kelas">
            <h3>Ruang Kelas</h3>
            <p>Ruang kelas yang luas, bersih, dan nyaman. Dilengkapi meja kursi ergonomis, papan tulis, penerangan cukup, dan sirkulasi udara baik untuk menunjang kenyamanan belajar siswa.</p>
        </div>

        <!-- 2. Perpustakaan -->
        <div class="kotak-fasilitas">
            <img src="gambar/fasilitas/Perpustakaan.jpeg" alt="Perpustakaan">
            <h3>Perpustakaan</h3>
            <p>Ruang baca tenang dan nyaman dengan koleksi buku, majalah, dan referensi lengkap. Menjadi pusat literasi, penelitian, dan sumber ilmu pengetahuan bagi seluruh warga sekolah.</p>
        </div>

        <!-- 3. Laboratorium IPA -->
        <div class="kotak-fasilitas">
            <img src="gambar/fasilitas/Laboratorium.jpeg" alt="Laboratorium IPA">
            <h3>Laboratorium IPA</h3>
            <p>Fasilitas lengkap untuk praktikum Fisika, Kimia, dan Biologi. Peralatan standar pendidikan, ruang aman, dan panduan terstruktur agar siswa bisa belajar langsung secara nyata.</p>
        </div>

        <!-- 4. Lab Komputer -->
        <div class="kotak-fasilitas">
            <img src="gambar/fasilitas/Lab Komputer.jpeg" alt="Lab Komputer">
            <h3>Laboratorium Komputer</h3>
            <p>Perangkat komputer terbaru, akses internet cepat, dan perangkat lunak pendidikan lengkap. Mempersiapkan siswa melek teknologi dan siap bersaing di era digital saat ini.</p>
        </div>

        <!-- 5. Lapangan Olahraga -->
        <div class="kotak-fasilitas">
            <img src="gambar/fasilitas/Lapangan.jpeg" alt="Lapangan Olahraga">
            <h3>Lapangan Olahraga</h3>
            <p>Lapangan luas dan standar untuk sepak bola, basket, voli, dan upacara bendera. Tempat pengembangan bakat fisik, kedisiplinan, dan kerja sama tim antar siswa.</p>
        </div>

        <!-- 6. Studio Musik -->
        <div class="kotak-fasilitas">
            <img src="gambar/fasilitas/Studio Musik.jpeg" alt="Studio Musik">
            <h3>Studio Musik</h3>
            <p>Ruang khusus ber-akustik baik, lengkap alat musik modern. Tempat pengembangan bakat seni, kreativitas, dan latihan kegiatan ekstrakurikuler musik sekolah.</p>
        </div>

        <!-- 7. Kantin Sekolah -->
        <div class="kotak-fasilitas">
            <img src="gambar/fasilitas/Kantin.jpeg" alt="Kantin Sekolah">
            <h3>Kantin Sekolah</h3>
            <p>Tempat makan bersih, sehat, dan higienis. Menyediakan berbagai menu bergizi dengan harga terjangkau, menjamin kesehatan dan energi siswa saat jam istirahat.</p>
        </div>

        <!-- 8. Taman Sekolah -->
        <div class="kotak-fasilitas">
            <img src="gambar/fasilitas/Taman.jpeg" alt="Taman Sekolah">
            <h3>Taman Sekolah</h3>
            <p>Lahan hijau yang asri, indah, dan teduh. Menjadi ruang terbuka untuk istirahat, belajar di luar kelas, serta menjaga lingkungan sekolah tetap sejuk dan nyaman.</p>
        </div>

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