<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM pengawasan WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$d) {
    header('Location: pengawasan.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_surat       = trim((string)($_POST['nomor_surat'] ?? ''));
    $jenis_pengawasan  = trim((string)($_POST['jenis_pengawasan'] ?? ''));
    $tanggal           = trim((string)($_POST['tanggal'] ?? ''));
    $deskripsi         = trim((string)($_POST['deskripsi'] ?? ''));
    $status            = trim((string)($_POST['status'] ?? 'Pending'));
    $file_drive        = trim((string)($_POST['file_google_drive'] ?? ''));
    if ($file_drive === '') {
        $file_drive = $d['file_google_drive']; // pertahankan link lama bila kosong
    }
    if (!in_array($status, ['Pending', 'Approved', 'Rejected'], true)) {
        $status = 'Pending';
    }
    if ($nomor_surat === '' || $jenis_pengawasan === '' || $tanggal === '' || $deskripsi === '') {
        $error = 'Semua kolom wajib harus diisi.';
    } else {
        $stmt = $koneksi->prepare("UPDATE pengawasan SET nomor_surat=?, jenis_pengawasan=?, tanggal=?, deskripsi=?, status=?, file_google_drive=? WHERE id=?");
        $stmt->bind_param('ssssssi', $nomor_surat, $jenis_pengawasan, $tanggal, $deskripsi, $status, $file_drive, $id);
        if ($stmt->execute()) {
            sim_audit_log($koneksi, 'umum', 'edit', 'pengawasan', $id, 'Edit SPT/pengawasan');
            $_SESSION['flash_success'] = 'Data pengawasan berhasil diperbarui.';
            header('Location: pengawasan.php');
            exit;
        }
        $error = 'Gagal memperbarui data.';
        $stmt->close();
    }
}

$page_title  = 'Edit Surat Perintah';
$active_menu = 'tu-spt';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Surat Perintah Tugas</h5>
                    <a href="pengawasan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="edit_pengawasan.php?id=<?php echo (int)$id; ?>"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="nomor_surat" class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="<?php echo e($d['nomor_surat']); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo e($d['tanggal']); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="jenis_pengawasan" class="form-label fw-semibold">Jenis SPT <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="jenis_pengawasan" name="jenis_pengawasan" value="<?php echo e($d['jenis_pengawasan']); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?php echo e($d['deskripsi']); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?>
                                        <option value="<?php echo $s; ?>" <?php echo $d['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">File / Link Sebelumnya</label>
                                <?php if (!empty($d['file_google_drive'])): ?>
                                    <div><a href="<?php echo e($d['file_google_drive']); ?>" class="btn btn-sm btn-outline-info" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat File</a></div>
                                <?php else: ?>
                                    <span class="text-muted small">Tidak ada file sebelumnya.</span>
                                <?php endif; ?>
                                <div class="form-text mt-2">Link Google Drive baru (opsional — kosongkan bila tidak ingin mengubah).</div>
                                <input type="url" class="form-control" name="file_google_drive" value="<?php echo e($d['file_google_drive']); ?>" placeholder="https://drive.google.com/...">
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                            <a href="pengawasan.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
