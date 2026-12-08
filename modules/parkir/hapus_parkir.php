<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once('../../assets/config.php');
sim_require_login('../auth/login.php');
csrf_verify_request();

if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $koneksi->prepare("DELETE FROM parkir WHERE id = ?");
    if ($stmt && $stmt->bind_param("i", $id) && $stmt->execute()) {
        $_SESSION['flash_success'] = "Data lokasi parkir berhasil dihapus.";
    } else {
        $_SESSION['flash_error'] = "Gagal menghapus data parkir.";
    }
    if ($stmt) $stmt->close();
} else {
    $_SESSION['flash_error'] = "Parameter tidak valid.";
}
$koneksi->close();
header("Location: info_parkir.php");
exit();
