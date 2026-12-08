<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../core/upload.php';
require_once '../../assets/config.php';
sim_require_login('../auth/login.php');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
$row = null;
if ($id) {
    $stmt = $koneksi->prepare("SELECT * FROM terminal WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
if (!$row) {
    header("Location: info_terminal.php");
    exit;
}

// URL kembali yang aman (dari parameter return atau referer)
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'info_terminal.php'
);

// Proses simpan perubahan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $lokasi      = trim($_POST['lokasi'] ?? '');
    $alamat      = trim($_POST['alamat'] ?? '');
    $keterangan  = trim($_POST['keterangan'] ?? '');

    $foto_path = null;
    if (!empty($_FILES['foto']['name'])) {
        $foto_path = sim_save_upload($_FILES['foto'], 'assets/img/terminal/');
        if ($foto_path === null) {
            $_SESSION['flash_error'] = 'Upload foto gagal. Pastikan file gambar maksimal 5MB.';
            header("Location: edit_terminal.php?id=" . (int)$row['id']);
            exit;
        }
    }

    if ($foto_path !== null) {
        $stmt = $koneksi->prepare("UPDATE terminal SET lokasi=?, alamat=?, keterangan=?, foto=? WHERE id=?");
        $stmt->bind_param("ssssi", $lokasi, $alamat, $keterangan, $foto_path, $id);
    } else {
        $stmt = $koneksi->prepare("UPDATE terminal SET lokasi=?, alamat=?, keterangan=? WHERE id=?");
        $stmt->bind_param("sssi", $lokasi, $alamat, $keterangan, $id);
    }
    $ok = $stmt && $stmt->execute();
    if ($stmt) $stmt->close();

    $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $ok
        ? 'Data terminal berhasil diperbarui.'
        : 'Gagal memperbarui data terminal.';
    header("Location: info_terminal.php?pesan=" . ($ok ? "edit_sukses" : "edit_gagal"));
    exit;
}

$page_title  = 'Edit Terminal';
$active_menu = 'terminal-data';
include_once '../../views/layouts/admin_header.php'; ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Terminal</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali ke Data Terminal</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <form method="post" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Lokasi Terminal</label>
                            <input type="text" class="form-control" name="lokasi" value="<?php echo e($row['lokasi']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" class="form-control" name="alamat" value="<?php echo e($row['alamat']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="3" required><?php echo e($row['keterangan']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto <small class="text-muted">(kosongkan jika tidak diganti)</small></label>
                            <input type="file" class="form-control" name="foto" accept="image/*">
                            <?php
                            $foto_db = trim((string)$row['foto']);
                            $foto_url = $foto_db !== '' ? 'assets/img/terminal/' . basename($foto_db) : '';
                            if ($foto_url !== '' && is_file(__DIR__ . '/' . $foto_url)):
                            ?>
                                <div class="mt-2"><img src="<?php echo e($foto_url); ?>" class="rounded border" width="90" height="90" style="object-fit:cover"><div class="form-text">Foto saat ini</div></div>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary ms-2" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
