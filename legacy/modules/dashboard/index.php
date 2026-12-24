<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../assets/config.php';

// --- Role user ---
$nama = $_SESSION['username'] ?? '';
$rules = $_SESSION['rules'] ?? $_SESSION['role'] ?? '';
if ($rules === '' && $nama !== '') {
    $stmt_r = $koneksi->prepare("SELECT rules FROM admin WHERE username = ? LIMIT 1");
    if ($stmt_r) {
        $stmt_r->bind_param('s', $nama);
        $stmt_r->execute();
        $stmt_r->bind_result($rules);
        $stmt_r->fetch();
        $stmt_r->close();
        $_SESSION['rules'] = $rules;
    }
}
$role_label = ['kepala' => 'Kepala', 'admin' => 'Admin', 'staff' => 'Staff'][strtolower((string)$rules)] ?? 'Petugas';
$is_admin = in_array(strtolower((string)$rules), ['kepala', 'admin'], true);

// --- Statistik actionable lintas modul ---
$stat = ['pelayanan_pending' => 0, 'disposisi_pending' => 0, 'pinjaman_aktif' => 0, 'pkb_pending' => 0];
$q_pelayanan = "SELECT COUNT(*) FROM pelayananumum WHERE status = 'Pending'";
$q_disposisi = "SELECT COUNT(*) FROM disposisi WHERE status = 'Pending'";
$q_pinjam    = "SELECT COUNT(*) FROM pinjaman WHERE status = 'Belum Dikembalikan'";
$q_pkb       = "SELECT (SELECT COUNT(*) FROM mutasi_masuk) + (SELECT COUNT(*) FROM mutasi_keluar) + (SELECT COUNT(*) FROM numpanguji_masuk) + (SELECT COUNT(*) FROM numpanguji_keluar) + (SELECT COUNT(*) FROM rubah_bentuk) + (SELECT COUNT(*) FROM rubah_sifat)";
foreach (['pelayanan_pending' => $q_pelayanan, 'disposisi_pending' => $q_disposisi, 'pinjaman_aktif' => $q_pinjam, 'pkb_pending' => $q_pkb] as $k => $q) {
    if ($r = $koneksi->query($q)) {
        $stat[$k] = (int)$r->fetch_row()[0];
        $r->free();
    }
}

$page_title  = 'Command Center';
$active_menu = 'dashboard';
include('../../views/layouts/admin_header.php');
?>
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Selamat datang, <?= e($nama) ?></h1>
            <p class="text-muted mb-0">Peran: <span class="badge bg-primary"><?= e($role_label) ?></span> — berikut hal yang perlu tindakan Anda.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="../umum/admin/tambah_surat.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Surat</a>
            <a href="../umum/admin/pelayanan.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i> Pelayanan</a>
            <a href="../pkb/pengajuan.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i> Input PKB</a>
            <a href="../lalin/tambah_video.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i> Upload CCTV</a>
        </div>
    </div>

    <!-- Item yang butuh tindakan -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <a href="../umum/admin/pelayanan.php" class="text-decoration-none">
                <div class="card border-warning h-100"><div class="card-body text-center">
                    <h2 class="mb-0 text-warning"><?= (int)$stat['pelayanan_pending'] ?></h2>
                    <small class="text-muted">Pelayanan Pending</small>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="../umum/admin/disposisi.php" class="text-decoration-none">
                <div class="card border-warning h-100"><div class="card-body text-center">
                    <h2 class="mb-0 text-warning"><?= (int)$stat['disposisi_pending'] ?></h2>
                    <small class="text-muted">Disposisi Belum Selesai</small>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="../umum/admin/riwayat_pinjam.php" class="text-decoration-none">
                <div class="card border-info h-100"><div class="card-body text-center">
                    <h2 class="mb-0 text-info"><?= (int)$stat['pinjaman_aktif'] ?></h2>
                    <small class="text-muted">Peminjaman Aktif</small>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="../pkb/dashboard.php" class="text-decoration-none">
                <div class="card border-danger h-100"><div class="card-body text-center">
                    <h2 class="mb-0 text-danger"><?= (int)$stat['pkb_pending'] ?></h2>
                    <small class="text-muted">Pengajuan PKB</small>
                </div></div>
            </a>
        </div>
    </div>

    <!-- Akses cepat modul -->
    <h5 class="mb-3">Modul Kerja</h5>
    <div class="row g-3">
        <?php
        $modul = [
            ['Tata Usaha', 'Surat, disposisi, kepegawaian & inventaris', '../umum/admin/index.php', 'bi-briefcase', '#5578ff'],
            ['Terminal & Angkutan', 'Armada, retribusi & jadwal terminal', '../terminal/index.php', 'bi-bus-front', '#e80368'],
            ['Perparkiran & Retribusi', 'Lokasi parkir, pembayaran & laporan', '../parkir/index.php', 'bi-p-circle', '#47aeff'],
            ['Pengujian Kendaraan (PKB)', 'Rekomendasi mutasi, numpang uji & rubah', '../pkb/dashboard.php', 'bi-car-front', '#e361ff'],
            ['Lalu Lintas & CCTV', 'Live CCTV, ATCS & rekayasa lalu lintas', '../lalin/index.php', 'bi-camera-video', '#ffbb2c'],
        ];
        foreach ($modul as [$judul, $desc, $url, $icon, $warna]):
        ?>
            <div class="col-lg-4 col-md-6">
                <a href="<?= e($url) ?>" class="text-decoration-none">
                    <div class="card shadow-sm h-100">
                        <div class="card-body d-flex align-items-start gap-3">
                            <i class="bi <?= e($icon) ?> fs-2" style="color:<?= e($warna) ?>"></i>
                            <div>
                                <h6 class="mb-1"><?= e($judul) ?></h6>
                                <p class="text-muted small mb-0"><?= e($desc) ?></p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>

        <?php if ($is_admin): ?>
            <div class="col-lg-4 col-md-6">
                <a href="../pengaturan/panel.php" class="text-decoration-none">
                    <div class="card shadow-sm h-100 border-primary">
                        <div class="card-body d-flex align-items-start gap-3">
                            <i class="bi bi-gear fs-2 text-primary"></i>
                            <div>
                                <h6 class="mb-1">Pengaturan Sistem</h6>
                                <p class="text-muted small mb-0">Manajemen akun admin, testimoni &amp; layanan.</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include('../../views/layouts/admin_footer.php'); ?>
