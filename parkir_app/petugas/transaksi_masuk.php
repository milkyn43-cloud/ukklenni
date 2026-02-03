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

// Proses kendaraan masuk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plat_nomor = strtoupper(mysqli_real_escape_string($conn, $_POST['plat_nomor']));
    $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
    $id_area = intval($_POST['id_area']);
    $id_user = $_SESSION['id_user'];
    
    // Validasi
    if (empty($plat_nomor) || empty($jenis_kendaraan) || $id_area <= 0) {
        $error = "Semua field harus diisi!";
    } else {
        // 1. Cek apakah plat nomor sudah terdaftar di tb_kendaraan
        $cek_kendaraan = mysqli_query($conn, "SELECT id_kendaraan FROM tb_kendaraan WHERE plat_nomor = '$plat_nomor'");
        
        if (mysqli_num_rows($cek_kendaraan) > 0) {
            // Kendaraan sudah ada, ambil id-nya
            $kendaraan = mysqli_fetch_assoc($cek_kendaraan);
            $id_kendaraan = $kendaraan['id_kendaraan'];
        } else {
            // Kendaraan baru, insert ke tb_kendaraan
            $query_kendaraan = mysqli_query($conn, "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, id_user) 
                               VALUES ('$plat_nomor', '$jenis_kendaraan', $id_user)");
            
            if ($query_kendaraan) {
                $id_kendaraan = mysqli_insert_id($conn);
            } else {
                $error = "Gagal menambahkan kendaraan: " . mysqli_error($conn);
            }
        }
        
        if (!$error) {
            // 2. Cek apakah area parkir masih ada slot
            $cek_area = mysqli_query($conn, "SELECT kapasitas, terisi FROM tb_area_parkir WHERE id_area = $id_area");
            $area = mysqli_fetch_assoc($cek_area);
            
            if ($area['terisi'] >= $area['kapasitas']) {
                $error = "Area parkir sudah penuh! Pilih area lain.";
            } else {
                // 3. Ambil id_tarif berdasarkan jenis kendaraan
                $cek_tarif = mysqli_query($conn, "SELECT id_tarif FROM tb_tarif WHERE jenis_kendaraan = '$jenis_kendaraan'");
                $tarif = mysqli_fetch_assoc($cek_tarif);
                $id_tarif = $tarif['id_tarif'];
                
                // 4. Insert transaksi masuk
                $query_transaksi = mysqli_query($conn, "INSERT INTO tb_transaksi 
                    (id_kendaraan, waktu_masuk, id_tarif, status, id_user, id_area) 
                    VALUES ($id_kendaraan, NOW(), $id_tarif, 'masuk', $id_user, $id_area)");
                
                if ($query_transaksi) {
                    // 5. Update area parkir (tambah terisi)
                    mysqli_query($conn, "UPDATE tb_area_parkir SET terisi = terisi + 1 WHERE id_area = $id_area");
                    
                    $id_parkir = mysqli_insert_id($conn);
                    $success = "Kendaraan berhasil masuk! ID Parkir: #$id_parkir";
                    
                    // Reset form
                    $_POST = array();
                } else {
                    $error = "Gagal mencatat transaksi: " . mysqli_error($conn);
                }
            }
        }
    }
}

// Ambil data area parkir yang tersedia
$query_area = mysqli_query($conn, "SELECT * FROM tb_area_parkir WHERE terisi < kapasitas ORDER BY nama_area");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parkir Masuk</title>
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
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
            background: #28a745;
            color: white;
        }
        
        .btn-primary:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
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
        
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus, select:focus {
            border-color: #28a745;
            outline: none;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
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
        
        /* AREA INFO */
        .area-info {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            border-left: 5px solid #28a745;
        }
        
        .area-info h3 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .area-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .area-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #eaeaea;
        }
        
        .area-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .area-stats {
            font-size: 14px;
            color: #666;
        }
        
        .capacity-bar {
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            margin-top: 8px;
            overflow: hidden;
        }
        
        .capacity-fill {
            height: 100%;
            border-radius: 4px;
            background: #28a745;
        }
        
        /* INFO BOX */
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        .info-box h4 {
            color: #0056b3;
            margin-bottom: 10px;
        }
        
        .parkir-id {
            display: inline-block;
            background: #333;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚗 Parkir Masuk</h1>
            <p>Catat kendaraan yang masuk ke area parkir</p>
        </div>
        
        <div class="action-bar">
            <a href="../dashboard.php" class="btn btn-secondary">
                ← Kembali ke Dashboard
            </a>
        </div>
        
        <div class="content">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo $success; ?>
                    <span class="parkir-id">ID Parkir: #<?php echo $id_parkir ?? ''; ?></span>
                    <br><small>Kendaraan berhasil dicatat masuk.</small>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="info-box">
                <h4>📋 Informasi Penting:</h4>
                <p>• Plat nomor akan otomatis diubah menjadi HURUF BESAR</p>
                <p>• Kendaraan baru akan otomatis terdaftar</p>
                <p>• Pilih area yang masih memiliki slot tersedia</p>
            </div>
            
            <div class="form-container">
                <h2>📝 Form Parkir Masuk</h2>
                
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="plat_nomor">Plat Nomor</label>
                            <input type="text" id="plat_nomor" name="plat_nomor" 
                                   value="<?php echo $_POST['plat_nomor'] ?? ''; ?>" 
                                   placeholder="Contoh: B 1234 XYZ" 
                                   style="text-transform: uppercase;"
                                   required>
                            <small style="color: #666;">Masukkan plat nomor kendaraan</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="jenis_kendaraan">Jenis Kendaraan</label>
                            <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                                <option value="">Pilih Jenis</option>
                                <?php
                                $query_jenis = mysqli_query($conn, "SELECT * FROM tb_tarif");
                                while ($jenis = mysqli_fetch_assoc($query_jenis)) {
                                    $selected = ($_POST['jenis_kendaraan'] ?? '') == $jenis['jenis_kendaraan'] ? 'selected' : '';
                                    echo "<option value='{$jenis['jenis_kendaraan']}' $selected>" . 
                                         ucfirst($jenis['jenis_kendaraan']) . " (Rp " . 
                                         number_format($jenis['tarif_per_jam']) . "/jam)</option>";
                                }
                                ?>
                            </select>
                            <small style="color: #666;">Pilih jenis kendaraan</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="id_area">Area Parkir</label>
                        <select id="id_area" name="id_area" required>
                            <option value="">Pilih Area Parkir</option>
                            <?php
                            while ($area = mysqli_fetch_assoc($query_area)) {
                                $sisa = $area['kapasitas'] - $area['terisi'];
                                $selected = ($_POST['id_area'] ?? '') == $area['id_area'] ? 'selected' : '';
                                echo "<option value='{$area['id_area']}' $selected>{$area['nama_area']} (Tersedia: $sisa slot)</option>";
                            }
                            mysqli_data_seek($query_area, 0); // Reset pointer untuk digunakan lagi nanti
                            ?>
                        </select>
                        <small style="color: #666;">Pilih area parkir yang tersedia</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            🚗 Simpan Parkir Masuk
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="area-info">
                <h3>🅿️ Status Area Parkir</h3>
                <div class="area-grid">
                    <?php
                    mysqli_data_seek($query_area, 0); // Reset pointer
                    while ($area = mysqli_fetch_assoc($query_area)) {
                        $sisa = $area['kapasitas'] - $area['terisi'];
                        $persen = $area['kapasitas'] > 0 ? round(($area['terisi'] / $area['kapasitas']) * 100) : 0;
                    ?>
                    <div class="area-card">
                        <div class="area-name"><?php echo $area['nama_area']; ?></div>
                        <div class="area-stats">
                            Terisi: <?php echo $area['terisi']; ?><br>
                            Kapasitas: <?php echo $area['kapasitas']; ?><br>
                            Tersedia: <strong><?php echo $sisa; ?></strong> slot
                        </div>
                        <div class="capacity-bar">
                            <div class="capacity-fill" style="width: <?php echo $persen; ?>%"></div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Auto uppercase untuk plat nomor
        document.getElementById('plat_nomor').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
        
        // Auto-focus
        document.getElementById('plat_nomor').focus();
        
        // Tampilkan tarif saat pilih jenis kendaraan
        document.getElementById('jenis_kendaraan').addEventListener('change', function() {
            if (this.value) {
                const option = this.options[this.selectedIndex];
                console.log('Tarif: ' + option.text);
            }
        });
    </script>
</body>
</html>