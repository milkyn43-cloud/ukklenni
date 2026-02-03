<?php
// 1. START SESSION DI AWAL
session_start();

// 2. Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: index.php");
    exit();
}

// 3. Cek session untuk debug (opsional)
// echo "<pre>Session: ";
// print_r($_SESSION);
// echo "</pre>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: center;
        }
        
        .header h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .user-info {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .user-info h2 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .user-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .detail-item {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .detail-item label {
            display: block;
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .detail-item span {
            font-weight: bold;
            color: #333;
            font-size: 16px;
        }
        
        .menu-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .menu-section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .menu-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            text-align: center;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            border-color: #667eea;
            background: white;
        }
        
        .menu-icon {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }
        
        .menu-card h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .menu-card p {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .logout-btn {
            display: inline-block;
            background: #ff4757;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
            margin-top: 20px;
        }
        
        .logout-btn:hover {
            background: #ff3742;
        }
        
        .role-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .admin-badge {
            background: #4ecdc4;
            color: white;
        }
        
        .petugas-badge {
            background: #45b7d1;
            color: white;
        }
        
        .owner-badge {
            background: #96ceb4;
            color: white;
        }
        
        /* Tambahan: Styling untuk tombol transaksi keluar */
        .access-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .quick-access-btn {
            display: inline-block;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
        }
        
        .quick-access-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .blue-btn {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
        }
        
        .purple-btn {
            background: linear-gradient(135deg, #6f42c1 0%, #4a1d96 100%) !important;
        }
        
        .orange-btn {
            background: linear-gradient(135deg, #fd7e14 0%, #e8590c 100%) !important;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🚗 DASHBOARD APLIKASI PARKIR</h1>
        <p>Sistem Manajemen Parkir Terintegrasi</p>
    </div>
    
    <div class="user-info">
        <h2>👋 Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama'] ?? 'User'); ?>!</h2>
        <div class="user-details">
            <div class="detail-item">
                <label>Username</label>
                <span><?php echo htmlspecialchars($_SESSION['username'] ?? '-'); ?></span>
            </div>
            <div class="detail-item">
                <label>Role</label>
                <span>
                    <?php 
                    $role = $_SESSION['role'] ?? '';
                    echo ucfirst($role);
                    ?>
                    <span class="role-badge <?php echo $role . '-badge'; ?>">
                        <?php echo $role; ?>
                    </span>
                </span>
            </div>
            <div class="detail-item">
                <label>Status</label>
                <span style="color: #4CAF50;">● Aktif</span>
            </div>
        </div>
    </div>
    
    <!-- TAMBAHAN: SECTION AKSES CEPAT PETUGAS -->
    <div class="access-section" style="text-align: center;">
        <h3 style="color: #2c3e50; margin-bottom: 15px;">🚀 Akses Cepat Petugas</h3>
        <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-bottom: 10px;">
            <a href="petugas/transaksi_masuk.php" class="quick-access-btn blue-btn">
                🚗 PARKIR MASUK
            </a>
            <a href="petugas/transaksi_keluar.php" class="quick-access-btn">
                🏁 PARKIR KELUAR
            </a>
            <a href="petugas/cetak_struk.php" class="quick-access-btn purple-btn">
                🧾 CETAK STRUK
            </a>
            <a href="petugas/cek_kendaraan.php" class="quick-access-btn orange-btn">
                🔍 CEK KENDARAAN
            </a>
        </div>
        <p style="color: #666; margin-top: 10px; font-size: 14px;">
            Klik tombol di atas untuk akses cepat ke halaman petugas
        </p>
    </div>
    <!-- END TAMBAHAN -->
    
    <div class="menu-section">
        <h2>📋 Menu Aplikasi</h2>
        <div class="menu-grid">
            <?php if (($_SESSION['role'] ?? '') == 'admin'): ?>
                <!-- Menu untuk Admin -->
                <a href="admin/menu.php" class="menu-card">
                    <div class="menu-icon">👨‍💼</div>
                    <h3>Admin Panel</h3>
                    <p>Akses semua fitur administrator</p>
                </a>
                
                <a href="admin/user.php" class="menu-card">
                    <div class="menu-icon">👥</div>
                    <h3>Kelola User</h3>
                    <p>Kelola data pengguna sistem</p>
                </a>
                
                <a href="admin/tarif.php" class="menu-card">
                    <div class="menu-icon">💰</div>
                    <h3>Kelola Tarif</h3>
                    <p>Atur tarif parkir per jenis kendaraan</p>
                </a>
                
                <a href="admin/area.php" class="menu-card">
                    <div class="menu-icon">🅿️</div>
                    <h3>Area Parkir</h3>
                    <p>Kelola area dan slot parkir</p>
                </a>
                
            <?php elseif (($_SESSION['role'] ?? '') == 'petugas'): ?>
                <!-- Menu untuk Petugas - SEMUA LINK SUDAH DIPERBAIKI -->
                <a href="petugas/transaksi_masuk.php" class="menu-card">
                    <div class="menu-icon">🚗</div>
                    <h3>Parkir Masuk</h3>
                    <p>Input kendaraan masuk</p>
                </a>
                
                <a href="petugas/transaksi_keluar.php" class="menu-card" style="background: #e8f5e9;">
                    <div class="menu-icon" style="color: #28a745;">🏁</div>
                    <h3 style="color: #28a745;">Parkir Keluar</h3>
                    <p>Input kendaraan keluar & proses pembayaran</p>
                </a>
                
                <a href="petugas/cetak_struk.php" class="menu-card">
                    <div class="menu-icon">🧾</div>
                    <h3>Cetak Struk</h3>
                    <p>Cetak struk parkir</p>
                </a>
                
                <a href="petugas/cek_kendaraan.php" class="menu-card">
                    <div class="menu-icon">🔍</div>
                    <h3>Cek Kendaraan</h3>
                    <p>Cek status kendaraan parkir</p>
                </a>
                
            <?php elseif (($_SESSION['role'] ?? '') == 'owner'): ?>
                <!-- Menu untuk Owner -->
                <a href="#" class="menu-card">
                    <div class="menu-icon">📊</div>
                    <h3>Laporan Harian</h3>
                    <p>Lihat laporan transaksi harian</p>
                </a>
                
                <a href="#" class="menu-card">
                    <div class="menu-icon">💰</div>
                    <h3>Pendapatan</h3>
                    <p>Rekap pendapatan parkir</p>
                </a>
                
                <a href="#" class="menu-card">
                    <div class="menu-icon">📈</div>
                    <h3>Statistik</h3>
                    <p>Analisis data parkir</p>
                </a>
                
            <?php else: ?>
                <!-- Jika role tidak dikenali -->
                <div class="menu-card" style="background: #ffeaa7;">
                    <div class="menu-icon">❓</div>
                    <h3>Role Tidak Dikenali</h3>
                    <p>Hubungi administrator</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <center>
        <form action="auth/logout.php" method="post">
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
        
        <p style="color: white; margin-top: 20px; font-size: 14px;">
            Aplikasi Parkir v1.0 | © 2024
        </p>
    </center>
</body>
</html>