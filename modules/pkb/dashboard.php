<?php
require_once __DIR__ . '/_init.php';

// ============================================================
// Dashboard Admin PKB — khusus role admin / Kepala
// ============================================================

sim_require_login('../auth/login.php');

// --- Cek role: hanya 'Kepala' atau 'admin' yang boleh masuk ---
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

if (!in_array(strtolower((string)$rules), ['kepala', 'admin'], true)) {
    http_response_code(403);
    exit('Akses ditolak: Dashboard Admin PKB hanya untuk role admin/Kepala.');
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

// --- Antrean pengajuan terbaru (UNION lintas 6 tabel) ---
$antrean = [];
$sql_antrean = "
    SELECT * FROM (
        SELECT 'mutasi_masuk' AS layanan_key, 'Mutasi Masuk' AS layanan, id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at FROM mutasi_masuk
        UNION ALL
        SELECT 'mutasi_keluar', 'Mutasi Keluar', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at FROM mutasi_keluar
        UNION ALL
        SELECT 'numpanguji_masuk', 'Numpang Uji Masuk', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at FROM numpanguji_masuk
        UNION ALL
        SELECT 'numpanguji_keluar', 'Numpang Uji Keluar', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at FROM numpanguji_keluar
        UNION ALL
        SELECT 'rubah_bentuk', 'Rubah Bentuk', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at FROM rubah_bentuk
        UNION ALL
        SELECT 'rubah_sifat', 'Rubah Sifat', id, nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at FROM rubah_sifat
    ) t ORDER BY created_at DESC LIMIT 15
";
$res_antrean = $koneksi->query($sql_antrean);
if ($res_antrean) {
    while ($row = $res_antrean->fetch_assoc()) {
        $antrean[] = $row;
    }
}

$csrf = csrf_token();
?>
<?php
$page_title  = 'Dashboard PKB';
$active_menu = 'pkb';
include('../../views/layouts/admin_header.php');
?>

<main>
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Dashboard Admin PKB</h1>
                        <p class="mb-0">Panel pengelolaan rekomendasi PKB — <?= e($username) ?> (<?= e(ucfirst($rules)) ?>)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container">

            <!-- Kartu statistik -->
            <div class="row gy-4 mb-4">
                <?php
                $kartu = [
                    ['Mutasi',            $stat['mutasi_masuk'] + $stat['mutasi_keluar'], 'dashboard.php',        'bi-arrow-left-right', '#5578ff'],
                    ['Numpang Uji',       $stat['numpanguji_masuk'] + $stat['numpanguji_keluar'], 'dashboard.php', 'bi-truck',            '#47aeff'],
                    ['Rubah Bentuk',      $stat['rubah_bentuk'],      'dashboard.php',      'bi-tools',            '#ffbb2c'],
                    ['Rubah Sifat',       $stat['rubah_sifat'],       'dashboard.php',      'bi-gear',             '#e361ff'],
                    ['Pegawai PKB',       $stat['pegawai_pkb'],       'trainers.php',       'bi-people',           '#2ecc71'],
                    ['Total Pengajuan',   array_sum($stat) - $stat['pegawai_pkb'], 'dashboard.php', 'bi-inboxes', '#e80368'],
                ];
                foreach ($kartu as [$label, $nilai, $url, $icon, $warna]):
                ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <a href="<?= e($url) ?>" class="text-decoration-none">
                            <div class="card border-0 shadow-sm h-100 text-center p-3">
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

            <!-- Antrean terbaru -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Antrean Pengajuan Terbaru</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Layanan</th>
                                    <th>Nomor Uji</th>
                                    <th>Nomor Kendaraan</th>
                                    <th>Nama Pemilik</th>
                                    <th>Nomor Surat</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!$antrean): ?>
                                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($antrean as $row): ?>
                                    <tr>
                                        <td><span class="badge bg-primary"><?= e($row['layanan']) ?></span></td>
                                        <td><?= e($row['nomor_uji']) ?></td>
                                        <td><?= e($row['nomor_kendaraan']) ?></td>
                                        <td><?= e($row['nama_pemilik']) ?></td>
                                        <td><?= e($row['nomor_surat']) ?></td>
                                        <td><?= e(date('d-m-Y H:i', strtotime($row['created_at']))) ?></td>
                                        <td class="text-end text-nowrap">
                                            <a href="edit.php?layanan=<?= e($row['layanan_key']) ?>&id=<?= (int)$row['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <a href="hapus.php?layanan=<?= e($row['layanan_key']) ?>&id=<?= (int)$row['id'] ?>&csrf_token=<?= e($csrf) ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></a>
                                            <a href="cetak.php?layanan=<?= e($row['layanan_key']) ?>&id=<?= (int)$row['id'] ?>" class="btn btn-success btn-sm" title="Cetak Surat Rekomendasi (PDF)" target="_blank"><i class="bi bi-printer"></i></a>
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

<?php include('../../views/layouts/admin_footer.php'); ?>
