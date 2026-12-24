<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM disposisi WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$d) {
    header('Location: disposisi.php');
    exit;
}

$seksi_options = [];
if ($res = $koneksi->query("SELECT nama_seksi FROM seksi ORDER BY nama_seksi")) {
    while ($r = $res->fetch_assoc()) { $seksi_options[] = $r['nama_seksi']; }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal       = trim((string)($_POST['tanggal'] ?? ''));
    $pengirim      = trim((string)($_POST['pengirim'] ?? ''));
    $penerima      = trim((string)($_POST['penerima'] ?? ''));
    $judul         = trim((string)($_POST['judul'] ?? ''));
    $isi           = trim((string)($_POST['isi'] ?? ''));
    $status        = trim((string)($_POST['status'] ?? 'Pending'));
    $file_drive    = trim((string)($_POST['file_google_drive'] ?? ''));

    if (!in_array($status, ['Pending', 'Approved', 'Rejected'], true)) {
        $status = 'Pending';
    }
    if ($tanggal === '' || $judul === '') {
        $error = 'Tanggal dan judul harus diisi.';
    } else {
        if ($file_drive !== '') {
            $stmt = $koneksi->prepare("UPDATE disposisi SET tanggal=?, pengirim=?, penerima=?, judul=?, isi=?, file_google_drive=?, status=? WHERE id=?");
            $stmt->bind_param('sssssssi', $tanggal, $pengirim, $penerima, $judul, $isi, $file_drive, $status, $id);
        } else {
            $stmt = $koneksi->prepare("UPDATE disposisi SET tanggal=?, pengirim=?, penerima=?, judul=?, isi=?, status=? WHERE id=?");
            $stmt->bind_param('ssssssi', $tanggal, $pengirim, $penerima, $judul, $isi, $status, $id);
        }
        if ($stmt->execute()) {
            sim_audit_log($koneksi, 'umum', 'edit', 'disposisi', $id, "Edit disposisi: {$judul}");
            $_SESSION['flash_success'] = 'Disposisi berhasil diperbarui.';
            header('Location: disposisi.php');
            exit;
        }
        $error = 'Gagal memperbarui disposisi.';
        $stmt->close();
    }
}

$page_title  = 'Edit Disposisi';
$active_menu = 'tu-surat';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Disposisi</h5>
                    <a href="disposisi.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="edit_disposisi.php?id=<?php echo (int)$id; ?>"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo e($d['tanggal']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status">
                                    <?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?>
                                        <option value="<?php echo $s; ?>" <?php echo $d['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="pengirim" class="form-label fw-semibold">Pengirim</label>
                                <select class="form-select" id="pengirim" name="pengirim">
                                    <option value="">— Pilih —</option>
                                    <?php foreach ($seksi_options as $s): ?>
                                        <option value="<?php echo e($s); ?>" <?php echo $d['pengirim'] === $s ? 'selected' : ''; ?>><?php echo e($s); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="penerima" class="form-label fw-semibold">Ditujukan Ke</label>
                                <select class="form-select" id="penerima" name="penerima">
                                    <option value="">— Pilih —</option>
                                    <?php foreach ($seksi_options as $s): ?>
                                        <option value="<?php echo e($s); ?>" <?php echo $d['penerima'] === $s ? 'selected' : ''; ?>><?php echo e($s); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="judul" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo e($d['judul']); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="isi" class="form-label fw-semibold">Isi Disposisi <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="isi" name="isi" rows="5" required><?php echo e($d['isi']); ?></textarea>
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
                            <a href="disposisi.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
