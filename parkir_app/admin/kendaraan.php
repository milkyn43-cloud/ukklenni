<?php
session_start();
// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

// Ambil semua data kendaraan
$query = mysqli_query($conn, "
    SELECT k.*, u.nama_lengkap as petugas_input
    FROM tb_kendaraan k
    LEFT JOIN tb_user u ON k.id_user = u.id_user
    ORDER BY k.id_kendaraan DESC
");

$jumlah_kendaraan = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kendaraan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        
        body {
            background: #f5f7fa;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
            padding: 25px 30px;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
        }
        
        .action-bar {
            background: #f8f9fa;
            padding: 20px 30px;
            border-bottom: 1px solid #eaeaea;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #17a2b8;
            color: white;
        }
        
        .btn-primary:hover {
            background: #138496;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(23, 162, 184, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
            padding: 6px 12px;
            font-size: 14px;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            font-size: 14px;
        }
        
        .content {
            padding: 30px;
        }
        
        /* TABLE STYLE */
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-bottom: 20px;
        }
        
        thead {
            background: #f8f9fa;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eaeaea;
            color: #555;
        }
        
        tr:hover {
            background: #f8f9ff;
        }
        
        .plat-badge {
            display: inline-block;
            background: #333;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
            letter-spacing: 1px;
        }
        
        .jenis-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }
        
        .badge-motor {
            background: #17a2b8;
        }
        
        .badge-mobil {
            background: #007bff;
        }
        
        .badge-lainnya {
            background: #fd7e14;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        /* NO DATA */
        .no-data {
            text-align: center;
            padding: 50px;
            color: #6c757d;
            font-size: 18px;
        }
        
        .no-data img {
            width: 100px;
            opacity: 0.5;
            margin-bottom: 20px;
        }
        
        /* STATS */
        .stats-bar {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #17a2b8;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚗 Data Kendaraan Terdaftar</h1>
            <p>Kelola data kendaraan yang pernah parkir di sistem</p>
        </div>
        
        <div class="action-bar">
            <a href="menu.php" class="btn btn-secondary">
                ← Kembali ke Admin Panel
            </a>
            <a href="kendaraan_tambah.php" class="btn btn-primary">
                ＋ Tambah Kendaraan Manual
            </a>
        </div>
        
        <div class="content">
            <!-- STATISTIK -->
            <div class="stats-bar">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $jumlah_kendaraan; ?></div>
                    <div class="stat-label">Total Kendaraan</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">
                        <?php
                        $query_motor = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_kendaraan WHERE jenis_kendaraan = 'motor'");
                        $motor = mysqli_fetch_assoc($query_motor);
                        echo $motor['total'];
                        ?>
                    </div>
                    <div class="stat-label">Motor</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">
                        <?php
                        $query_mobil = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_kendaraan WHERE jenis_kendaraan = 'mobil'");
                        $mobil = mysqli_fetch_assoc($query_mobil);
                        echo $mobil['total'];
                        ?>
                    </div>
                    <div class="stat-label">Mobil</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">
                        <?php
                        $query_lain = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_kendaraan WHERE jenis_kendaraan = 'lainnya'");
                        $lain = mysqli_fetch_assoc($query_lain);
                        echo $lain['total'];
                        ?>
                    </div>
                    <div class="stat-label">Lainnya</div>
                </div>
            </div>
            
            <!-- TABEL DATA -->
            <div class="table-container">
                <?php if ($jumlah_kendaraan > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Plat Nomor</th>
                            <th>Jenis</th>
                            <th>Warna</th>
                            <th>Pemilik</th>
                            <th>Petugas Input</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        mysqli_data_seek($query, 0); // Reset pointer
                        while ($k = mysqli_fetch_assoc($query)):
                            $jenis_class = 'badge-' . $k['jenis_kendaraan'];
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <span class="plat-badge"><?php echo htmlspecialchars($k['plat_nomor']); ?></span>
                            </td>
                            <td>
                                <span class="jenis-badge <?php echo $jenis_class; ?>">
                                    <?php echo ucfirst($k['jenis_kendaraan']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($k['warna'] ?: '-'); ?></td>
                            <td><?php echo htmlspecialchars($k['pemilik'] ?: '-'); ?></td>
                            <td><?php echo htmlspecialchars($k['petugas_input'] ?: 'System'); ?></td>
                            <td class="actions">
                                <a href="kendaraan_edit.php?id=<?php echo $k['id_kendaraan']; ?>" class="btn btn-warning">
                                    ✏️ Edit
                                </a>
                                <a href="kendaraan_hapus.php?id=<?php echo $k['id_kendaraan']; ?>" 
                                   class="btn btn-danger"
                                   onclick="return confirm('Hapus kendaraan <?php echo htmlspecialchars($k['plat_nomor']); ?>?')">
                                    🗑️ Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <div style="margin-top: 20px; color: #666; font-size: 14px;">
                    Total: <strong><?php echo $jumlah_kendaraan; ?></strong> kendaraan terdaftar dalam sistem
                </div>
                
                <?php else: ?>
                <div class="no-data">
                    <div style="font-size: 60px;">🚗</div>
                    <p>Belum ada data kendaraan yang terdaftar</p>
                    <p style="font-size: 14px; margin-top: 10px; color: #999;">
                        Data kendaraan akan otomatis terdaftar saat transaksi parkir
                    </p>
                    <a href="kendaraan_tambah.php" class="btn btn-primary" style="margin-top: 20px;">
                        ＋ Tambah Kendaraan Pertama
                    </a>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- INFO -->
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-top: 30px;">
                <h3>ℹ️ Informasi:</h3>
                <p>• Data kendaraan otomatis terdaftar saat transaksi parkir</p>
                <p>• Tambah manual untuk kendaraan khusus/berlangganan</p>
                <p>• Plat nomor harus unik (tidak boleh duplikat)</p>
            </div>
        </div>
    </div>
    
    <script>
        // Konfirmasi sebelum hapus
        function confirmDelete(plat) {
            return confirm(`Hapus kendaraan dengan plat ${plat}?\n\nPerhatian: Jika kendaraan ini pernah transaksi, data historis akan tetap ada.`);
        }
    </script>
</body>
</html>