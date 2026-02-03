<?php
session_start();
// CEK APAKAH ROLE OWNER
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Owner</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .header p {
            color: #666;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .card-title {
            font-size: 18px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .card-value {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }
        
        .menu-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .menu-section h2 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        
        .menu-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            border: 2px solid transparent;
            text-align: center;
        }
        
        .menu-card:hover {
            background: white;
            border-color: #667eea;
            transform: translateY(-3px);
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
        }
        
        .logout-btn {
            background: #ff4757;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        
        .filter-form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .form-group {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }
        
        .form-item {
            flex: 1;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        
        input, button {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        button {
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        
        .owner-badge {
            background: #96ceb4;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 OWNER DASHBOARD</h1>
            <p>Selamat datang, <?php echo $_SESSION['nama'] ?? 'Owner'; ?>! 
               <span class="owner-badge">Owner</span>
            </p>
            <p style="margin-top: 10px; color: #28a745;">Laporan dan Statistik Parkir</p>
        </div>
        
        <?php
        // HITUNG STATISTIK
        $today = date('Y-m-d');
        
        // 1. Total Transaksi Hari Ini
        $q1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_transaksi 
                                   WHERE DATE(waktu_masuk) = '$today'");
        $today_trans = mysqli_fetch_assoc($q1)['total'] ?? 0;
        
        // 2. Pendapatan Hari Ini
        $q2 = mysqli_query($conn, "SELECT SUM(biaya_total) as total FROM tb_transaksi 
                                   WHERE DATE(waktu_keluar) = '$today' AND status='keluar'");
        $today_income = mysqli_fetch_assoc($q2)['total'] ?? 0;
        
        // 3. Total Pendapatan Bulan Ini
        $month_start = date('Y-m-01');
        $q3 = mysqli_query($conn, "SELECT SUM(biaya_total) as total FROM tb_transaksi 
                                   WHERE DATE(waktu_keluar) >= '$month_start' AND status='keluar'");
        $month_income = mysqli_fetch_assoc($q3)['total'] ?? 0;
        
        // 4. Total Kendaraan Parkir Saat Ini
        $q4 = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_transaksi 
                                   WHERE status='masuk'");
        $current_park = mysqli_fetch_assoc($q4)['total'] ?? 0;
        ?>
        
        <!-- STATISTIK CARD -->
        <div class="stats-cards">
            <div class="card">
                <div class="card-icon">💰</div>
                <div class="card-title">Pendapatan Hari Ini</div>
                <div class="card-value">Rp <?php echo number_format($today_income); ?></div>
            </div>
            
            <div class="card">
                <div class="card-icon">📈</div>
                <div class="card-title">Pendapatan Bulan Ini</div>
                <div class="card-value">Rp <?php echo number_format($month_income); ?></div>
            </div>
            
            <div class="card">
                <div class="card-icon">🚗</div>
                <div class="card-title">Transaksi Hari Ini</div>
                <div class="card-value"><?php echo $today_trans; ?> kendaraan</div>
            </div>
            
            <div class="card">
                <div class="card-icon">🅿️</div>
                <div class="card-title">Sedang Parkir</div>
                <div class="card-value"><?php echo $current_park; ?> kendaraan</div>
            </div>
        </div>
        
        <!-- FORM FILTER LAPORAN -->
        <div class="filter-form">
            <h3>📅 Filter Laporan Harian</h3>
            <form method="GET" action="laporan_harian.php">
                <div class="form-group">
                    <div class="form-item">
                        <label>Tanggal Awal:</label>
                        <input type="date" name="tgl_awal" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-item">
                        <label>Tanggal Akhir:</label>
                        <input type="date" name="tgl_akhir" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-item" style="flex: 0.5;">
                        <button type="submit">🔍 Lihat Laporan</button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- MENU OWNER -->
        <div class="menu-section">
            <h2>📋 Menu Owner</h2>
            <div class="menu-grid">
                <a href="laporan.php?period=today" class="menu-card">
                    <div class="menu-icon">📅</div>
                    <h3>Laporan Harian</h3>
                    <p>Lihat transaksi hari ini</p>
                </a>
                
                <a href="laporan.php?period=month" class="menu-card">
                    <div class="menu-icon">📊</div>
                    <h3>Laporan Bulanan</h3>
                    <p>Rekap per bulan</p>
                </a>
                
                <a href="laporan.php?period=year" class="menu-card">
                    <div class="menu-icon">📈</div>
                    <h3>Laporan Tahunan</h3>
                    <p>Statistik tahunan</p>
                </a>
                
                <a href="laporan.php?period=all" class="menu-card">
                    <div class="menu-icon">📋</div>
                    <h3>Semua Transaksi</h3>
                    <p>Lihat semua data</p>
                </a>
            </div>
        </div>
        
        <center>
            <a href="../auth/logout.php" class="logout-btn">🚪 Logout</a>
            <p style="color: white; margin-top: 20px; font-size: 14px;">
                Aplikasi Parkir v1.0 | Owner Dashboard
            </p>
        </center>
    </div>
</body>
</html>