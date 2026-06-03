<?php
// ✅ TEKS SAMBUTAN LENGKAP
$sambutan_teks = "Assalamu’alaikum Warahmatullahi Wabarakatuh,

Selamat datang di website resmi SMA Mentari 1. Melalui situs ini, kami hadirkan informasi lengkap mengenai kegiatan, program, dan perkembangan sekolah kami. Kehadiran website ini diharapkan dapat menjadi jembatan komunikasi yang efektif antara sekolah, orang tua siswa, masyarakat, dan seluruh pemangku kepentingan pendidikan.

Kami berkomitmen penuh untuk mencetak siswa yang tidak hanya cerdas secara akademik, tetapi juga berkarakter kuat, berakhlak mulia, dan berprestasi di berbagai bidang. Pendidikan di SMA Mentari 1 tidak hanya berfokus pada penguasaan ilmu pengetahuan, tetapi juga pembentukan sikap, keterampilan, dan nilai-nilai luhur yang akan menjadi bekal berharga bagi siswa dalam menghadapi tantangan masa depan.

Dukungan, kerja sama, dan partisipasi aktif dari semua pihak — baik orang tua, masyarakat, maupun tenaga pendidik dan kependidikan — sangat kami harapkan demi kemajuan pendidikan di sekolah ini. Kami percaya bahwa keberhasilan pendidikan adalah hasil kerja sama yang harmonis antara sekolah, keluarga, dan lingkungan.

Semoga website ini dapat memberikan manfaat yang besar, menjadi sumber informasi yang akurat, serta sarana silaturahmi yang bermanfaat bagi kita semua. Kritik dan saran yang membangun selalu kami nantikan untuk penyempurnaan layanan kami ke depannya.

Wassalamu’alaikum Warahmatullahi Wabarakatuh.";

// ✅ TEKS SEJARAH SINGKAT
$sejarah_singkat = "SMA Mentari 1 didirikan pada tahun 1958, berawal dari keprihatinan tokoh masyarakat dan para pendiri atas minimnya akses pendidikan bagi anak-anak di kawasan ini. Pada awalnya, kegiatan belajar mengajar hanya berlangsung di sebuah bangunan sekolah sederhana, gedung satu lantai berukuran kecil dengan arsitektur khas zaman dulu, menempati sebidang tanah sumbangan warga setempat.

Berkat dukungan pemerintah serta sumbangan sukarela masyarakat, sekolah terus berkembang dari waktu ke waktu. Mulai dari penambahan ruang kelas, perbaikan fasilitas, hingga peningkatan kualitas tenaga pendidik. Kini, lebih dari 60 tahun berdiri, SMA Mentari 1 telah menjadi lembaga pendidikan yang melahirkan ribuan lulusan berprestasi dan berkarakter, serta menjadi kebanggaan masyarakat sekitar.";

// ✅ TEKS VISI
$visi_teks = "Terwujudnya insan yang cerdas, berakhlak mulia, berkarakter, dan berdaya saing tinggi berlandaskan nilai luhur budaya bangsa.";

// ✅ TEKS MISI
$misi_list = [
    "Menyelenggarakan pendidikan berkualitas yang merata dan berkeadilan bagi seluruh peserta didik.",
    "Menanamkan nilai moral, agama, etika, dan budaya luhur dalam setiap kegiatan pembelajaran.",
    "Mengembangkan potensi akademik, seni, dan olahraga sesuai bakat dan minat siswa.",
    "Membangun lingkungan belajar yang aman, nyaman, disiplin, dan berbudaya prestasi.",
    "Meningkatkan kompetensi guru dan tenaga kependidikan agar profesional dan berdedikasi tinggi.",
    "Menjalin kerja sama yang harmonis dengan orang tua, masyarakat, dan instansi terkait."
];

// ✅ TEKS TUJUAN
$tujuan_list = [
    "Menghasilkan lulusan yang menguasai dasar ilmu pengetahuan dan teknologi, serta siap melanjutkan pendidikan ke jenjang yang lebih tinggi.",
    "Membentuk peserta didik yang beriman, bertakwa, jujur, disiplin, dan bertanggung jawab.",
    "Mengembangkan keterampilan hidup, kreativitas, dan kemandirian siswa agar mampu beradaptasi dengan perkembangan zaman.",
    "Menciptakan suasana sekolah yang sehat, aman, damai, dan berbudaya lingkungan.",
    "Menjadikan sekolah sebagai pusat pembinaan karakter dan pembentukan warga negara yang baik dan cinta tanah air."
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SMA Mentari 1 - Website Resmi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    line-height: 1.75;
    background-color: #ffffff;
    overflow-x: hidden;
}

/* ✅ ANIMASI SCROLL */
@keyframes fadeUp {
from { opacity: 0; transform: translateY(30px); }
to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeIn {
from { opacity: 0; }
to { opacity: 1; }
}
 
.scroll-animation {
opacity: 0;
transform: translateY(40px);
transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}
.scroll-animation.active {
opacity: 1;
transform: translateY(0);
}

/* ✅ EFEK BESAR & BERGERAK SAAT KURSOR DIATAS */
.hover-efek {
transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
transform: scale(1) translateY(0);
}
.hover-efek:hover {
transform: scale(1.05) translateY(-8px);
z-index: 10;
position: relative;
}
 
/* ✅ NAVIGASI - ELEGAN & TEGAS */
nav {
background-color: #b71c1c;
padding: 14px 0;
position: sticky;
top: 0;
z-index: 999;
box-shadow: 0 4px 15px rgba(0,0,0,0.18);
animation: fadeIn 0.6s ease forwards;
}
.nav-container {
width: 100%;
max-width: 1250px;
margin: 0 auto;
display: flex;
justify-content: space-between;
align-items: center;
padding: 0 30px;
}
.logo {
color: white;
font-size: 21px;
font-weight: 700;
text-decoration: none;
letter-spacing: 0.6px;
text-shadow: 0 1px 2px rgba(0,0,0,0.1);
transition: all 0.3s ease;
}
.logo:hover {
transform: scale(1.08);
}
.menu {
display: flex;
list-style: none;
gap: 38px;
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
padding: 10px 0;
transition: all 0.3s ease;
display: block;
opacity: 0.93;
letter-spacing: 0.3px;
}
.menu a:hover {
opacity: 1;
border-bottom: 2px solid white;
transform: scale(1.08) translateY(-2px);
}
 
/* ✅ DROPDOWN MENU */
.dropdown-menu {
position: absolute;
top: 100%;
left: 0;
background: white;
min-width: 210px;
box-shadow: 0 8px 20px rgba(0,0,0,0.12);
display: none;
list-style: none;
border-radius: 6px;
overflow: hidden;
border-top: 3px solid #b71c1c;
}
.dropdown-menu li a {
color: #333;
padding: 13px 20px;
border-bottom: 1px solid #f3f3f3;
transition: all 0.3s ease;
font-size: 14.5px;
background: #ffffff;
}
.dropdown-menu li a:hover {
background: #fef2f2;
color: #b71c1c;
padding-left: 25px;
transform: scale(1.03);
}
.menu li:hover .dropdown-menu {
display: block;
}
 
.nav-kanan {
display: flex;
align-items: center;
gap: 18px;
}
.cari {
padding: 9px 15px;
border: none;
border-radius: 6px;
outline: none;
font-size: 14px;
width: 190px;
background: rgba(255,255,255,0.95);
transition: all 0.3s ease;
}
.cari:focus {
background: #ffffff;
box-shadow: 0 0 0 3px rgba(255,255,255,0.2);
}
.btn-admin {
background: #ffffff;
color: #b71c1c !important;
padding: 9px 18px !important;
border-radius: 6px;
font-weight: 600 !important;
border-bottom: none !important;
transition: all 0.4s ease;
font-size: 14px !important;
box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.btn-admin:hover {
background: #fef2f2;
transform: scale(1.08) translateY(-3px);
box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}
 
/* ✅ BANNER - MEWAH & JELAS */
.banner {
width: 100%;
height: 88vh;
background: linear-gradient(rgba(0,0,0,0.52), rgba(0,0,0,0.52)),
url('gambar/sekolah.jpeg') no-repeat center center;
background-size: cover;
display: flex;
flex-direction: column;
justify-content: center;
align-items: center;
text-align: center;
color: white;
padding: 20px;
animation: fadeUp 1.2s ease 0.2s forwards;
opacity: 0;
}
.banner h1 {
font-size: 46px;
font-weight: 700;
margin-bottom: 14px;
letter-spacing: 1.2px;
text-shadow: 0 3px 12px rgba(0,0,0,0.35);
line-height: 1.2;
transition: all 0.5s ease;
}
.banner h1:hover {
transform: scale(1.04);
}
.banner p {
font-size: 18px;
max-width: 780px;
opacity: 0.96;
font-weight: 300;
letter-spacing: 0.5px;
transition: all 0.5s ease;
}
.banner p:hover {
transform: scale(1.03);
}
 
/* ✅ KONTAINER PUSAT & RAPI */
.container {
width: 100%;
max-width: 1180px;
margin: 0 auto;
padding: 0 25px;
}
 
/* ✅ SAMBUTAN - SAMA PERSIS FOTO KAMU, TAPI LEBIH CANTIK */
.tentang {
width: 100%;
background: #ffffff;
padding: 70px 0;
margin: 0;
text-align: center;
border-bottom: 1px solid #f7f7f7;
}
.isi-sambutan h2 {
color: #b71c1c;
margin-bottom: 35px;
font-size: 27px;
font-weight: 700;
position: relative;
display: inline-block;
letter-spacing: 0.4px;
transition: all 0.4s ease;
}
.isi-sambutan h2:hover {
transform: scale(1.06);
}
.isi-sambutan h2::after {
content: '';
width: 230px;
height: 2.5px;
background: linear-gradient(90deg, transparent, #b71c1c, transparent);
position: absolute;
bottom: -10px;
left: 50%;
transform: translateX(-50%);
border-radius: 2px;
}
.foto-kepsek {
margin: 32px auto;
text-align: center;
display: flex;
flex-direction: column;
align-items: center;
justify-content: center;
}
.foto-kepsek img {
width: 230px;
height: auto;
border-radius: 10px;
box-shadow: 0 6px 18px rgba(0,0,0,0.15);
border: 5px solid #ffffff;
margin-bottom: 14px;
object-fit: cover;
}
.nama-foto {
font-weight: 700;
color: #b71c1c;
font-size: 17px;
line-height: 1.5;
text-align: center;
letter-spacing: 0.3px;
transition: all 0.3s ease;
}
.nama-foto:hover {
transform: scale(1.05);
}
.jabatan-foto {
font-size: 13.5px;
color: #666;
margin-bottom: 28px;
text-align: center;
font-style: normal;
font-weight: 500;
transition: all 0.3s ease;
}
.jabatan-foto:hover {
color: #b71c1c;
}
.isi-sambutan .teks {
font-size: 16px;
color: #444;
line-height: 1.85;
text-align: justify;
margin: 0 auto;
max-width: 1080px;
background: #fefefe;
padding: 30px;
border-radius: 8px;
box-shadow: inset 0 0 0 1px #f5f5f5;
transition: all 0.4s ease;
}
.isi-sambutan .teks:hover {
transform: scale(1.02);
box-shadow: 0 8px 20px rgba(183, 28, 28, 0.08);
}
.isi-sambutan .teks p {
margin-bottom: 18px;
}
.isi-sambutan .teks p:last-child {
margin-bottom: 0;
}
 
/* ✅ PROFIL SEKOLAH */
.profil-sekolah {
width: 100%;
background: #ffffff;
padding: 70px 0;
margin: 0;
border-bottom: 1px solid #f7f7f7;
}
.profil-sekolah h2 {
color: #b71c1c;
margin-bottom: 45px;
font-size: 27px;
font-weight: 700;
text-align: center;
position: relative;
letter-spacing: 0.4px;
transition: all 0.4s ease;
}
.profil-sekolah h2:hover {
transform: scale(1.06);
}
.profil-sekolah h2::after {
content: '';
width: 230px;
height: 2.5px;
background: linear-gradient(90deg, transparent, #b71c1c, transparent);
position: absolute;
bottom: -10px;
left: 50%;
transform: translateX(-50%);
border-radius: 2px;
}
 
/* ✅ SEJARAH */
.sejarah-bagian {
display: grid;
grid-template-columns: 1fr 1.4fr;
gap: 45px;
align-items: center;
margin-bottom: 65px;
}
.foto-sejarah img {
width: 100%;
height: auto;
border-radius: 10px;
box-shadow: 0 6px 18px rgba(0,0,0,0.15);
border: 5px solid #ffffff;
}
.isi-sejarah h3 {
color: #b71c1c;
margin-bottom: 18px;
font-size: 21px;
font-weight: 600;
letter-spacing: 0.3px;
transition: all 0.3s ease;
}
.isi-sejarah h3:hover {
transform: translateX(8px);
}
.isi-sejarah .teks {
font-size: 16px;
color: #444;
line-height: 1.85;
text-align: justify;
background: #fefefe;
padding: 25px;
border-radius: 8px;
box-shadow: inset 0 0 0 1px #f5f5f5;
transition: all 0.4s ease;
}
.isi-sejarah .teks:hover {
transform: scale(1.02);
box-shadow: 0 8px 20px rgba(183, 28, 28, 0.08);
}
 
/* ✅ VISI MISI TUJUAN - SANGAT RAPI & ELEGAN */
.visi-misi-tujuan {
max-width: 920px;
margin: 0 auto;
}
.kotak-info {
margin-bottom: 28px;
padding: 32px;
border-radius: 10px;
background: #fef8f8;
border-left: 5px solid #b71c1c;
transform: translateY(0);
box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}
.kotak-info h3 {
color: #b71c1c;
margin-bottom: 15px;
font-size: 19px;
text-align: center;
font-weight: 600;
letter-spacing: 0.3px;
}
.kotak-info p, .kotak-info ul {
font-size: 16px;
color: #444;
line-height: 1.85;
text-align: justify;
list-style-position: outside;
padding-left: 22px;
}
.kotak-info ul li {
margin-bottom: 7px;
position: relative;
transition: all 0.3s ease;
}
.kotak-info ul li:hover {
transform: translateX(5px);
color: #b71c1c;
}
 
/* ✅ BERITA */
.berita-section {
width: 100%;
background: #ffffff;
padding: 70px 0;
margin: 0;
border-bottom: 1px solid #f7f7f7;
}
.berita-section h2 {
text-align: center;
color: #b71c1c;
margin-bottom: 45px;
font-size: 27px;
font-weight: 700;
letter-spacing: 0.4px;
position: relative;
transition: all 0.4s ease;
}
.berita-section h2:hover {
transform: scale(1.06);
}
.berita-section h2::after {
content: '';
width: 230px;
height: 2.5px;
background: linear-gradient(90deg, transparent, #b71c1c, transparent);
position: absolute;
bottom: -10px;
left: 50%;
transform: translateX(-50%);
border-radius: 2px;
}
.daftar-berita {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
gap: 28px;
}
.berita-item {
background: #ffffff;
padding: 28px;
border-radius: 10px;
box-shadow: 0 4px 14px rgba(0,0,0,0.06);
border-left: 4px solid #b71c1c;
transform: translateY(0);
border: 1px solid #f0f0f0;
}
.berita-item h4 {
color: #b71c1c;
margin-bottom: 12px;
font-size: 18px;
text-align: center;
font-weight: 600;
transition: all 0.3s ease;
}
.berita-item h4:hover {
transform: scale(1.05);
}
.berita-item p {
color: #555;
line-height: 1.8;
text-align: justify;
font-size: 15.5px;
}
 
/* ✅ KONTAK */
.kontak {
width: 100%;
background: #ffffff;
padding: 70px 0;
margin-bottom: 0;
}
.kontak h2 {
text-align: center;
color: #b71c1c;
margin-bottom: 35px;
font-size: 27px;
font-weight: 700;
letter-spacing: 0.4px;
position: relative;
transition: all 0.4s ease;
}
.kontak h2:hover {
transform: scale(1.06);
}
.kontak h2::after {
content: '';
width: 230px;
height: 2.5px;
background: linear-gradient(90deg, transparent, #b71c1c, transparent);
position: absolute;
bottom: -10px;
left: 50%;
transform: translateX(-50%);
border-radius: 2px;
}
.info-sekolah {
background: #fef8f8;
padding: 22px;
border-radius: 10px;
text-align: center;
border: 1px solid #fcdede;
margin-bottom: 32px;
font-size: 16px;
color: #444;
box-shadow: 0 3px 10px rgba(0,0,0,0.04);
line-height: 1.8;
}
form {
max-width: 780px;
margin: 0 auto;
}
form input, form textarea {
width: 100%;
padding: 14px 18px;
margin: 9px 0;
border: 1px solid #e5e5e5;
border-radius: 8px;
font-size: 15px;
transition: all 0.3s ease;
background: #fefefe;
}
form input:focus, form textarea:focus {
border-color: #b71c1c;
box-shadow: 0 0 0 3px rgba(183, 28, 28, 0.08);
outline: none;
background: #ffffff;
transform: scale(1.02);
}
form button {
background: #b71c1c;
color: white;
border: none;
padding: 14px 22px;
border-radius: 8px;
font-size: 16px;
font-weight: 600;
cursor: pointer;
width: 100%;
transition: all 0.4s ease;
margin-top: 10px;
letter-spacing: 0.3px;
}
form button:hover {
background: #9a1414;
transform: scale(1.05) translateY(-3px);
box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}
 
/* ✅ FOOTER */
footer {
background: #b71c1c;
color: white;
text-align: center;
padding: 25px;
width: 100%;
font-size: 14.5px;
letter-spacing: 0.5px;
box-shadow: 0 -3px 10px rgba(0,0,0,0.1);
transition: all 0.3s ease;
}
footer:hover {
letter-spacing: 0.8px;
}
 
/* ✅ RESPONSIVE HP - TETAP RAPI */
@media (max-width: 900px) {
.nav-container {
padding: 0 15px;
flex-direction: column;
gap: 12px;
}
.menu {
gap: 15px;
flex-wrap: wrap;
justify-content: center;
}
.banner h1 { font-size: 30px; }
.banner p { font-size: 15px; }
 
.tentang, .profil-sekolah, .berita-section, .kontak {
padding: 45px 15px;
}
.sejarah-bagian {
grid-template-columns: 1fr;
gap: 30px;
}
.daftar-berita {
grid-template-columns: 1fr;
}
.kotak-info p, .kotak-info ul {
padding-left: 12px;
font-size: 15px;
}
.isi-sambutan .teks, .isi-sejarah .teks {
font-size: 15px;
padding: 20px;
}
.foto-kepsek img { width: 200px; }
}
@media (max-width: 480px) {
.menu a { font-size: 13px; }
.nav-kanan { gap: 8px; }
.cari { width: 120px; }
}
    </style>
</head>
<body>

<nav>
    <div class="nav-container">
        <a href="index.php" class="logo hover-efek">SMA Mentari 1</a>
        <ul class="menu">
            <li><a href="index.php" class="hover-efek">Beranda</a></li>
            <li><a href="#" class="hover-efek">Media ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="ppdb.php">📝 Pendaftaran Siswa</a></li>
                    <li><a href="#">📸 Galeri Kegiatan</a></li>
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
            <li><a href="#kontak" class="hover-efek">Kontak</a></li>
        </ul>
        <div class="nav-kanan">
            <input type="text" class="cari" placeholder="Cari...">
            <a href="admin/login.php" class="btn-admin hover-efek">🔐 Masuk Admin</a>
        </div>
    </div>
</nav>

<section class="banner">
    <h1>SMA MENTARI 1</h1>
    <p>Membangun Generasi Cerdas, Berkarakter, dan Berprestasi demi masa depan bangsa yang lebih baik</p>
</section>

<section class="tentang scroll-animation">
    <div class="container isi-sambutan">
        <h2 class="hover-efek">Sambutan Kepala Sekolah</h2>
        <div class="foto-kepsek hover-efek">
            <img src="gambar/kepalasekolah.jpeg" alt="Kepala Sekolah">
            <div class="nama-foto">Ibu Amelia Putri Ayu, S.Pd., M.M.</div>
            <div class="jabatan-foto">Kepala Sekolah SMA Mentari 1</div>
        </div>
        <div class="teks hover-efek">
            <?php echo nl2br($sambutan_teks); ?>
        </div>
    </div>
</section>

<section class="profil-sekolah scroll-animation">
    <div class="container">
        <h2 class="hover-efek">Profil Sekolah</h2>

        <div class="sejarah-bagian">
            <div class="foto-sejarah hover-efek">
                <img src="gambar/sekolahdahulu.jpeg" alt="Gedung Sekolah Dulu">
            </div>
            <div class="isi-sejarah">
                <h3 class="hover-efek">Sejarah Singkat</h3>
                <div class="teks hover-efek">
                    <?php echo nl2br($sejarah_singkat); ?>
                </div>
            </div>
        </div>

        <div class="visi-misi-tujuan">
            <div class="kotak-info hover-efek">
                <h3> Visi</h3>
                <p><?php echo nl2br($visi_teks); ?></p>
            </div>

            <div class="kotak-info hover-efek">
                <h3> Misi</h3>
                <ul>
                    <?php foreach($misi_list as $misi): ?>
                    <li><?php echo $misi; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="kotak-info hover-efek">
                <h3> Tujuan</h3>
                <ul>
                    <?php foreach($tujuan_list as $tujuan): ?>
                    <li><?php echo $tujuan; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="berita-section scroll-animation">
    <div class="container">
        <h2 class="hover-efek">Berita & Pengumuman</h2>
        <div class="daftar-berita">
            <div class="berita-item hover-efek">
                <h4>Informasi Sekolah</h4>
                <p>Berita dan informasi terbaru mengenai kegiatan, prestasi, dan pengumuman penting akan kami sampaikan di halaman ini secara berkala agar selalu terhubung dengan perkembangan sekolah.</p>
            </div>
            <div class="berita-item hover-efek">
                <h4>Prestasi Siswa</h4>
                <p>Ucapan selamat dan rasa bangga kepada seluruh siswa yang telah meraih prestasi di berbagai bidang, baik akademik maupun non-akademik, yang telah mengharumkan nama baik sekolah.</p>
            </div>
            <div class="berita-item hover-efek">
                <h4>Kegiatan Sekolah</h4>
                <p>Berbagai kegiatan pembelajaran, ekstrakurikuler, dan acara sekolah dirancang khusus untuk mengembangkan potensi, bakat, dan karakter luhur setiap peserta didik kami.</p>
            </div>
        </div>
    </div>
</section>

<section class="kontak scroll-animation" id="kontak">
    <div class="container">
        <h2 class="hover-efek">Hubungi Kami</h2>
        <div class="info-sekolah hover-efek">
            📍 Alamat: Jl. Pendidikan No. 1, Kota Anda, Indonesia | 📞 Telepon: (021) 1234 5678 | ✉️ Email: info@smamentari1.sch.id
        </div>
        <form method="post" action="">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Alamat Email" required>
            <textarea name="isi" placeholder="Tulis pesan atau pertanyaan Anda..." rows="5" required></textarea>
            <button type="submit" name="kirim" class="hover-efek">KIRIM PESAN</button>
        </form>
    </div>
</section>

<footer>
    <p>© 2026 SMA Mentari 1 - Semua Hak Dilindungi | Membangun Generasi Berkarakter & Berprestasi</p>
</footer>

<script>
const scrollElements = document.querySelectorAll('.scroll-animation');
const elementInView = (el, offset = 0) => {
    const elementTop = el.getBoundingClientRect().top;
    return (elementTop <= (window.innerHeight || document.documentElement.clientHeight) - offset);
};
const displayScrollElement = (element) => { element.classList.add('active'); };
const handleScrollAnimation = () => {
    scrollElements.forEach((el) => { if (elementInView(el, 100)) { displayScrollElement(el); } })
};
window.addEventListener('scroll', handleScrollAnimation);
handleScrollAnimation();
</script>

</body>
</html>