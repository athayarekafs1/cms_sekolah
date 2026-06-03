<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Guru & Staf - SMA Mentari 1</title>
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
            background-color: #f4f6f9;
            color: #333;
            line-height: 1.6;
        }

        /* ✅ HEADER ATAS */
        .header-admin {
            background-color: #b71c1c;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .header-admin h1 {
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .header-admin .logout, .kembali {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
            margin-left: 10px;
        }
        .header-admin .logout:hover, .kembali:hover {
            background: rgba(255,255,255,0.3);
        }

        /* ✅ KOTAK UTAMA */
        .container-admin {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .judul-halaman {
            background: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-left: 5px solid #b71c1c;
            margin-bottom: 30px;
        }
        .judul-halaman h2 {
            color: #b71c1c;
            font-size: 22px;
            margin-bottom: 5px;
        }
        .judul-halaman p {
            color: #666;
            font-size: 15px;
        }

        /* ✅ FORM TAMBAH GURU */
        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 40px;
        }
        .form-judul {
            background-color: #fef2f2;
            padding: 18px 30px;
            border-bottom: 1px solid #ffe0e0;
        }
        .form-judul h3 {
            color: #b71c1c;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-isi {
            padding: 30px;
        }
        .form-grup {
            margin-bottom: 25px;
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
            transition: 0.3s;
        }
        .form-grup input:focus,
        .form-grup textarea:focus {
            outline: none;
            border-color: #b71c1c;
            box-shadow: 0 0 0 3px rgba(183, 28, 28, 0.1);
        }
        .form-grup textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-simpan {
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
        .btn-simpan:hover {
            background: #9a1414;
            transform: translateY(-2px);
        }

        /* ✅ TABEL DAFTAR GURU */
        .tabel-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .tabel-judul {
            background-color: #fef2f2;
            padding: 18px 30px;
            border-bottom: 1px solid #ffe0e0;
        }
        .tabel-judul h3 {
            color: #b71c1c;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tabel-isi {
            padding: 20px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th {
            background: #fef2f2;
            color: #b71c1c;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #ffe0e0;
        }
        table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: #444;
            vertical-align: middle;
        }
        table tr:hover {
            background: #fef2f2;
        }

        .foto-guru {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #b71c1c;
        }

        .btn-aksi {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            margin-right: 5px;
        }
        .btn-edit {
            background: #f59e0b;
            color: white;
        }
        .btn-hapus {
            background: #dc2626;
            color: white;
        }
        .btn-edit:hover, .btn-hapus:hover {
            opacity: 0.8;
        }

        /* ✅ FOOTER ADMIN */
        .footer-admin {
            text-align: center;
            margin-top: 40px;
            color: #888;
            font-size: 14px;
        }
    </style>
</head>
<body>

<!-- ✅ HEADER ATAS -->
<div class="header-admin">
    <h1>
        <span>⚙️</span>
        Panel Pengelolaan Website Sekolah
    </h1>
    <div>
        <a href="index.php" class="kembali">⬅️ Kembali Menu Utama</a>
        <a href="login.php" class="logout">🚪 Keluar</a>
    </div>
</div>

<!-- ✅ KONTEN UTAMA -->
<div class="container-admin">

    <div class="judul-halaman">
        <h2>Data Guru & Tenaga Pendidik</h2>
        <p>Tambah, ubah, atau hapus data profil guru, staf, dan tenaga pendidik yang akan ditampilkan di halaman depan.</p>
    </div>

    <!-- ✅ FORM TAMBAH DATA -->
    <div class="form-container">
        <div class="form-judul">
            <h3>👨‍🏫 Tambah / Edit Data Guru</h3>
        </div>

        <form class="form-isi" action="#" method="post" enctype="multipart/form-data">
            
            <div class="form-grup">
                <label for="nama">Nama Lengkap & Gelar</label>
                <input type="text" id="nama" name="nama" placeholder="Contoh: Amelia Putri Ayu, S.Pd., M.M." required>
            </div>

            <div class="form-grup">
                <label for="nip">NIP / NIK / Nomor Induk</label>
                <input type="text" id="nip" name="nip" placeholder="Masukkan nomor induk kepegawaian">
            </div>

            <div class="form-grup">
                <label for="jabatan">Jabatan / Mata Pelajaran</label>
                <input type="text" id="jabatan" name="jabatan" placeholder="Contoh: Kepala Sekolah / Guru Matematika" required>
            </div>

            <div class="form-grup">
                <label for="keterangan">Keterangan / Profil Singkat</label>
                <textarea id="keterangan" name="keterangan" placeholder="Tulis sedikit profil atau riwayat pendidikan..." required></textarea>
            </div>

            <div class="form-grup">
                <label for="foto">Foto Guru / Staf</label>
                <input type="file" id="foto" name="foto" accept="image/*">
            </div>

            <button type="submit" class="btn-simpan">💾 Simpan Data</button>

        </form>
    </div>

    <!-- ✅ TABEL DAFTAR GURU -->
    <div class="tabel-container">
        <div class="tabel-judul">
            <h3>📋 Daftar Guru & Staf</h3>
        </div>

        <div class="tabel-isi">
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Foto</th>
                        <th width="40%">Nama Lengkap</th>
                        <th width="25%">Jabatan / Bidang</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><img src="foto_guru/amelia.jpg" alt="Foto" class="foto-guru"></td>
                        <td>Amelia Putri Ayu, S.Pd., M.M.</td>
                        <td>Kepala Sekolah</td>
                        <td>
                            <a href="#" class="btn-aksi btn-edit">✏️ Edit</a>
                            <a href="#" class="btn-aksi btn-hapus">🗑️ Hapus</a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><img src="foto_guru/athaya.jpg" alt="Foto" class="foto-guru"></td>
                        <td>Athaya Reka, S.Pd</td>
                        <td>Wakil Kepala Sekolah (Sarana & Prasarana)</td>
                        <td>
                            <a href="#" class="btn-aksi btn-edit">✏️ Edit</a>
                            <a href="#" class="btn-aksi btn-hapus">🗑️ Hapus</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer-admin">
        <p>SMA Mentari 1 - Sistem Manajemen Konten &copy; <?php echo date('Y'); ?></p>
    </div>

</div>

</body>
</html>