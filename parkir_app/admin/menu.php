<?php
session_start();

// Cek role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: ../dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu Admin</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .menu-container { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); 
            gap: 20px; 
            margin-top: 20px;
        }
        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: transform 0.3s;
            border: 2px solid transparent;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            border-color: #4CAF50;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .menu-icon {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }
        h1 { color: #333; }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #666;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>👨‍💼 ADMIN PANEL</h1>
    <p>Selamat datang, <strong><?php echo $_SESSION['nama']; ?></strong>!</p>
    
    <div class="menu-container">
        <a href="user.php" class="menu-card">
            <div class="menu-icon">👥</div>
            <h3>Kelola User</h3>
            <p>Tambah, edit, hapus pengguna</p>
        </a>
        
        <a href="tarif.php" class="menu-card">
            <div class="menu-icon">💰</div>
            <h3>Kelola Tarif</h3>
            <p>Atur tarif parkir</p>
        </a>
        
        <a href="area.php" class="menu-card">
            <div class="menu-icon">🅿️</div>
            <h3>Area Parkir</h3>
            <p>Kelola area parkir</p>
        </a>
        
        <a href="kendaraan.php" class="menu-card">
            <div class="menu-icon">🚗</div>
            <h3>Data Kendaraan</h3>
            <p>Lihat data kendaraan</p>
        </a>
    </div>
    
    <br>
    <a href="../dashboard.php" class="back-btn">← Kembali ke Dashboard</a>
</body>
</html>