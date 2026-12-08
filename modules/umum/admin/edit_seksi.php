<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: seksi.php'); exit; }

$stmt = $koneksi->prepare("SELECT * FROM seksi WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$seksi = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$seksi) { header('Location: seksi.php'); exit; }

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'seksi.php'
);

$bidang_options = [];
if ($res = $koneksi->query("SELECT nama_bidang FROM bidang ORDER BY nama_bidang")) {
    while ($r = $res->fetch_assoc()) { $bidang_options[] = $r['nama_bidang']; }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_seksi = trim((string)($_POST['nama_seksi'] ?? ''));
    $bidang     = trim((string)($_POST['bidang'] ?? ''));
    if ($nama_seksi === '' || $bidang === '') {
        $error = 'Nama seksi dan bidang harus diisi.';
    } else {
        $stmt = $koneksi->prepare("UPDATE seksi SET nama_seksi = ?, bidang = ? WHERE id = ?");
        $stmt->bind_param('ssi', $nama_seksi, $bidang, $id);
        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Seksi berhasil diperbarui.';
            header('Location: seksi.php');
            exit;
        }
        $error = 'Gagal memperbarui seksi.';
        $stmt->close();
    }
}

$page_title  = 'Edit Seksi';
$active_menu = 'tu-kepegawaian';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Seksi</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="edit_seksi.php?id=<?php echo (int)$id; ?>"><?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_seksi" class="form-label fw-semibold">Nama Seksi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_seksi" name="nama_seksi" value="<?php echo e($seksi['nama_seksi']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="bidang" class="form-label fw-semibold">Bidang <span class="text-danger">*</span></label>
                                <select class="form-select" id="bidang" name="bidang" required>
                                    <option value="">— Pilih Bidang —</option>
                                    <?php foreach ($bidang_options as $b): ?>
                                        <option value="<?php echo e($b); ?>" <?php echo $b === $seksi['bidang'] ? 'selected' : ''; ?>><?php echo e($b); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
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
