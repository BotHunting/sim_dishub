<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
include_once '../../assets/config.php';

$id = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $koneksi->prepare("SELECT * FROM pelayanan_kantor WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: setting_pelayanan_kantor.php");
    exit();
}

$page_title  = 'Edit Pelayanan Kantor';
$active_menu = 'sistem-layanan';
include("../../views/layouts/admin_header.php");
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Pelayanan Kantor</h5>
                    <a href="setting_pelayanan_kantor.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <form action="proses.php?aksi=update&jenis=kantor" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-semibold">Nama Layanan</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo e($row['nama']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="jadwal" class="form-label fw-semibold">Jadwal</label>
                                <input type="text" class="form-control" id="jadwal" name="jadwal" value="<?php echo e($row['jadwal']); ?>" required>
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
                                        <img src="../../assets/img/servis/<?php echo e($row['foto']); ?>" class="img-thumbnail" alt="Foto saat ini" style="max-height:110px;object-fit:cover">
                                        <div class="text-muted small"><?php echo e($row['foto']); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="setting_pelayanan_kantor.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg me-1"></i>Batal</a>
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
