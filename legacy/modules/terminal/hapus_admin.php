<?php
require_once '../../core/auth.php';
sim_require_kepala('../auth/login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
// Include file koneksi.php untuk menghubungkan ke database
include_once '../../assets/config.php';

// Mendapatkan ID admin dari parameter URL
$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $koneksi->prepare("DELETE FROM admin WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: tambah_admin.php");
        exit;
    }
    $stmt->close();
    echo "Gagal menghapus data.";
} else {
    header("Location: tambah_admin.php");
    exit;
}

$koneksi->close();
