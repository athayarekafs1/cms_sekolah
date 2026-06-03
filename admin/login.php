<?php
session_start();

// Cek kalau sudah login, langsung masuk ke dashboard
if (isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Ganti username & password sesuai keinginan kamu
    if ($user == "admin" && $pass == "admin123") {
        $_SESSION['admin_login'] = true;
        header("Location: dashboard.php"); // ✅ LANGSUNG KE DASHBOARD
        exit;
    } else {
        $pesan = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - SMA Mentari 1</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .kotak-login {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }
        .kotak-login h2 {
            color: #b71c1c;
            margin-bottom: 10px;
            font-size: 20px;
        }
        .nama-sekolah {
            display: block;
            margin-bottom: 20px;
            color: #666;
            font-size: 14px;
        }
        .pesan-error {
            background: #ffebee;
            color: #b71c1c;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            font-size: 13px;
        }
        .form-grup {
            margin-bottom: 15px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #333;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-login {
            width: 100%;
            background: #b71c1c;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 4px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 15px;
        }
        .btn-login:hover {
            background: #9a1414;
        }
        .link-kembali {
            font-size: 13px;
            color: #666;
            text-decoration: none;
        }
        .link-kembali:hover {
            color: #b71c1c;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="kotak-login">
    <h2>🔐 LOGIN ADMIN</h2>
    <span class="nama-sekolah">SMA Mentari 1</span>

    <?php if (!empty($pesan)) echo "<div class='pesan-error'>$pesan</div>"; ?>

    <form method="post" action="">
        <div class="form-grup">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan Username" required>
        </div>
        <div class="form-grup">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan Password" required>
        </div>
        <button type="submit" class="btn-login">MASUK</button>
    </form>

    <!-- ✅ TOMBOL KEMBALI SUDAH BENAR KE HALAMAN UTAMA WEBSITE -->
    <a href="../index.php" class="link-kembali">🔙 Kembali ke Halaman Utama</a>
</div>

</body>
</html>