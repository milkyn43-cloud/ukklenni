<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🧪 TEST PARKIR KELUAR SEDERHANA</h1>";
echo "<div style='background: yellow; padding: 10px;'>DEBUG MODE: ON</div>";

include '../config/database.php';

// 1. Cari kendaraan yang sedang parkir
$query = mysqli_query($conn, "
    SELECT t.id_parkir, k.plat_nomor, t.waktu_masuk, a.nama_area, r.tarif_per_jam, t.id_area
    FROM tb_transaksi t
    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
    JOIN tb_area_parkir a ON t.id_area = a.id_area
    JOIN tb_tarif r ON t.id_tarif = r.id_tarif
    WHERE t.status = 'masuk'
    ORDER BY t.waktu_masuk DESC
    LIMIT 1
");

if (mysqli_num_rows($query) == 0) {
    die("<div style='background: red; color: white; padding: 20px;'>❌ TIDAK ADA KENDARAAN YANG SEDANG PARKIR!</div>");
}

$transaksi = mysqli_fetch_assoc($query);

echo "<div style='background: #e3f2fd; padding: 15px; margin: 15px 0;'>";
echo "<strong>🔍 KENDARAAN DITEMUKAN:</strong><br>";
echo "ID Parkir: " . $transaksi['id_parkir'] . "<br>";
echo "Plat: " . $transaksi['plat_nomor'] . "<br>";
echo "Masuk: " . $transaksi['waktu_masuk'] . "<br>";
echo "Area: " . $transaksi['nama_area'] . "<br>";
echo "Tarif: Rp " . number_format($transaksi['tarif_per_jam']) . "/jam<br>";
echo "</div>";

// 2. Proses parkir keluar
$id_parkir = $transaksi['id_parkir'];
$id_area = $transaksi['id_area'];
$tarif_per_jam = $transaksi['tarif_per_jam'];

$waktu_keluar = date('Y-m-d H:i:s');
$waktu_masuk = $transaksi['waktu_masuk'];

$durasi_detik = strtotime($waktu_keluar) - strtotime($waktu_masuk);
$durasi_jam = ceil($durasi_detik / 3600);
if ($durasi_jam < 1) $durasi_jam = 1;

$biaya_total = $durasi_jam * $tarif_per_jam;

echo "<div style='background: #fff3cd; padding: 15px; margin: 15px 0; border: 2px solid #ffc107;'>";
echo "<strong>💰 PERHITUNGAN:</strong><br>";
echo "Waktu Keluar: $waktu_keluar<br>";
echo "Durasi: $durasi_jam jam ($durasi_detik detik)<br>";
echo "Biaya: Rp " . number_format($biaya_total) . "<br>";
echo "</div>";

// 3. UPDATE DATABASE
echo "<div style='background: #d4edda; padding: 15px; margin: 15px 0;'>";
echo "<strong>🔄 UPDATE DATABASE:</strong><br>";

// Update transaksi
$sql1 = "UPDATE tb_transaksi SET 
         waktu_keluar = '$waktu_keluar',
         durasi_jam = $durasi_jam,
         biaya_total = $biaya_total,
         status = 'keluar'
         WHERE id_parkir = $id_parkir";
         
$result1 = mysqli_query($conn, $sql1);

if ($result1) {
    echo "✅ Update transaksi BERHASIL<br>";
} else {
    echo "❌ Update transaksi GAGAL: " . mysqli_error($conn) . "<br>";
}

// Update area parkir
$sql2 = "UPDATE tb_area_parkir SET terisi = terisi - 1 WHERE id_area = $id_area";
$result2 = mysqli_query($conn, $sql2);

if ($result2) {
    echo "✅ Update area parkir BERHASIL<br>";
} else {
    echo "❌ Update area parkir GAGAL: " . mysqli_error($conn) . "<br>";
}

echo "</div>";

// 4. REDIRECT TEST
echo "<div style='background: #007bff; color: white; padding: 20px; margin: 20px 0; text-align: center;'>";
echo "<h3>🚀 TEST REDIRECT</h3>";
echo "Mencoba redirect ke cetak struk...<br>";

if ($result1 && $result2) {
    echo "<script>
        console.log('Redirect akan dilakukan dalam 2 detik...');
        setTimeout(function() {
            window.location.href = 'cetak_struk.php?id=$id_parkir';
        }, 2000);
    </script>";
    
    echo "✅ Redirect dijalankan via JavaScript<br>";
    echo "ID Parkir: $id_parkir<br>";
} else {
    echo "❌ Tidak bisa redirect karena update gagal";
}
echo "</div>";

// 5. LINK MANUAL (jika redirect gagal)
echo "<div style='text-align: center; margin-top: 30px;'>";
echo "<h4>Jika redirect otomatis gagal:</h4>";
echo "<a href='cetak_struk.php?id=$id_parkir' style='background: #28a745; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-size: 18px; display: inline-block;'>";
echo "📄 KLIK MANUAL: Lihat Struk Parkir";
echo "</a>";
echo "</div>";
?>

<hr>
<div style="background: #f8f9fa; padding: 15px; margin-top: 30px;">
    <strong>🔧 Debug Info:</strong><br>
    Session Role: <?php echo $_SESSION['role'] ?? 'Tidak ada'; ?><br>
    PHP Version: <?php echo phpversion(); ?><br>
    MySQL: <?php echo mysqli_get_server_info($conn); ?><br>
</div>