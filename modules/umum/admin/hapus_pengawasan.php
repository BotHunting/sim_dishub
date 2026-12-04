<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
csrf_verify_request();
include_once '../../../assets/config.php';

// Pastikan ada data yang dikirimkan melalui metode GET
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Pastikan ID tersedia
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = (int) $_GET['id'];

        $stmt = $koneksi->prepare("DELETE FROM pengawasan WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: pengawasan.php");
            exit;
        }
        $stmt->close();
        echo "Terjadi kesalahan saat melakukan proses hapus pengawasan.";
    } else {
        echo "ID pengawasan tidak ditemukan.";
    }
} else {
    echo "Akses tidak diizinkan.";
}
