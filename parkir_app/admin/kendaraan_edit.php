<?php
session_start();
// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

$success = '';
$error = '';
$kendaraan = null;

// Ambil ID kendaraan dari URL
$id_kendaraan = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data kendaraan yang akan diedit
if ($id_kendaraan > 0) {
    $query = mysqli_query($conn, "SELECT * FROM tb_kendaraan WHERE id_kendaraan = $id_kendaraan");
    $kendaraan = mysqli_fetch_assoc($query);
    
    if (!$kendaraan) {
        $error = "Kendaraan tidak ditemukan!";
    }
} else {
    $error = "ID kendaraan tidak valid!";
}

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $kendaraan) {
    $id_kendaraan = intval($_POST['id_kendaraan']);
    $plat_nomor = strtoupper(mysqli_real_escape_string($conn, $_POST['plat_nomor']));
    $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
    $warna = mysqli_real_escape_string($conn, $_POST['warna']);
    $pemilik = mysqli_real_escape_string($conn, $_POST['pemilik']);
    
    // Validasi
    if (empty($plat_nomor) || empty($jenis_kendaraan)) {
        $error = "Plat nomor dan jenis kendaraan harus diisi!";
    } else {
        // Cek apakah plat nomor sudah digunakan oleh kendaraan lain
        $cek = mysqli_query($conn, "SELECT * FROM tb_kendaraan WHERE plat_nomor = '$plat_nomor' AND id_kendaraan != $id_kendaraan");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Plat nomor $plat_nomor sudah digunakan oleh kendaraan lain!";
        } else {
            // Update database
            $query = mysqli_query($conn, "UPDATE tb_kendaraan SET 
                plat_nomor = '$plat_nomor',
                jenis_kendaraan = '$jenis_kendaraan',
                warna = '$warna',
                pemilik = '$pemilik'
                WHERE id_kendaraan = $id_kendaraan");
            
            if ($query) {
                $success = "Data kendaraan berhasil diupdate!";
                // Refresh data kendaraan
                $query = mysqli_query($conn, "SELECT * FROM tb_kendaraan WHERE id_kendaraan = $id_kendaraan");
                $kendaraan = mysqli_fetch_assoc($query);
            } else {
                $error = "Gagal mengupdate kendaraan: " . mysqli_error($conn);
            }
        }
    }
}

if (!$kendaraan && !$error) {
    $error = "Data kendaraan tidak ditemukan!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kendaraan</title>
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
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #212529;
            padding: 25px 30px;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
        }
        
        .kendaraan-info {
            background: #f8f9fa;
            padding: 20px 30px;
            border-bottom: 1px solid #eaeaea;
            font-size: 14px;
            color: #666;
        }
        
        .form-container {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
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
            border-color: #ffc107;
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.1);
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            font-size: 16px;
        }
        
        .btn-primary {
            background: #ffc107;
            color: #212529;
            width: 100%;
            justify-content: center;
        }
        
        .btn-primary:hover {
            background: #e0a800;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-back {
            margin-top: 20px;
            display: inline-block;
        }
        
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
        
        .kendaraan-id {
            display: inline-block;
            background: #e0e0e0;
            padding: 5px 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
        }
        
        .plat-display {
            font-family: monospace;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Edit Kendaraan</h1>
            <p>Ubah data kendaraan terdaftar</p>
        </div>
        
        <?php if ($error && !$kendaraan): ?>
            <div class="form-container">
                <div class="alert alert-error">
                    ❌ <?php echo $error; ?>
                </div>
                <a href="kendaraan.php" class="btn btn-secondary">
                    ← Kembali ke Daftar Kendaraan
                </a>
            </div>
        <?php else: ?>
        
        <div class="kendaraan-info">
            ID Kendaraan: <span class="kendaraan-id">#<?php echo $kendaraan['id_kendaraan']; ?></span>
            • Terdaftar oleh sistem
        </div>
        
        <div class="form-container">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo $success; ?>
                    <br><small>Perubahan telah disimpan ke database.</small>
                </div>
            <?php endif; ?>
            
            <?php if ($error && $kendaraan): ?>
                <div class="alert alert-error">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="id_kendaraan" value="<?php echo $kendaraan['id_kendaraan']; ?>">
                
                <div class="form-group">
                    <label for="plat_nomor">Plat Nomor</label>
                    <div class="plat-display">
                        <?php echo htmlspecialchars($kendaraan['plat_nomor']); ?>
                    </div>
                    <input type="text" id="plat_nomor" name="plat_nomor" 
                           value="<?php echo htmlspecialchars($kendaraan['plat_nomor']); ?>" 
                           style="text-transform: uppercase; margin-top: 5px;"
                           required>
                    <small style="color: #666;">Plat nomor harus unik</small>
                </div>
                
                <div class="form-group">
                    <label for="jenis_kendaraan">Jenis Kendaraan</label>
                    <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                        <option value="motor" <?php echo $kendaraan['jenis_kendaraan'] == 'motor' ? 'selected' : ''; ?>>Motor</option>
                        <option value="mobil" <?php echo $kendaraan['jenis_kendaraan'] == 'mobil' ? 'selected' : ''; ?>>Mobil</option>
                        <option value="lainnya" <?php echo $kendaraan['jenis_kendaraan'] == 'lainnya' ? 'selected' : ''; ?>>Lainnya (Bus/Truk)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="warna">Warna</label>
                    <input type="text" id="warna" name="warna" 
                           value="<?php echo htmlspecialchars($kendaraan['warna'] ?? ''); ?>" 
                           placeholder="Kosongkan jika tidak ada">
                </div>
                
                <div class="form-group">
                    <label for="pemilik">Nama Pemilik</label>
                    <input type="text" id="pemilik" name="pemilik" 
                           value="<?php echo htmlspecialchars($kendaraan['pemilik'] ?? ''); ?>" 
                           placeholder="Kosongkan jika tidak ada">
                </div>
                
                <button type="submit" class="btn btn-primary">
                    💾 Update Data Kendaraan
                </button>
            </form>
            
            <a href="kendaraan.php" class="btn btn-secondary btn-back">
                ← Kembali ke Daftar Kendaraan
            </a>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Auto uppercase untuk plat nomor
        document.getElementById('plat_nomor').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
        
        // Auto-focus
        document.getElementById('plat_nomor').focus();
    </script>
</body>
</html>