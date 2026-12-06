<?php
require_once __DIR__ . '/_init.php';
pkb_ensure_verifikasi($koneksi);

// ============================================================
// Fragmen HTML: riwayat kronologis satu nomor uji (lintas 6 tabel).
// Akses: ?layanan=<key>&id=<id>  atau  ?nomor_uji=<nilai>
// Read-only, aman untuk publik (data sama dengan cek_status.php).
// ============================================================

$TABEL = pkb_tabel_pengajuan();

$layanan = (string)($_GET['layanan'] ?? '');
$id      = (int)($_GET['id'] ?? 0);
$nomor_uji = trim((string)($_GET['nomor_uji'] ?? ''));

// Resolve nomor_uji dari baris tertentu bila diminta via layanan+id
if ($nomor_uji === '' && isset($TABEL[$layanan]) && $id > 0) {
    $stmt = $koneksi->prepare("SELECT nomor_uji FROM `{$layanan}` WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->bind_result($nu);
        if ($stmt->fetch()) {
            $nomor_uji = (string)$nu;
        }
        $stmt->close();
    }
}

$nomor_uji = sim_clean_vehicle_code($nomor_uji);
$riwayat   = $nomor_uji !== '' ? pkb_riwayat_nomor_uji($koneksi, $nomor_uji) : [];

// Info aturan 3 bulan: permohonan non-reject terbaru dalam 3 bulan terakhir
$blokir = pkb_cari_anti_duplikat($koneksi, $nomor_uji);
?>
<?php if ($nomor_uji === ''): ?>
    <div class="alert alert-warning mb-0">Parameter tidak valid.</div>
<?php elseif (!$riwayat): ?>
    <div class="alert alert-warning mb-0">Tidak ada riwayat untuk nomor uji <strong><?= e($nomor_uji) ?></strong>.</div>
<?php else: ?>
    <p class="text-muted small mb-2">
        Riwayat pengajuan untuk nomor uji <strong><?= e($nomor_uji) ?></strong> — <?= count($riwayat) ?> permohonan.
    </p>
    <?php if ($blokir !== null): ?>
        <div class="alert alert-warning py-2 small mb-2">
            <i class="bi bi-exclamation-triangle"></i>
            <strong>Aturan 3 bulan aktif:</strong> nomor uji ini memiliki permohonan
            <strong><?= e($blokir['layanan']) ?></strong> berstatus
            <strong><?= e(strtoupper($blokir['status_verifikasi'])) ?></strong>
            pada <?= e(date('d-m-Y', strtotime($blokir['created_at']))) ?>.
            Pengajuan baru hanya dapat dilakukan setelah 3 bulan (kecuali status REJECT).
        </div>
    <?php else: ?>
        <div class="alert alert-success py-2 small mb-2">
            <i class="bi bi-check-circle"></i>
            Nomor uji ini <strong>tidak terkunci</strong> aturan 3 bulan — pengajuan baru diizinkan.
        </div>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Layanan</th>
                    <th>Nomor Kendaraan</th>
                    <th>Nama Pemilik</th>
                    <th>Nomor Surat</th>
                    <th>Status</th>
                    <th>Verifikasi Oleh</th>
                    <th>Penandatangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($riwayat as $i => $r): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td class="text-nowrap"><?= e(date('d-m-Y H:i', strtotime($r['created_at']))) ?></td>
                        <td><span class="badge bg-primary"><?= e($r['layanan']) ?></span></td>
                        <td><?= e($r['nomor_kendaraan']) ?></td>
                        <td><?= e($r['nama_pemilik']) ?></td>
                        <td><?= e($r['nomor_surat']) ?></td>
                        <td>
                            <?= pkb_badge_status($r['status_verifikasi'] ?? 'pending') ?>
                            <?php if (!empty($r['ditandatangani'])): ?>
                                <span class="badge bg-dark"><i class="bi bi-pen"></i> TTD</span>
                            <?php endif; ?>
                            <?php if (!empty($r['alasan_status'])): ?>
                                <div class="text-muted" style="font-size:.72rem"><?= e($r['alasan_status']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($r['updated_status_at'])): ?>
                                <div class="text-muted" style="font-size:.72rem">update: <?= e(date('d-m-Y H:i', strtotime($r['updated_status_at']))) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="small"><?= e($r['verified_by'] ?: '-') ?></td>
                        <td class="small"><?= e($r['penandatangan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
