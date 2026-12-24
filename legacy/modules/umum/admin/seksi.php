<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';
tu_aksi_hapus('seksi', 'seksi.php');

$daftar_seksi = [];
if ($res = $koneksi->query("SELECT seksi.*, COUNT(jabatan.id) AS jumlah_jabatan FROM seksi LEFT JOIN jabatan ON jabatan.seksi = seksi.nama_seksi GROUP BY seksi.id ORDER BY seksi.nama_seksi")) {
    while ($r = $res->fetch_assoc()) { $daftar_seksi[] = $r; }
}

$page_title  = 'Daftar Seksi';
$active_menu = 'tu-kepegawaian';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-diagram-3 me-2"></i>Daftar Seksi</h5>
                <span class="badge bg-primary"><?php echo count($daftar_seksi); ?> Seksi</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariSeksi" class="form-control form-control-sm" placeholder="Cari seksi / bidang..." style="max-width:220px">
                <?php if ($rules !== 'Staff') : ?>
                    <a href="tambah_seksi.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Seksi</a>
                <?php endif; ?>
                <a href="jabatan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Jabatan</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelSeksi">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama Seksi</th>
                            <th>Bidang</th>
                            <th>Jumlah Jabatan</th>
                            <?php if ($rules !== 'Staff') : ?><th style="width:14%" class="text-end">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar_seksi as $i => $seksi): ?>
                            <?php $teks = mb_strtolower($seksi['nama_seksi'] . ' ' . $seksi['bidang']); ?>
                            <tr data-teks="<?php echo e($teks); ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td class="fw-semibold"><?php echo e($seksi['nama_seksi']); ?></td>
                                <td><?php echo e($seksi['bidang']); ?></td>
                                <td><span class="badge bg-primary rounded-pill"><?php echo (int)$seksi['jumlah_jabatan']; ?></span></td>
                                <?php if ($rules !== 'Staff') : ?>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_seksi.php?id=<?php echo (int)$seksi['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="seksi.php?aksi=hapus&csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo (int)$seksi['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus seksi ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$daftar_seksi): ?>
                            <tr><td colspan="<?php echo $rules !== 'Staff' ? 5 : 4; ?>" class="text-center text-muted py-4">Tidak ada data seksi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php tu_cari_script('cariSeksi', 'tabelSeksi'); ?>
<?php include_once 'footer.php'; ?>
