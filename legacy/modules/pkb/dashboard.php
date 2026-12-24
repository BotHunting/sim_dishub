<?php
require_once __DIR__ . '/_init.php';

// ============================================================
// Dashboard Admin PKB — role admin / Kepala / Staff
// Mode "ttd" = antrean siap ditandatangani (fokus Kepala)
// ============================================================

sim_require_login('../auth/login.php');
pkb_ensure_verifikasi($koneksi);

$username = $_SESSION['username'] ?? '';
$rules    = $_SESSION['rules'] ?? '';

if ($rules === '' && $username !== '') {
    $stmt_r = $koneksi->prepare("SELECT rules FROM admin WHERE username = ? LIMIT 1");
    if ($stmt_r) {
        $stmt_r->bind_param('s', $username);
        $stmt_r->execute();
        $stmt_r->bind_result($rules);
        $stmt_r->fetch();
        $stmt_r->close();
        $_SESSION['rules'] = $rules;
    }
}

if (!in_array(strtolower((string)$rules), ['kepala', 'admin', 'staff'], true)) {
    http_response_code(403);
    exit('Akses ditolak: Dashboard PKB hanya untuk petugas (role admin/Kepala/Staff).');
}

$is_kepala = strtolower((string)$rules) === 'kepala';

// --- Filter layanan (?layanan=) & mode (?mode=ttd) ---
$LAYANAN_GROUP = [
    'mutasi'      => ['mutasi_masuk', 'mutasi_keluar'],
    'numpang'     => ['numpanguji_masuk', 'numpanguji_keluar'],
    'numpanguji'  => ['numpanguji_masuk', 'numpanguji_keluar'],
    'rubah'       => ['rubah_bentuk', 'rubah_sifat'],
    'rubah_bentuk'=> ['rubah_bentuk'],
    'rubah_sifat' => ['rubah_sifat'],
];
$filter = strtolower(trim((string)($_GET['layanan'] ?? '')));
$filter_keys = $LAYANAN_GROUP[$filter] ?? null;
$mode   = (string)($_GET['mode'] ?? '');
if (!in_array($mode, ['ttd', 'selesai'], true)) {
    $mode = '';
}
// Kepala default ke mode tanda tangan
if ($is_kepala && $mode === '' && !isset($_GET['mode'])) {
    $mode = 'ttd';
}

// --- Statistik real-time ---
$stat = [
    'mutasi_masuk'      => pkb_count($koneksi, 'mutasi_masuk'),
    'mutasi_keluar'     => pkb_count($koneksi, 'mutasi_keluar'),
    'numpanguji_masuk'  => pkb_count($koneksi, 'numpanguji_masuk'),
    'numpanguji_keluar' => pkb_count($koneksi, 'numpanguji_keluar'),
    'rubah_bentuk'      => pkb_count($koneksi, 'rubah_bentuk'),
    'rubah_sifat'       => pkb_count($koneksi, 'rubah_sifat'),
    'pegawai_pkb'       => pkb_count($koneksi, 'pegawai_pkb'),
];

// --- Ringkasan mode tanda tangan (approve belum ttd / sudah ttd) ---
$stat_ttd = ['siap' => 0, 'selesai' => 0];
$union_all = implode(' UNION ALL ', array_map(function ($t) {
    return "SELECT status_verifikasi, ditandatangani FROM `$t`";
}, array_keys(pkb_tabel_pengajuan())));
if ($res = $koneksi->query("SELECT status_verifikasi, ditandatangani FROM ($union_all) u")) {
    while ($r = $res->fetch_assoc()) {
        if ($r['status_verifikasi'] === 'approve') {
            $r['ditandatangani'] ? $stat_ttd['selesai']++ : $stat_ttd['siap']++;
        }
    }
}

// --- Antrean pengajuan (UNION lintas 6 tabel, opsional difilter) ---
$antrean = [];
$conds   = [];
if ($filter_keys !== null) {
    $in = implode(',', array_map(fn($t) => "'" . $koneksi->real_escape_string($t) . "'", $filter_keys));
    $conds[] = "t.layanan_key IN ($in)";
}
if ($mode === 'ttd') {
    $conds[] = "t.status_verifikasi = 'approve' AND t.ditandatangani = 0";
} elseif ($mode === 'selesai') {
    $conds[] = "t.status_verifikasi = 'approve' AND t.ditandatangani = 1";
}
$where = $conds ? ' WHERE ' . implode(' AND ', $conds) . ' ' : '';

$sql_antrean = "
    SELECT * FROM (
        SELECT 'mutasi_masuk' AS layanan_key, 'Mutasi Masuk' AS layanan, id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
               status_verifikasi, alasan_status, updated_status_at, verified_by, ditandatangani, penandatangan FROM mutasi_masuk
        UNION ALL
        SELECT 'mutasi_keluar', 'Mutasi Keluar', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
               status_verifikasi, alasan_status, updated_status_at, verified_by, ditandatangani, penandatangan FROM mutasi_keluar
        UNION ALL
        SELECT 'numpanguji_masuk', 'Numpang Uji Masuk', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
               status_verifikasi, alasan_status, updated_status_at, verified_by, ditandatangani, penandatangan FROM numpanguji_masuk
        UNION ALL
        SELECT 'numpanguji_keluar', 'Numpang Uji Keluar', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
               status_verifikasi, alasan_status, updated_status_at, verified_by, ditandatangani, penandatangan FROM numpanguji_keluar
        UNION ALL
        SELECT 'rubah_bentuk', 'Rubah Bentuk', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
               status_verifikasi, alasan_status, updated_status_at, verified_by, ditandatangani, penandatangan FROM rubah_bentuk
        UNION ALL
        SELECT 'rubah_sifat', 'Rubah Sifat', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
               status_verifikasi, alasan_status, updated_status_at, verified_by, ditandatangani, penandatangan FROM rubah_sifat
    ) t {$where} ORDER BY created_at DESC LIMIT 50
";
$res_antrean = $koneksi->query($sql_antrean);
if ($res_antrean) {
    while ($row = $res_antrean->fetch_assoc()) {
        $antrean[] = $row;
    }
}

// --- Ekspor CSV antrean (filter & mode sama, tanpa LIMIT) ---
if (($_GET['ekspor'] ?? '') === 'csv') {
    $sql_csv = str_replace('LIMIT 50', 'LIMIT 10000', $sql_antrean);
    $res_csv = $koneksi->query($sql_csv);
    $csv_rows = [];
    if ($res_csv) {
        while ($r = $res_csv->fetch_assoc()) {
            $csv_rows[] = [
                $r['layanan'], $r['nomor_uji'], $r['nomor_kendaraan'], $r['nama_pemilik'],
                $r['nomor_surat'], strtoupper((string)($r['status_verifikasi'] ?? 'pending')),
                !empty($r['ditandatangani']) ? 'Ya' : 'Tidak',
                $r['penandatangan'] ?? '', $r['verified_by'] ?? '', $r['alasan_status'] ?? '',
                $r['created_at'], $r['updated_status_at'] ?? '',
            ];
        }
    }
    $nama_file = 'pkb_' . ($filter !== '' ? $filter . '_' : '') . ($mode !== '' ? $mode . '_' : '') . 'antrean_' . date('Ymd_His') . '.csv';
    sim_csv_export($nama_file,
        ['Layanan', 'Nomor Uji', 'Nomor Kendaraan', 'Nama Pemilik', 'Nomor Surat',
         'Status Verifikasi', 'Ditandatangani', 'Penandatangan', 'Verifikator',
         'Alasan/Catatan', 'Tanggal Pengajuan', 'Tanggal Update Status'],
        $csv_rows);
}

// Daftar calon penandatangan untuk modal tanda tangan
$daftar_penandatangan = pkb_daftar_penandatangan($koneksi);

$csrf = csrf_token();

// Kartu statistik — bisa diklik untuk filter layanan
$kartu = [
    ['Mutasi',          $stat['mutasi_masuk'] + $stat['mutasi_keluar'], 'mutasi',      'bi-arrow-left-right', '#5578ff', null],
    ['Numpang Uji',     $stat['numpanguji_masuk'] + $stat['numpanguji_keluar'], 'numpang', 'bi-truck', '#47aeff', null],
    ['Rubah Bentuk',    $stat['rubah_bentuk'],      'rubah_bentuk','bi-tools',         '#ffbb2c', null],
    ['Rubah Sifat',     $stat['rubah_sifat'],       'rubah_sifat', 'bi-gear',          '#e361ff', null],
    ['Pegawai PKB',     $stat['pegawai_pkb'],       '',            'bi-people',        '#2ecc71', 'trainers.php'],
    ['Total Pengajuan', array_sum($stat) - $stat['pegawai_pkb'], '', 'bi-inboxes',    '#e80368', null],
];

// Pill filter layanan di atas tabel
$pills = [
    ''             => 'Semua',
    'mutasi'       => 'Mutasi Masuk/Keluar',
    'numpang'      => 'Numpang Uji Masuk/Keluar',
    'rubah_bentuk' => 'Rubah Bentuk',
    'rubah_sifat'  => 'Rubah Sifat',
];

$active_menu = 'pkb';
if ($filter !== '') {
    if (str_contains($filter, 'numpang'))      { $active_menu = 'pkb-numpang'; }
    elseif (str_starts_with($filter, 'rubah')) { $active_menu = 'pkb-rubah'; }
    elseif ($filter === 'mutasi')              { $active_menu = 'pkb-mutasi'; }
}

// URL kembali untuk form status (mempertahankan filter & mode)
$mode_qs = $mode !== '' ? 'mode=' . $mode : '';
$kembali = 'dashboard.php'
    . ($filter !== '' ? '?layanan=' . urlencode($filter) . ($mode_qs !== '' ? '&' . $mode_qs : '') : ($mode_qs !== '' ? '?' . $mode_qs : ''));

$mode_label = ['ttd' => 'PKB — Siap Ditandatangani', 'selesai' => 'PKB — Sudah Ditandatangani'][$mode] ?? 'Dashboard PKB';
$page_title = $mode_label;
include('../../views/layouts/admin_header.php');
?>

<main>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= $mode === 'ttd' ? 'Permohonan Siap Ditandatangani' : ($mode === 'selesai' ? 'Permohonan Sudah Ditandatangani' : 'Dashboard PKB') ?></h1>
            <p class="text-muted mb-0">Panel pengelolaan rekomendasi PKB — <?= e($username) ?> (<?= e(ucfirst($rules)) ?>)</p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Portal Publik PKB
            </a>
        </div>
    </div>

    <section class="section">
        <div class="container">

            <?php $st = $_GET['status'] ?? ''; ?>
            <?php if ($st === 'deleted'): ?>
                <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i>Data berhasil dihapus.</div>
            <?php elseif ($st === 'updated'): ?>
                <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i>Data berhasil diperbarui.</div>
            <?php elseif ($st === 'ok'): ?>
                <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i>Status berhasil diperbarui.</div>
            <?php elseif ($st === 'ttd'): ?>
                <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i>Dokumen berhasil ditandatangani.</div>
            <?php elseif ($st === 'error'): ?>
                <div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle me-1"></i>Gagal memproses. Silakan coba lagi.</div>
            <?php elseif ($st === 'alasan_wajib'): ?>
                <div class="alert alert-warning py-2"><i class="bi bi-exclamation-triangle me-1"></i>Alasan wajib diisi untuk status Reject.</div>
            <?php elseif ($st === 'invalid'): ?>
                <div class="alert alert-warning py-2"><i class="bi bi-exclamation-triangle me-1"></i>Parameter tidak valid.</div>
            <?php endif; ?>

            <!-- Mode toggle -->
            <div class="d-flex flex-wrap gap-2 mb-3">
                <a href="dashboard.php<?= $filter !== '' ? '?layanan=' . urlencode($filter) : '' ?>"
                   class="btn btn-sm <?= $mode === '' ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="bi bi-inboxes me-1"></i> Antrean Operasional
                </a>
                <a href="dashboard.php<?= ($filter !== '' ? '?layanan=' . urlencode($filter) . '&' : '?') ?>mode=ttd"
                   class="btn btn-sm <?= $mode === 'ttd' ? 'btn-warning' : 'btn-outline-warning' ?>">
                    <i class="bi bi-pen me-1"></i> Siap Ditandatangani
                    <span class="badge <?= $mode === 'ttd' ? 'bg-dark' : 'bg-secondary' ?>"><?= $stat_ttd['siap'] ?></span>
                </a>
                <a href="dashboard.php<?= ($filter !== '' ? '?layanan=' . urlencode($filter) . '&' : '?') ?>mode=selesai"
                   class="btn btn-sm <?= $mode === 'selesai' ? 'btn-dark' : 'btn-outline-dark' ?>">
                    <i class="bi bi-check2-all me-1"></i> Sudah Ditandatangani
                    <span class="badge <?= $mode === 'selesai' ? 'bg-light text-dark' : 'bg-secondary' ?>"><?= $stat_ttd['selesai'] ?></span>
                </a>
            </div>

            <!-- Kartu statistik (klik untuk filter) -->
            <div class="row g-3 mb-4">
                <?php foreach ($kartu as [$label, $nilai, $layanan, $icon, $warna, $url]): ?>
                    <?php
                    $url ??= $layanan !== ''
                        ? 'dashboard.php?layanan=' . e($layanan) . ($mode_qs !== '' ? '&' . $mode_qs : '')
                        : 'dashboard.php' . ($mode_qs !== '' ? '?' . $mode_qs : '');
                    $aktif = $layanan !== ''
                        ? ($filter === $layanan || ($layanan === 'numpang' && $filter === 'numpanguji') || ($layanan === 'rubah_bentuk' && str_starts_with($filter, 'rubah')))
                        : ($filter === '' && $mode === '');
                    ?>
                    <div class="col-6 col-lg-2">
                        <a href="<?= $url ?>" class="text-decoration-none">
                            <div class="card border h-100 text-center p-3 <?= $aktif ? 'border-primary' : '' ?>">
                                <i class="bi <?= e($icon) ?>" style="font-size:1.8rem;color:<?= e($warna) ?>"></i>
                                <div class="fs-3 fw-bold mt-1"><?= $nilai ?></div>
                                <div class="text-muted small"><?= e($label) ?></div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Navigasi cepat -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Manajemen Sub-Modul</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="pengajuan.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-circle"></i> Form Pengajuan</a>
                        <a href="cek_status.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i> Cek Status Publik</a>
                        <a href="trainers.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-people"></i> Pegawai PKB</a>
                    </div>
                </div>
            </div>

            <!-- Antrean pengajuan -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h5 class="card-title mb-0">
                            <?= $mode === 'ttd' ? 'Antrean Siap Ditandatangani' : ($mode === 'selesai' ? 'Data Sudah Ditandatangani' : 'Antrean Pengajuan') ?>
                            <span class="badge bg-secondary"><?= count($antrean) ?></span>
                        </h5>
                        <input type="search" id="cariAntrean" class="form-control form-control-sm" placeholder="Cari nomor uji / plat / nama / surat..." style="width:280px">
                        <a href="dashboard.php?<?= e(http_build_query(array_filter(['layanan' => $filter !== '' ? $filter : null, 'mode' => $mode !== '' ? $mode : null, 'ekspor' => 'csv']))) ?>"
                           class="btn btn-sm btn-outline-success" title="Ekspor CSV sesuai filter aktif"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
                    </div>
                    <ul class="nav nav-pills gap-2 mb-3">
                        <?php foreach ($pills as $key => $label): ?>
                            <li class="nav-item">
                                <a class="nav-link btn-sm py-1 <?= $filter === $key ? 'active' : '' ?>"
                                   href="dashboard.php<?= $key !== '' ? '?layanan=' . e($key) : '' ?><?= $mode_qs !== '' ? ($key !== '' ? '&' . $mode_qs : '?' . $mode_qs) : '' ?>"><?= e($label) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle" id="tabelAntrean">
                            <thead>
                                <tr>
                                    <th>Layanan</th>
                                    <th>Nomor Uji</th>
                                    <th>Nomor Kendaraan</th>
                                    <th>Nama Pemilik</th>
                                    <th>Nomor Surat</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!$antrean): ?>
                                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data<?= $mode === 'ttd' ? ' siap ditandatangani' : ($mode === 'selesai' ? ' yang sudah ditandatangani' : '') ?>.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($antrean as $row): ?>
                                    <?php $sv = $row['status_verifikasi'] ?? 'pending'; ?>
                                    <tr>
                                        <td><span class="badge bg-primary"><?= e($row['layanan']) ?></span></td>
                                        <td><?= e($row['nomor_uji']) ?></td>
                                        <td><?= e($row['nomor_kendaraan']) ?></td>
                                        <td><?= e($row['nama_pemilik']) ?></td>
                                        <td><?= e($row['nomor_surat']) ?></td>
                                        <td>
                                            <?php echo pkb_badge_status($sv); ?>
                                            <?php if (!empty($row['ditandatangani'])): ?>
                                                <span class="badge bg-dark"><i class="bi bi-pen"></i> <?= $mode === 'selesai' ? 'Sudah Ditandatangani' : 'Ditandatangani' ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($row['alasan_status'])): ?>
                                                <div class="text-muted small mt-1" style="max-width:220px"><?= e($row['alasan_status']) ?></div>
                                            <?php endif; ?>
                                            <?php if (!empty($row['penandatangan'])): ?>
                                                <div class="text-muted" style="font-size:.72rem"><i class="bi bi-person-badge"></i> Ditandatangani oleh: <strong><?= e($row['penandatangan']) ?></strong></div>
                                            <?php endif; ?>
                                            <?php if (!empty($row['verified_by'])): ?>
                                                <div class="text-muted" style="font-size:.72rem">oleh <?= e($row['verified_by']) ?><?= !empty($row['updated_status_at']) ? ' · ' . e(date('d-m-Y H:i', strtotime($row['updated_status_at']))) : '' ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= e(date('d-m-Y H:i', strtotime($row['created_at']))) ?></td>
                                        <td class="text-end text-nowrap">
                                            <a href="cetak.php?layanan=<?= e($row['layanan_key']) ?>&id=<?= (int)$row['id'] ?>" class="btn btn-success btn-sm" title="Cetak Surat Rekomendasi (PDF)" target="_blank"><i class="bi bi-printer"></i></a>
                                            <button type="button" class="btn btn-info btn-sm" title="Riwayat Nomor Uji"
                                                data-layanan="<?= e($row['layanan_key']) ?>" data-id="<?= (int)$row['id'] ?>"
                                                data-nomor="<?= e($row['nomor_uji']) ?>"
                                                onclick="pkbRiwayat(this)"><i class="bi bi-clock-history"></i></button>
                                            <?php if ($mode !== 'selesai'): ?>
                                                <a href="edit.php?layanan=<?= e($row['layanan_key']) ?>&id=<?= (int)$row['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                <a href="hapus.php?layanan=<?= e($row['layanan_key']) ?>&id=<?= (int)$row['id'] ?>&csrf_token=<?= e($csrf) ?>&kembali=<?= e(urlencode($kembali)) ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></a>
                                            <?php endif; ?>
                                            <?php if ($mode === 'ttd'): ?>
                                                <button type="button" class="btn btn-dark btn-sm" title="Setujui & Tandatangani"
                                                    data-layanan="<?= e($row['layanan_key']) ?>" data-id="<?= (int)$row['id'] ?>"
                                                    data-info="<?= e($row['nomor_uji'] . ' — ' . $row['nama_pemilik']) ?>"
                                                    onclick="pkbStatus(this, 'ttd')"><i class="bi bi-pen"></i></button>
                                                <button type="button" class="btn btn-outline-danger btn-sm" title="Kembalikan / Reject"
                                                    data-layanan="<?= e($row['layanan_key']) ?>" data-id="<?= (int)$row['id'] ?>"
                                                    data-info="<?= e($row['nomor_uji'] . ' — ' . $row['nama_pemilik']) ?>"
                                                    onclick="pkbStatus(this, 'reject')"><i class="bi bi-arrow-counterclockwise"></i></button>
                                            <?php elseif ($mode === 'selesai'): ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm" title="Kembalikan ke Pending"
                                                    data-layanan="<?= e($row['layanan_key']) ?>" data-id="<?= (int)$row['id'] ?>"
                                                    data-info="<?= e($row['nomor_uji'] . ' — ' . $row['nama_pemilik']) ?>"
                                                    onclick="pkbStatus(this, 'pending')"><i class="bi bi-arrow-counterclockwise"></i></button>
                                                <button type="button" class="btn btn-outline-danger btn-sm" title="Reject"
                                                    data-layanan="<?= e($row['layanan_key']) ?>" data-id="<?= (int)$row['id'] ?>"
                                                    data-info="<?= e($row['nomor_uji'] . ' — ' . $row['nama_pemilik']) ?>"
                                                    onclick="pkbStatus(this, 'reject')"><i class="bi bi-x-lg"></i></button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-success btn-sm" title="Approve"
                                                    data-layanan="<?= e($row['layanan_key']) ?>" data-id="<?= (int)$row['id'] ?>"
                                                    data-info="<?= e($row['nomor_uji'] . ' — ' . $row['nama_pemilik']) ?>"
                                                    onclick="pkbStatus(this, 'approve')"><i class="bi bi-check-lg"></i></button>
                                                <button type="button" class="btn btn-outline-warning btn-sm" title="Kembalikan ke Pending"
                                                    data-layanan="<?= e($row['layanan_key']) ?>" data-id="<?= (int)$row['id'] ?>"
                                                    data-info="<?= e($row['nomor_uji'] . ' — ' . $row['nama_pemilik']) ?>"
                                                    onclick="pkbStatus(this, 'pending')"><i class="bi bi-clock-history"></i></button>
                                                <button type="button" class="btn btn-outline-danger btn-sm" title="Reject"
                                                    data-layanan="<?= e($row['layanan_key']) ?>" data-id="<?= (int)$row['id'] ?>"
                                                    data-info="<?= e($row['nomor_uji'] . ' — ' . $row['nama_pemilik']) ?>"
                                                    onclick="pkbStatus(this, 'reject')"><i class="bi bi-x-lg"></i></button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>

<!-- Modal aksi status tunggal -->
<div class="modal fade" id="modalStatusPkb" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="status.php" id="formStatusPkb">
                <?= csrf_field() ?>
                <input type="hidden" name="layanan" id="fs_layanan">
                <input type="hidden" name="id" id="fs_id">
                <input type="hidden" name="status" id="fs_status">
                <input type="hidden" name="aksi" id="fs_aksi">
                <input type="hidden" name="kembali" value="<?= e($kembali) ?>">
                <div class="modal-header">
                    <h5 class="modal-title" id="msTitle">Ubah Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3" id="msIdentitas"></p>
                    <div id="msPenandatanganWrap" class="mb-3">
                        <label for="fs_penandatangan" class="form-label fw-semibold">Pegawai yang Menandatangani <span class="text-danger">*</span></label>
                        <?php if ($daftar_penandatangan): ?>
                            <select class="form-select" name="penandatangan" id="fs_penandatangan" required>
                                <option value="">— Pilih Pegawai —</option>
                                <?php foreach ($daftar_penandatangan as $pg): ?>
                                    <option value="<?= e($pg['nama']) ?>"><?= e($pg['nama']) ?><?= $pg['jabatan'] !== '' ? ' — ' . e($pg['jabatan']) : '' ?><?= $pg['nip'] !== '' ? ' (NIP ' . e($pg['nip']) . ')' : '' ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="text" class="form-control" name="penandatangan" id="fs_penandatangan" maxlength="150" placeholder="Nama pegawai penandatangan" required>
                        <?php endif; ?>
                        <div class="form-text">Nama ini akan tercetak pada dokumen rekomendasi.</div>
                    </div>
                    <div id="msAlasanWrap">
                        <label for="fs_alasan" class="form-label fw-semibold" id="msAlasanLabel">Catatan / Alasan</label>
                        <textarea class="form-control" name="alasan" id="fs_alasan" rows="3"></textarea>
                        <div class="form-text" id="msAlasanHelp"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="msSubmit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal riwayat nomor uji -->
<div class="modal fade" id="modalRiwayat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-clock-history me-1"></i> Riwayat Nomor Uji</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="isiRiwayat">
                <div class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm"></div> Memuat...</div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var cari = document.getElementById('cariAntrean');
    cari.addEventListener('input', function () {
        var q = cari.value.toLowerCase();
        document.querySelectorAll('#tabelAntrean tbody tr').forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
        });
    });

    var LABEL = {
        approve:  ['Setujui (Approve)', 'btn-success', 'Catatan persetujuan (opsional):'],
        pending:  ['Kembalikan ke Pending', 'btn-outline-warning', 'Catatan (opsional):'],
        reject:   ['Tolak (Reject)', 'btn-outline-danger', 'Alasan penolakan (wajib diisi):'],
        ttd:      ['Setujui & Tandatangani', 'btn-dark', 'Catatan tanda tangan (opsional):']
    };

    window.pkbStatus = function (btn, mode) {
        var d = btn.dataset;
        document.getElementById('fs_layanan').value = d.layanan;
        document.getElementById('fs_id').value = d.id;
        document.getElementById('fs_status').value = mode === 'ttd' ? 'approve' : mode;
        document.getElementById('fs_aksi').value = mode === 'ttd' ? 'ttd' : '';
        document.getElementById('msIdentitas').textContent = d.info || '';

        var penWrap = document.getElementById('msPenandatanganWrap');
        penWrap.style.display = (mode === 'ttd') ? '' : 'none';
        var penField = document.getElementById('fs_penandatangan');
        penField.required = (mode === 'ttd');
        penField.value = '';

        var cfg = LABEL[mode] || LABEL.pending;
        document.getElementById('msTitle').textContent = cfg[0];
        var submit = document.getElementById('msSubmit');
        submit.className = 'btn ' + cfg[1];
        submit.textContent = cfg[0];
        document.getElementById('msAlasanLabel').textContent = cfg[2];
        document.getElementById('msAlasanHelp').textContent = mode === 'reject'
            ? 'Alasan ini akan tampil kepada pemohon di halaman Cek Status.' : '';
        document.getElementById('fs_alasan').value = '';
        document.getElementById('fs_alasan').required = (mode === 'reject');

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalStatusPkb')).show();
    };

    window.pkbRiwayat = function (btn) {
        var isi = document.getElementById('isiRiwayat');
        isi.innerHTML = '<div class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm"></div> Memuat...</div>';
        var url = 'riwayat.php?layanan=' + encodeURIComponent(btn.dataset.layanan) + '&id=' + encodeURIComponent(btn.dataset.id);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRiwayat')).show();
        fetch(url).then(function (r) { return r.text(); }).then(function (html) {
            isi.innerHTML = html;
        }).catch(function () {
            isi.innerHTML = '<div class="alert alert-danger mb-0">Gagal memuat riwayat.</div>';
        });
    };

    document.getElementById('formStatusPkb').addEventListener('submit', function (ev) {
        if (document.getElementById('fs_status').value === 'reject' && document.getElementById('fs_alasan').value.trim() === '') {
            ev.preventDefault();
            document.getElementById('fs_alasan').classList.add('is-invalid');
            alert('Alasan penolakan wajib diisi.');
            return;
        }
        if (document.getElementById('fs_aksi').value === 'ttd' && document.getElementById('fs_penandatangan').value.trim() === '') {
            ev.preventDefault();
            alert('Pegawai penandatangan wajib dipilih.');
            return;
        }
    });
});
</script>

<?php include('../../views/layouts/admin_footer.php'); ?>
