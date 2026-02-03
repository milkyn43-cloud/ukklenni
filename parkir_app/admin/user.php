<?php
session_start();
// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola User</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: #4CAF50;
            color: white;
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
        
        .btn-edit {
            background: #ffc107;
            color: #212529;
            padding: 6px 12px;
            font-size: 14px;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            font-size: 14px;
        }
        
        .table-container {
            padding: 30px;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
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
            padding: 15px;
            border-bottom: 1px solid #eaeaea;
            color: #555;
        }
        
        tr:hover {
            background: #f8f9ff;
        }
        
        .role-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-admin {
            background: #4ecdc4;
            color: white;
        }
        
        .badge-petugas {
            background: #45b7d1;
            color: white;
        }
        
        .badge-owner {
            background: #96ceb4;
            color: white;
        }
        
        .status-active {
            color: #28a745;
            font-weight: 600;
        }
        
        .status-inactive {
            color: #dc3545;
            font-weight: 600;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Kelola Pengguna</h1>
            <p>Kelola data pengguna sistem parkir</p>
        </div>
        
        <div class="action-bar">
            <a href="../dashboard.php" class="btn btn-secondary">
                ← Kembali
            </a>
            <a href="user_tambah.php" class="btn btn-primary">
                ＋ Tambah User Baru
            </a>
        </div>
        
        <div class="table-container">
            <?php
            // Query untuk mengambil data user
            $query = mysqli_query($conn, "SELECT * FROM tb_user ORDER BY id_user DESC");
            $jumlah_user = mysqli_num_rows($query);
            
            if ($jumlah_user > 0):
            ?>
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($user = mysqli_fetch_assoc($query)):
                        $status_class = $user['status_aktif'] == 1 ? 'status-active' : 'status-inactive';
                        $status_text = $user['status_aktif'] == 1 ? 'Aktif' : 'Nonaktif';
                        $role_class = 'badge-' . $user['role'];
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($user['nama_lengkap']); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td>
                            <span class="role-badge <?php echo $role_class; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td class="<?php echo $status_class; ?>"><?php echo $status_text; ?></td>
                        <td class="actions">
                            <a href="user_edit.php?id=<?php echo $user['id_user']; ?>" class="btn btn-edit">
                                ✏️ Edit
                            </a>
                            <a href="user_hapus.php?id=<?php echo $user['id_user']; ?>" 
                               class="btn btn-delete"
                               onclick="return confirm('Hapus user <?php echo htmlspecialchars($user['nama_lengkap']); ?>?')">
                                🗑️ Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <div style="margin-top: 20px; color: #666; font-size: 14px;">
                Total: <strong><?php echo $jumlah_user; ?></strong> pengguna terdaftar
            </div>
            
            <?php else: ?>
            <div class="no-data">
                <div style="font-size: 60px;">👥</div>
                <p>Belum ada data pengguna</p>
                <a href="user_tambah.php" class="btn btn-primary" style="margin-top: 20px;">
                    ＋ Tambah User Pertama
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Konfirmasi sebelum hapus
        function confirmDelete(nama) {
            return confirm(`Apakah Anda yakin ingin menghapus user "${nama}"?`);
        }
    </script>
</body>
</html>