<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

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
        $stmt = $koneksi->prepare("INSERT INTO pegawai (nama, pangkat, nip, jabatan, seksi, bidang) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $nama, $pangkat, $nip, $jabatan, $seksi, $bidang);
        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Data pegawai berhasil ditambahkan.';
            header('Location: pegawai.php');
            exit;
        }
        $error = 'Gagal menambahkan pegawai.';
        $stmt->close();
    }
}

$page_title  = 'Tambah Pegawai';
$active_menu = 'tu-kepegawaian';

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'pegawai.php'
);

include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Tambah Pegawai</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="tambah_pegawai.php"><?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="nama" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo e($_POST['nama'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="pangkat" class="form-label fw-semibold">Pangkat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pangkat" name="pangkat" value="<?php echo e($_POST['pangkat'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="nip" class="form-label fw-semibold">NIP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nip" name="nip" value="<?php echo e($_POST['nip'] ?? ''); ?>" maxlength="30" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                            </div>
                            <div class="col-md-8">
                                <label for="jabatan" class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jabatan" name="jabatan" required>
                                    <option value="">— Pilih Jabatan —</option>
                                    <?php foreach ($jabatan_options as $j): ?>
                                        <option value="<?php echo e($j); ?>" <?php echo ($_POST['jabatan'] ?? '') === $j ? 'selected' : ''; ?>><?php echo e($j); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Seksi &amp; Bidang terisi otomatis, tetap dapat diubah.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="seksi" class="form-label fw-semibold">Seksi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="seksi" name="seksi" value="<?php echo e($_POST['seksi'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="bidang" class="form-label fw-semibold">Bidang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="bidang" name="bidang" value="<?php echo e($_POST['bidang'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Pegawai</button>
                            <a href="pegawai.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('jabatan').addEventListener('change', function () {
    var jabatan = encodeURIComponent(this.value);
    fetch('get_bidang.php?jabatan=' + jabatan).then(function (r) { return r.text(); }).then(function (t) {
        document.getElementById('bidang').value = t.trim();
    });
    fetch('get_seksi.php?jabatan=' + jabatan).then(function (r) { return r.text(); }).then(function (t) {
        document.getElementById('seksi').value = t.trim();
    });
});
</script>
<?php include_once 'footer.php'; ?>
