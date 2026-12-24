<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../assets/config.php';
require_once __DIR__ . '/_kendaraan_lib.php';
sim_require_login('../auth/login.php');

// Proses simpan (self-posting) — tetap di halaman ini (mode input cepat beruntun)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $res = armada_simpan_keluar($koneksi, $_POST);

    if (!$res['ok']) {
        $_SESSION['flash_error'] = $res['err'];
        header("Location: form_tambah_kendaraan_keluar.php");
        exit;
    }

    // Sticky asal terminal terakhir + pesan sukses ringan
    if (!empty($res['asal'])) $_SESSION['last_asal'] = $res['asal'];
    $_SESSION['flash_success'] = 'Kendaraan ' . $res['nomor'] . ' berhasil dicatat. Silakan lanjut input berikutnya.';

    if (!empty($_POST['lihat_data'])) {
        header("Location: info_terminal.php?pesan=simpan_sukses");
    } else {
        header("Location: form_tambah_kendaraan_keluar.php?ok=1");
    }
    exit;
}

$page_title  = 'Catat Armada Keluar';
$active_menu = 'terminal-armada';

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'info_terminal.php'
);

include_once '../../views/layouts/admin_header.php'; ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-box-arrow-up me-2 text-warning"></i>Catat Kendaraan Keluar</h5>
                    <div>
                        <a href="tambah_kendaraan.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-grid me-1"></i>Input Cepat</a>
                        <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Lihat Data</a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (!empty($_SESSION['flash_success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show"><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <?php include __DIR__ . '/_form_keluar.php'; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
