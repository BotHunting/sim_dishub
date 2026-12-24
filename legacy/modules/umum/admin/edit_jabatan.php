<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: jabatan.php'); exit; }

$stmt = $koneksi->prepare("SELECT * FROM jabatan WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$jabatan = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$jabatan) { header('Location: jabatan.php'); exit; }

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'jabatan.php'
);

$seksi_options = [];
if ($res = $koneksi->query("SELECT DISTINCT nama_seksi FROM seksi ORDER BY nama_seksi")) {
    while ($r = $res->fetch_assoc()) { $seksi_options[] = $r['nama_seksi']; }
}
$bidang_options = [];
if ($res = $koneksi->query("SELECT nama_bidang FROM bidang ORDER BY nama_bidang")) {
    while ($r = $res->fetch_assoc()) { $bidang_options[] = $r['nama_bidang']; }
}

$error = '';
$success = '';

// Form 1: data jabatan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_perubahan'])) {
    $nama_jabatan = trim((string)($_POST['nama_jabatan'] ?? ''));
    $seksi        = trim((string)($_POST['seksi'] ?? ''));
    $bidang       = trim((string)($_POST['bidang'] ?? ''));
    if ($nama_jabatan === '') {
        $error = 'Nama jabatan harus diisi.';
    } else {
        $stmt = $koneksi->prepare("UPDATE jabatan SET nama_jabatan = ?, seksi = ?, bidang = ? WHERE id = ?");
        $stmt->bind_param('sssi', $nama_jabatan, $seksi, $bidang, $id);
        if ($stmt->execute()) {
            $jabatan['nama_jabatan'] = $nama_jabatan;
            $jabatan['seksi'] = $seksi;
            $jabatan['bidang'] = $bidang;
            $success = 'Data jabatan berhasil diperbarui.';
        } else {
            $error = 'Gagal memperbarui jabatan.';
        }
        $stmt->close();
    }
}

// Form 2: link ANJAB (Google Drive / file)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_link'])) {
    $link = trim((string)($_POST['link_google_drive'] ?? ''));
    $stmt = $koneksi->prepare("UPDATE jabatan SET anjab = ? WHERE id = ?");
    $stmt->bind_param('si', $link, $id);
    if ($stmt->execute()) {
        $jabatan['anjab'] = $link;
        $success = 'Link ANJAB berhasil disimpan.';
    } else {
        $error = 'Gagal menyimpan link.';
    }
    $stmt->close();
}

$page_title  = 'Edit Jabatan';
$active_menu = 'tu-kepegawaian';
include_once 'header.php';
?>
<div class="container-fluid">
    <?php if ($success !== ''): ?><div class="alert alert-success alert-dismissible fade show"><?php echo e($success); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-danger alert-dismissible fade show"><?php echo e($error); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Jabatan</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <form method="post" action="edit_jabatan.php?id=<?php echo (int)$id; ?>"><?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="nama_jabatan" class="form-label fw-semibold">Nama Jabatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_jabatan" name="nama_jabatan" value="<?php echo e($jabatan['nama_jabatan']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="seksi" class="form-label fw-semibold">Seksi <span class="text-danger">*</span></label>
                                <select class="form-select" id="seksi" name="seksi" required>
                                    <option value="">— Pilih Seksi —</option>
                                    <?php foreach ($seksi_options as $s): ?>
                                        <option value="<?php echo e($s); ?>" <?php echo $s === $jabatan['seksi'] ? 'selected' : ''; ?>><?php echo e($s); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="bidang" class="form-label fw-semibold">Bidang <span class="text-danger">*</span></label>
                                <select class="form-select" id="bidang" name="bidang" required>
                                    <option value="">— Pilih Bidang —</option>
                                    <?php foreach ($bidang_options as $b): ?>
                                        <option value="<?php echo e($b); ?>" <?php echo $b === $jabatan['bidang'] ? 'selected' : ''; ?>><?php echo e($b); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" name="simpan_perubahan" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                            <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>ANJAB / Link Google Drive</h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($jabatan['anjab'])): ?>
                        <?php $anjab_href = (strpos($jabatan['anjab'], 'http') === 0) ? $jabatan['anjab'] : '../view_file.php?file=' . urlencode(basename($jabatan['anjab'])); ?>
                        <p class="mb-2">File saat ini: <a href="<?php echo e($anjab_href); ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat ANJAB</a></p>
                    <?php endif; ?>
                    <form method="post" action="edit_jabatan.php?id=<?php echo (int)$id; ?>"><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="link_google_drive" class="form-label fw-semibold">Link Google Drive / File ANJAB</label>
                            <input type="text" class="form-control" id="link_google_drive" name="link_google_drive" value="<?php echo e($jabatan['anjab']); ?>">
                        </div>
                        <button type="submit" name="simpan_link" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan Link</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
