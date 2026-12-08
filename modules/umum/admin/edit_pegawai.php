<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$id = (int)($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM pegawai WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    header('Location: pegawai.php');
    exit;
}

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'pegawai.php'
);

$jabatan_options = [];
if ($res = $koneksi->query("SELECT DISTINCT nama_jabatan FROM jabatan ORDER BY nama_jabatan")) {
    while ($r = $res->fetch_assoc()) { $jabatan_options[] = $r['nama_jabatan']; }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim((string)($_POST['nama'] ?? ''));
    $pangkat = trim((string)($_POST['pangkat'] ?? ''));
    $nip     = trim((string)($_POST['nip'] ?? ''));
    $jabatan = trim((string)($_POST['jabatan'] ?? ''));
    $seksi   = trim((string)($_POST['seksi'] ?? ''));
    $bidang  = trim((string)($_POST['bidang'] ?? ''));

    if ($nama === '' || $pangkat === '' || $nip === '' || $jabatan === '' || $seksi === '' || $bidang === '') {
        $error = 'Semua kolom harus diisi.';
    } else {
        $stmt = $koneksi->prepare("UPDATE pegawai SET nama=?, pangkat=?, nip=?, jabatan=?, seksi=?, bidang=? WHERE id=?");
        $stmt->bind_param('ssssssi', $nama, $pangkat, $nip, $jabatan, $seksi, $bidang, $id);
        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Data pegawai berhasil diperbarui.';
            header('Location: pegawai.php');
            exit;
        }
        $error = 'Gagal memperbarui data pegawai.';
        $stmt->close();
    }
}

$page_title  = 'Edit Pegawai';
$active_menu = 'tu-kepegawaian';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Pegawai</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="edit_pegawai.php?id=<?php echo (int)$id; ?>"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="nama" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo e($row['nama']); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="pangkat" class="form-label fw-semibold">Pangkat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pangkat" name="pangkat" value="<?php echo e($row['pangkat']); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="nip" class="form-label fw-semibold">NIP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nip" name="nip" value="<?php echo e($row['nip']); ?>" maxlength="30" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                            </div>
                            <div class="col-md-8">
                                <label for="jabatan" class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jabatan" name="jabatan" required>
                                    <option value="">— Pilih Jabatan —</option>
                                    <?php foreach ($jabatan_options as $j): ?>
                                        <option value="<?php echo e($j); ?>" <?php echo $j === $row['jabatan'] ? 'selected' : ''; ?>><?php echo e($j); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="seksi" class="form-label fw-semibold">Seksi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="seksi" name="seksi" value="<?php echo e($row['seksi']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="bidang" class="form-label fw-semibold">Bidang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="bidang" name="bidang" value="<?php echo e($row['bidang']); ?>" required>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                            <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('jabatan').addEventListener('change', function () {
    var j = encodeURIComponent(this.value);
    fetch('get_bidang.php?jabatan=' + j).then(function (r) { return r.text(); }).then(function (t) { document.getElementById('bidang').value = t.trim(); });
    fetch('get_seksi.php?jabatan=' + j).then(function (r) { return r.text(); }).then(function (t) { document.getElementById('seksi').value = t.trim(); });
});
</script>
<?php include_once 'footer.php'; ?>
