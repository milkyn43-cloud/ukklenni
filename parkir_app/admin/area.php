<?php
session_start();
// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'view';
$id_area = isset($_GET['id']) ? intval($_GET['id']) : 0;
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Ambil data area untuk edit
$area_edit = null;
if (($mode == 'edit' || $mode == 'delete') && $id_area > 0) {
    $query = mysqli_query($conn, "SELECT * FROM tb_area_parkir WHERE id_area = $id_area");
    $area_edit = mysqli_fetch_assoc($query);
}

// Ambil semua data area
$query_all = mysqli_query($conn, "SELECT * FROM tb_area_parkir ORDER BY nama_area");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Area Parkir</title>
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
            background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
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
            background: #20c997;
            color: white;
        }
        
        .btn-primary:hover {
            background: #17a2b8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(32, 201, 151, 0.3);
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
        
        .area-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            background: #6f42c1;
        }
        
        .capacity-bar {
            height: 10px;
            background: #e9ecef;
            border-radius: 5px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .capacity-fill {
            height: 100%;
            border-radius: 5px;
            transition: width 0.3s;
        }
        
        .capacity-low {
            background: #28a745;
        }
        
        .capacity-medium {
            background: #ffc107;
        }
        
        .capacity-high {
            background: #dc3545;
        }
        
        .capacity-text {
            font-size: 12px;
            color: #666;
            margin-top: 3px;
        }
        
        .status-available {
            color: #28a745;
            font-weight: 600;
        }
        
        .status-full {
            color: #dc3545;
            font-weight: 600;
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
            border-color: #20c997;
            outline: none;
            box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.1);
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
        
        .area-info {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 5px solid #20c997;
        }
        
        .area-info h3 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .no-data {
            text-align: center;
            padding: 50px;
            color: #6c757d;
            font-size: 18px;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            border-top: 4px solid #20c997;
        }
        
        .stat-icon {
            font-size: 30px;
            margin-bottom: 10px;
            color: #20c997;
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🅿️ Kelola Area Parkir</h1>
            <p>Atur area dan kapasitas parkir kendaraan</p>
        </div>
        
        <div class="action-bar">
            <a href="../dashboard.php" class="btn btn-secondary">
                ← Kembali ke Dashboard
            </a>
            
            <?php if ($mode == 'view'): ?>
            <a href="?mode=add" class="btn btn-primary">
                ＋ Tambah Area Baru
            </a>
            <?php else: ?>
            <a href="area.php" class="btn btn-secondary">
                ← Kembali ke Daftar Area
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
            
            <?php if ($mode == 'view'): ?>
                <!-- STATISTIK -->
                <?php
                $total_area = 0;
                $total_kapasitas = 0;
                $total_terisi = 0;
                $data_areas = [];
                
                $query_stats = mysqli_query($conn, "SELECT * FROM tb_area_parkir");
                while ($area = mysqli_fetch_assoc($query_stats)) {
                    $total_area++;
                    $total_kapasitas += $area['kapasitas'];
                    $total_terisi += $area['terisi'];
                    $data_areas[] = $area;
                }
                $total_kosong = $total_kapasitas - $total_terisi;
                $persen_terisi = $total_kapasitas > 0 ? round(($total_terisi / $total_kapasitas) * 100) : 0;
                ?>
                
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-icon">🅿️</div>
                        <div class="stat-number"><?php echo $total_area; ?></div>
                        <div class="stat-label">Total Area</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">🚗</div>
                        <div class="stat-number"><?php echo $total_kapasitas; ?></div>
                        <div class="stat-label">Kapasitas Total</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">✅</div>
                        <div class="stat-number"><?php echo $total_terisi; ?></div>
                        <div class="stat-label">Terisi</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">🆓</div>
                        <div class="stat-number"><?php echo $total_kosong; ?></div>
                        <div class="stat-label">Tersedia</div>
                    </div>
                </div>
                
                <!-- PROGRESS BAR KESELURUHAN -->
                <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <span>Kapasitas Parkir: <strong><?php echo $persen_terisi; ?>% terisi</strong></span>
                        <span><?php echo $total_terisi; ?>/<?php echo $total_kapasitas; ?> slot</span>
                    </div>
                    <div class="capacity-bar">
                        <div class="capacity-fill <?php 
                            echo $persen_terisi < 50 ? 'capacity-low' : 
                                 ($persen_terisi < 80 ? 'capacity-medium' : 'capacity-high'); 
                        ?>" style="width: <?php echo $persen_terisi; ?>%"></div>
                    </div>
                </div>
                
            <?php endif; ?>
            
            <?php if ($mode == 'add' || $mode == 'edit'): ?>
                <!-- FORM TAMBAH/EDIT AREA -->
                <div class="form-container">
                    <h2><?php echo $mode == 'add' ? '➕ Tambah Area Parkir Baru' : '✏️ Edit Area Parkir'; ?></h2>
                    
                    <form method="POST" action="area_proses.php">
                        <input type="hidden" name="action" value="<?php echo $mode; ?>">
                        <?php if ($mode == 'edit' && $area_edit): ?>
                            <input type="hidden" name="id_area" value="<?php echo $area_edit['id_area']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label for="nama_area">Nama Area</label>
                            <input type="text" id="nama_area" name="nama_area" 
                                   value="<?php echo htmlspecialchars($area_edit['nama_area'] ?? ''); ?>" 
                                   placeholder="Contoh: Area A, Basement, Lantai 1" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="kapasitas">Kapasitas (jumlah kendaraan)</label>
                            <input type="number" id="kapasitas" name="kapasitas" 
                                   value="<?php echo $area_edit['kapasitas'] ?? ''; ?>" 
                                   placeholder="Contoh: 50" min="1" required>
                            <small style="color: #666;">Maksimal kendaraan yang dapat ditampung</small>
                        </div>
                        
                        <?php if ($mode == 'edit' && $area_edit): ?>
                        <div class="form-group">
                            <label>Status Saat Ini</label>
                            <div style="background: #e9ecef; padding: 12px; border-radius: 8px;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                    <span>Terisi: <strong><?php echo $area_edit['terisi']; ?></strong> kendaraan</span>
                                    <span>Kosong: <strong><?php echo $area_edit['kapasitas'] - $area_edit['terisi']; ?></strong> slot</span>
                                </div>
                                <div class="capacity-bar">
                                    <?php
                                    $persen = $area_edit['kapasitas'] > 0 ? round(($area_edit['terisi'] / $area_edit['kapasitas']) * 100) : 0;
                                    $color_class = $persen < 50 ? 'capacity-low' : ($persen < 80 ? 'capacity-medium' : 'capacity-high');
                                    ?>
                                    <div class="capacity-fill <?php echo $color_class; ?>" style="width: <?php echo $persen; ?>%"></div>
                                </div>
                                <div class="capacity-text">
                                    <?php echo $area_edit['terisi']; ?>/<?php echo $area_edit['kapasitas']; ?> (<?php echo $persen; ?>%)
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <?php echo $mode == 'add' ? '💾 Simpan Area' : '💾 Update Area'; ?>
                            </button>
                            <a href="area.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
                
            <?php elseif ($mode == 'delete' && $area_edit): ?>
                <!-- KONFIRMASI HAPUS -->
                <div class="delete-confirm">
                    <div class="delete-icon">⚠️</div>
                    <h2>Konfirmasi Hapus Area Parkir</h2>
                    
                    <div class="area-info">
                        <h3><?php echo htmlspecialchars($area_edit['nama_area']); ?></h3>
                        <p>Kapasitas: <strong><?php echo $area_edit['kapasitas']; ?></strong> kendaraan</p>
                        <p>Terisi: <strong><?php echo $area_edit['terisi']; ?></strong> kendaraan</p>
                        <p>Tersisa: <strong><?php echo $area_edit['kapasitas'] - $area_edit['terisi']; ?></strong> slot</p>
                        
                        <?php if ($area_edit['terisi'] > 0): ?>
                        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-top: 10px;">
                            ⚠️ PERINGATAN: Area ini masih memiliki <?php echo $area_edit['terisi']; ?> kendaraan terparkir!
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <p>Apakah Anda yakin ingin menghapus area ini?</p>
                    
                    <div style="margin-top: 20px;">
                        <a href="area_proses.php?action=delete&id=<?php echo $area_edit['id_area']; ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Yakin hapus area ini? <?php echo $area_edit['terisi'] > 0 ? "\\n\\nPERINGATAN: Masih ada kendaraan terparkir!" : ""; ?>')">
                            🗑️ Ya, Hapus
                        </a>
                        <a href="area.php" class="btn btn-secondary">✋ Batal</a>
                    </div>
                </div>
                
            <?php endif; ?>
            
            <?php if ($mode == 'view'): ?>
                <!-- DAFTAR AREA -->
                <div class="table-container">
                    <?php if (count($data_areas) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Area</th>
                                <th>Kapasitas</th>
                                <th>Terisi</th>
                                <th>Tersisa</th>
                                <th>Status</th>
                                <th width="200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data_areas as $index => $area): 
                                $sisa = $area['kapasitas'] - $area['terisi'];
                                $persen = $area['kapasitas'] > 0 ? round(($area['terisi'] / $area['kapasitas']) * 100) : 0;
                                $status_class = $sisa > 0 ? 'status-available' : 'status-full';
                                $status_text = $sisa > 0 ? 'Tersedia' : 'Penuh';
                                $color_class = $persen < 50 ? 'capacity-low' : ($persen < 80 ? 'capacity-medium' : 'capacity-high');
                            ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td>
                                    <span class="area-badge"><?php echo htmlspecialchars($area['nama_area']); ?></span>
                                </td>
                                <td><?php echo $area['kapasitas']; ?></td>
                                <td><?php echo $area['terisi']; ?></td>
                                <td><strong><?php echo $sisa; ?></strong></td>
                                <td class="<?php echo $status_class; ?>"><?php echo $status_text; ?></td>
                                <td class="actions">
                                    <a href="?mode=edit&id=<?php echo $area['id_area']; ?>" class="btn btn-warning">
                                        ✏️ Edit
                                    </a>
                                    <a href="?mode=delete&id=<?php echo $area['id_area']; ?>" class="btn btn-danger">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="7" style="padding-top: 5px; padding-bottom: 15px;">
                                    <div class="capacity-bar">
                                        <div class="capacity-fill <?php echo $color_class; ?>" style="width: <?php echo $persen; ?>%"></div>
                                    </div>
                                    <div class="capacity-text">
                                        <?php echo $area['terisi']; ?>/<?php echo $area['kapasitas']; ?> kendaraan (<?php echo $persen; ?>% terisi)
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <?php else: ?>
                    <div class="no-data">
                        <div style="font-size: 60px;">🅿️</div>
                        <p>Belum ada area parkir yang dibuat</p>
                        <a href="?mode=add" class="btn btn-primary" style="margin-top: 20px;">
                            ＋ Tambah Area Pertama
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="area-info">
                    <h3>📝 Panduan Pengelolaan Area:</h3>
                    <p>1. Setiap area memiliki kapasitas maksimal kendaraan</p>
                    <p>2. Sistem akan otomatis menghitung slot tersedia</p>
                    <p>3. Area yang penuh akan ditandai merah</p>
                    <p>4. Tidak disarankan menghapus area yang masih ada kendaraan terparkir</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Format input kapasitas
        document.getElementById('kapasitas')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value < 1) value = 1;
            e.target.value = value;
        });
        
        // Auto-focus pada form
        <?php if ($mode == 'add' || $mode == 'edit'): ?>
        document.getElementById('nama_area').focus();
        <?php endif; ?>
    </script>
</body>
</html>