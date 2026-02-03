<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "parkir_db";

echo "Mencoba koneksi ke database...<br>";
echo "Host: $host<br>";
echo "User: $user<br>";
echo "Database: $dbname<br>";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if ($conn) {
    echo "✅ Koneksi BERHASIL!";
} else {
    echo "❌ Koneksi GAGAL: " . mysqli_connect_error();
}
?>