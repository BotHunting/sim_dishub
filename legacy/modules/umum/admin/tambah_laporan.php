<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_surat      = trim((string)($_POST['nomor_surat'] ?? ''));
    $tanggal          = trim((string)($_POST['tanggal'] ?? ''));
    $jenis_laporan    = trim((string)($_POST['jenis_laporan'] ?? ''));
    $isi              = trim((string)($_POST['isi'] ?? ''));
    $status           = (string)($_POST['status'] ?? '');
    $file_gd          = trim((string)($_POST['file_google_drive'] ?? ''));

    if ($file_gd === '') {
        $error = 'Masukkan link Google Drive untuk file laporan.';
    } elseif ($nomor_surat === '' || $tanggal === '' || $jenis_laporan === '' || $isi === '' || $status === '') {
        $error = 'Semua kolom harus diisi.';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO laporan (nomor_surat, tanggal, jenis_laporan, isi, status, file_google_drive) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $nomor_surat, $tanggal, $jenis_laporan, $isi, $status, $file_gd);
        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Laporan berhasil ditambahkan.';
            header('Location: laporan.php');
            exit;
        }
        $error = 'Gagal menambahkan laporan.';
        $stmt->close();
    }
}

$page_title  = 'Tambah Laporan';
$active_menu = 'tu-laporan';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Tambah Laporan</h5>
                    <a href="laporan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="tambah_laporan.php"><?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nomor_surat" class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="<?php echo e($_POST['nomor_surat'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo e($_POST['tanggal'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="jenis_laporan" class="form-label fw-semibold">Jenis Laporan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis_laporan" name="jenis_laporan" required>
                                    <option value="">— Pilih —</option>
                                    <?php foreach (['Harian','Mingguan','Bulanan','Tahunan'] as $j): ?>
                                        <option value="<?php echo $j; ?>" <?php echo ($_POST['jenis_laporan'] ?? '') === $j ? 'selected' : ''; ?>><?php echo $j; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="isi" class="form-label fw-semibold">Isi Laporan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="isi" name="isi" rows="5" required><?php echo e($_POST['isi'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">— Pilih —</option>
                                    <?php foreach (['Pending','Approved','Rejected'] as $s): ?>
                                        <option value="<?php echo $s; ?>" <?php echo ($_POST['status'] ?? '') === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label for="file_google_drive" class="form-label fw-semibold">Link Google Drive <span class="text-danger">*</span></label>
                                <input type="url" class="form-control" id="file_google_drive" name="file_google_drive" value="<?php echo e($_POST['file_google_drive'] ?? ''); ?>" placeholder="https://drive.google.com/..." required>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Laporan</button>
                            <a href="laporan.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
