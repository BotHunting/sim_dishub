<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_inventaris = trim((string)($_POST['nomor_inventaris'] ?? ''));
    $nama_barang      = trim((string)($_POST['nama_barang'] ?? ''));
    $jumlah           = (int)($_POST['jumlah'] ?? 0);
    $kondisi          = trim((string)($_POST['kondisi'] ?? 'Baik'));
    $tahun            = (int)($_POST['tahun'] ?? 0);

    if ($nomor_inventaris === '' || $nama_barang === '' || $jumlah < 0 || $tahun <= 0) {
        $error = 'Semua kolom wajib harus diisi dengan benar.';
    } else {
        $foto_path = null;
        $foto_error = $_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($foto_error === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'], true)) {
                $error = 'File harus berupa gambar (jpg, jpeg, png, gif).';
            } else {
                $dir = '../templates/pengelolaan/';
                if (!is_dir($dir)) { mkdir($dir, 0755, true); }
                $nama_safe = preg_replace('/[^\w\-]/', '_', $nama_barang);
                $foto_path = $dir . $nama_safe . '_' . uniqid() . '.' . $ext;
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $foto_path)) {
                    $error = 'Gagal mengupload foto.';
                    $foto_path = null;
                }
            }
        } elseif ($foto_error !== UPLOAD_ERR_NO_FILE) {
            $error = 'Terjadi kesalahan saat mengupload foto.';
        }

        if ($error === '') {
            $stmt = $koneksi->prepare("INSERT INTO pengelolaan (nomor_inventaris, nama_barang, jumlah, kondisi, tahun, foto) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssisis', $nomor_inventaris, $nama_barang, $jumlah, $kondisi, $tahun, $foto_path);
            if ($stmt->execute()) {
                $_SESSION['flash_success'] = 'Barang berhasil ditambahkan.';
                header('Location: pengelolaan.php');
                exit;
            }
            $error = 'Gagal menambahkan barang.';
            $stmt->close();
        }
    }
}

$page_title  = 'Tambah Barang';
$active_menu = 'tu-inventaris';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Tambah Barang Inventaris</h5>
                    <a href="pengelolaan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="POST" action="tambah_barang.php" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nomor_inventaris" class="form-label fw-semibold">Nomor Inventaris <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_inventaris" name="nomor_inventaris" value="<?php echo e($_POST['nomor_inventaris'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nama_barang" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="<?php echo e($_POST['nama_barang'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="jumlah" class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="jumlah" name="jumlah" min="0" value="<?php echo e($_POST['jumlah'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="kondisi" class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                                <select class="form-select" id="kondisi" name="kondisi" required>
                                    <?php foreach (['Baik', 'Rusak', 'Rusak Berat'] as $k): ?>
                                        <option value="<?php echo $k; ?>" <?php echo ($_POST['kondisi'] ?? 'Baik') === $k ? 'selected' : ''; ?>><?php echo $k; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="tahun" class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="tahun" name="tahun" value="<?php echo e($_POST['tahun'] ?? ''); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="foto" class="form-label fw-semibold">Foto Barang <small class="text-muted fw-normal">(opsional, maks gambar jpg/png/gif)</small></label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Barang</button>
                            <a href="pengelolaan.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
