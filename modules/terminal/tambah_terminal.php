<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../core/upload.php';
sim_require_login('../auth/login.php');
require_once '../../assets/config.php';

// Proses simpan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $lokasi      = trim($_POST['lokasi'] ?? '');
    $alamat      = trim($_POST['alamat'] ?? '');
    $keterangan  = trim($_POST['keterangan'] ?? '');

    $gagal = function (string $msg): void {
        $_SESSION['flash_error'] = $msg;
        header("Location: tambah_terminal.php");
        exit;
    };

    if ($lokasi === '' || $alamat === '' || $keterangan === '') {
        $gagal('Data form tidak lengkap. Periksa kembali isian.');
    }

    $nama_foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $nama_foto = sim_save_upload($_FILES['foto'], 'assets/img/terminal/');
        if ($nama_foto === null) {
            $gagal('Upload foto gagal. Pastikan file gambar maksimal 5MB.');
        }
    }

    $stmt = $koneksi->prepare("INSERT INTO terminal (lokasi, alamat, keterangan, foto) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        error_log('tambah_terminal prepare: ' . $koneksi->error);
        $gagal('Terjadi kesalahan sistem. Silakan coba lagi.');
    }
    $stmt->bind_param("ssss", $lokasi, $alamat, $keterangan, $nama_foto);
    if (!$stmt->execute()) {
        error_log('tambah_terminal execute: ' . $stmt->error);
        $err = $stmt->error;
        $stmt->close();
        $gagal('Gagal menyimpan data terminal.');
    }
    $stmt->close();

    $_SESSION['flash_success'] = 'Terminal berhasil ditambahkan.';
    header("Location: info_terminal.php?pesan=simpan_sukses");
    exit;
}

$page_title  = 'Tambah Terminal';
$active_menu = 'terminal-data';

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
                    <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Tambah Terminal Baru</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali ke Data Terminal</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <form method="post" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Terminal</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Terminal</label>
                            <input type="text" class="form-control" id="alamat" name="alamat" required>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Terminal</button>
                        <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary ms-2" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
