<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

// Simulasi update ke database atau file
$index = $_POST['index'] ?? '';
$link_baru = $_POST['link'] ?? '';

// TODO: simpan $index dan $link_baru ke database/file (belum diimplementasi)
$_SESSION['pesan'] = "Link berhasil diperbarui.";
header("Location: live.php");
exit;
