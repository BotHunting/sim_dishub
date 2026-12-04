<?php
require_once __DIR__ . '/_init.php';

// ============================================================
// Hapus data PKB terpusat — GET ?layanan=<key>&id=<id>&csrf_token=
// ============================================================

sim_require_login('../auth/login.php');
csrf_verify_request();

$LAYANAN = [
    'mutasi_masuk', 'mutasi_keluar',
    'numpanguji_masuk', 'numpanguji_keluar',
    'rubah_bentuk', 'rubah_sifat',
];

$layanan = (string)($_GET['layanan'] ?? '');
$id      = (int)($_GET['id'] ?? 0);

if (!in_array($layanan, $LAYANAN, true) || $id <= 0) {
    header('Location: dashboard.php?status=invalid');
    exit;
}

$stmt = $koneksi->prepare("DELETE FROM `$layanan` WHERE id = ?");
$stmt->bind_param('i', $id);
$ok = $stmt->execute();
$stmt->close();

header('Location: dashboard.php?status=' . ($ok ? 'deleted' : 'error'));
exit;
