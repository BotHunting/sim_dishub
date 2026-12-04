<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
csrf_verify_request();
// Include file koneksi database
include_once '../../../assets/config.php';

// Periksa apakah parameter id telah diberikan
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $koneksi->prepare("DELETE FROM pelayananumum WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: pelayanan.php");
        exit;
    }
    $stmt->close();
    echo "Gagal menghapus data.";
} else {
    echo "Parameter id tidak diberikan.";
}
