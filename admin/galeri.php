<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Galeri Foto Kegiatan - SMA Mentari 1</title>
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

        /* ✅ FORM TAMBAH FOTO */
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

        /* ✅ TABEL DAFTAR GALERI */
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

        .foto-galeri {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 2px solid #f1f1f1;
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
        <h2>Galeri Foto Kegiatan & Ekstrakurikuler</h2>
        <p>Unggah, ubah, atau hapus foto dokumentasi kegiatan sekolah, acara, dan momen berharga siswa.</p>
    </div>

    <!-- ✅ FORM TAMBAH FOTO -->
    <div class="form-container">
        <div class="form-judul">
            <h3>🖼️ Tambah / Ubah Foto Kegiatan</h3>
        </div>

        <form class="form-isi" action="#" method="post" enctype="multipart/form-data">
            
            <div class="form-grup">
                <label for="judul">Judul / Nama Kegiatan</label>
                <input type="text" id="judul" name="judul" placeholder="Contoh: Kegiatan Belajar Mengajar, Lomba Olahraga, dll" required>
            </div>

            <div class="form-grup">
                <label for="keterangan">Keterangan Singkat</label>
                <textarea id="keterangan" name="keterangan" placeholder="Jelaskan sedikit tentang foto ini..." required></textarea>
            </div>

            <div class="form-grup">
                <label for="foto">Pilih Foto</label>
                <input type="file" id="foto" name="foto" accept="image/*" required>
            </div>

            <button type="submit" class="btn-simpan">💾 Simpan Foto</button>

        </form>
    </div>

    <!-- ✅ TABEL DAFTAR GALERI -->
    <div class="tabel-container">
        <div class="tabel-judul">
            <h3>📋 Daftar Foto Galeri</h3>
        </div>

        <div class="tabel-isi">
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Foto</th>
                        <th width="45%">Judul / Kegiatan</th>
                        <th width="20%">Keterangan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><img src="galeri/volly.jpg" alt="Foto" class="foto-galeri"></td>
                        <td>Volly</td>
                        <td>Kegiatan latihan rutin</td>
                        <td>
                            <a href="#" class="btn-aksi btn-edit">✏️ Edit</a>
                            <a href="#" class="btn-aksi btn-hapus">🗑️ Hapus</a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><img src="galeri/siswa.jpg" alt="Foto" class="foto-galeri"></td>
                        <td>Siswa Siswi</td>
                        <td>Dokumentasi siswa di kelas</td>
                        <td>
                            <a href="#" class="btn-aksi btn-edit">✏️ Edit</a>
                            <a href="#" class="btn-aksi btn-hapus">🗑️ Hapus</a>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><img src="galeri/mengajar.jpg" alt="Foto" class="foto-galeri"></td>
                        <td>Kegiatan Mengajar</td>
                        <td>Proses belajar mengajar berlangsung</td>
                        <td>
                            <a href="#" class="btn-aksi btn-edit">✏️ Edit</a>
                            <a href="#" class="btn-aksi btn-hapus">🗑️ Hapus</a>
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td><img src="galeri/olahraga.jpg" alt="Foto" class="foto-galeri"></td>
                        <td>Kegiatan Olah Raga</td>
                        <td>Latihan fisik dan kebersamaan</td>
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