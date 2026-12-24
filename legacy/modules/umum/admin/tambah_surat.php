<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$seksi_options = [];
if ($res = $koneksi->query("SELECT nama_seksi FROM seksi ORDER BY nama_seksi")) {
    while ($r = $res->fetch_assoc()) { $seksi_options[] = $r['nama_seksi']; }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_surat = trim((string)($_POST['nomor_surat'] ?? ''));
    $tanggal     = trim((string)($_POST['tanggal'] ?? ''));
    $pengirim    = trim((string)($_POST['pengirim'] ?? ''));
    $penerima    = trim((string)($_POST['penerima'] ?? ''));
    $subjek      = trim((string)($_POST['subjek'] ?? ''));
    $isi         = trim((string)($_POST['isi'] ?? ''));
    $file_gd     = trim((string)($_POST['file_google_drive'] ?? ''));
    $status      = 'Draft';

    if ($nomor_surat === '' || $tanggal === '' || $pengirim === '' || $penerima === '' || $subjek === '' || $isi === '' || $file_gd === '') {
        $error = 'Semua kolom harus diisi.';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO suratmenyurat (nomor_surat, tanggal, pengirim, penerima, subjek, isi, status, file_google_drive) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssssss', $nomor_surat, $tanggal, $pengirim, $penerima, $subjek, $isi, $status, $file_gd);
        if ($stmt->execute()) {
            sim_audit_log($koneksi, 'umum', 'tambah', 'suratmenyurat', $stmt->insert_id, "Tambah surat: {$nomor_surat} — {$subjek}");
            $_SESSION['flash_success'] = 'Surat berhasil ditambahkan.';
            header('Location: surat_menyurat.php');
            exit;
        }
        $error = 'Terjadi kesalahan saat menambahkan data.';
        $stmt->close();
    }
}

$page_title  = 'Tambah Surat';
$active_menu = 'tu-surat';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Tambah Surat</h5>
                    <a href="surat_menyurat.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="tambah_surat.php"><?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nomor_surat" class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="<?php echo e($_POST['nomor_surat'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo e($_POST['tanggal'] ?? date('Y-m-d')); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="pengirim" class="form-label fw-semibold">Pengirim <span class="text-danger">*</span></label>
                                <select class="form-select" id="pengirim" name="pengirim" required>
                                    <option value="">— Pilih —</option>
                                    <?php foreach ($seksi_options as $s): ?>
                                        <option value="<?php echo e($s); ?>" <?php echo ($_POST['pengirim'] ?? '') === $s ? 'selected' : ''; ?>><?php echo e($s); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="penerima" class="form-label fw-semibold">Ditujukan Ke <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="penerima" name="penerima" value="<?php echo e($_POST['penerima'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="subjek" class="form-label fw-semibold">Subjek <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="subjek" name="subjek" value="<?php echo e($_POST['subjek'] ?? ''); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="isi" class="form-label fw-semibold">Isi Surat <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="isi" name="isi" rows="5" required><?php echo e($_POST['isi'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-12">
                                <label for="file_google_drive" class="form-label fw-semibold">Link Google Drive (File Surat) <span class="text-danger">*</span></label>
                                <input type="url" class="form-control" id="file_google_drive" name="file_google_drive" value="<?php echo e($_POST['file_google_drive'] ?? ''); ?>" placeholder="https://drive.google.com/..." required>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Surat</button>
                            <a href="surat_menyurat.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
