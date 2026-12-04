<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../assets/config.php';

// ============================================================
// Transparansi Data — Open Data Dishub Fakfak
// Seluruh angka diambil real-time dari database dishub_sim.
// ============================================================

function tr_count(mysqli $db, string $tabel): int
{
    $allowed = [
        'pegawai', 'bidang', 'seksi', 'jabatan', 'admin',
        'pelayananumum', 'disposisi', 'suratmenyurat', 'pengawasan', 'pengelolaan', 'pinjaman',
        'kendaraan', 'kendaraan_masuk', 'kendaraan_keluar', 'terminal', 'petugas',
        'parkir', 'petugas_parkir', 'laporan_parkir',
        'pegawai_pkb', 'mutasi_masuk', 'mutasi_keluar', 'numpanguji_masuk', 'numpanguji_keluar', 'rubah_bentuk', 'rubah_sifat',
        'video_cctv', 'riwayat_absensi', 'testimoni_home', 'testimoni_pegawai', 'testimoni_pelayanan', 'testimoni_sistem',
    ];
    if (!in_array($tabel, $allowed, true)) return 0;
    $r = $db->query("SELECT COUNT(*) AS c FROM `$tabel`");
    return $r ? (int)$r->fetch_assoc()['c'] : 0;
}

// Statistik per bidang kepegawaian
$per_bidang = [];
$res = $koneksi->query("SELECT bidang, COUNT(*) AS total FROM pegawai GROUP BY bidang ORDER BY total DESC");
if ($res) while ($r = $res->fetch_assoc()) $per_bidang[] = $r;

// Lokasi parkir resmi
$lokasi_parkir = [];
$res = $koneksi->query("SELECT lokasi, alamat, keterangan FROM parkir ORDER BY lokasi");
if ($res) while ($r = $res->fetch_assoc()) $lokasi_parkir[] = $r;

// Rata-rata retribusi terminal per kendaraan keluar
$avg_retribusi = 0;
$res = $koneksi->query("SELECT AVG(retribusi) AS avg_r FROM kendaraan_keluar");
if ($res && ($r = $res->fetch_assoc())) $avg_retribusi = (float)($r['avg_r'] ?? 0);

// CCTV aktif
$total_cctv = tr_count($koneksi, 'video_cctv');

// Statistik layanan PKB
$pkb = [
    'Mutasi'        => tr_count($koneksi, 'mutasi_masuk') + tr_count($koneksi, 'mutasi_keluar'),
    'Numpang Uji'   => tr_count($koneksi, 'numpanguji_masuk') + tr_count($koneksi, 'numpanguji_keluar'),
    'Rubah Bentuk'  => tr_count($koneksi, 'rubah_bentuk'),
    'Rubah Sifat'   => tr_count($koneksi, 'rubah_sifat'),
    'Pegawai PKB'   => tr_count($koneksi, 'pegawai_pkb'),
];

$stat_modul = [
    'Pegawai Dishub'        => tr_count($koneksi, 'pegawai'),
    'Bidang / Seksi'        => tr_count($koneksi, 'bidang') + tr_count($koneksi, 'seksi'),
    'Pelayanan Umum'        => tr_count($koneksi, 'pelayananumum'),
    'Surat Menyurat'        => tr_count($koneksi, 'suratmenyurat'),
    'Disposisi'             => tr_count($koneksi, 'disposisi'),
    'Armada Terminal'       => tr_count($koneksi, 'kendaraan_masuk') + tr_count($koneksi, 'kendaraan_keluar'),
    'Terminal Aktif'        => tr_count($koneksi, 'terminal'),
    'Petugas Terminal'      => tr_count($koneksi, 'petugas'),
    'Kendaraan Parkir'      => tr_count($koneksi, 'kendaraan'),
    'Lokasi Parkir Resmi'   => tr_count($koneksi, 'parkir'),
    'Petugas Parkir'        => tr_count($koneksi, 'petugas_parkir'),
    'Laporan Parkir'        => tr_count($koneksi, 'laporan_parkir'),
    'Live CCTV'             => $total_cctv,
    'Riwayat Absensi'       => tr_count($koneksi, 'riwayat_absensi'),
];
?>
<?php include("../../views/layouts/header.php"); ?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Transparansi Data</h1>
                        <p class="mb-0">Pusat data terbuka (Open Data) Dinas Perhubungan Kabupaten Fakfak — seluruh angka diperbarui real-time dari database.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik per Bidang -->
    <section class="section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Kepegawaian per Bidang</h2>
            <p>Distribusi aparatur Dishub Fakfak</p>
        </div>
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Total Pegawai</h5>
                            <p class="display-6 fw-bold text-primary mb-0"><?= tr_count($koneksi, 'pegawai') ?></p>
                            <small class="text-muted"> Aparatur Dishub tercatat</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light"><tr><th>Bidang</th><th class="text-end">Jumlah Pegawai</th></tr></thead>
                            <tbody>
                                <?php if (!$per_bidang): ?>
                                    <tr><td colspan="2" class="text-center text-muted">Belum ada data pegawai.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($per_bidang as $b): ?>
                                    <tr><td><?= e($b['bidang']) ?></td><td class="text-end"><?= (int)$b['total'] ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Layanan per Modul -->
    <section class="section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Statistik Layanan</h2>
            <p>Akumulasi data operasional seluruh modul</p>
        </div>
        <div class="container">
            <div class="row gy-4">
                <?php foreach ($stat_modul as $label => $nilai): ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="card shadow-sm text-center h-100">
                            <div class="card-body">
                                <div class="fs-3 fw-bold"><?= $nilai ?></div>
                                <small class="text-muted"><?= e($label) ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Statistik PKB -->
    <section class="section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Rekomendasi PKB</h2>
            <p>Total pengajuan per layanan</p>
        </div>
        <div class="container">
            <div class="row gy-4">
                <?php foreach ($pkb as $label => $nilai): ?>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="card shadow-sm text-center h-100">
                            <div class="card-body">
                                <div class="fs-3 fw-bold"><?= $nilai ?></div>
                                <small class="text-muted"><?= e($label) ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="col-lg-2 col-md-4 col-6 d-flex">
                    <a href="../pkb/cek_status.php" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center">
                        <i class="bi bi-search"></i>&nbsp;Cek Status Berkas
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Lokasi Parkir Resmi -->
    <section class="section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Lokasi Parkir Resmi</h2>
            <p>Titik parkir resmi di bawah pengelolaan Dishub — waspada pungli</p>
        </div>
        <div class="container">
            <div class="row gy-4">
                <?php if (!$lokasi_parkir): ?>
                    <div class="col-12"><div class="alert alert-info">Data lokasi parkir segera diperbarui.</div></div>
                <?php endif; ?>
                <?php foreach ($lokasi_parkir as $lp): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?= e($lp['lokasi']) ?></h5>
                                <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> <?= e($lp['alamat']) ?></p>
                                <p class="small mb-0"><?= e($lp['keterangan']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="text-muted small mt-3">
                <i class="bi bi-info-circle"></i> Rata-rata retribusi terminal tercatat <strong>Rp <?= number_format($avg_retribusi, 0, ',', '.') ?></strong> per kendaraan.
                Tarif resmi dapat diverifikasi di masing-masing modul layanan.
            </p>
        </div>
    </section>

</main>
<?php include("../../views/layouts/footer.php"); ?>
