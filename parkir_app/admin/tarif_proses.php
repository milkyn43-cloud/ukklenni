<?php
session_start();
// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id_tarif = isset($_POST['id_tarif']) ? intval($_POST['id_tarif']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);

$success_message = '';
$error_message = '';

if ($action == 'add') {
    // PROSES TAMBAH TARIF
    $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
    $tarif_per_jam = intval($_POST['tarif_per_jam']);
    
    // Validasi
    if (empty($jenis_kendaraan) || $tarif_per_jam <= 0) {
        $error_message = "Data tidak valid!";
    } else {
        // Cek apakah jenis kendaraan sudah ada
        $cek = mysqli_query($conn, "SELECT * FROM tb_tarif WHERE jenis_kendaraan = '$jenis_kendaraan'");
        if (mysqli_num_rows($cek) > 0) {
            $error_message = "Tarif untuk $jenis_kendaraan sudah ada!";
        } else {
            // Insert ke database
            $query = mysqli_query($conn, "INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam) 
                     VALUES ('$jenis_kendaraan', $tarif_per_jam)");
            
            if ($query) {
                $success_message = "Tarif berhasil ditambahkan!";
            } else {
                $error_message = "Gagal menambahkan tarif: " . mysqli_error($conn);
            }
        }
    }
    
} elseif ($action == 'edit' && $id_tarif > 0) {
    // PROSES EDIT TARIF
    $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
    $tarif_per_jam = intval($_POST['tarif_per_jam']);
    
    // Validasi
    if (empty($jenis_kendaraan) || $tarif_per_jam <= 0) {
        $error_message = "Data tidak valid!";
    } else {
        // Cek apakah jenis kendaraan sudah ada (kecuali yang sedang diedit)
        $cek = mysqli_query($conn, "SELECT * FROM tb_tarif WHERE jenis_kendaraan = '$jenis_kendaraan' AND id_tarif != $id_tarif");
        if (mysqli_num_rows($cek) > 0) {
            $error_message = "Tarif untuk $jenis_kendaraan sudah ada!";
        } else {
            // Update database
            $query = mysqli_query($conn, "UPDATE tb_tarif SET 
                     jenis_kendaraan = '$jenis_kendaraan', 
                     tarif_per_jam = $tarif_per_jam 
                     WHERE id_tarif = $id_tarif");
            
            if ($query) {
                $success_message = "Tarif berhasil diupdate!";
            } else {
                $error_message = "Gagal mengupdate tarif: " . mysqli_error($conn);
            }
        }
    }
    
} elseif ($action == 'delete' && $id_tarif > 0) {
    // PROSES HAPUS TARIF
    $query = mysqli_query($conn, "DELETE FROM tb_tarif WHERE id_tarif = $id_tarif");
    
    if ($query) {
        $success_message = "Tarif berhasil dihapus!";
    } else {
        $error_message = "Gagal menghapus tarif: " . mysqli_error($conn);
    }
} else {
    $error_message = "Aksi tidak valid!";
}

// Redirect kembali ke halaman tarif dengan pesan
$redirect_url = "tarif.php";
if ($success_message) {
    $redirect_url .= "?success=" . urlencode($success_message);
} elseif ($error_message) {
    $redirect_url .= "?error=" . urlencode($error_message);
}

header("Location: $redirect_url");
exit();
?>