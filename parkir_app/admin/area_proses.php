<?php
session_start();
// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: ../dashboard.php");
    exit();
}

include '../config/database.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id_area = isset($_POST['id_area']) ? intval($_POST['id_area']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);

$success_message = '';
$error_message = '';

if ($action == 'add') {
    // PROSES TAMBAH AREA
    $nama_area = mysqli_real_escape_string($conn, $_POST['nama_area']);
    $kapasitas = intval($_POST['kapasitas']);
    
    // Validasi
    if (empty($nama_area) || $kapasitas <= 0) {
        $error_message = "Data tidak valid!";
    } else {
        // Cek apakah nama area sudah ada
        $cek = mysqli_query($conn, "SELECT * FROM tb_area_parkir WHERE nama_area = '$nama_area'");
        if (mysqli_num_rows($cek) > 0) {
            $error_message = "Area '$nama_area' sudah ada!";
        } else {
            // Insert ke database (terisi default 0)
            $query = mysqli_query($conn, "INSERT INTO tb_area_parkir (nama_area, kapasitas, terisi) 
                     VALUES ('$nama_area', $kapasitas, 0)");
            
            if ($query) {
                $success_message = "Area parkir '$nama_area' berhasil ditambahkan!";
            } else {
                $error_message = "Gagal menambahkan area: " . mysqli_error($conn);
            }
        }
    }
    
} elseif ($action == 'edit' && $id_area > 0) {
    // PROSES EDIT AREA
    $nama_area = mysqli_real_escape_string($conn, $_POST['nama_area']);
    $kapasitas = intval($_POST['kapasitas']);
    
    // Validasi
    if (empty($nama_area) || $kapasitas <= 0) {
        $error_message = "Data tidak valid!";
    } else {
        // Ambil data lama untuk cek terisi
        $query_old = mysqli_query($conn, "SELECT terisi FROM tb_area_parkir WHERE id_area = $id_area");
        $old_data = mysqli_fetch_assoc($query_old);
        $terisi_lama = $old_data['terisi'];
        
        // Validasi: kapasitas baru tidak boleh kurang dari yang sudah terisi
        if ($kapasitas < $terisi_lama) {
            $error_message = "Kapasitas baru ($kapasitas) tidak boleh kurang dari jumlah terisi ($terisi_lama)!";
        } else {
            // Cek apakah nama area sudah ada (kecuali yang sedang diedit)
            $cek = mysqli_query($conn, "SELECT * FROM tb_area_parkir WHERE nama_area = '$nama_area' AND id_area != $id_area");
            if (mysqli_num_rows($cek) > 0) {
                $error_message = "Area '$nama_area' sudah ada!";
            } else {
                // Update database (hanya nama dan kapasitas, terisi tetap)
                $query = mysqli_query($conn, "UPDATE tb_area_parkir SET 
                         nama_area = '$nama_area', 
                         kapasitas = $kapasitas 
                         WHERE id_area = $id_area");
                
                if ($query) {
                    $success_message = "Area parkir berhasil diupdate!";
                } else {
                    $error_message = "Gagal mengupdate area: " . mysqli_error($conn);
                }
            }
        }
    }
    
} elseif ($action == 'delete' && $id_area > 0) {
    // PROSES HAPUS AREA
    // Cek apakah ada kendaraan terparkir di area ini
    $cek_parkir = mysqli_query($conn, "SELECT * FROM tb_transaksi WHERE id_area = $id_area AND status = 'masuk'");
    $jumlah_parkir = mysqli_num_rows($cek_parkir);
    
    if ($jumlah_parkir > 0) {
        $error_message = "Gagal menghapus! Masih ada $jumlah_parkir kendaraan terparkir di area ini.";
    } else {
        // Hapus dari database
        $query = mysqli_query($conn, "DELETE FROM tb_area_parkir WHERE id_area = $id_area");
        
        if ($query) {
            $success_message = "Area parkir berhasil dihapus!";
        } else {
            $error_message = "Gagal menghapus area: " . mysqli_error($conn);
        }
    }
} else {
    $error_message = "Aksi tidak valid!";
}

// Redirect kembali ke halaman area dengan pesan
$redirect_url = "area.php";
if ($success_message) {
    $redirect_url .= "?success=" . urlencode($success_message);
} elseif ($error_message) {
    $redirect_url .= "?error=" . urlencode($error_message);
}

header("Location: $redirect_url");
exit();
?>