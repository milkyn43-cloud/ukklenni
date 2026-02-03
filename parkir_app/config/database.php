<?php
// KONEKSI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "parkir_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("❌ Koneksi database gagal: " . mysqli_connect_error());
}
// echo "✅ Koneksi database berhasil!";
?>