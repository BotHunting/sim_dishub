<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
include_once '../../assets/config.php';

$id = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $koneksi->prepare("SELECT * FROM testimoni_pelayanan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: setting_pelayanan.php");
    exit();
}

$page_title  = 'Edit Testimoni Pelayanan';
$active_menu = 'sistem-layanan';
include("../../views/layouts/admin_header.php");
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Testimoni Pelayanan</h5>
                    <a href="setting_pelayanan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <form action="proses.php?aksi=update&jenis=pelayanan" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="sebutan" class="form-label fw-semibold">Sebutan</label>
                                <input type="text" class="form-control" id="sebutan" name="sebutan" value="<?php echo e($row['sebutan']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                                <input type="number" class="form-control" id="harga" name="harga" min="0" value="<?php echo e($row['harga']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-semibold">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo e($row['nama']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pejabat" class="form-label fw-semibold">Pejabat</label>
                                <input type="text" class="form-control" id="pejabat" name="pejabat" value="<?php echo e($row['pejabat']); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                                <textarea id="keterangan" class="form-control" name="keterangan" rows="4" required><?php echo e($row['keterangan']); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="foto" class="form-label fw-semibold">Foto</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <div class="form-text">Kosongkan bila tidak ingin mengganti foto lama.</div>
                                <?php if (!empty($row['foto'])): ?>
                                    <div class="mt-2">
                                        <img src="../../assets/img/trainers/<?php echo e($row['foto']); ?>" class="img-thumbnail" alt="Foto saat ini" style="max-height:110px;object-fit:cover">
                                        <div class="text-muted small"><?php echo e($row['foto']); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="gambar" class="form-label fw-semibold">Gambar</label>
                                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                <div class="form-text">Kosongkan bila tidak ingin mengganti gambar lama.</div>
                                <?php if (!empty($row['gambar'])): ?>
                                    <div class="mt-2">
                                        <img src="../../assets/img/pelayanan/<?php echo e($row['gambar']); ?>" class="img-thumbnail" alt="Gambar saat ini" style="max-height:110px;object-fit:cover">
                                        <div class="text-muted small"><?php echo e($row['gambar']); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="setting_pelayanan.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg me-1"></i>Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$koneksi->close();
include("../../views/layouts/admin_footer.php");
?>
