<?php
require_once '../../core/auth.php';
sim_require_login('login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
// Sertakan file koneksi.php untuk terhubung ke database
require_once('../../assets/config.php');

// Periksa apakah ID parkir telah diberikan melalui URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Query untuk menghapus data parkir dari database
    $sql = "DELETE FROM parkir WHERE id=?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        // Redirect ke halaman tambah_parkir.php setelah berhasil menghapus
        header("Location: tambah_parkir.php");
        exit();
    } else {
        echo "Gagal menghapus data parkir";
    }
    $stmt->close();
} else {
    // Redirect ke halaman tambah_parkir.php jika ID tidak ditemukan dalam URL
    header("Location: tambah_parkir.php");
    exit();
}

// Tutup koneksi database
$koneksi->close();
