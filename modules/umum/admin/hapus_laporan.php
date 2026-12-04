<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
// Include file koneksi database
include_once '../../../assets/config.php';

// Pastikan ID laporan telah diterima dari parameter URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $koneksi->prepare("DELETE FROM laporan WHERE id=?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();

    header("Location: pengelolaan.php?status=" . ($ok ? "success" : "error"));
} else {
    // Jika tidak ada ID yang diterima, redirect kembali ke halaman pengelolaan laporan dengan pesan error
    header("Location: pengelolaan.php?status=error");
}

// Tutup koneksi database
$koneksi->close();
