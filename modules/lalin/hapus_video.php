<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
require_once '../../assets/config.php';

csrf_verify_request();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: tambah_video.php");
    exit;
}

$stmt = $koneksi->prepare("DELETE FROM video_cctv WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: tambah_video.php?status=deleted");
exit;
