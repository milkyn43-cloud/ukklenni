<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

// AMBIL FILTER TANGGAL
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-d');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

// QUERY DATA
$query = mysqli_query($conn, "
    SELECT 
        t.id_parkir,
        t.waktu_masuk,
        t.waktu_keluar,
        t.durasi_jam,
        t.biaya_total,
        t.status,
        k.plat_nomor,
        k.jenis_kendaraan,
        a.nama_area as area_parkir,
        u.nama_lengkap as petugas
    FROM tb_transaksi t
    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
    JOIN tb_area_parkir a ON t.id_area = a.id_area
    JOIN tb_user u ON t.id_user = u.id_user
    WHERE DATE(t.waktu_keluar) BETWEEN '$tgl_awal' AND '$tgl_akhir'
    AND t.status = 'keluar'
    ORDER BY t.waktu_keluar DESC
");

// HEADER UNTUK EXCEL
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"laporan_parkir_$tgl_awal-$tgl_akhir.xls\"");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
    <table border="1">
        <tr style="background: #4CAF50; color: white; font-weight: bold;">
            <th colspan="10" style="text-align: center; font-size: 16px; padding: 15px;">
                LAPORAN TRANSAKSI PARKIR<br>
                Periode: <?php echo date('d/m/Y', strtotime($tgl_awal)); ?> - <?php echo date('d/m/Y', strtotime($tgl_akhir)); ?><br>
                Dicetak: <?php echo date('d/m/Y H:i:s'); ?>
            </th>
        </tr>
        <tr style="background: #f2f2f2; font-weight: bold;">
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>Plat Nomor</th>
            <th>Jenis Kendaraan</th>
            <th>Area Parkir</th>
            <th>Waktu Masuk</th>
            <th>Waktu Keluar</th>
            <th>Durasi (Jam)</th>
            <th>Biaya Total</th>
            <th>Petugas</th>
        </tr>
        
        <?php 
        $no = 1;
        $total_biaya = 0;
        while($row = mysqli_fetch_assoc($query)): 
            $total_biaya += $row['biaya_total'];
        ?>
        <tr>
            <td style="text-align: center;"><?php echo $no++; ?></td>
            <td style="text-align: center;"><?php echo $row['id_parkir']; ?></td>
            <td><?php echo date('d/m/Y', strtotime($row['waktu_keluar'])); ?></td>
            <td style="font-weight: bold;"><?php echo $row['plat_nomor']; ?></td>
            <td><?php echo $row['jenis_kendaraan']; ?></td>
            <td><?php echo $row['area_parkir']; ?></td>
            <td><?php echo date('H:i', strtotime($row['waktu_masuk'])); ?></td>
            <td><?php echo date('H:i', strtotime($row['waktu_keluar'])); ?></td>
            <td style="text-align: center;"><?php echo $row['durasi_jam']; ?></td>
            <td style="text-align: right;">Rp <?php echo number_format($row['biaya_total']); ?></td>
            <td><?php echo $row['petugas']; ?></td>
        </tr>
        <?php endwhile; ?>
        
        <!-- TOTAL -->
        <tr style="background: #e8f5e9; font-weight: bold;">
            <td colspan="9" style="text-align: right; padding: 10px;">TOTAL PENDAPATAN:</td>
            <td style="text-align: right; color: #d32f2f; font-size: 14px; padding: 10px;">
                Rp <?php echo number_format($total_biaya); ?>
            </td>
            <td></td>
        </tr>
        
        <!-- STATISTIK -->
        <tr style="background: #f9f9f9;">
            <td colspan="11" style="padding: 10px;">
                <strong>Statistik:</strong><br>
                - Total Transaksi: <?php echo ($no-1); ?> kendaraan<br>
                - Total Pendapatan: Rp <?php echo number_format($total_biaya); ?><br>
                - Rata-rata per transaksi: Rp <?php echo ($no-1) > 0 ? number_format($total_biaya/($no-1)) : 0; ?>
            </td>
        </tr>
    </table>
</body>
</html>