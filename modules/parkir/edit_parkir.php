<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../core/upload.php';
require_once('../../assets/config.php');
sim_require_login('../auth/login.php');

$page_title  = 'Edit Lokasi Parkir';
$active_menu = 'parkir-data';

$err = '';
$row = null;

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
if ($id <= 0) {
    $_SESSION['flash_error'] = "Data lokasi parkir tidak ditemukan.";
    header("Location: info_parkir.php");
    exit();
}

$stmt = $koneksi->prepare("SELECT * FROM parkir WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    $_SESSION['flash_error'] = "Data lokasi parkir tidak ditemukan.";
    header("Location: info_parkir.php");
    exit();
}

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'info_parkir.php'
);

$lokasi     = $row['lokasi'];
$alamat     = $row['alamat'];
$keterangan = $row['keterangan'];

// Proses simpan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $lokasi     = trim($_POST['lokasi'] ?? '');
    $alamat     = trim($_POST['alamat'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($lokasi === '' || $alamat === '') {
        $err = "Lokasi dan alamat wajib diisi.";
    } else {
        $lokasi_uc = mb_strtoupper($lokasi, 'UTF-8');
        if (!empty($_FILES['foto']['name'])) {
            $nama_foto = sim_save_upload($_FILES['foto'], 'assets/img/parkir/');
            if ($nama_foto === null) {
                $err = "Upload foto gagal. Pastikan file gambar maksimal 5MB.";
            }
            if ($err === '') {
                $sql = "UPDATE parkir SET lokasi=?, alamat=?, keterangan=?, foto=? WHERE id=?";
                $stmt = $koneksi->prepare($sql);
                $stmt->bind_param("ssssi", $lokasi_uc, $alamat, $keterangan, $nama_foto, $id);
            }
        } else {
            $sql = "UPDATE parkir SET lokasi=?, alamat=?, keterangan=? WHERE id=?";
            $stmt = $koneksi->prepare($sql);
            $stmt->bind_param("sssi", $lokasi_uc, $alamat, $keterangan, $id);
        }
        if ($err === '') {
            if ($stmt && $stmt->execute()) {
                $stmt->close();
                $_SESSION['flash_success'] = "Data lokasi parkir berhasil diperbarui.";
                $koneksi->close();
                header("Location: info_parkir.php");
                exit();
            }
            $err = "Gagal memperbarui data.";
            if ($stmt) $stmt->close();
        }
    }
}

$foto_url = trim((string)$row['foto']) !== '' ? 'assets/img/parkir/' . basename($row['foto']) : '';

include '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <?php if ($err !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($err); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0">Edit Lokasi Parkir</h5></div>
                <div class="card-body">
                    <?php if ($foto_url !== ''): ?>
                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label><br>
                            <img src="<?php echo e($foto_url); ?>" alt="" class="img-thumbnail" style="max-height:160px" onerror="this.style.display='none'">
                        </div>
                    <?php endif; ?>
                    <form method="post" action="" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Parkir</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" required
                                   style="text-transform:uppercase" value="<?php echo e($lokasi); ?>">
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
                            <label for="foto" class="form-label">Foto Baru (opsional)</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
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
