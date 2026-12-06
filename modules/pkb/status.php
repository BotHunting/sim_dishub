<?php
require_once __DIR__ . '/_init.php';

// ============================================================
// Handler status verifikasi PKB — POST saja.
// ?layanan=<tabel>&id=<id>&kembali=<redirect>
// POST: status=approve|pending|reject  atau  aksi=ttd (tanda tangan Kepala)
//       alasan (wajib saat reject / ttd opsional catatan)
// ============================================================

sim_require_login('../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}
csrf_verify();
pkb_ensure_verifikasi($koneksi);

$TABEL = pkb_tabel_pengajuan();
$layanan = (string)($_POST['layanan'] ?? '');
$id      = (int)($_POST['id'] ?? 0);
$kembali = (string)($_POST['kembali'] ?? 'dashboard.php');
// Redirect aman: hanya file lokal dashboard.php (opsional param)
if (!preg_match('#^dashboard\.php(\?[a-zA-Z0-9_=&%-]*)?$#', $kembali)) {
    $kembali = 'dashboard.php';
}

if (!isset($TABEL[$layanan]) || $id <= 0) {
    header('Location: dashboard.php?status=invalid');
    exit;
}

$username = $_SESSION['username'] ?? '';
$alasan   = trim((string)($_POST['alasan'] ?? ''));
$aksi     = (string)($_POST['aksi'] ?? '');

$sep = str_contains($kembali, '?') ? '&' : '?';

$penandatangan = trim((string)($_POST['penandatangan'] ?? ''));

// Mode tanda tangan Kepala: status 'approve' + penandatangan wajib
if ($aksi === 'ttd') {
    if ($penandatangan === '') {
        header('Location: ' . $kembali . $sep . 'status=penandatangan_wajib');
        exit;
    }
    $stmt = $koneksi->prepare(
        "UPDATE `$layanan` SET status_verifikasi = 'approve', ditandatangani = 1, penandatangan = ?, verified_by = ?, alasan_status = ?, updated_status_at = NOW() WHERE id = ?"
    );
    $stmt->bind_param('sssi', $penandatangan, $username, $alasan, $id);
    $ok = $stmt->execute();
    $stmt->close();
    if ($ok) {
        sim_audit_log($koneksi, 'pkb', 'ttd', $layanan, $id,
            "Tanda tangan {$TABEL[$layanan]} #{$id} oleh {$penandatangan}" . ($alasan !== '' ? " — {$alasan}" : ''));
    }
    header('Location: ' . $kembali . $sep . 'status=' . ($ok ? 'ttd' : 'error'));
    exit;
}

$status = (string)($_POST['status'] ?? '');
if (!in_array($status, ['pending', 'approve', 'reject'], true)) {
    header('Location: ' . $kembali . $sep . 'status=invalid');
    exit;
}
if ($status === 'reject' && $alasan === '') {
    header('Location: ' . $kembali . $sep . 'status=alasan_wajib');
    exit;
}
$reset_ttd = in_array($status, ['reject', 'pending'], true) ? 1 : 0;

$stmt = $koneksi->prepare(
    "UPDATE `$layanan` SET status_verifikasi = ?, alasan_status = ?, updated_status_at = NOW(), verified_by = ?, ditandatangani = IF(? = 1, 0, ditandatangani), penandatangan = IF(? = 1, NULL, penandatangan) WHERE id = ?"
);
$stmt->bind_param('sssii', $status, $alasan, $username, $reset_ttd, $reset_ttd, $id);
$ok = $stmt->execute();
$stmt->close();
if ($ok) {
    sim_audit_log($koneksi, 'pkb', 'status', $layanan, $id,
        "Status {$TABEL[$layanan]} #{$id} -> {$status}" . ($alasan !== '' ? " ({$alasan})" : ''));
}

header('Location: ' . $kembali . $sep . 'status=' . ($ok ? 'ok' : 'error'));
exit;
