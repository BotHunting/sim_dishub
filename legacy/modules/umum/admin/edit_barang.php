<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../core/upload.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM pengelolaan WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$barang = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$barang) {
    header('Location: pengelolaan.php');
    exit;
}

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'pengelolaan.php'
);

// Proses update (digabung dari proses_edit_barang.php)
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
        $foto_baru = null;
        if (!empty($_FILES['foto']['name'])) {
            // Gunakan helper upload aman
            $saved = sim_save_upload($_FILES['foto'], '../templates/pengelolaan/', ['jpg', 'jpeg', 'png', 'gif', 'webp'], 5242880);
            if ($saved !== null) {
                $foto_baru = $saved;
            } else {
                $error = 'File harus berupa gambar (jpg, jpeg, png, gif, webp) maksimal 5MB.';
            }
        }

        if ($error === '') {
            if ($foto_baru !== null) {
                // Hapus foto lama
                if (!empty($barang['foto'])) {
                    $lama = '../templates/pengelolaan/' . basename((string)$barang['foto']);
                    if (is_file($lama)) { unlink($lama); }
                }
                $stmt = $koneksi->prepare("UPDATE pengelolaan SET nomor_inventaris=?, nama_barang=?, jumlah=?, kondisi=?, foto=?, tahun=? WHERE id=?");
                $stmt->bind_param('ssissii', $nomor_inventaris, $nama_barang, $jumlah, $kondisi, $foto_baru, $tahun, $id);
            } else {
                $stmt = $koneksi->prepare("UPDATE pengelolaan SET nomor_inventaris=?, nama_barang=?, jumlah=?, kondisi=?, tahun=? WHERE id=?");
                $stmt->bind_param('ssisii', $nomor_inventaris, $nama_barang, $jumlah, $kondisi, $tahun, $id);
            }
            if ($stmt->execute()) {
                sim_audit_log($koneksi, 'umum', 'edit', 'pengelolaan', $id, 'Edit barang inventaris');
                $_SESSION['flash_success'] = 'Barang berhasil diperbarui.';
                header('Location: pengelolaan.php');
                exit;
            }
            $error = 'Gagal memperbarui barang.';
            $stmt->close();
        }
    }
}

$page_title  = 'Edit Barang';
$active_menu = 'tu-inventaris';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Barang Inventaris</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="POST" action="edit_barang.php?id=<?php echo (int)$id; ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nomor_inventaris" class="form-label fw-semibold">Nomor Inventaris <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_inventaris" name="nomor_inventaris" value="<?php echo e($barang['nomor_inventaris']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nama_barang" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="<?php echo e($barang['nama_barang']); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="jumlah" class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="jumlah" name="jumlah" min="0" value="<?php echo (int)$barang['jumlah']; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="kondisi" class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                                <select class="form-select" id="kondisi" name="kondisi" required>
                                    <?php foreach (['Baik', 'Rusak', 'Rusak Berat'] as $k): ?>
                                        <option value="<?php echo $k; ?>" <?php echo $barang['kondisi'] === $k ? 'selected' : ''; ?>><?php echo $k; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="tahun" class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="tahun" name="tahun" value="<?php echo (int)$barang['tahun']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Foto Saat Ini</label>
                                <?php if (!empty($barang['foto'])): ?>
                                    <div><img src="../templates/pengelolaan/<?php echo e(basename((string)$barang['foto'])); ?>" alt="" class="img-thumbnail" style="max-height:110px;object-fit:cover"></div>
                                <?php else: ?>
                                    <span class="text-muted small">Tidak ada foto.</span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="foto" class="form-label fw-semibold">Foto Baru <small class="text-muted fw-normal">(opsional)</small></label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <div class="form-text">Kosongkan bila tidak ingin mengganti foto.</div>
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
<?php include_once 'footer.php'; ?>