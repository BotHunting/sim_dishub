<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_surat       = trim((string)($_POST['nomor_surat'] ?? ''));
    $jenis_pengawasan = trim((string)($_POST['jenis_pengawasan'] ?? ''));
    $tanggal          = trim((string)($_POST['tanggal'] ?? ''));
    $deskripsi        = trim((string)($_POST['deskripsi'] ?? ''));
    $status           = (string)($_POST['status'] ?? 'Pending');
    $file_gd          = trim((string)($_POST['file_google_drive'] ?? ''));

    if ($nomor_surat === '' || $jenis_pengawasan === '' || $tanggal === '' || $deskripsi === '' || $file_gd === '') {
        $error = 'Semua kolom harus diisi.';
    } elseif (!in_array($status, ['Pending', 'Approved', 'Rejected'], true)) {
        $error = 'Status tidak valid.';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO pengawasan (nomor_surat, jenis_pengawasan, tanggal, deskripsi, status, file_google_drive) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $nomor_surat, $jenis_pengawasan, $tanggal, $deskripsi, $status, $file_gd);
        if ($stmt->execute()) {
            sim_audit_log($koneksi, 'umum', 'tambah', 'pengawasan', $stmt->insert_id, 'Tambah SPT/pengawasan');
            $_SESSION['flash_success'] = 'SPT berhasil ditambahkan.';
            header('Location: pengawasan.php');
            exit;
        }
        $error = 'Gagal menambahkan SPT.';
        $stmt->close();
    }
}

$page_title  = 'Tambah SPT';
$active_menu = 'tu-spt';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Tambah Surat Perintah Tugas</h5>
                    <a href="pengawasan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="tambah_pengawasan.php"><?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nomor_surat" class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="<?php echo e($_POST['nomor_surat'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="jenis_pengawasan" class="form-label fw-semibold">Jenis SPT <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="jenis_pengawasan" name="jenis_pengawasan" value="<?php echo e($_POST['jenis_pengawasan'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo e($_POST['tanggal'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="Pending" <?php echo ($_POST['status'] ?? 'Pending') === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Approved" <?php echo ($_POST['status'] ?? '') === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="Rejected" <?php echo ($_POST['status'] ?? '') === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="file_google_drive" class="form-label fw-semibold">Link Google Drive <span class="text-danger">*</span></label>
                                <input type="url" class="form-control" id="file_google_drive" name="file_google_drive" value="<?php echo e($_POST['file_google_drive'] ?? ''); ?>" placeholder="https://drive.google.com/..." required>
                            </div>
                            <div class="col-12">
                                <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?php echo e($_POST['deskripsi'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan SPT</button>
                            <a href="pengawasan.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
