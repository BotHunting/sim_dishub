<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$id_bidang = (int)($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM bidang WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id_bidang);
$stmt->execute();
$bidang = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$bidang) {
    header('Location: bidang.php');
    exit;
}

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'bidang.php'
);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_bidang = trim((string)($_POST['nama_bidang'] ?? ''));
    if ($nama_bidang === '') {
        $error = 'Nama bidang harus diisi.';
    } else {
        $stmt = $koneksi->prepare("UPDATE bidang SET nama_bidang = ? WHERE id = ?");
        $stmt->bind_param('si', $nama_bidang, $id_bidang);
        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Bidang berhasil diperbarui.';
            header('Location: bidang.php');
            exit;
        }
        $error = 'Gagal memperbarui bidang.';
        $stmt->close();
    }
}

$page_title  = 'Edit Bidang';
$active_menu = 'tu-kepegawaian';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Bidang</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="edit_bidang.php?id=<?php echo (int)$id_bidang; ?>"><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="nama_bidang" class="form-label fw-semibold">Nama Bidang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_bidang" name="nama_bidang" value="<?php echo e($bidang['nama_bidang']); ?>" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                            <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
