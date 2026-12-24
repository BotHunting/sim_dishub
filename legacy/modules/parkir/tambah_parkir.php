<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../core/upload.php';
require_once('../../assets/config.php');
sim_require_login('../auth/login.php');

$page_title  = 'Tambah Lokasi Parkir';
$active_menu = 'parkir-data';

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'info_parkir.php'
);

$lokasi = $alamat = $keterangan = '';
$err = '';

// Proses simpan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $lokasi     = trim($_POST['lokasi'] ?? '');
    $alamat     = trim($_POST['alamat'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($lokasi === '' || $alamat === '') {
        $err = "Lokasi dan alamat wajib diisi.";
    } else {
        $nama_foto = null;
        if (!empty($_FILES['foto']['name'])) {
            $nama_foto = sim_save_upload($_FILES['foto'], 'assets/img/parkir/');
            if ($nama_foto === null) {
                $err = "Upload foto gagal. Pastikan file gambar maksimal 5MB.";
            }
        }
        if ($err === '') {
            $lokasi_uc = mb_strtoupper($lokasi, 'UTF-8');
            $sql = "INSERT INTO parkir (lokasi, alamat, keterangan, foto) VALUES (?, ?, ?, ?)";
            if ($stmt = $koneksi->prepare($sql)) {
                $stmt->bind_param("ssss", $lokasi_uc, $alamat, $keterangan, $nama_foto);
                if ($stmt->execute()) {
                    $_SESSION['flash_success'] = "Lokasi parkir " . $lokasi_uc . " berhasil ditambahkan.";
                    $stmt->close();
                    $koneksi->close();
                    header("Location: info_parkir.php");
                    exit();
                }
                $err = "Gagal menyimpan data.";
                $stmt->close();
            }
        }
    }
}

include '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <?php if ($err !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($err); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0">Tambah Lokasi Parkir</h5></div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Parkir</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" required
                                   style="text-transform:uppercase" placeholder="Contoh: PELABUHAN FAKFAK" value="<?php echo e($lokasi); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" class="form-control" id="alamat" name="alamat" required value="<?php echo e($alamat); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?php echo e($keterangan); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Lokasi</button>
                        <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$koneksi->close();
include '../../views/layouts/admin_footer.php';
?>
