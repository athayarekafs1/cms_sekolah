<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login.php");
    exit;
}

$koneksi = mysqli_connect("localhost", "root", "", "db_sekolah");

// Ambil data pengaturan
$ambil = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pengaturan LIMIT 1"));

// Simpan perubahan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_sekolah'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telepon'];
    $hp = $_POST['hp'];
    $email = $_POST['email'];
    $web = $_POST['website'];
    $tentang = $_POST['tentang'];

    $logo_baru = $ambil['logo'] ?? '';
    if (isset($_FILES['logo']['name']) && $_FILES['logo']['name'] != "") {
        $logo_baru = "logo_" . time() . "_" . $_FILES['logo']['name'];
        move_uploaded_file($_FILES['logo']['tmp_name'], "../images/" . $logo_baru);
        if (!empty($ambil['logo']) && file_exists("../images/".$ambil['logo'])) {
            unlink("../images/".$ambil['logo']);
        }
    }

    mysqli_query($koneksi, "UPDATE pengaturan SET 
        nama_sekolah='$nama',
        alamat='$alamat',
        telepon='$telp',
        hp='$hp',
        email='$email',
        website='$web',
        tentang='$tentang',
        logo='$logo_baru'
    WHERE id_pengaturan = 1");

    $pesan = "✅ Pengaturan berhasil disimpan dengan rapi!";
    $ambil = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pengaturan LIMIT 1"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan - SMA Mentari 1</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: #f8f9fa;
            display: flex;
            min-height: 100vh;
        }
        /* SIDEBAR */
        .sidebar {
            width: 220px;
            background-color: #b71c1c;
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar .judul {
            font-size: 16px;
            font-weight: 700;
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            margin-bottom: 15px;
            line-height: 1.4;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar ul li a {
            color: #f1f1f1;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            font-size: 14px;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            margin: 2px 0;
        }
        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #9a1414;
            border-left: 4px solid #ffffff;
            color: #ffffff;
        }
        /* KONTEN UTAMA */
        .konten {
            margin-left: 220px;
            flex: 1;
            padding: 30px 40px;
        }
        .atas {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        .atas h2 {
            font-size: 20px;
            font-weight: 600;
            color: #2d2d2d;
        }
        .btn-keluar {
            background-color: #b71c1c;
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }
        .btn-keluar:hover {
            background-color: #9a1414;
        }
        /* KOTAK FORM */
        .kotak {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            max-width: 850px;
        }
        .pesan-sukses {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #2e7d32;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 25px;
            margin-bottom: 20px;
        }
        .form-grup {
            display: flex;
            flex-direction: column;
        }
        .form-grup.full {
            grid-column: 1 / -1;
        }
        .form-grup label {
            font-size: 14px;
            font-weight: 500;
            color: #444;
            margin-bottom: 8px;
        }
        .form-grup input, .form-grup textarea {
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            color: #333;
            background-color: #fdfdfd;
            transition: border 0.3s;
        }
        .form-grup input:focus, .form-grup textarea:focus {
            outline: none;
            border-color: #b71c1c;
            background-color: #fff;
        }
        .form-grup textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.5;
        }
        .logo-preview {
            max-width: 160px;
            margin-top: 12px;
            border: 1px solid #eee;
            padding: 6px;
            border-radius: 4px;
            background: #fff;
        }
        .btn-simpan {
            background-color: #b71c1c;
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        .btn-simpan:hover {
            background-color: #9a1414;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="judul">PANEL ADMIN<br>SMA MENTARI 1</div>
        <ul>
            <li><a href="dashboard.php">🏠 Beranda Admin</a></li>
            <li><a href="profil_sekolah.php">🏫 Profil Sekolah</a></li>
            <li><a href="sambutan_kepsek.php">👤 Sambutan Kepsek</a></li>
            <li><a href="berita.php">📰 Berita</a></li>
            <li><a href="pesan.php">✉️ Pesan Masuk</a></li>
            <li><a href="pengaturan.php" class="active">⚙️ Pengaturan</a></li>
            <li><a href="logout.php">🚪 Keluar</a></li>
        </ul>
    </div>

    <div class="konten">
        <div class="atas">
            <h2>Pengaturan Data & Informasi Website</h2>
            <a href="logout.php" class="btn-keluar">Keluar</a>
        </div>

        <?php if (!empty($pesan)) echo "<div class='pesan-sukses'>$pesan</div>"; ?>

        <div class="kotak">
            <form method="post" action="" enctype="multipart/form-data">
                <div class="form-grid">
                    <!-- Baris 1 -->
                    <div class="form-grup full">
                        <label>Nama Lengkap Sekolah</label>
                        <input type="text" name="nama_sekolah" value="<?= htmlspecialchars(@$ambil['nama_sekolah']) ?>" placeholder="Contoh: SMA MENTARI 1" required>
                    </div>

                    <!-- Baris 2 -->
                    <div class="form-grup full">
                        <label>Alamat Lengkap Sekolah</label>
                        <textarea name="alamat" placeholder="Jl. Pendidikan No. 1, Kelurahan, Kecamatan, Kota" required><?= htmlspecialchars(@$ambil['alamat']) ?></textarea>
                    </div>

                    <!-- Baris 3 -->
                    <div class="form-grup">
                        <label>Nomor Telepon</label>
                        <input type="text" name="telepon" value="<?= htmlspecialchars(@$ambil['telepon']) ?>" placeholder="(021) 12345678">
                    </div>
                    <div class="form-grup">
                        <label>Nomor HP / WhatsApp</label>
                        <input type="text" name="hp" value="<?= htmlspecialchars(@$ambil['hp']) ?>" placeholder="0812-3456-7890">
                    </div>

                    <!-- Baris 4 -->
                    <div class="form-grup">
                        <label>Email Resmi Sekolah</label>
                        <input type="email" name="email" value="<?= htmlspecialchars(@$ambil['email']) ?>" placeholder="info@smamentari1.sch.id">
                    </div>
                    <div class="form-grup">
                        <label>Alamat Website</label>
                        <input type="text" name="website" value="<?= htmlspecialchars(@$ambil['website']) ?>" placeholder="www.smamentari1.sch.id">
                    </div>

                    <!-- Baris 5 -->
                    <div class="form-grup full">
                        <label>Deskripsi / Tentang Sekolah</label>
                        <textarea name="tentang" placeholder="Tuliskan profil singkat, visi misi, atau deskripsi sekolah..." required><?= htmlspecialchars(@$ambil['tentang']) ?></textarea>
                    </div>

                    <!-- Baris 6 -->
                    <div class="form-grup full">
                        <label>Logo Sekolah (Format: JPG / PNG)</label>
                        <input type="file" name="logo" accept="image/*">
                        <?php if (!empty($ambil['logo'])): ?>
                            <img src="../images/<?= htmlspecialchars($ambil['logo']) ?>" class="logo-preview" alt="Logo Sekolah">
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" class="btn-simpan">💾 Simpan Semua Pengaturan</button>
            </form>
        </div>
    </div>
</body>
</html>