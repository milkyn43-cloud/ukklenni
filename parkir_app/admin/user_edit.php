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
$user = null;

// Ambil ID user dari URL
$id_user = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data user yang akan diedit
if ($id_user > 0) {
    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE id_user = $id_user");
    $user = mysqli_fetch_assoc($query);
    
    if (!$user) {
        $error = "User tidak ditemukan!";
    }
} else {
    $error = "ID user tidak valid!";
}

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $user) {
    $id_user = intval($_POST['id_user']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $status = $_POST['status_aktif'];
    
    // Validasi
    if (empty($nama_lengkap) || empty($username)) {
        $error = "Nama dan username harus diisi!";
    } else {
        // Cek username sudah digunakan oleh user lain
        $cek = mysqli_query($conn, "SELECT * FROM tb_user WHERE username='$username' AND id_user != $id_user");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan oleh user lain!";
        } else {
            // Jika password diisi, update password
            if (!empty($password)) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $query = mysqli_query($conn, "UPDATE tb_user SET 
                    nama_lengkap = '$nama_lengkap',
                    username = '$username',
                    password = '$password_hash',
                    role = '$role',
                    status_aktif = '$status'
                    WHERE id_user = $id_user");
            } else {
                // Jika password kosong, jangan update password
                $query = mysqli_query($conn, "UPDATE tb_user SET 
                    nama_lengkap = '$nama_lengkap',
                    username = '$username',
                    role = '$role',
                    status_aktif = '$status'
                    WHERE id_user = $id_user");
            }
            
            if ($query) {
                $success = "User berhasil diupdate!";
                // Refresh data user
                $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE id_user = $id_user");
                $user = mysqli_fetch_assoc($query);
            } else {
                $error = "Gagal mengupdate user: " . mysqli_error($conn);
            }
        }
    }
}

if (!$user && !$error) {
    $error = "Data user tidak ditemukan!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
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
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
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
        
        .user-info {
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
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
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
            background: #4CAF50;
            color: white;
            width: 100%;
            justify-content: center;
        }
        
        .btn-primary:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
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
        
        .password-info {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        .user-id {
            display: inline-block;
            background: #e0e0e0;
            padding: 5px 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Edit User</h1>
            <p>Ubah data pengguna sistem</p>
        </div>
        
        <?php if ($error && !$user): ?>
            <div class="form-container">
                <div class="alert alert-error">
                    ❌ <?php echo $error; ?>
                </div>
                <a href="user.php" class="btn btn-secondary">
                    ← Kembali ke Daftar User
                </a>
            </div>
        <?php else: ?>
        
        <div class="user-info">
            User ID: <span class="user-id">#<?php echo $user['id_user']; ?></span>
            • Terdaftar sebagai <?php echo ucfirst($user['role']); ?>
        </div>
        
        <div class="form-container">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo $success; ?>
                    <br><small>Perubahan telah disimpan ke database.</small>
                </div>
            <?php endif; ?>
            
            <?php if ($error && $user): ?>
                <div class="alert alert-error">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="id_user" value="<?php echo $user['id_user']; ?>">
                
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" 
                           value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" 
                           placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" 
                           value="<?php echo htmlspecialchars($user['username']); ?>" 
                           placeholder="Masukkan username" required>
                    <div class="password-info">Username harus unik</div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Kosongkan jika tidak ingin mengubah password">
                    <div class="password-info">Isi hanya jika ingin mengganti password</div>
                </div>
                
                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="petugas" <?php echo $user['role'] == 'petugas' ? 'selected' : ''; ?>>Petugas</option>
                        <option value="owner" <?php echo $user['role'] == 'owner' ? 'selected' : ''; ?>>Owner</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="status_aktif">Status Akun</label>
                    <select id="status_aktif" name="status_aktif" required>
                        <option value="1" <?php echo $user['status_aktif'] == 1 ? 'selected' : ''; ?>>Aktif</option>
                        <option value="0" <?php echo $user['status_aktif'] == 0 ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    💾 Update Data User
                </button>
            </form>
            
            <a href="user.php" class="btn btn-secondary btn-back">
                ← Kembali ke Daftar User
            </a>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Focus ke field pertama
        document.getElementById('nama_lengkap').focus();
        
        // Cek username real-time
        document.getElementById('username').addEventListener('input', function() {
            var username = this.value;
            var originalUsername = "<?php echo $user['username']; ?>";
            var statusDiv = document.getElementById('username-status');
            
            if (!statusDiv) {
                statusDiv = document.createElement('div');
                statusDiv.id = 'username-status';
                statusDiv.style.marginTop = '5px';
                statusDiv.style.fontSize = '14px';
                this.parentNode.appendChild(statusDiv);
            }
            
            if (username === originalUsername) {
                statusDiv.innerHTML = '✅ Username sama dengan sebelumnya';
                statusDiv.style.color = 'green';
                return;
            }
            
            if (username.length < 3) {
                statusDiv.innerHTML = '';
                return;
            }
            
            // Kirim AJAX request ke server
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'check_username.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.exists) {
                        statusDiv.innerHTML = '❌ Username sudah digunakan!';
                        statusDiv.style.color = 'red';
                    } else {
                        statusDiv.innerHTML = '✅ Username tersedia';
                        statusDiv.style.color = 'green';
                    }
                }
            };
            
            xhr.send('username=' + encodeURIComponent(username));
        });
    </script>
</body>
</html>