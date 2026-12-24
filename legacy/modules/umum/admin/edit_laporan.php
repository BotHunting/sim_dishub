<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$id = (int)($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM laporan WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    header('Location: laporan.php');
    exit;
}

// Proses update (digabung dari proses_edit_laporan.php)
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal       = trim((string)($_POST['tanggal'] ?? ''));
    $nomor_surat   = trim((string)($_POST['nomor_surat'] ?? ''));
    $jenis_laporan = trim((string)($_POST['jenis_laporan'] ?? ''));
    $isi           = trim((string)($_POST['isi'] ?? ''));
    $status        = trim((string)($_POST['status'] ?? 'Pending'));
    $file_drive    = trim((string)($_POST['file_google_drive'] ?? ''));
    if ($file_drive === '') {
        $file_drive = $row['file_google_drive']; // pertahankan link lama
    }
    if (!in_array($status, ['Pending', 'Approved', 'Rejected'], true)) {
        $status = 'Pending';
    }
    if ($tanggal === '' || $nomor_surat === '' || $jenis_laporan === '' || $isi === '') {
        $error = 'Semua kolom wajib harus diisi.';
    } else {
        $stmt = $koneksi->prepare("UPDATE laporan SET tanggal=?, nomor_surat=?, jenis_laporan=?, isi=?, status=?, file_google_drive=? WHERE id=?");
        $stmt->bind_param('ssssssi', $tanggal, $nomor_surat, $jenis_laporan, $isi, $status, $file_drive, $id);
        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Laporan berhasil diperbarui.';
            header('Location: laporan.php');
            exit;
        }
        $error = 'Gagal memperbarui laporan.';
        $stmt->close();
    }
}

$page_title  = 'Edit Laporan';
$active_menu = 'tu-laporan';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Laporan</h5>
                    <a href="laporan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="edit_laporan.php?id=<?php echo (int)$id; ?>"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo e($row['tanggal']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="jenis_laporan" class="form-label fw-semibold">Jenis Laporan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis_laporan" name="jenis_laporan">
                                    <?php foreach (['Harian', 'Mingguan', 'Bulanan', 'Tahunan'] as $j): ?>
                                        <option value="<?php echo $j; ?>" <?php echo $row['jenis_laporan'] === $j ? 'selected' : ''; ?>><?php echo $j; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nomor_surat" value="<?php echo e($row['nomor_surat']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select" name="status">
                                    <?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?>
                                        <option value="<?php echo $s; ?>" <?php echo $row['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="isi" class="form-label fw-semibold">Isi Laporan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="isi" name="isi" rows="4" required><?php echo e($row['isi']); ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">File / Link Sebelumnya</label>
                                <?php if (!empty($row['file_google_drive'])): ?>
                                    <div><a href="<?php echo e($row['file_google_drive']); ?>" class="btn btn-sm btn-outline-info" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat File</a></div>
                                <?php else: ?>
                                    <span class="text-muted small">Tidak ada file sebelumnya.</span>
                                <?php endif; ?>
                                <div class="form-text mt-2">Link Google Drive baru (opsional — kosongkan bila tidak ingin mengubah).</div>
                                <input type="url" class="form-control" name="file_google_drive" value="<?php echo e($row['file_google_drive']); ?>" placeholder="https://drive.google.com/...">
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                            <a href="laporan.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
