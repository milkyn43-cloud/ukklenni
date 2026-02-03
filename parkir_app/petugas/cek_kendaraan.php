<?php
include '../config/database.php';

$query = mysqli_query($conn, "
    SELECT t.id_parkir, k.plat_nomor, t.status, t.waktu_masuk, a.nama_area
    FROM tb_transaksi t
    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
    JOIN tb_area_parkir a ON t.id_area = a.id_area
    ORDER BY t.id_parkir DESC
    LIMIT 10
");

echo "<h2>10 Transaksi Terakhir:</h2>";
echo "<table border='1'><tr><th>ID</th><th>Plat</th><th>Status</th><th>Masuk</th><th>Area</th></tr>";
while ($row = mysqli_fetch_assoc($query)) {
    echo "<tr>";
    echo "<td>" . $row['id_parkir'] . "</td>";
    echo "<td>" . $row['plat_nomor'] . "</td>";
    echo "<td>" . $row['status'] . "</td>";
    echo "<td>" . $row['waktu_masuk'] . "</td>";
    echo "<td>" . $row['nama_area'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>