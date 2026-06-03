<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Berita - SMA Mentari 1</title>
    <style>
        body { font-family: Arial; margin:0; background:#f4f4f4; }
        .header { background:#2c3e50; color:white; padding:15px; text-align:center; }
        .container { width:700px; margin:20px auto; background:white; padding:20px; border-radius:8px; box-shadow:0 0 10px #ccc; }
        .gambar { width:100%; max-height:400px; object-fit:cover; margin:10px 0; }
        .btn-kembali { background:#3498db; text-decoration:none; color:white; padding:8px 15px; border-radius:4px; display:inline-block; margin-bottom:15px; }
    </style>
</head>
<body>

<div class="header">
    <h1>Berita & Pengumuman</h1>
    <h2>SMA Mentari 1</h2>
</div>

<div class="container">
    <a href="index.php" class="btn-kembali">← Kembali ke Beranda</a>

    <?php
    $id = $_GET['id'];
    $ambil = mysqli_query($koneksi, "SELECT * FROM berita WHERE id_berita='$id' AND status='Terbit'");
    $b = mysqli_fetch_assoc($ambil);
    ?>

    <h2><?php echo $b['judul']; ?></h2>
    <small>Diposting pada: <?php echo $b['tanggal']; ?></small>
    <hr>

    <?php if($b['gambar'] != ""){ ?>
        <img src="gambar/<?php echo $b['gambar']; ?>" class="gambar">
    <?php } ?>

    <p style="line-height:1.8; text-align:justify;">
        <?php echo nl2br($b['isi']); ?>
    </p>

</div>

</body>
</html>