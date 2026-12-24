<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
require_once '../../assets/config.php';

$page_title  = 'Waktu Pelayanan';
$active_menu = 'sistem-layanan';

$sql = "SELECT * FROM pelayanan_kantor ORDER BY id DESC";
$pelayanan = [];
if ($result = $koneksi->query($sql)) {
    while ($row = $result->fetch_assoc()) $pelayanan[] = $row;
}

include("../../views/layouts/admin_header.php");
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Waktu &amp; Hari Pelayanan Kantor</h5>
                    <a href="setting.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Pengaturan</a>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDaftar" type="button"><i class="bi bi-list-ul me-1"></i>Daftar Layanan <span class="badge bg-secondary"><?php echo count($pelayanan); ?></span></button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabTambah" type="button"><i class="bi bi-plus-lg me-1"></i>Tambah Layanan</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tabDaftar">
                            <?php if (empty($pelayanan)): ?>
                                <p class="text-muted text-center py-4">Data tidak ditemukan.</p>
                            <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light"><tr><th style="width:5%">No</th><th>Nama Layanan</th><th>Jadwal</th><th>Keterangan</th><th style="width:16%" class="text-end">Aksi</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($pelayanan as $i => $row): ?>
                                        <tr>
                                            <td><?php echo $i + 1; ?></td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="../../assets/img/servis/<?php echo e($row['foto']); ?>" class="rounded" style="width:44px;height:44px;object-fit:cover" alt="">
                                                    <span class="fw-semibold"><?php echo e($row['nama']); ?></span>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-info text-dark"><?php echo e($row['jadwal']); ?></span></td>
                                            <td class="text-muted"><?php echo e(mb_strimwidth($row['keterangan'], 0, 100, '…', 'UTF-8')); ?></td>
                                            <td class="text-end text-nowrap">
                                                <a href="edit_pelayanan.php?id=<?php echo e($row['id']); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                <a href="hapus_pelayanan.php?csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo e($row['id']); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus layanan <?php echo e(addslashes($row['nama'])); ?>?')"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane fade" id="tabTambah">
                            <form action="proses.php?aksi=simpan&jenis=kantor" method="POST" enctype="multipart/form-data" class="row g-3"><?php echo csrf_field(); ?>
                                <div class="col-md-6"><label class="form-label">Nama Layanan</label><input type="text" class="form-control" name="nama" required></div>
                                <div class="col-md-6"><label class="form-label">Jadwal</label><input type="text" class="form-control" name="jadwal" placeholder="cth: Senin–Jumat, 08.00–16.00 WIT" required></div>
                                <div class="col-12"><label class="form-label">Keterangan</label><textarea class="form-control" name="keterangan" rows="3" required></textarea></div>
                                <div class="col-md-6"><label class="form-label">Foto</label><input type="file" class="form-control" name="foto" accept="image/*" required></div>
                                <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Layanan</button></div>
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
