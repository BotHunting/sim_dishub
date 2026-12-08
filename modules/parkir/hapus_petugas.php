<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once('../../assets/config.php');
sim_require_login('../auth/login.php');

if (isset($_GET['id']) && ctype_digit($_GET['id']) && isset($_GET['csrf_token'])) {
    csrf_verify_request();
    $id = (int) $_GET['id'];
    $stmt = $koneksi->prepare("DELETE FROM petugas_parkir WHERE id = ?");
    if ($stmt && $stmt->bind_param("i", $id) && $stmt->execute()) {
        $_SESSION['flash_success'] = "Data petugas berhasil dihapus.";
    } else {
        $_SESSION['flash_error'] = "Gagal menghapus data petugas.";
    }
    if ($stmt) $stmt->close();
} else {
    $_SESSION['flash_error'] = "Parameter tidak valid.";
}
$koneksi->close();
header("Location: info_parkir.php");
exit();
