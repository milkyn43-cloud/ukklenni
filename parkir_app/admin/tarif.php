<?php
session_start();
// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'view'; // view, edit, delete
$id_tarif = isset($_GET['id']) ? intval($_GET['id']) : 0;
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Ambil data tarif untuk edit
$tarif_edit = null;
if (($mode == 'edit' || $mode == 'delete') && $id_tarif > 0) {
    $query = mysqli_query($conn, "SELECT * FROM tb_tarif WHERE id_tarif = $id_tarif");
    $tarif_edit = mysqli_fetch_assoc($query);
}

// Ambil semua data tarif
$query_all = mysqli_query($conn, "SELECT * FROM tb_tarif ORDER BY 
    CASE jenis_kendaraan 
        WHEN 'motor' THEN 1
        WHEN 'mobil' THEN 2
        ELSE 3 
    END");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Tarif Parkir</title>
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
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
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
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .content {
            padding: 30px;
        }
        
        /* STYLE UNTUK TABEL */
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
            padding: 15px;
            border-bottom: 1px solid #eaeaea;
            color: #555;
        }
        
        tr:hover {
            background: #f8f9ff;
        }
        
        .jenis-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            color: white;
        }
        
        .badge-motor {
            background: #17a2b8;
        }
        
        .badge-mobil {
            background: #6f42c1;
        }
        
        .badge-lainnya {
            background: #fd7e14;
        }
        
        .harga {
            font-weight: bold;
            color: #28a745;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        /* STYLE UNTUK FORM */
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
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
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
        
        /* DELETE CONFIRMATION */
        .delete-confirm {
            background: #fff3cd;
            border: 2px solid #ffeaa7;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .delete-icon {
            font-size: 50px;
            color: #dc3545;
            margin-bottom: 15px;
        }
        
        .tarif-info {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 5px solid #007bff;
        }
        
        .tarif-info h3 {
            color: #333;
            margin-bottom: 10px;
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
            <h1>💰 Kelola Tarif Parkir</h1>
            <p>Atur tarif parkir per jenis kendaraan</p>
        </div>
        
        <div class="action-bar">
            <a href="../dashboard.php" class="btn btn-secondary">
                ← Kembali ke Dashboard
            </a>
            
            <?php if ($mode == 'view'): ?>
            <a href="?mode=add" class="btn btn-primary">
                ＋ Tambah Tarif Baru
            </a>
            <?php else: ?>
            <a href="tarif.php" class="btn btn-secondary">
                ← Kembali ke Daftar Tarif
            </a>
            <?php endif; ?>
        </div>
        
        <div class="content">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    ❌ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($mode == 'add' || $mode == 'edit'): ?>
                <!-- FORM TAMBAH/EDIT TARIF -->
                <div class="form-container">
                    <h2><?php echo $mode == 'add' ? '➕ Tambah Tarif Baru' : '✏️ Edit Tarif'; ?></h2>
                    
                    <form method="POST" action="tarif_proses.php">
                        <input type="hidden" name="action" value="<?php echo $mode; ?>">
                        <?php if ($mode == 'edit' && $tarif_edit): ?>
                            <input type="hidden" name="id_tarif" value="<?php echo $tarif_edit['id_tarif']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label for="jenis_kendaraan">Jenis Kendaraan</label>
                            <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                                <option value="">Pilih Jenis Kendaraan</option>
                                <option value="motor" <?php echo ($tarif_edit['jenis_kendaraan'] ?? '') == 'motor' ? 'selected' : ''; ?>>Motor</option>
                                <option value="mobil" <?php echo ($tarif_edit['jenis_kendaraan'] ?? '') == 'mobil' ? 'selected' : ''; ?>>Mobil</option>
                                <option value="lainnya" <?php echo ($tarif_edit['jenis_kendaraan'] ?? '') == 'lainnya' ? 'selected' : ''; ?>>Lainnya (Bus/Truk)</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="tarif_per_jam">Tarif per Jam (Rp)</label>
                            <input type="number" id="tarif_per_jam" name="tarif_per_jam" 
                                   value="<?php echo $tarif_edit['tarif_per_jam'] ?? ''; ?>" 
                                   placeholder="Contoh: 2000" min="0" required>
                            <small style="color: #666;">Masukkan tarif dalam Rupiah per jam</small>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <?php echo $mode == 'add' ? '💾 Simpan Tarif' : '💾 Update Tarif'; ?>
                            </button>
                            <a href="tarif.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
                
            <?php elseif ($mode == 'delete' && $tarif_edit): ?>
                <!-- KONFIRMASI HAPUS -->
                <div class="delete-confirm">
                    <div class="delete-icon">⚠️</div>
                    <h2>Konfirmasi Hapus Tarif</h2>
                    
                    <div class="tarif-info">
                        <h3><?php echo ucfirst($tarif_edit['jenis_kendaraan']); ?></h3>
                        <p>Tarif: <span class="harga">Rp <?php echo number_format($tarif_edit['tarif_per_jam']); ?></span> per jam</p>
                    </div>
                    
                    <p>Apakah Anda yakin ingin menghapus tarif ini?</p>
                    
                    <div style="margin-top: 20px;">
                        <a href="tarif_proses.php?action=delete&id=<?php echo $tarif_edit['id_tarif']; ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Yakin hapus tarif ini?')">
                            🗑️ Ya, Hapus
                        </a>
                        <a href="tarif.php" class="btn btn-secondary">✋ Batal</a>
                    </div>
                </div>
                
            <?php endif; ?>
            
            <?php if ($mode == 'view'): ?>
                <!-- DAFTAR TARIF -->
                <div class="table-container">
                    <?php if (mysqli_num_rows($query_all) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Jenis Kendaraan</th>
                                <th>Tarif per Jam</th>
                                <th width="200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total_tarif = 0;
                            while ($tarif = mysqli_fetch_assoc($query_all)): 
                                $total_tarif += $tarif['tarif_per_jam'];
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <span class="jenis-badge badge-<?php echo $tarif['jenis_kendaraan']; ?>">
                                        <?php echo ucfirst($tarif['jenis_kendaraan']); ?>
                                    </span>
                                </td>
                                <td class="harga">Rp <?php echo number_format($tarif['tarif_per_jam']); ?></td>
                                <td class="actions">
                                    <a href="?mode=edit&id=<?php echo $tarif['id_tarif']; ?>" class="btn btn-warning">
                                        ✏️ Edit
                                    </a>
                                    <a href="?mode=delete&id=<?php echo $tarif['id_tarif']; ?>" class="btn btn-danger">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    
                    <div style="margin-top: 20px; padding: 15px; background: #e8f5e8; border-radius: 8px;">
                        <strong>Info Tarif:</strong> Terdapat <?php echo ($no-1); ?> jenis tarif | 
                        Rata-rata tarif: Rp <?php echo number_format($total_tarif / ($no-1)); ?> per jam
                    </div>
                    
                    <?php else: ?>
                    <div class="no-data">
                        <div style="font-size: 60px;">💰</div>
                        <p>Belum ada data tarif parkir</p>
                        <a href="?mode=add" class="btn btn-primary" style="margin-top: 20px;">
                            ＋ Tambah Tarif Pertama
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="tarif-info">
                    <h3>📝 Panduan Pengaturan Tarif:</h3>
                    <p>1. Motor: Rp 2.000 - 5.000 per jam</p>
                    <p>2. Mobil: Rp 5.000 - 10.000 per jam</p>
                    <p>3. Lainnya (Bus/Truk): Rp 10.000 - 20.000 per jam</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Format input harga
        document.getElementById('tarif_per_jam')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value;
        });
        
        // Auto-focus pada form
        <?php if ($mode == 'add' || $mode == 'edit'): ?>
        document.getElementById('jenis_kendaraan').focus();
        <?php endif; ?>
    </script>
</body>
</html>