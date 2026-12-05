<?php
require_once __DIR__ . '/_init.php';
pkb_ensure_verifikasi($koneksi);

// ============================================================
// Cek Status Berkas — publik, lacak pengajuan via Nomor Uji
// atau Nomor Kendaraan (pencarian lintas 6 tabel PKB).
// ============================================================

$TABEL = [
    'mutasi_masuk'      => 'Mutasi Masuk',
    'mutasi_keluar'     => 'Mutasi Keluar',
    'numpanguji_masuk'  => 'Numpang Uji Masuk',
    'numpanguji_keluar' => 'Numpang Uji Keluar',
    'rubah_bentuk'      => 'Rubah Bentuk',
    'rubah_sifat'       => 'Rubah Sifat',
];

$keyword = trim((string)($_GET['q'] ?? $_POST['q'] ?? ''));
$hasil   = [];
$searched = false;

if ($keyword !== '') {
    $searched = true;
    $like = '%' . strtoupper($keyword) . '%';
    foreach ($TABEL as $tabel => $label) {
        $stmt = $koneksi->prepare(
            "SELECT nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
                    status_verifikasi, alasan_status, ditandatangani
             FROM `$tabel`
             WHERE UPPER(nomor_uji) LIKE ? OR UPPER(nomor_kendaraan) LIKE ?
             ORDER BY created_at DESC LIMIT 20"
        );
        if (!$stmt) continue;
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $row['layanan'] = $label;
            $hasil[] = $row;
        }
        $stmt->close();
    }
    usort($hasil, function ($a, $b) { return strcmp($b['created_at'], $a['created_at']); });
}
?>
<?php include('header.php'); ?>

<main class="main">
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Cek Status Berkas</h1>
                        <p class="mb-0">Masukkan <strong>Nomor Uji</strong> atau <strong>Nomor Kendaraan</strong> untuk melihat status pengajuan rekomendasi Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container" style="max-width: 860px;">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-2">
                        <div class="col-md-10">
                            <input type="text" class="form-control form-control-lg" name="q" value="<?= e($keyword) ?>" placeholder="Contoh: 001/PKB/X/2025 atau B 1234 ABC" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-search"></i> Cari</button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($searched): ?>
                <?php if (!$hasil): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> Tidak ditemukan pengajuan dengan kata kunci <strong><?= e($keyword) ?></strong>. Periksa kembali Nomor Uji/Kendaraan Anda.
                    </div>
                <?php else: ?>
                    <p class="text-muted">Ditemukan <?= count($hasil) ?> data untuk <strong><?= e($keyword) ?></strong>:</p>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover bg-white">
                            <thead class="table-light">
                                <tr>
                                    <th>Layanan</th>
                                    <th>Nomor Uji</th>
                                    <th>Nomor Kendaraan</th>
                                    <th>Nama Pemilik</th>
                                    <th>Nomor Surat</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hasil as $row): ?>
                                    <?php
                                    $sv = $row['status_verifikasi'] ?? 'pending';
                                    if ($sv === 'approve' && !empty($row['ditandatangani'])) {
                                        $badge = '<span class="badge bg-dark"><i class="bi bi-pen"></i> Disetujui &amp; Ditandatangani</span>';
                                    } elseif ($sv === 'approve') {
                                        $badge = '<span class="badge bg-info text-dark">Disetujui — Menunggu Tanda Tangan</span>';
                                    } else {
                                        $badge = pkb_badge_status($sv);
                                    }
                                    ?>
                                    <tr>
                                        <td><?= e($row['layanan']) ?></td>
                                        <td><strong><?= e($row['nomor_uji']) ?></strong></td>
                                        <td><?= e($row['nomor_kendaraan']) ?></td>
                                        <td><?= e($row['nama_pemilik']) ?></td>
                                        <td><?= e($row['nomor_surat']) ?></td>
                                        <td><?= e(date('d-m-Y H:i', strtotime($row['created_at']))) ?></td>
                                        <td>
                                            <?= $badge ?>
                                            <?php if (!empty($row['alasan_status'])): ?>
                                                <div class="text-muted small mt-1"><?= e($row['alasan_status']) ?></div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle"></i>
                        <strong>Pending</strong> = menunggu verifikasi petugas ·
                        <strong>Approve</strong> = disetujui, menunggu tanda tangan Kepala ·
                        <strong>Ditandatangani</strong> = dokumen rekomendasi siap diterbitkan ·
                        <strong>Reject</strong> = ditolak (lihat alasan di kolom Status).
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="pengajuan.php" class="btn btn-outline-primary"><i class="bi bi-plus-circle"></i> Buat Pengajuan Baru</a>
            </div>
        </div>
    </section>
</main>

<?php include('footer.php'); ?>
