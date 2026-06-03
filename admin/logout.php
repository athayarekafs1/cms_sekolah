<?php
session_start();
session_destroy(); // ✅ LANGSUNG HAPUS LOGIN
header("Location: ../index.php"); // ✅ LANGSUNG KE HALAMAN DEPAN
exit;
?>