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

// Proses form tambah kendaraan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plat_nomor = strtoupper(mysqli_real_escape_string($conn, $_POST['plat_nomor']));
    $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
    $warna = mysqli_real_escape_string($conn, $_POST['warna']);
    $pemilik = mysqli_real_escape_string($conn, $_POST['pemilik']);
    $id_user = $_SESSION['id_user'];
    
    // Validasi
    if (empty($plat_nomor) || empty($jenis_kendaraan)) {
        $error = "Plat nomor dan jenis kendaraan harus diisi!";
    } else {
        // Cek apakah plat nomor sudah ada
        $cek = mysqli_query($conn, "SELECT * FROM tb_kendaraan WHERE plat_nomor = '$plat_nomor'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Plat nomor $plat_nomor sudah terdaftar!";
        } else {
            // Insert ke database
            $query = mysqli_query($conn, "INSERT INTO tb_kendaraan 
                (plat_nomor, jenis_kendaraan, warna, pemilik, id_user) 
                VALUES ('$plat_nomor', '$jenis_kendaraan', '$warna', '$pemilik', $id_user)");
            
            if ($query) {
                $success = "Kendaraan berhasil ditambahkan!";
                // Reset form
                $_POST = array();
            } else {
                $error = "Gagal menambahkan kendaraan: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kendaraan</title>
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
            border-color: #17a2b8;
            outline: none;
            box-shadow: 0 0 0 3px rgba(23, 162, 184, 0.1);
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
            background: #17a2b8;
            color: white;
            width: 100%;
            justify-content: center;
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
        
        .form-info {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>➕ Tambah Kendaraan Manual</h1>
            <p>Tambahkan data kendaraan ke sistem</p>
        </div>
        
        <div class="form-container">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo $success; ?>
                    <br><small>Kendaraan telah ditambahkan ke database.</small>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="plat_nomor">Plat Nomor</label>
                    <input type="text" id="plat_nomor" name="plat_nomor" 
                           value="<?php echo $_POST['plat_nomor'] ?? ''; ?>" 
                           placeholder="Contoh: B 1234 XYZ" 
                           style="text-transform: uppercase;"
                           required>
                    <div class="form-info">Plat akan otomatis diubah menjadi huruf besar</div>
                </div>
                
                <div class="form-group">
                    <label for="jenis_kendaraan">Jenis Kendaraan</label>
                    <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                        <option value="">Pilih Jenis</option>
                        <option value="motor" <?php echo ($_POST['jenis_kendaraan'] ?? '') == 'motor' ? 'selected' : ''; ?>>Motor</option>
                        <option value="mobil" <?php echo ($_POST['jenis_kendaraan'] ?? '') == 'mobil' ? 'selected' : ''; ?>>Mobil</option>
                        <option value="lainnya" <?php echo ($_POST['jenis_kendaraan'] ?? '') == 'lainnya' ? 'selected' : ''; ?>>Lainnya (Bus/Truk)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="warna">Warna (Opsional)</label>
                    <input type="text" id="warna" name="warna" 
                           value="<?php echo $_POST['warna'] ?? ''; ?>" 
                           placeholder="Contoh: Hitam, Merah, Putih">
                </div>
                
                <div class="form-group">
                    <label for="pemilik">Nama Pemilik (Opsional)</label>
                    <input type="text" id="pemilik" name="pemilik" 
                           value="<?php echo $_POST['pemilik'] ?? ''; ?>" 
                           placeholder="Contoh: Budi Santoso">
                </div>
                
                <button type="submit" class="btn btn-primary">
                    💾 Simpan Kendaraan
                </button>
            </form>
            
            <a href="kendaraan.php" class="btn btn-secondary btn-back">
                ← Kembali ke Daftar Kendaraan
            </a>
        </div>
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