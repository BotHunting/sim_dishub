<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
csrf_verify_request();
// Memeriksa apakah parameter id disposisi telah diterima
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    include_once '../../../assets/config.php';

    $id = (int) $_GET['id'];
    $stmt = $koneksi->prepare("DELETE FROM disposisi WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: disposisi.php?status=success&message=Data disposisi berhasil dihapus.");
    } else {
        header("Location: disposisi.php?status=error&message=Terjadi kesalahan saat menghapus data disposisi.");
    }
    $stmt->close();
    exit();
} else {
    // Jika parameter id disposisi tidak diterima, kembalikan ke halaman disposisi dengan pesan kesalahan
    header("Location: disposisi.php?status=error&message=ID disposisi tidak diterima.");
    exit();
}
