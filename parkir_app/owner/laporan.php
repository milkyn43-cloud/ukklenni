<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

$period = $_GET['period'] ?? 'today';
$title = '';

switch($period) {
    case 'today':
        $where = "DATE(waktu_keluar) = CURDATE()";
        $title = "Hari Ini";
        break;
    case 'month':
        $where = "MONTH(waktu_keluar) = MONTH(CURDATE()) AND YEAR(waktu_keluar) = YEAR(CURDATE())";
        $title = "Bulan Ini";
        break;
    case 'year':
        $where = "YEAR(waktu_keluar) = YEAR(CURDATE())";
        $title = "Tahun Ini";
        break;
    default:
        $where = "1=1";
        $title = "Semua Transaksi";
}

$query = mysqli_query($conn, "
    SELECT t.*, k.plat_nomor, k.jenis_kendaraan, a.nama_area, u.nama_lengkap as petugas
    FROM tb_transaksi t
    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
    JOIN tb_area_parkir a ON t.id_area = a.id_area
    JOIN tb_user u ON t.id_user = u.id_user
    WHERE $where AND t.status = 'keluar'
    ORDER BY t.waktu_keluar DESC
    LIMIT 100
");

// Hitung total pendapatan
$total_query = mysqli_query($conn, "
    SELECT COUNT(*) as jumlah, SUM(biaya_total) as total
    FROM tb_transaksi
    WHERE $where AND status = 'keluar'
");
$total = mysqli_fetch_assoc($total_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan <?php echo $title; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
        body { background: #f5f7fa; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #eee; }
        h1 { color: #333; margin-bottom: 10px; }
        .period-tabs { display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap; justify-content: center; }
        .tab { padding: 12px 25px; background: #e9ecef; border-radius: 8px; text-decoration: none; color: #333; font-weight: bold; transition: all 0.3s; }
        .tab.active { background: #4CAF50; color: white; }
        .tab:hover { background: #dee2e6; transform: translateY(-2px); }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 25px 0; }
        .stat-card { background: #f8f9fa; padding: 20px; border-radius: 10px; text-align: center; border-left: 4px solid #4CAF50; }
        .stat-value { font-size: 28px; font-weight: bold; color: #333; }
        .stat-label { color: #666; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; color: #333; }
        tr:hover { background: #f5f5f5; }
        .actions { margin-top: 30px; text-align: center; }
        .btn { padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; display: inline-block; margin: 0 10px; font-weight: bold; }
        .btn-back { background: #6c757d; color: white; }
        .btn-print { background: #4CAF50; color: white; }
        .btn-excel { background: #1d6f42; color: white; }
        .no-data { text-align: center; padding: 50px; color: #666; }
        .no-data h3 { margin-bottom: 15px; font-size: 24px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 LAPORAN <?php echo strtoupper($title); ?></h1>
            <p style="color: #666; margin-top: 10px;">Periode: <?php 
                if($period == 'today') echo date('d/m/Y');
                elseif($period == 'month') echo date('F Y');
                elseif($period == 'year') echo date('Y');
                else echo 'Semua Waktu';
            ?></p>
        </div>
        
        <div class="period-tabs">
            <a href="?period=today" class="tab <?php echo $period == 'today' ? 'active' : ''; ?>">Hari Ini</a>
            <a href="?period=month" class="tab <?php echo $period == 'month' ? 'active' : ''; ?>">Bulan Ini</a>
            <a href="?period=year" class="tab <?php echo $period == 'year' ? 'active' : ''; ?>">Tahun Ini</a>
            <a href="?period=all" class="tab <?php echo $period == 'all' ? 'active' : ''; ?>">Semua Transaksi</a>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-value"><?php echo $total['jumlah'] ?? 0; ?></div>
                <div class="stat-label">Total Transaksi</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">Rp <?php echo number_format($total['total'] ?? 0); ?></div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo date('d/m/Y'); ?></div>
                <div class="stat-label">Tanggal Cetak</div>
            </div>
        </div>
        
        <?php if(mysqli_num_rows($query) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Plat Nomor</th>
                    <th>Jenis</th>
                    <th>Area</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Durasi</th>
                    <th>Biaya</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query)): 
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row['waktu_keluar'])); ?></td>
                    <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                    <td><?php echo $row['jenis_kendaraan']; ?></td>
                    <td><?php echo $row['nama_area']; ?></td>
                    <td><?php echo date('H:i', strtotime($row['waktu_masuk'])); ?></td>
                    <td><?php echo date('H:i', strtotime($row['waktu_keluar'])); ?></td>
                    <td><?php echo $row['durasi_jam']; ?> jam</td>
                    <td style="font-weight: bold; color: #4CAF50;">Rp <?php echo number_format($row['biaya_total']); ?></td>
                    <td><?php echo $row['petugas']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="actions no-print">
            <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Laporan</button>
            <a href="export_excel.php?period=<?php echo $period; ?>" class="btn btn-excel">📊 Export Excel</a>
            <a href="dashboard.php" class="btn btn-back">← Kembali ke Dashboard</a>
        </div>
        
        <?php else: ?>
        <div class="no-data">
            <h3>📭 Tidak ada data transaksi</h3>
            <p>Belum ada transaksi pada periode <?php echo $title; ?>.</p>
            <div style="margin-top: 25px;">
                <a href="dashboard.php" class="btn btn-back" style="display: inline-block;">← Kembali ke Dashboard</a>
                <a href="laporan_harian.php" class="btn" style="background: #007bff; color: white; display: inline-block; margin-left: 10px;">📅 Cari Tanggal Lain</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Auto print jika diinginkan
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 1000);
        // };
    </script>
</body>
</html>