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

$kembali = (string)($_GET['kembali'] ?? '');
if (!preg_match('#^dashboard\.php(\?[a-zA-Z0-9_=&%-]*)?$#', $kembali)) {
    $kembali = 'dashboard.php';
}
$sep = str_contains($kembali, '?') ? '&' : '?';

$stmt = $koneksi->prepare("DELETE FROM `$layanan` WHERE id = ?");
$stmt->bind_param('i', $id);
$ok = $stmt->execute();
$stmt->close();
if ($ok) {
    sim_audit_log($koneksi, 'pkb', 'hapus', $layanan, $id, 'Hapus data ' . $layanan);
}

header('Location: ' . $kembali . $sep . 'status=' . ($ok ? 'deleted' : 'error'));
exit;
