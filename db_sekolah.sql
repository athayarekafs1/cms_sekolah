-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 03, 2026 at 04:43 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_lengkap`, `username`, `password`) VALUES
(1, 'Administrator', 'admin', '21232f297a57a5a743894a0e4a801fc3');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Terbit','Draf') DEFAULT 'Terbit'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id_foto` int(11) NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id_foto`, `judul`, `foto`, `keterangan`) VALUES
(1, 'Upacara  Bendera Hari Senin', '20260602165552_WhatsApp Image 2026-06-02 at 21.54.59.jpeg', ''),
(2, 'Kegiatan Pramuka', '20260603052716_3.pramuka.jpeg', ''),
(3, 'karate', '20260603052803_4.karate.jpeg', ''),
(4, 'Basket', '20260603052827_6.basket.jpeg', ''),
(5, 'Sepak Bola', '20260603052843_1.sepakbola.jpeg', ''),
(6, 'Kegiatan Olah Raga', '20260603052917_5.olahraga.jpeg', ''),
(7, 'Kegiatan Mengajar', '20260603052959_7.guru.jpeg', ''),
(8, 'Siswa Siswi', '20260603053027_8.siswa.jpeg', ''),
(10, 'volly', '20260603061246_2.vollly.jpeg', '');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `nama_guru` varchar(100) NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id_guru`, `nama_guru`, `nip`, `jabatan`, `foto`, `keterangan`) VALUES
(1, 'Amelia Putri Ayu, S.Pd., M.M.', '19780512 200204 2 010', 'Kepala Sekolah', '20260603071413_kepalasekolah.jpeg', 'Berdedikasi memajukan kualitas pendidikan, berkomitmen menciptakan lingkungan belajar yang nyaman, berprestasi, dan berkarakter bagi seluruh warga sekolah.'),
(2, 'Salsabila, S.Pd.', '19860817 201008 2 025', 'Wakil Kepala Sekolah (Bidang Kurikulum & Kesiswaan', '20260603071532_guruwakilkepseksalsa.jpeg', 'Membantu kepala sekolah mengelola penyusunan kurikulum, jadwal pelajaran, serta pembinaan kedisiplinan dan kegiatan siswa.'),
(3, 'Athaya Reka, S.Pd', '19881105 201209 2 032', 'Wakil Kepala Sekolah Bidang Sarana & Prasarana', '20260603071939_guruathaya.jpeg', 'Mengelola, merawat, dan melengkapi fasilitas sekolah, gedung, perpustakaan, laboratorium, serta alat pembelajaran agar selalu lengkap, aman, dan nyaman digunakan.'),
(4, 'Drs. H. Budi Santoso, M.Pd.', '19720515 199802 1 003', 'Guru Mata Pelajaran Pendidikan Jasmani & Kesehatan', '20260603072338_gurubudi.jpeg', 'Membina kesehatan fisik, olahraga, sportivitas, dan kedisiplinan gerak pada seluruh siswa sekolah.'),
(5, 'Dra. Hj. Susilowati', '19750705 199903 2 005', 'Guru Mata Pelajaran Matematika', '20260603072501_gurusulisowati.jpeg', 'Pengajar Matematika dengan metode yang mudah dipahami, berdedikasi tinggi meningkatkan logika dan kemampuan berhitung siswa.'),
(6, 'Sri Wahyuni, S.Pd.', '19850208 200906 2 023', 'Guru Mata Pelajaran IPA / Sains', '20260603072639_gurusri.jpeg', 'Mengajarkan sains dengan pendekatan praktik dan eksperimen.'),
(7, 'Nurul Hidayah, S.Pd.', '19900612 201409 2 030', 'Staf Tata Usaha & Administrasi', '20260603072840_gurunurul.jpeg', 'Mengurus dokumen, data siswa, dan pelayanan administrasi sekolah.'),
(8, 'Dian Puspitasari, S.Pd.', '19821125 200701 2 020', 'Guru Mata Pelajaran Bahasa Inggris', '20260603073019_guru dian.jpeg', 'Mengembangkan kemampuan bahasa asing siswa secara aktif.');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama_sekolah` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `sambutan` text NOT NULL,
  `sejarah` text DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `tujuan` text DEFAULT NULL,
  `sambutan_teks` text DEFAULT NULL,
  `sambutan_foto` varchar(255) DEFAULT 'kepalasekolah.jpeg',
  `sejarah_foto` varchar(255) DEFAULT 'sekolahdulu.jpeg',
  `sejarah_teks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_sekolah`, `alamat`, `telepon`, `sambutan`, `sejarah`, `visi`, `misi`, `tujuan`, `sambutan_teks`, `sambutan_foto`, `sejarah_foto`, `sejarah_teks`) VALUES
(1, 'SMA Mentari 1', 'Jl. Pendidikan No.1, Jakarta', '021-1234567', 'Selamat datang di website resmi sekolah kami.', 'SMA Mentari 1 didirikan tahun 1995, berawal dari keinginan masyarakat untuk pendidikan berkualitas. Sekolah ini terus berkembang menjadi salah satu pusat pendidikan unggulan dengan fasilitas lengkap dan prestasi gemilang.', 'Terwujudnya lulusan cerdas, berkarakter, beriman, dan mampu bersaing di tingkat nasional maupun global.', '1. Meningkatkan kualitas pembelajaran aktif dan kreatif.\r\n2. Menanamkan nilai agama dan budaya luhur.\r\n3. Mengembangkan bakat dan minat siswa.\r\n4. Meningkatkan kompetensi tenaga pendidik.\r\n', 'Menghasilkan lulusan yang berilmu, berakhlak mulia, siap melanjutkan pendidikan tinggi, dan berguna bagi nusa bangsa.', NULL, 'kepalasekolah.jpeg', 'sekolahdulu.jpeg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pesan`
--

CREATE TABLE `pesan` (
  `id_pesan` int(11) NOT NULL,
  `nama_pengirim` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `isi_pesan` text DEFAULT NULL,
  `status_baca` enum('baru','dibaca') DEFAULT 'baru',
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ppdb`
--

CREATE TABLE `ppdb` (
  `id_ppdb` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `asal_sekolah` varchar(100) DEFAULT NULL,
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Diterima','Ditolak','Menunggu') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_foto`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indexes for table `ppdb`
--
ALTER TABLE `ppdb`
  ADD PRIMARY KEY (`id_ppdb`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_foto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ppdb`
--
ALTER TABLE `ppdb`
  MODIFY `id_ppdb` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
