<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
require_once '../../assets/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: info_terminal.php");
    exit;
}
$stmt = $koneksi->prepare("DELETE FROM kendaraan_keluar WHERE id = ?");
$stmt->bind_param("i", $id);
$ok = $stmt->execute();
$stmt->close();
header("Location: info_terminal.php?pesan=" . ($ok ? "hapus_sukses" : "hapus_gagal"));
exit;
