<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../assets/config.php';
require_once __DIR__ . '/_kendaraan_lib.php';
armada_ensure_jenis($koneksi);
sim_require_login('../auth/login.php');

// Proses simpan cepat (self-posting via tab armada_mode)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $mode = $_POST['armada_mode'] ?? '';
    $res  = $mode === 'keluar'
        ? armada_simpan_keluar($koneksi, $_POST)
        : armada_simpan_masuk($koneksi, $_POST);

    if (!$res['ok']) {
        $_SESSION['flash_error'] = $res['err'];
    } else {
        if (!empty($res['asal'])) {
            $_SESSION[$mode === 'keluar' ? 'last_asal' : 'last_terminal'] = $res['asal'];
        }
        $_SESSION['flash_success'] = 'Kendaraan ' . $res['nomor'] . ' berhasil dicatat. Silakan lanjut input berikutnya.';
    }
    header("Location: tambah_kendaraan.php?tab=" . ($mode === 'keluar' ? 'keluar' : 'masuk') . '&ok=1');
    exit;
}

// Statistik singkat armada bulan ini
$stat = ['masuk' => 0, 'keluar' => 0, 'retribusi' => 0];
if ($r = $koneksi->query("SELECT COUNT(*) c FROM kendaraan_masuk WHERE MONTH(waktu_kedatangan)=MONTH(CURDATE()) AND YEAR(waktu_kedatangan)=YEAR(CURDATE())")) {
    $stat['masuk'] = (int)$r->fetch_assoc()['c'];
}
if ($r = $koneksi->query("SELECT COUNT(*) c, COALESCE(SUM(retribusi),0) t FROM kendaraan_keluar WHERE MONTH(waktu_keberangkatan)=MONTH(CURDATE()) AND YEAR(waktu_keberangkatan)=YEAR(CURDATE())")) {
    $row = $r->fetch_assoc();
    $stat['keluar'] = (int)$row['c'];
    $stat['retribusi'] = (float)$row['t'];
}

// 5 riwayat input terakhir hari ini (gabungan masuk & keluar)
$riwayat = [];
if ($r = $koneksi->query("SELECT 'Masuk' AS jenis, waktu_kedatangan AS waktu, nomor_kendaraan, jenis_angkutan, trayek, jumlah_penumpang_masuk AS penumpang, asal_terminal AS terminal FROM kendaraan_masuk WHERE DATE(waktu_kedatangan)=CURDATE()
                          UNION ALL
                          SELECT 'Keluar', waktu_keberangkatan, nomor_kendaraan, jenis_angkutan, trayek, jumlah_penumpang_keluar, tujuan_terminal FROM kendaraan_keluar WHERE DATE(waktu_keberangkatan)=CURDATE()
                          ORDER BY waktu DESC LIMIT 5")) {
    while ($row = $r->fetch_assoc()) $riwayat[] = $row;
}

$tab_aktif = ($_GET['tab'] ?? '') === 'keluar' ? 'keluar' : 'masuk';
$page_title  = 'Armada Masuk & Keluar';
$active_menu = 'terminal-armada';

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'info_terminal.php'
);

include_once '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-box-arrow-in-down fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['masuk']; ?></div><div class="text-muted small">Armada Masuk Bulan Ini</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-box-arrow-up fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['keluar']; ?></div><div class="text-muted small">Armada Keluar Bulan Ini</div></div>
            </div></div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-cash-coin fs-5"></i></div>
                <div><div class="fs-4 fw-bold">Rp <?php echo number_format($stat['retribusi'], 0, ',', '.'); ?></div><div class="text-muted small">Retribusi Bulan Ini</div></div>
            </div></div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Form input cepat -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="tabArmada" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?php echo $tab_aktif === 'masuk' ? 'active' : ''; ?>" data-bs-toggle="tab" data-bs-target="#paneMasuk" type="button" role="tab">
                                <i class="bi bi-box-arrow-in-down me-1 text-success"></i>Kendaraan Masuk
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?php echo $tab_aktif === 'keluar' ? 'active' : ''; ?>" data-bs-toggle="tab" data-bs-target="#paneKeluar" type="button" role="tab">
                                <i class="bi bi-box-arrow-up me-1 text-warning"></i>Kendaraan Keluar
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade <?php echo $tab_aktif === 'masuk' ? 'show active' : ''; ?>" id="paneMasuk" role="tabpanel">
                            <?php
                            $armada_form_action = 'tambah_kendaraan.php';
                            $armada_id_suffix   = '_mk';
                            include __DIR__ . '/_form_masuk.php';
                            ?>
                        </div>
                        <div class="tab-pane fade <?php echo $tab_aktif === 'keluar' ? 'show active' : ''; ?>" id="paneKeluar" role="tabpanel">
                            <?php
                            $armada_id_suffix   = '_kl';
                            include __DIR__ . '/_form_keluar.php';
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat 5 input terakhir hari ini -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>5 Input Terakhir Hari Ini</h6>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Semua Data</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Waktu</th><th>Jenis</th><th>Kendaraan</th><th>Tujuan/Terminal</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($riwayat as $row): ?>
                                <tr>
                                    <td class="text-nowrap"><?php echo e(date('H:i', strtotime($row['waktu']))); ?></td>
                                    <td><span class="badge bg-<?php echo $row['jenis'] === 'Masuk' ? 'success' : 'warning text-dark'; ?>"><?php echo e($row['jenis']); ?></span></td>
                                    <td class="fw-semibold"><?php echo e($row['nomor_kendaraan']); ?>
                                        <?php if (!empty($row['jenis_angkutan'])): ?><span class="badge bg-info text-dark"><?php echo e($row['jenis_angkutan']); ?></span><?php endif; ?>
                                        <div class="text-muted small"><?php echo e($row['trayek']); ?> · <?php echo (int)$row['penumpang']; ?> org</div></td>
                                    <td><?php echo e($row['terminal']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($riwayat)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada input hari ini.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
