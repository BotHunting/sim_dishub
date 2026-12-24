<?php
require_once __DIR__ . '/_init.php';
sim_require_login('../auth/login.php');
$page_title  = 'Edit Pegawai PKB';
$active_menu = 'pkb-pegawai';

// Ambil data pegawai sebelum output HTML
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: trainers.php");
    exit;
}
$stmt = $koneksi->prepare("SELECT * FROM pegawai_pkb WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    header("Location: trainers.php");
    exit;
}
$foto_lama = basename((string)$row['foto']);
$foto_path = 'assets/img/trainers/' . $foto_lama;
$ada_foto   = $foto_lama !== '' && is_file(__DIR__ . '/' . $foto_path);

include('../../views/layouts/admin_header.php');
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Pegawai</h5>
                    <a href="trainers.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Data Pegawai</a>
                </div>
                <div class="card-body">
                    <form action="proses.php?aksi=update" method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Pegawai</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo e($row['nama']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan / Tugas</label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo e($row['jabatan']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi / Keterangan</label>
                            <textarea id="deskripsi" class="form-control" name="deskripsi" rows="3" required><?php echo e($row['deskripsi']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Pegawai <small class="text-muted">(kosongkan jika tidak diganti)</small></label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            <?php if ($ada_foto): ?>
                                <div class="mt-2">
                                    <img src="<?php echo e($foto_path); ?>" alt="Foto saat ini" class="rounded border" width="90" height="90" style="object-fit:cover">
                                    <div class="form-text">Foto saat ini</div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <hr>
                        <h6 class="text-muted">Media Sosial (opsional)</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="twitter" class="form-label">Twitter (URL)</label>
                                <input type="url" class="form-control" id="twitter" name="twitter" value="<?php echo e($row['twitter']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="facebook" class="form-label">Facebook (URL)</label>
                                <input type="url" class="form-control" id="facebook" name="facebook" value="<?php echo e($row['facebook']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="instagram" class="form-label">Instagram (URL)</label>
                                <input type="url" class="form-control" id="instagram" name="instagram" value="<?php echo e($row['instagram']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="linkedin" class="form-label">LinkedIn (URL)</label>
                                <input type="url" class="form-control" id="linkedin" name="linkedin" value="<?php echo e($row['linkedin']); ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="trainers.php" class="btn btn-outline-secondary ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../views/layouts/admin_footer.php'; ?>
