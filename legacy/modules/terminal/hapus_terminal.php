<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
// Sertakan file koneksi.php
include_once '../../assets/config.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $koneksi->prepare("DELETE FROM Terminal WHERE id=?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();

    header("location: info_terminal.php?pesan=" . ($ok ? "hapus_sukses" : "hapus_gagal"));
} else {
    // Jika tidak ada ID yang diberikan, redirect kembali ke halaman utama dengan pesan error
    header("location: info_terminal.php?pesan=hapus_gagal");
}

// Tutup koneksi database
$koneksi->close();
