<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ekstrakurikuler - SMA Mentari 1</title>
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

        /* ✅ DROPDOWN MENU (SUDAH BERSIH) */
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

        /* ✅ KONTEN EKSTRAKURIKULER */
        .konten-ekstra {
            width: 100%;
            padding: 60px 80px;
            background: #ffffff;
        }
        .konten-ekstra h2 {
            text-align: center;
            color: #b71c1c;
            margin-bottom: 50px;
            font-size: 28px;
            position: relative;
        }
        .konten-ekstra h2::after {
            content: '';
            width: 220px;
            height: 3px;
            background: #b71c1c;
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
        }

        .daftar-ekstra {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 35px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .kotak-ekstra {
            background: #fef2f2;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-left: 5px solid #b71c1c;
            transition: all 0.4s ease;
            transform: translateY(0) scale(1);
        }
        .kotak-ekstra:hover {
            transform: translateY(-12px) scale(1.05);
            box-shadow: 0 18px 35px rgba(183, 28, 28, 0.18);
        }
        .kotak-ekstra img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            border-bottom: 3px solid #b71c1c;
        }
        .kotak-ekstra h3 {
            color: #b71c1c;
            padding: 18px 20px 8px;
            font-size: 21px;
            text-align: center;
            font-weight: 600;
        }
        .kotak-ekstra p {
            padding: 0 20px 20px;
            color: #444;
            text-align: justify;
            line-height: 1.7;
            font-size: 15px;
        }
        .jadwal {
            background: #ffe6e6;
            margin: 0 20px 20px;
            padding: 10px;
            border-radius: 6px;
            color: #b71c1c;
            font-weight: 500;
            text-align: center;
            font-size: 14px;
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
            .konten-ekstra { padding: 40px 20px; }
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
    <h1>Ekstrakurikuler</h1>
    <p>Mengembangkan Bakat, Minat, dan Karakter Siswa di Luar Jam Pelajaran</p>
</section>

<section class="konten-ekstra scroll-animation">
    <h2>Program & Kegiatan Kami</h2>

    <div class="daftar-ekstra">

        <!-- 1. Pramuka -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/pramuka.jpeg" alt="Pramuka">
            <h3>🏕️ Pramuka</h3>
            <p>Kegiatan wajib yang membentuk kedisiplinan, kemandirian, kepemimpinan, dan cinta tanah air. Melalui kegiatan berkemah, jelajah alam, dan keterampilan kepramukaan, siswa dilatih menjadi pribadi tangguh dan siap menghadapi tantangan.</p>
            <div class="jadwal">⏰ Jadwal: Rabu & Jumat | 14.00 - 16.00 WIB</div>
        </div>

        <!-- 2. Sepak Bola -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/sepakbola.jpeg" alt="Sepak Bola">
            <h3>⚽ Sepak Bola</h3>
            <p>Wadah bagi siswa yang berbakat dan menyukai olahraga kaki. Melatih kekuatan fisik, strategi, kerja sama tim, dan sportivitas. Tim kami rutin mengikuti kejuaraan antar sekolah tingkat kota maupun provinsi.</p>
            <div class="jadwal">⏰ Jadwal: Selasa & Kamis | 15.00 - 17.00 WIB</div>
        </div>

        <!-- 3. Bola Voli -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/vollyball.jpeg" alt="Bola Voli">
            <h3>🏐 Bola Voli</h3>
            <p>Salah satu kegiatan paling diminati. Fokus pada kelincahan, kecepatan, dan kekompakan tim. Kami memiliki tim putra dan putri yang selalu berprestasi dalam berbagai ajang kompetisi olahraga pelajar.</p>
            <div class="jadwal">⏰ Jadwal: Senin & Rabu | 15.00 - 17.00 WIB</div>
        </div>

        <!-- 4. Bola Basket -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/basketball.jpeg" alt="Bola Basket">
            <h3>🏀 Bola Basket</h3>
            <p>Melatih ketangkasan, akurasi, dan strategi permainan. Kegiatan ini sangat seru dan kompetitif, mengajarkan siswa bagaimana berjuang sampai akhir dan selalu mendukung rekan satu tim.</p>
            <div class="jadwal">⏰ Jadwal: Selasa & Jumat | 15.00 - 17.00 WIB</div>
        </div>

        <!-- 5. Bulutangkis -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/bulutangkis.jpeg" alt="Bulutangkis">
            <h3>🏸 Bulutangkis</h3>
            <p>Olahraga raket yang melatih kecepatan reaksi, kelincahan, dan ketahanan fisik. Sangat populer di kalangan siswa, dengan latihan rutin dan partisipasi aktif dalam kejuaraan antar sekolah.</p>
            <div class="jadwal">⏰ Jadwal: Kamis | 14.30 - 16.30 WIB</div>
        </div>

        <!-- 6. Karate -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/karate.jpeg" alt="Karate">
            <h3>🥋 Karate</h3>
            <p>Seni bela diri yang melatih kekuatan fisik, mental, kedisiplinan, dan rasa hormat. Bukan hanya untuk pertahanan diri, tapi membentuk karakter siswa yang kuat, tenang, dan beretika tinggi.</p>
            <div class="jadwal">⏰ Jadwal: Senin & Kamis | 14.00 - 16.00 WIB</div>
        </div>

        <!-- 7. Renang -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/renang.jpeg" alt="Renang">
            <h3>🏊‍♂️ Renang</h3>
            <p>Olahraga yang melatih seluruh otot tubuh, kesehatan jantung, dan pernapasan. Kegiatan ini dilakukan di kolam renang standar, diajarkan berbagai gaya renang dan keselamatan di air.</p>
            <div class="jadwal">⏰ Jadwal: Jumat | 13.30 - 15.30 WIB</div>
        </div>

        <!-- 8. Musik -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/musik.jpeg" alt="Musik">
            <h3>🎸 Musik</h3>
            <p>Tempat menyalurkan bakat seni bermusik, baik alat musik maupun vokal. Mengasah kreativitas, kepekaan rasa, dan kerja sama dalam membentuk grup musik sekolah yang berprestasi.</p>
            <div class="jadwal">⏰ Jadwal: Rabu | 14.00 - 16.00 WIB</div>
        </div>

        <!-- 9. Paduan Suara -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/paduansuara.jpeg" alt="Paduan Suara">
            <h3>🎤 Paduan Suara</h3>
            <p>Wadah bagi siswa yang menyukai seni vokal. Melatih harmoni suara, kepercayaan diri, dan kerja sama tim. Sering tampil dalam acara resmi sekolah, peringatan hari besar, hingga festival seni.</p>
            <div class="jadwal">⏰ Jadwal: Selasa | 14.00 - 16.00 WIB</div>
        </div>

        <!-- 10. Paskibra -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/paskibra.jpeg" alt="Paskibra">
            <h3>🎖️ Paskibraka</h3>
            <p>Pasukan Pengibar Bendera, melatih kedisiplinan tingkat tinggi, ketahanan fisik, dan rasa cinta tanah air. Bertugas mengibarkan bendera dalam upacara hari besar nasional maupun di lingkungan sekolah.</p>
            <div class="jadwal">⏰ Jadwal: Selasa & Kamis | 14.00 - 17.00 WIB</div>
        </div>

        <!-- 11. PMR -->
        <div class="kotak-ekstra">
            <img src="gambar/ekstra/pmr.jpeg" alt="Palang Merah Remaja">
            <h3>🚑 Palang Merah Remaja (PMR)</h3>
            <p>Membentuk jiwa sosial dan kemanusiaan. Siswa diajarkan pertolongan pertama, kesehatan, kebersihan, dan kerelawanan. Anggota PMR selalu siap membantu dalam kegiatan sekolah maupun bencana alam.</p>
            <div class="jadwal">⏰ Jadwal: Senin | 14.00 - 16.00 WIB</div>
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