<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
require_once '../../assets/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: laporan.php?delete=error");
    exit;
}
$stmt = $koneksi->prepare("DELETE FROM petugas WHERE id = ?");
$stmt->bind_param("i", $id);
$ok = $stmt->execute();
$stmt->close();
header("Location: laporan.php?delete=" . ($ok ? "success" : "error"));
exit;
