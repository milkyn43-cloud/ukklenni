<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

// AMBIL FILTER TANGGAL
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-d');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

// QUERY LAPORAN
$query = mysqli_query($conn, "
    SELECT t.*, k.plat_nomor, k.jenis_kendaraan, 
           a.nama_area, u.nama_lengkap as petugas
    FROM tb_transaksi t
    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
    JOIN tb_area_parkir a ON t.id_area = a.id_area
    JOIN tb_user u ON t.id_user = u.id_user
    WHERE DATE(t.waktu_keluar) BETWEEN '$tgl_awal' AND '$tgl_akhir'
    AND t.status = 'keluar'
    ORDER BY t.waktu_keluar DESC
");

// HITUNG TOTAL
$total_query = mysqli_query($conn, "
    SELECT COUNT(*) as jumlah, SUM(biaya_total) as total
    FROM tb_transaksi
    WHERE DATE(waktu_keluar) BETWEEN '$tgl_awal' AND '$tgl_akhir'
    AND status = 'keluar'
");
$total = mysqli_fetch_assoc($total_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Harian</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial; }
        body { background: #f5f7fa; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 10px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #eee; }
        h1 { color: #333; margin-bottom: 10px; }
        .period { color: #666; font-size: 18px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 25px 0; }
        .stat-card { background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center; border-left: 4px solid #28a745; }
        .stat-value { font-size: 28px; font-weight: bold; color: #333; }
        .stat-label { color: #666; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; color: #333; }
        tr:hover { background: #f5f5f5; }
        .actions { margin-top: 30px; text-align: center; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 0 5px; }
        .btn-print { background: #28a745; color: white; }
        .btn-back { background: #6c757d; color: white; }
        .btn-excel { background: #1d6f42; color: white; }
        .no-data { text-align: center; padding: 40px; color: #666; font-size: 18px; }
        .filter-box { background: #e7f3ff; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 LAPORAN TRANSAKSI</h1>
            <div class="period">
                Periode: <?php echo date('d/m/Y', strtotime($tgl_awal)); ?> 
                - <?php echo date('d/m/Y', strtotime($tgl_akhir)); ?>
            </div>
        </div>
        
        <div class="filter-box">
            <form method="GET" action="" style="display: flex; gap: 15px; align-items: flex-end;">
                <div style="flex: 1;">
                    <label>Tanggal Awal:</label>
                    <input type="date" name="tgl_awal" value="<?php echo $tgl_awal; ?>" style="width: 100%; padding: 8px;">
                </div>
                <div style="flex: 1;">
                    <label>Tanggal Akhir:</label>
                    <input type="date" name="tgl_akhir" value="<?php echo $tgl_akhir; ?>" style="width: 100%; padding: 8px;">
                </div>
                <div>
                    <button type="submit" style="padding: 8px 20px; background: #007bff; color: white; border: none; border-radius: 5px;">
                        🔍 Filter
                    </button>
                </div>
            </form>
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
                <div class="stat-value"><?php echo $tgl_awal == $tgl_akhir ? 'Harian' : 'Periode'; ?></div>
                <div class="stat-label">Jenis Laporan</div>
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
                    <td><strong>Rp <?php echo number_format($row['biaya_total']); ?></strong></td>
                    <td><?php echo $row['petugas']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="actions no-print">
            <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Laporan</button>
            <a href="dashboard.php" class="btn btn-back">← Kembali ke Dashboard</a>
            <a href="export_excel.php?tgl_awal=<?php echo $tgl_awal; ?>&tgl_akhir=<?php echo $tgl_akhir; ?>" class="btn btn-excel">📊 Export Excel</a>
        </div>
        
        <?php else: ?>
        <div class="no-data">
            <h3>📭 Tidak ada transaksi</h3>
            <p>Tidak ada data transaksi pada periode yang dipilih.</p>
            <a href="dashboard.php" style="display: inline-block; margin-top: 15px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;">
                ← Kembali ke Dashboard
            </a>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Auto print jika ingin
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>
</html>