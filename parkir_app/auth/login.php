<?php
// 1. START SESSION DI AWAL
session_start();

// 2. Include koneksi database
include '../config/database.php';

// 3. Ambil data form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// 4. Debug: cek apakah data sampai
error_reporting(0); // Matikan error untuk produksi

// 5. Query ke database
$query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

if ($user) {
    // 6. Verifikasi password
    if (password_verify($password, $user['password'])) {
        // 7. SET SESSION dengan benar
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        
        // 8. Debug: cek session
        // var_dump($_SESSION); // Uncomment untuk debug
        
        // 9. Redirect ke dashboard
        header("Location: ../dashboard.php");
        exit();
        
    } else {
        // Password salah
        $error = "Password salah!";
    }
} else {
    // User tidak ditemukan
    $error = "Username tidak ditemukan!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Gagal</title>
    <style>
        body { font-family: Arial; padding: 50px; }
        .error { 
            background: #ffcccc; 
            padding: 20px; 
            border-radius: 10px;
            max-width: 500px;
            margin: 0 auto;
        }
        .info {
            background: #e6f7ff;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="error">
        <h2>❌ Login Gagal</h2>
        <p><?php echo $error ?? 'Terjadi kesalahan'; ?></p>
        
        <div class="info">
            <p><strong>Info Login Testing:</strong></p>
            <p>Username: <strong>admin</strong></p>
            <p>Password: <strong>123</strong></p>
        </div>
        
        <a href="../index.php" style="display: inline-block; margin-top: 20px; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px;">
            ← Kembali ke Login
        </a>
    </div>
</body>
</html>