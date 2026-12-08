<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';
tu_aksi_hapus('laporan', 'laporan.php');

$rows = [];
$stmt = $koneksi->prepare("SELECT * FROM laporan WHERE status != 'Approved' ORDER BY tanggal DESC");
$stmt->execute();
$res = $stmt->get_result();
if ($res) {
    while ($r = $res->fetch_assoc()) { $rows[] = $r; }
}
$stmt->close();

// Ekspor CSV — data yang sama dengan tabel (status != Approved)
if (($_GET['ekspor'] ?? '') === 'csv') {
    $csv_rows = [];
    foreach ($rows as $r) {
        $csv_rows[] = [
            $r['nomor_surat'] ?? '', $r['tanggal'] ?? '', $r['jenis_laporan'] ?? '',
            $r['isi'] ?? '', $r['status'] ?? '', $r['file_google_drive'] ?? '',
        ];
    }
    sim_csv_export('laporan_tu_' . date('Ymd_His') . '.csv',
        ['Nomor Surat', 'Tanggal', 'Jenis Laporan', 'Isi', 'Status', 'Link Lampiran'],
        $csv_rows);
}

$page_title  = 'Laporan Tata Usaha';
$active_menu = 'tu-laporan';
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
                <h5 class="mb-1"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan</h5>
                <span class="badge bg-primary"><?php echo count($rows); ?> Belum Disetujui</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariLaporan" class="form-control form-control-sm" placeholder="Cari nomor / jenis..." style="max-width:220px">
                <a href="laporan.php?ekspor=csv" class="btn btn-sm btn-outline-success" title="Ekspor CSV"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
                <?php if ($rules !== 'Staff') : ?>
                    <a href="tambah_laporan.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
                    <a href="riwayat_laporan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Riwayat</a>
                    <a href="sdm.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-people me-1"></i>SDM</a>
                    <a href="laporan_absensi.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-calendar-check me-1"></i>Absensi</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelLaporan">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nomor Surat</th>
                            <th>Tanggal</th>
                            <th>Jenis Laporan</th>
                            <th>Isi</th>
                            <th>Status</th>
                            <th>Lampiran</th>
                            <?php if ($rules !== 'Staff') : ?><th style="width:12%" class="text-end">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $i => $row): ?>
                            <?php $teks = mb_strtolower($row['nomor_surat'] . ' ' . $row['tanggal'] . ' ' . $row['jenis_laporan'] . ' ' . $row['isi'] . ' ' . $row['status']); ?>
                            <tr data-teks="<?php echo e($teks); ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td class="text-nowrap"><?php echo e($row['nomor_surat']); ?></td>
                                <td class="text-nowrap"><?php echo e($row['tanggal']); ?></td>
                                <td><?php echo e($row['jenis_laporan']); ?></td>
                                <td class="text-muted small"><?php echo e(mb_strimwidth((string)$row['isi'], 0, 80, '…')); ?></td>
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
                                        <a href="edit_laporan.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="laporan.php?aksi=hapus&csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo (int)$row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="<?php echo $rules !== 'Staff' ? 8 : 7; ?>" class="text-center text-muted py-4">Tidak ada laporan yang belum disetujui.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php tu_cari_script('cariLaporan', 'tabelLaporan'); ?>
<?php include_once 'footer.php'; ?>
