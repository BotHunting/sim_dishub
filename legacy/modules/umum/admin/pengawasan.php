<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';
tu_aksi_hapus('pengawasan', 'pengawasan.php');

$rows = [];
$stmt = $koneksi->prepare("SELECT * FROM pengawasan WHERE status IN ('Pending', 'Rejected') ORDER BY tanggal DESC");
$stmt->execute();
$res = $stmt->get_result();
if ($res) {
    while ($r = $res->fetch_assoc()) { $rows[] = $r; }
}
$stmt->close();

$page_title  = 'SPT / Pengawasan';
$active_menu = 'tu-spt';
include_once 'header.php';
?>
<div class="container-fluid">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-clipboard2-check me-2"></i>Surat Perintah Tugas</h5>
                <span class="badge bg-warning text-dark"><?php echo count($rows); ?> Perlu Tindakan</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariSpt" class="form-control form-control-sm" placeholder="Cari nomor / jenis..." style="max-width:220px">
                <?php if ($rules !== 'Staff') : ?>
                    <a href="tambah_pengawasan.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah SPT</a>
                    <a href="riwayat_spt.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Riwayat</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelSpt">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nomor Surat</th>
                            <th>Jenis SPT</th>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Lampiran</th>
                            <?php if ($rules !== 'Staff') : ?><th style="width:12%" class="text-end">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $i => $row): ?>
                            <?php $teks = mb_strtolower($row['nomor_surat'] . ' ' . $row['jenis_pengawasan'] . ' ' . $row['tanggal'] . ' ' . $row['deskripsi'] . ' ' . $row['status']); ?>
                            <tr data-teks="<?php echo e($teks); ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td class="text-nowrap"><?php echo e($row['nomor_surat']); ?></td>
                                <td><?php echo e($row['jenis_pengawasan']); ?></td>
                                <td class="text-nowrap"><?php echo e($row['tanggal']); ?></td>
                                <td class="text-muted small"><?php echo e(mb_strimwidth((string)$row['deskripsi'], 0, 80, '…')); ?></td>
                                <td><?php echo tu_badge($row['status']); ?></td>
                                <td>
                                    <?php if (!empty($row['file_google_drive'])): ?>
                                        <a href="<?php echo e($row['file_google_drive']); ?>" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener" title="Lihat Lampiran"><i class="bi bi-paperclip"></i></a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($rules !== 'Staff') : ?>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_pengawasan.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="pengawasan.php?aksi=hapus&csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo (int)$row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="<?php echo $rules !== 'Staff' ? 8 : 7; ?>" class="text-center text-muted py-4">Tidak ada SPT berstatus Pending/Rejected.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php tu_cari_script('cariSpt', 'tabelSpt'); ?>
<?php include_once 'footer.php'; ?>
