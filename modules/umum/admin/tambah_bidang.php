<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_bidang = trim((string)($_POST['nama_bidang'] ?? ''));
    if ($nama_bidang === '') {
        $error = 'Nama bidang harus diisi.';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO bidang (nama_bidang) VALUES (?)");
        $stmt->bind_param('s', $nama_bidang);
        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Bidang berhasil ditambahkan.';
            header('Location: bidang.php');
            exit;
        }
        $error = 'Gagal menambahkan bidang.';
        $stmt->close();
    }
}

$page_title  = 'Tambah Bidang';
$active_menu = 'tu-kepegawaian';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Tambah Bidang</h5>
                    <a href="bidang.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="post" action="tambah_bidang.php"><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="nama_bidang" class="form-label fw-semibold">Nama Bidang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_bidang" name="nama_bidang" value="<?php echo e($_POST['nama_bidang'] ?? ''); ?>" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                            <a href="bidang.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
