<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$seksi_options = [];
if ($res = $koneksi->query("SELECT DISTINCT nama_seksi FROM seksi ORDER BY nama_seksi")) {
    while ($r = $res->fetch_assoc()) { $seksi_options[] = $r['nama_seksi']; }
}
$bidang_options = [];
if ($res = $koneksi->query("SELECT nama_bidang FROM bidang ORDER BY nama_bidang")) {
    while ($r = $res->fetch_assoc()) { $bidang_options[] = $r['nama_bidang']; }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seksi         = trim((string)($_POST['seksi'] ?? ''));
    $nama_jabatan  = trim((string)($_POST['nama_jabatan'] ?? ''));
    $bidang        = trim((string)($_POST['bidang'] ?? ''));
    $link_gdrive   = trim((string)($_POST['link_google_drive'] ?? ''));
    if ($seksi === '' || $nama_jabatan === '' || $bidang === '' || $link_gdrive === '') {
        $error = 'Seksi, nama jabatan, bidang, dan link Google Drive harus diisi.';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO jabatan (bidang, seksi, nama_jabatan, anjab) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $bidang, $seksi, $nama_jabatan, $link_gdrive);
        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Jabatan berhasil ditambahkan.';
            header('Location: jabatan.php');
            exit;
        }
        $error = 'Gagal menambahkan jabatan.';
        $stmt->close();
    }
}

$page_title  = 'Tambah Jabatan';
$active_menu = 'tu-kepegawaian';

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'jabatan.php'
);

include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Tambah Jabatan</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="tambah_jabatan.php"><?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="bidang" class="form-label fw-semibold">Bidang <span class="text-danger">*</span></label>
                                <select class="form-select" id="bidang" name="bidang" required>
                                    <option value="">— Pilih Bidang —</option>
                                    <?php foreach ($bidang_options as $b): ?>
                                        <option value="<?php echo e($b); ?>" <?php echo ($_POST['bidang'] ?? '') === $b ? 'selected' : ''; ?>><?php echo e($b); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="seksi" class="form-label fw-semibold">Seksi <span class="text-danger">*</span></label>
                                <select class="form-select" id="seksi" name="seksi" required>
                                    <option value="">— Pilih Seksi —</option>
                                    <?php foreach ($seksi_options as $s): ?>
                                        <option value="<?php echo e($s); ?>" <?php echo ($_POST['seksi'] ?? '') === $s ? 'selected' : ''; ?>><?php echo e($s); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label for="nama_jabatan" class="form-label fw-semibold">Nama Jabatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_jabatan" name="nama_jabatan" value="<?php echo e($_POST['nama_jabatan'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="link_google_drive" class="form-label fw-semibold">Link Google Drive (ANJAB) <span class="text-danger">*</span></label>
                                <input type="url" class="form-control" id="link_google_drive" name="link_google_drive" value="<?php echo e($_POST['link_google_drive'] ?? ''); ?>" placeholder="https://drive.google.com/..." required>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                            <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
