<?php
session_start();
// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

$success = false;
$error = '';
$kendaraan_data = null;

// Ambil ID kendaraan dari URL
$id_kendaraan = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data kendaraan untuk konfirmasi
if ($id_kendaraan > 0) {
    $query = mysqli_query($conn, "SELECT * FROM tb_kendaraan WHERE id_kendaraan = $id_kendaraan");
    $kendaraan_data = mysqli_fetch_assoc($query);
    
    if (!$kendaraan_data) {
        $error = "Kendaraan tidak ditemukan!";
    }
} else {
    $error = "ID kendaraan tidak valid!";
}

// Proses hapus jika konfirmasi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $kendaraan_data) {
    $id_kendaraan = intval($_POST['id_kendaraan']);
    $konfirmasi = $_POST['konfirmasi'] ?? '';
    
    if ($konfirmasi === 'YA') {
        // Cek apakah kendaraan masih punya transaksi aktif
        $cek_transaksi = mysqli_query($conn, "SELECT * FROM tb_transaksi WHERE id_kendaraan = $id_kendaraan AND status = 'masuk'");
        $transaksi_aktif = mysqli_num_rows($cek_transaksi);
        
        if ($transaksi_aktif > 0) {
            $error = "Tidak dapat menghapus! Kendaraan ini masih dalam status parkir masuk.";
        } else {
            // Hapus kendaraan dari database
            $query = mysqli_query($conn, "DELETE FROM tb_kendaraan WHERE id_kendaraan = $id_kendaraan");
            
            if ($query) {
                $success = true;
            } else {
                $error = "Gagal menghapus kendaraan: " . mysqli_error($conn);
            }
        }
    } else {
        $error = "Penghapusan dibatalkan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hapus Kendaraan</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .content {
            padding: 30px;
        }
        
        .kendaraan-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .kendaraan-detail {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .kendaraan-icon {
            font-size: 40px;
            margin-right: 15px;
            color: #dc3545;
        }
        
        .kendaraan-text h3 {
            color: #212529;
            margin-bottom: 5px;
        }
        
        .kendaraan-text p {
            color: #666;
            font-size: 14px;
        }
        
        .warning {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #dc3545;
        }
        
        .warning strong {
            display: block;
            margin-bottom: 5px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 10px;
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
            text-align: center;
            font-weight: bold;
            letter-spacing: 2px;
        }
        
        input:focus {
            border-color: #dc3545;
            outline: none;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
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
            width: 100%;
            justify-content: center;
            margin-bottom: 15px;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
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
        
        .success-message {
            text-align: center;
            padding: 40px 30px;
        }
        
        .success-icon {
            font-size: 60px;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .id-badge {
            display: inline-block;
            background: #e0e0e0;
            padding: 5px 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .jenis-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🗑️ Hapus Kendaraan</h1>
            <p>Konfirmasi penghapusan data kendaraan</p>
        </div>
        
        <div class="content">
            <?php if ($success): ?>
                <div class="success-message">
                    <div class="success-icon">✅</div>
                    <h2>Kendaraan Berhasil Dihapus!</h2>
                    <p>Data kendaraan telah dihapus dari sistem.</p>
                    <a href="kendaraan.php" class="btn btn-secondary" style="margin-top: 20px;">
                        ← Kembali ke Daftar Kendaraan
                    </a>
                </div>
                
            <?php elseif ($error && !$kendaraan_data): ?>
                <div class="alert-error">
                    ❌ <?php echo $error; ?>
                </div>
                <a href="kendaraan.php" class="btn btn-secondary">
                    ← Kembali ke Daftar Kendaraan
                </a>
                
            <?php else: ?>
            
            <?php if ($error): ?>
                <div class="alert-error">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="kendaraan-info">
                <div class="kendaraan-detail">
                    <div class="kendaraan-icon">
                        <?php 
                        $icon = $kendaraan_data['jenis_kendaraan'] == 'motor' ? '🏍️' : 
                               ($kendaraan_data['jenis_kendaraan'] == 'mobil' ? '🚗' : '🚌');
                        echo $icon;
                        ?>
                    </div>
                    <div class="kendaraan-text">
                        <h3><?php echo htmlspecialchars($kendaraan_data['plat_nomor']); ?></h3>
                        <p>
                            <span class="id-badge">ID #<?php echo $kendaraan_data['id_kendaraan']; ?></span>
                            <span class="jenis-badge badge-<?php echo $kendaraan_data['jenis_kendaraan']; ?>">
                                <?php echo ucfirst($kendaraan_data['jenis_kendaraan']); ?>
                            </span>
                        </p>
                        <?php if ($kendaraan_data['warna']): ?>
                        <p>Warna: <?php echo htmlspecialchars($kendaraan_data['warna']); ?></p>
                        <?php endif; ?>
                        <?php if ($kendaraan_data['pemilik']): ?>
                        <p>Pemilik: <?php echo htmlspecialchars($kendaraan_data['pemilik']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="warning">
                <strong>⚠️ PERHATIAN!</strong>
                <p>Apakah Anda yakin ingin menghapus kendaraan ini? Tindakan ini tidak dapat dibatalkan.</p>
                <p><strong>Data transaksi yang terkait akan tetap ada</strong>, hanya data kendaraan yang dihapus.</p>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="id_kendaraan" value="<?php echo $kendaraan_data['id_kendaraan']; ?>">
                
                <div class="form-group">
                    <label for="konfirmasi">Ketik "YA" untuk konfirmasi penghapusan:</label>
                    <input type="text" id="konfirmasi" name="konfirmasi" 
                           placeholder="Ketik YA (huruf besar)" 
                           style="text-transform: uppercase;"
                           required>
                </div>
                
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus kendaraan ini?')">
                    🗑️ Hapus Kendaraan Permanent
                </button>
                
                <a href="kendaraan.php" class="btn btn-secondary">
                    ✋ Batalkan
                </a>
            </form>
            
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Validasi konfirmasi
        document.querySelector('form').addEventListener('submit', function(e) {
            var konfirmasi = document.getElementById('konfirmasi').value;
            
            if (konfirmasi !== 'YA') {
                e.preventDefault();
                alert('Harap ketik "YA" untuk mengkonfirmasi penghapusan!');
                document.getElementById('konfirmasi').focus();
                return false;
            }
            
            return confirm('⚠️ YAKIN menghapus kendaraan ini secara PERMANEN?');
        });
        
        // Auto uppercase
        document.getElementById('konfirmasi').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    </script>
</body>
</html>