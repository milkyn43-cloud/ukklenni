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
$user_data = null;

// Ambil ID user dari URL
$id_user = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data user untuk konfirmasi
if ($id_user > 0) {
    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE id_user = $id_user");
    $user_data = mysqli_fetch_assoc($query);
    
    if (!$user_data) {
        $error = "User tidak ditemukan!";
    }
} else {
    $error = "ID user tidak valid!";
}

// Proses hapus jika konfirmasi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $user_data) {
    $id_user = intval($_POST['id_user']);
    $konfirmasi = $_POST['konfirmasi'] ?? '';
    
    if ($konfirmasi === 'YA') {
        // Cek apakah user yang login mencoba menghapus dirinya sendiri
        if ($id_user == $_SESSION['id_user']) {
            $error = "Tidak dapat menghapus akun sendiri!";
        } else {
            // Hapus user dari database
            $query = mysqli_query($conn, "DELETE FROM tb_user WHERE id_user = $id_user");
            
            if ($query) {
                $success = true;
            } else {
                $error = "Gagal menghapus user: " . mysqli_error($conn);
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
    <title>Hapus User</title>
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
        
        .user-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .user-detail {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .user-icon {
            font-size: 40px;
            margin-right: 15px;
            color: #dc3545;
        }
        
        .user-text h3 {
            color: #212529;
            margin-bottom: 5px;
        }
        
        .user-text p {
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
        
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        select:focus {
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
        
        .role-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }
        
        .badge-admin {
            background: #4ecdc4;
        }
        
        .badge-petugas {
            background: #45b7d1;
        }
        
        .badge-owner {
            background: #96ceb4;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🗑️ Hapus User</h1>
            <p>Konfirmasi penghapusan pengguna</p>
        </div>
        
        <div class="content">
            <?php if ($success): ?>
                <div class="success-message">
                    <div class="success-icon">✅</div>
                    <h2>User Berhasil Dihapus!</h2>
                    <p>Data user telah dihapus dari sistem.</p>
                    <a href="user.php" class="btn btn-secondary" style="margin-top: 20px;">
                        ← Kembali ke Daftar User
                    </a>
                </div>
                
            <?php elseif ($error && !$user_data): ?>
                <div class="alert-error">
                    ❌ <?php echo $error; ?>
                </div>
                <a href="user.php" class="btn btn-secondary">
                    ← Kembali ke Daftar User
                </a>
                
            <?php else: ?>
            
            <?php if ($error): ?>
                <div class="alert-error">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="user-info">
                <div class="user-detail">
                    <div class="user-icon">👤</div>
                    <div class="user-text">
                        <h3><?php echo htmlspecialchars($user_data['nama_lengkap']); ?></h3>
                        <p>
                            <span class="id-badge">ID #<?php echo $user_data['id_user']; ?></span>
                            <span class="role-badge badge-<?php echo $user_data['role']; ?>">
                                <?php echo ucfirst($user_data['role']); ?>
                            </span>
                        </p>
                        <p>Username: <?php echo htmlspecialchars($user_data['username']); ?></p>
                        <p>Status: <?php echo $user_data['status_aktif'] == 1 ? 'Aktif' : 'Nonaktif'; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="warning">
                <strong>⚠️ PERHATIAN!</strong>
                <p>Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="id_user" value="<?php echo $user_data['id_user']; ?>">
                
                <div class="form-group">
                    <label for="konfirmasi">Ketik "YA" untuk konfirmasi penghapusan:</label>
                    <input type="text" id="konfirmasi" name="konfirmasi" 
                           placeholder="Ketik YA (huruf besar)" 
                           style="text-transform: uppercase;"
                           required>
                </div>
                
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus user ini?')">
                    🗑️ Hapus User Permanent
                </button>
                
                <a href="user.php" class="btn btn-secondary">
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
            
            return confirm('⚠️ YAKIN menghapus user ini secara PERMANEN?');
        });
        
        // Auto uppercase
        document.getElementById('konfirmasi').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    </script>
</body>
</html>