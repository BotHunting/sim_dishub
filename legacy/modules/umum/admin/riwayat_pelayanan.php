<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';
tu_aksi_hapus('pelayananumum', 'riwayat_pelayanan.php');

// Bulan unik + data pelayanan Approved/Rejected per bulan
$months = [];
if ($res = $koneksi->query("SELECT DISTINCT YEAR(tanggal) AS y, MONTH(tanggal) AS m FROM pelayananumum WHERE status IN ('Approved','Rejected') ORDER BY y DESC, m DESC")) {
    while ($r = $res->fetch_assoc()) {
        $months[sprintf('%04d-%02d', $r['y'], $r['m'])] = date('F Y', mktime(0, 0, 0, (int)$r['m'], 1, (int)$r['y']));
    }
}
$current_month = $_GET['month'] ?? (count($months) ? array_key_first($months) : date('Y-m'));
if (!preg_match('/^\d{4}-\d{2}$/', $current_month)) { $current_month = date('Y-m'); }
[$cy, $cm] = explode('-', $current_month);

$rows = [];
$stmt = $koneksi->prepare("SELECT * FROM pelayananumum WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ? AND status IN ('Approved','Rejected') ORDER BY tanggal DESC");
$stmt->bind_param('ii', $cy, $cm);
$stmt->execute();
$res = $stmt->get_result();
if ($res) { while ($r = $res->fetch_assoc()) { $rows[] = $r; } }
$stmt->close();

$page_title  = 'Riwayat Pelayanan';
$active_menu = 'tu-pelayanan';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-clock-history me-2"></i>Riwayat Pelayanan</h5>
                <span class="badge bg-success"><?php echo count($rows); ?> Data</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <form method="get" class="d-flex align-items-center gap-2 mb-0">
                    <label class="form-label fw-semibold mb-0 small">Bulan:</label>
                    <select name="month" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                        <?php if (!$months): ?><option value="<?php echo e($current_month); ?>"><?php echo e(date('F Y', strtotime($current_month . '-01'))); ?></option><?php endif; ?>
                        <?php foreach ($months as $k => $name): ?>
                            <option value="<?php echo e($k); ?>" <?php echo $k === $current_month ? 'selected' : ''; ?>><?php echo e($name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <input type="search" id="cariRiwayat" class="form-control form-control-sm" placeholder="Cari..." style="max-width:200px">
                <a href="pelayanan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelRiwayat">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Layanan</th>
                            <th>Deskripsi</th>
                            <th>Pemohon</th>
                            <th>Status</th>
                            <th>File</th>
                            <?php if ($rules !== 'Staff') : ?><th style="width:12%" class="text-end">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php $teks = mb_strtolower($row['tanggal'] . ' ' . $row['nama_layanan'] . ' ' . $row['deskripsi'] . ' ' . $row['pemohon'] . ' ' . $row['status']); ?>
                            <tr data-teks="<?php echo e($teks); ?>">
                                <td class="text-nowrap"><?php echo e($row['tanggal']); ?></td>
                                <td><?php echo e($row['nama_layanan']); ?></td>
                                <td class="text-muted small"><?php echo e(mb_strimwidth((string)$row['deskripsi'], 0, 80, '…')); ?></td>
                                <td><?php echo e($row['pemohon']); ?></td>
                                <td><?php echo tu_badge($row['status']); ?></td>
                                <td>
                                    <?php if (!empty($row['file_google_drive'])): ?>
                                        <a href="<?php echo e($row['file_google_drive']); ?>" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener"><i class="bi bi-paperclip"></i></a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($rules !== 'Staff') : ?>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_layanan.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="riwayat_pelayanan.php?aksi=hapus&csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo (int)$row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="<?php echo $rules !== 'Staff' ? 7 : 6; ?>" class="text-center text-muted py-4">Tidak ada data pelayanan pada bulan ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php tu_cari_script('cariRiwayat', 'tabelRiwayat'); ?>
<?php include_once 'footer.php'; ?>
