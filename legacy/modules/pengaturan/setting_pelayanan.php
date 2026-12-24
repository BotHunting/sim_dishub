<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
require_once '../../assets/config.php';

$page_title  = 'Menu Pelayanan';
$active_menu = 'sistem-layanan';

$sql = "SELECT * FROM testimoni_pelayanan ORDER BY id DESC";
$testimoni = [];
if ($result = $koneksi->query($sql)) {
    while ($row = $result->fetch_assoc()) $testimoni[] = $row;
}

include("../../views/layouts/admin_header.php");
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-briefcase me-2"></i>Menu Pelayanan</h5>
                    <a href="setting.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Pengaturan</a>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDaftar" type="button"><i class="bi bi-list-ul me-1"></i>Daftar Layanan <span class="badge bg-secondary"><?php echo count($testimoni); ?></span></button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabTambah" type="button"><i class="bi bi-plus-lg me-1"></i>Tambah Layanan</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tabDaftar">
                            <?php if (empty($testimoni)): ?>
                                <p class="text-muted text-center py-4">Data tidak ditemukan.</p>
                            <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light"><tr><th style="width:5%">No</th><th>Layanan</th><th>Harga</th><th>Keterangan</th><th style="width:16%" class="text-end">Aksi</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($testimoni as $i => $row): ?>
                                        <tr>
                                            <td><?php echo $i + 1; ?></td>
                                            <td>
                                                <div class="fw-semibold"><?php echo e($row['nama']); ?></div>
                                                <div class="text-muted small"><?php echo e($row['sebutan']); ?> · <?php echo e($row['pejabat']); ?></div>
                                            </td>
                                            <td>Rp <?php echo number_format((float)$row['harga'], 0, ',', '.'); ?></td>
                                            <td class="text-muted"><?php echo e(mb_strimwidth($row['keterangan'], 0, 100, '…', 'UTF-8')); ?></td>
                                            <td class="text-end text-nowrap">
                                                <a href="edit_testimoni.php?id=<?php echo e($row['id']); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                <a href="hapus_testimoni.php?csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo e($row['id']); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus layanan <?php echo e(addslashes($row['nama'])); ?>?')"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane fade" id="tabTambah">
                            <form action="proses.php?aksi=simpan&jenis=pelayanan" method="POST" enctype="multipart/form-data" class="row g-3"><?php echo csrf_field(); ?>
                                <div class="col-md-6"><label class="form-label">Sebutan</label><input type="text" class="form-control" name="sebutan" required></div>
                                <div class="col-md-6"><label class="form-label">Harga (Rp)</label><input type="number" class="form-control" name="harga" min="0" required></div>
                                <div class="col-md-6"><label class="form-label">Nama</label><input type="text" class="form-control" name="nama" required></div>
                                <div class="col-md-6"><label class="form-label">Pejabat</label><input type="text" class="form-control" name="pejabat" required></div>
                                <div class="col-12"><label class="form-label">Keterangan</label><textarea class="form-control" name="keterangan" rows="3" required></textarea></div>
                                <div class="col-md-6"><label class="form-label">Foto</label><input type="file" class="form-control" name="foto" accept="image/*" required></div>
                                <div class="col-md-6"><label class="form-label">Gambar</label><input type="file" class="form-control" name="gambar" accept="image/*" required></div>
                                <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Kirim Testimoni</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$koneksi->close();
include("../../views/layouts/admin_footer.php");
?>
