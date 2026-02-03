<?php
session_start();
// Cek role petugas atau admin
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'petugas' && $_SESSION['role'] != 'admin')) {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

$success = '';
$error = '';
$transaksi = null;
$plat_cari = '';

// Cari transaksi berdasarkan plat nomor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cari'])) {
    $plat_nomor = strtoupper(mysqli_real_escape_string($conn, $_POST['plat_nomor']));
    $plat_cari = $plat_nomor;
    
    if (!empty($plat_nomor)) {
        // Cari kendaraan yang sedang parkir (status = 'masuk')
        $query = mysqli_query($conn, "
            SELECT t.*, k.plat_nomor, k.jenis_kendaraan, 
                   a.nama_area, r.tarif_per_jam
            FROM tb_transaksi t
            JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
            JOIN tb_area_parkir a ON t.id_area = a.id_area
            JOIN tb_tarif r ON t.id_tarif = r.id_tarif
            WHERE k.plat_nomor = '$plat_nomor' 
            AND t.status = 'masuk'
            ORDER BY t.waktu_masuk DESC
            LIMIT 1
        ");
        
        if (mysqli_num_rows($query) > 0) {
            $transaksi = mysqli_fetch_assoc($query);
        } else {
            $error = "Kendaraan dengan plat $plat_nomor tidak ditemukan atau sudah keluar!";
        }
    } else {
        $error = "Masukkan plat nomor!";
    }
}

// Proses parkir keluar - VERSI FIXED
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['keluar'])) {
    $id_parkir = intval($_POST['id_parkir']);
    $id_area = intval($_POST['id_area']);
    
    // Ambil data transaksi dari database
    $query_transaksi = mysqli_query($conn, "
        SELECT t.*, k.plat_nomor, k.jenis_kendaraan, r.tarif_per_jam
        FROM tb_transaksi t
        JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
        JOIN tb_tarif r ON t.id_tarif = r.id_tarif
        WHERE t.id_parkir = $id_parkir
        AND t.status = 'masuk'
    ");
    
    if (mysqli_num_rows($query_transaksi) == 0) {
        $error = "Transaksi tidak ditemukan atau sudah diproses keluar!";
    } else {
        $transaksi = mysqli_fetch_assoc($query_transaksi);
        $tarif_per_jam = intval($transaksi['tarif_per_jam']);
        
        // Waktu sekarang
        $waktu_keluar = date('Y-m-d H:i:s');
        $waktu_masuk = $transaksi['waktu_masuk'];
        
        // Hitung durasi (dalam jam, pembulatan ke atas)
        $durasi_detik = strtotime($waktu_keluar) - strtotime($waktu_masuk);
        $durasi_jam = ceil($durasi_detik / 3600);
        if ($durasi_jam < 1) $durasi_jam = 1;
        
        // Hitung total biaya
        $biaya_total = $durasi_jam * $tarif_per_jam;
        
        // Update transaksi
        $query_update = mysqli_query($conn, "
            UPDATE tb_transaksi 
            SET waktu_keluar = '$waktu_keluar',
                durasi_jam = $durasi_jam,
                biaya_total = $biaya_total,
                status = 'keluar'
            WHERE id_parkir = $id_parkir
        ");
        
        if ($query_update) {
            // Update area parkir (kurangi terisi)
            mysqli_query($conn, "UPDATE tb_area_parkir SET terisi = terisi - 1 WHERE id_area = $id_area");
            
            // Redirect ke cetak struk
            header("Location: cetak_struk.php?id=$id_parkir");
            exit();
        } else {
            $error = "Gagal memproses parkir keluar!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parkir Keluar</title>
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
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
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
            background: #dc3545;
            color: white;
        }
        
        .btn-primary:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .content {
            padding: 30px;
        }
        
        /* FORM STYLE */
        .form-container {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 1px solid #eaeaea;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus {
            border-color: #dc3545;
            outline: none;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        /* ALERT MESSAGE */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 500;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* TRANSACTION INFO */
        .transaction-info {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
            border: 2px solid #28a745;
        }
        
        .info-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eaeaea;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .info-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        
        .info-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        
        .price-breakdown {
            background: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #ddd;
        }
        
        .price-total {
            font-size: 24px;
            font-weight: bold;
            color: #dc3545;
            text-align: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #ddd;
        }
        
        .plat-badge {
            display: inline-block;
            background: #333;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 16px;
            letter-spacing: 1px;
        }
        
        .info-icon {
            font-size: 40px;
            color: #28a745;
        }
        
        /* SEARCH FORM */
        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .search-input {
            flex: 1;
        }
        
        /* KENDARAAN LIST */
        .kendaraan-list {
            margin-top: 30px;
        }
        
        .list-title {
            margin-bottom: 15px;
            color: #333;
            font-size: 18px;
        }
        
        .kendaraan-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #dc3545;
        }
        
        .kendaraan-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .kendaraan-icon {
            font-size: 24px;
        }
        
        .waktu-masuk {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏁 Parkir Keluar</h1>
            <p>Proses kendaraan keluar dan hitung biaya parkir</p>
        </div>
        
        <div class="action-bar">
            <a href="../dashboard.php" class="btn btn-secondary">
                ← Kembali ke Dashboard
            </a>
            <a href="transaksi_masuk.php" class="btn btn-secondary">
                🚗 Parkir Masuk
            </a>
        </div>
        
        <div class="content">
            <?php if ($error && empty($plat_cari)): ?>
                <div class="alert alert-error">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2>🔍 Cari Kendaraan Parkir</h2>
                <p>Masukkan plat nomor kendaraan yang akan keluar</p>
                
                <form method="POST" action="">
                    <div class="search-form">
                        <div class="search-input">
                            <input type="text" name="plat_nomor" 
                                   placeholder="Contoh: B 1234 ABC" 
                                   style="text-transform: uppercase;"
                                   value="<?php echo htmlspecialchars($plat_cari); ?>"
                                   required>
                        </div>
                        <button type="submit" name="cari" class="btn btn-primary">
                            🔎 Cari
                        </button>
                    </div>
                </form>
            </div>
            
            <?php if ($transaksi): ?>
            <!-- TAMPILAN TRANSAKSI -->
            <div class="transaction-info">
                <div class="info-header">
                    <div>
                        <h3>✅ Kendaraan Ditemukan</h3>
                        <p>Detail transaksi parkir</p>
                    </div>
                    <div class="plat-badge">
                        <?php echo htmlspecialchars($transaksi['plat_nomor']); ?>
                    </div>
                </div>
                
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Jenis Kendaraan</div>
                        <div class="info-value">
                            <?php echo ucfirst($transaksi['jenis_kendaraan']); ?>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Area Parkir</div>
                        <div class="info-value"><?php echo htmlspecialchars($transaksi['nama_area']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Waktu Masuk</div>
                        <div class="info-value">
                            <?php echo date('d/m/Y H:i', strtotime($transaksi['waktu_masuk'])); ?>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Tarif per Jam</div>
                        <div class="info-value">
                            Rp <?php echo number_format($transaksi['tarif_per_jam']); ?>
                        </div>
                    </div>
                </div>
                
                <div class="price-breakdown">
                    <h4>💰 Perhitungan Biaya</h4>
                    
                    <?php
                    // Hitung untuk preview
                    $waktu_keluar_preview = date('Y-m-d H:i:s');
                    $durasi_detik = strtotime($waktu_keluar_preview) - strtotime($transaksi['waktu_masuk']);
                    $durasi_jam_preview = ceil($durasi_detik / 3600);
                    if ($durasi_jam_preview < 1) $durasi_jam_preview = 1;
                    $biaya_preview = $durasi_jam_preview * $transaksi['tarif_per_jam'];
                    ?>
                    
                    <div class="price-row">
                        <span>Tarif per Jam:</span>
                        <span>Rp <?php echo number_format($transaksi['tarif_per_jam']); ?></span>
                    </div>
                    
                    <div class="price-row">
                        <span>Perkiraan Durasi:</span>
                        <span><?php echo $durasi_jam_preview; ?> jam</span>
                    </div>
                    
                    <div class="price-row">
                        <span>Perkiraan Biaya:</span>
                        <span><strong>Rp <?php echo number_format($biaya_preview); ?></strong></span>
                    </div>
                    
                    <div class="price-total">
                        Total: Rp <?php echo number_format($biaya_preview); ?>
                    </div>
                </div>
                
                <!-- FORM PARKIR KELUAR -->
                <form method="POST" action="" style="margin-top: 25px;">
                    <input type="hidden" name="id_parkir" value="<?php echo $transaksi['id_parkir']; ?>">
                    <input type="hidden" name="id_area" value="<?php echo $transaksi['id_area']; ?>">
                    
                    <div class="form-actions">
                        <button type="submit" name="keluar" class="btn btn-success" style="width: 100%; padding: 15px;">
                            🏁 PROSES PARKIR KELUAR & CETAK STRUK
                        </button>
                    </div>
                </form>
            </div>
            <?php elseif ($error && $plat_cari): ?>
                <div class="alert alert-error">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <!-- DAFTAR KENDARAAN SEDANG PARKIR -->
            <div class="kendaraan-list">
                <h3 class="list-title">🚗 Kendaraan Sedang Parkir</h3>
                
                <?php
                $query_parkir = mysqli_query($conn, "
                    SELECT t.*, k.plat_nomor, k.jenis_kendaraan, a.nama_area
                    FROM tb_transaksi t
                    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                    JOIN tb_area_parkir a ON t.id_area = a.id_area
                    WHERE t.status = 'masuk'
                    ORDER BY t.waktu_masuk DESC
                    LIMIT 10
                ");
                
                if (mysqli_num_rows($query_parkir) > 0):
                ?>
                <div>
                    <?php while ($parkir = mysqli_fetch_assoc($query_parkir)): ?>
                    <div class="kendaraan-item">
                        <div class="kendaraan-info">
                            <div class="kendaraan-icon">
                                <?php echo $parkir['jenis_kendaraan'] == 'motor' ? '🏍️' : '🚗'; ?>
                            </div>
                            <div>
                                <strong><?php echo htmlspecialchars($parkir['plat_nomor']); ?></strong>
                                <div class="waktu-masuk">
                                    Masuk: <?php echo date('H:i', strtotime($parkir['waktu_masuk'])); ?> • 
                                    Area: <?php echo htmlspecialchars($parkir['nama_area']); ?>
                                </div>
                            </div>
                        </div>
                        <form method="POST" action="" style="margin: 0;">
                            <input type="hidden" name="plat_nomor" value="<?php echo htmlspecialchars($parkir['plat_nomor']); ?>">
                            <button type="submit" name="cari" class="btn btn-primary">
                                Proses Keluar
                            </button>
                        </form>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div style="text-align: center; padding: 30px; color: #666; background: #f8f9fa; border-radius: 10px;">
                    <div style="font-size: 40px; margin-bottom: 10px;">🅿️</div>
                    <p>Tidak ada kendaraan yang sedang parkir</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Auto uppercase untuk plat nomor
        document.querySelector('input[name="plat_nomor"]').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
        
        // Auto-focus
        document.querySelector('input[name="plat_nomor"]').focus();
        
        // Konfirmasi sebelum proses keluar
        document.querySelector('button[name="keluar"]')?.addEventListener('click', function(e) {
            if (!confirm('Proses parkir keluar dan cetak struk?')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>