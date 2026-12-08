<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM pelayananumum WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    header('Location: pelayanan.php');
    exit;
}

// Proses update (digabung dari proses_edit_layanan.php)
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal           = trim((string)($_POST['tanggal'] ?? ''));
    $nama_layanan      = trim((string)($_POST['nama_layanan'] ?? ''));
    $deskripsi         = trim((string)($_POST['deskripsi'] ?? ''));
    $pemohon           = trim((string)($_POST['pemohon'] ?? ''));
    $status            = trim((string)($_POST['status'] ?? 'Pending'));
    $file_google_drive = trim((string)($_POST['file_google_drive'] ?? ''));

    if (!in_array($status, ['Pending', 'Approved', 'Rejected'], true)) {
        $status = 'Pending';
    }
    if ($nama_layanan === '' || $pemohon === '' || $file_google_drive === '') {
        $error = 'Semua kolom harus diisi termasuk link Google Drive.';
    } else {
        $stmt = $koneksi->prepare("UPDATE pelayananumum SET tanggal=?, nama_layanan=?, deskripsi=?, pemohon=?, status=?, file_google_drive=? WHERE id=?");
        $stmt->bind_param('ssssssi', $tanggal, $nama_layanan, $deskripsi, $pemohon, $status, $file_google_drive, $id);
        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Layanan berhasil diperbarui.';
            header('Location: pelayanan.php');
            exit;
        }
        $error = 'Gagal memperbarui layanan.';
        $stmt->close();
    }
}

$page_title  = 'Edit Layanan';
$active_menu = 'tu-pelayanan';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Layanan Pelayanan</h5>
                    <a href="pelayanan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="edit_layanan.php?id=<?php echo (int)$id; ?>"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo e($row['tanggal']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pemohon" class="form-label fw-semibold">Nama Pemohon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pemohon" name="pemohon" value="<?php echo e($row['pemohon']); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="nama_layanan" class="form-label fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" value="<?php echo e($row['nama_layanan']); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?php echo e($row['deskripsi']); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?>
                                        <option value="<?php echo $s; ?>" <?php echo $row['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="file_google_drive" class="form-label fw-semibold">Link Google Drive <span class="text-danger">*</span></label>
                                <input type="url" class="form-control" id="file_google_drive" name="file_google_drive" value="<?php echo e($row['file_google_drive']); ?>" placeholder="https://drive.google.com/..." required>
                                <div class="form-text">Link dokumen terkait permohonan.</div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                            <a href="pelayanan.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
