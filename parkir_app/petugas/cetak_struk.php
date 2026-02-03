<?php
session_start();
// Cek role petugas atau admin
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'petugas' && $_SESSION['role'] != 'admin')) {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

$id_parkir = isset($_GET['id']) ? intval($_GET['id']) : 0;

// JIKA TIDAK ADA ID, TAMPILKAN LIST TRANSAKSI TERBARU
if ($id_parkir <= 0) {
    // Ambil 10 transaksi terakhir yang sudah keluar
    $query = mysqli_query($conn, "
        SELECT t.id_parkir, t.waktu_keluar, t.biaya_total, 
               k.plat_nomor, u.nama_lengkap as petugas
        FROM tb_transaksi t
        JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
        JOIN tb_user u ON t.id_user = u.id_user
        WHERE t.status = 'keluar'
        ORDER BY t.waktu_keluar DESC
        LIMIT 10
    ");
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Pilih Struk</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial; }
            body { background: #f5f7fa; padding: 20px; }
            .container { max-width: 800px; margin: 0 auto; background: white; border-radius: 10px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
            h1 { color: #333; margin-bottom: 20px; text-align: center; }
            .info-box { background: #e7f3ff; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
            th { background: #f8f9fa; font-weight: bold; }
            .btn { padding: 8px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; display: inline-block; }
            .btn-small { padding: 5px 10px; font-size: 12px; }
            .btn-back { background: #6c757d; }
            .no-data { text-align: center; padding: 30px; color: #666; }
            .search-box { margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; }
            input { padding: 8px; width: 200px; margin-right: 10px; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>🖨️ CETAK STRUK PARKIR</h1>
            
            <div class="info-box">
                <strong>📌 Cara Cetak Struk:</strong>
                <ol style="margin-top: 10px; margin-left: 20px;">
                    <li>Pilih transaksi dari list di bawah</li>
                    <li>Klik tombol "Cetak" di kolom Aksi</li>
                    <li>Struk akan otomatis tercetak</li>
                </ol>
            </div>
            
            <div class="search-box">
                <form method="GET" action="">
                    <input type="text" name="search" placeholder="Cari plat nomor..." value="<?php echo $_GET['search'] ?? ''; ?>">
                    <button type="submit" style="padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 5px;">🔍 Cari</button>
                    <a href="cetak_struk.php" style="margin-left: 10px; color: #666;">Reset</a>
                </form>
            </div>
            
            <?php if(mysqli_num_rows($query) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Plat Nomor</th>
                        <th>Tanggal Keluar</th>
                        <th>Biaya</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong>#<?php echo str_pad($row['id_parkir'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                        <td style="font-weight: bold;"><?php echo $row['plat_nomor']; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['waktu_keluar'])); ?></td>
                        <td style="color: #28a745; font-weight: bold;">Rp <?php echo number_format($row['biaya_total']); ?></td>
                        <td><?php echo $row['petugas']; ?></td>
                        <td>
                            <a href="cetak_struk.php?id=<?php echo $row['id_parkir']; ?>" class="btn btn-small" target="_blank">
                                🖨️ Cetak
                            </a>
                            <a href="cetak_struk.php?id=<?php echo $row['id_parkir']; ?>&preview=1" class="btn btn-small" style="background: #17a2b8;">
                                👁️ Preview
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">
                <h3>📭 Tidak ada transaksi</h3>
                <p>Belum ada transaksi parkir keluar yang bisa dicetak.</p>
            </div>
            <?php endif; ?>
            
            <div style="margin-top: 30px; text-align: center;">
                <a href="transaksi_keluar.php" class="btn btn-back">← Kembali ke Transaksi Keluar</a>
                <a href="../dashboard.php" class="btn btn-back">🏠 Dashboard</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// JIKA ADA ID, LANJUT KE CETAK STRUK BIASA
$query = mysqli_query($conn, "
    SELECT t.*, k.plat_nomor, k.jenis_kendaraan, 
           a.nama_area, u.nama_lengkap as petugas, r.tarif_per_jam
    FROM tb_transaksi t
    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
    JOIN tb_area_parkir a ON t.id_area = a.id_area
    JOIN tb_user u ON t.id_user = u.id_user
    JOIN tb_tarif r ON t.id_tarif = r.id_tarif
    WHERE t.id_parkir = $id_parkir
");

if (mysqli_num_rows($query) == 0) {
    die("❌ ERROR: Transaksi tidak ditemukan di database!");
}

$transaksi = mysqli_fetch_assoc($query);

// Pastikan transaksi sudah keluar
if ($transaksi['status'] != 'keluar') {
    die("❌ ERROR: Transaksi belum diproses keluar! Status masih: " . $transaksi['status']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Parkir</title>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body * {
                visibility: hidden;
            }
            .struk, .struk * {
                visibility: visible;
            }
            .struk {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            @page {
                size: 80mm auto;
                margin: 0;
            }
            body {
                margin: 0;
                padding: 0;
            }
        }
        
        body {
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 20px;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .struk {
            width: 280px;
            background: white;
            padding: 15px;
            border-radius: 0;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #000;
        }
        
        .logo {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .alamat {
            font-size: 10px;
            color: #666;
            margin-bottom: 3px;
            line-height: 1.2;
        }
        
        .timestamp {
            font-size: 10px;
            color: #999;
            text-align: center;
            margin-bottom: 10px;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            padding-bottom: 3px;
            border-bottom: 1px dashed #ddd;
            font-size: 12px;
        }
        
        .label {
            font-weight: bold;
        }
        
        .value {
            text-align: right;
        }
        
        .parkir-id {
            background: #000;
            color: white;
            padding: 1px 5px;
            border-radius: 2px;
            font-family: monospace;
            font-size: 11px;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        
        .total {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
            padding: 8px;
            background: #f0f0f0;
            border-radius: 3px;
        }
        
        .barcode {
            text-align: center;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
            font-size: 20px;
            letter-spacing: 2px;
            padding: 5px;
            border: 1px dashed #ccc;
        }
        
        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
            color: #666;
            line-height: 1.2;
        }
        
        .thank-you {
            text-align: center;
            font-size: 12px;
            margin-top: 10px;
            padding-top: 5px;
            border-top: 1px dashed #ddd;
        }
        
        .button-container {
            text-align: center;
            margin-top: 20px;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-weight: bold;
            margin: 0 5px;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-print {
            background: #28a745;
            color: white;
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
        }
        
        .struk-small {
            font-size: 11px;
        }
    </style>
    
    <script>
        // Auto print saat halaman dimuat (hanya jika bukan preview)
        <?php if(!isset($_GET['preview'])): ?>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
        <?php endif; ?>
    </script>
</head>
<body>
    <div class="struk">
        <div class="header">
            <div class="logo">PARKIR MAJU JAYA</div>
            <div class="alamat">Jl. Contoh No. 123, Jakarta</div>
            <div class="alamat">Telp: (021) 123-4567</div>
            <div class="timestamp">
                <?php echo date('d/m/Y H:i:s'); ?>
            </div>
        </div>
        
        <div class="info-item">
            <span class="label">ID:</span>
            <span class="value parkir-id">#<?php echo str_pad($transaksi['id_parkir'], 6, '0', STR_PAD_LEFT); ?></span>
        </div>
        
        <div class="divider"></div>
        
        <div class="info-item">
            <span class="label">Plat:</span>
            <span class="value"><strong><?php echo strtoupper($transaksi['plat_nomor']); ?></strong></span>
        </div>
        
        <div class="info-item">
            <span class="label">Jenis:</span>
            <span class="value"><?php echo ucfirst($transaksi['jenis_kendaraan']); ?></span>
        </div>
        
        <div class="info-item">
            <span class="label">Area:</span>
            <span class="value"><?php echo $transaksi['nama_area']; ?></span>
        </div>
        
        <div class="divider"></div>
        
        <div class="info-item">
            <span class="label">Masuk:</span>
            <span class="value"><?php echo date('H:i', strtotime($transaksi['waktu_masuk'])); ?></span>
        </div>
        
        <div class="info-item">
            <span class="label">Keluar:</span>
            <span class="value"><?php echo date('H:i', strtotime($transaksi['waktu_keluar'])); ?></span>
        </div>
        
        <div class="info-item">
            <span class="label">Durasi:</span>
            <span class="value"><?php echo $transaksi['durasi_jam']; ?> jam</span>
        </div>
        
        <div class="divider"></div>
        
        <div class="info-item">
            <span class="label">Tarif/Jam:</span>
            <span class="value">Rp <?php echo number_format($transaksi['tarif_per_jam']); ?></span>
        </div>
        
        <div class="info-item">
            <span class="label">Subtotal:</span>
            <span class="value">Rp <?php echo number_format($transaksi['tarif_per_jam'] * $transaksi['durasi_jam']); ?></span>
        </div>
        
        <div class="total">
            TOTAL: Rp <?php echo number_format($transaksi['biaya_total']); ?>
        </div>
        
        <div class="divider"></div>
        
        <div class="barcode">
            *<?php echo str_pad($transaksi['id_parkir'], 6, '0', STR_PAD_LEFT); ?>*
        </div>
        
        <div class="info-item">
            <span class="label">Petugas:</span>
            <span class="value"><?php echo $transaksi['petugas']; ?></span>
        </div>
        
        <div class="footer struk-small">
            <div>Terima kasih atas kunjungan Anda</div>
            <div>Struk ini sebagai bukti pembayaran</div>
            <div>Simpan baik-baik struk ini</div>
        </div>
        
        <div class="thank-you">
            SELAMAT JALAN 🚗
        </div>
    </div>
    
    <div class="button-container no-print">
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Ulang</button>
        <a href="cetak_struk.php" class="btn btn-back">📋 List Struk</a>
        <a href="transaksi_keluar.php" class="btn btn-back">← Transaksi Keluar</a>
    </div>
</body>
</html>