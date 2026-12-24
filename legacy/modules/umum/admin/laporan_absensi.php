<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$riwayat_absensi = null;
$tanggal = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tampilkan_harian'])) {
    $tanggal = trim((string)($_POST['tanggal'] ?? ''));
    $stmt = $koneksi->prepare("SELECT * FROM riwayat_absensi WHERE tanggal_absensi = ? ORDER BY nama");
    $stmt->bind_param('s', $tanggal);
    $stmt->execute();
    $riwayat_absensi = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$page_title  = 'Laporan Absensi';
$active_menu = 'tu-laporan';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan Absensi Harian</h5>
            <a href="laporan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
        <div class="card-body">
            <form method="post" action="laporan_absensi.php" class="row g-3 align-items-end">
                <?php echo csrf_field(); ?>
                <div class="col-md-4">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal Absensi</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo e($tanggal); ?>" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary" name="tampilkan_harian"><i class="bi bi-search me-1"></i>Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($riwayat_absensi !== null): ?>
    <div class="card border-0 shadow-sm mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Hasil — <?php echo e($tanggal); ?></h6>
            <?php if ($riwayat_absensi): ?>
            <form method="post" action="cetak_laporan_absensi.php"><?php echo csrf_field(); ?>
                <input type="hidden" name="tanggal" value="<?php echo e($tanggal); ?>">
                <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
            </form>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <?php if (!$riwayat_absensi): ?>
                <p class="text-center text-muted py-4 mb-0">Tidak ada data absensi yang ditemukan.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th><th>Nama</th><th>Pangkat</th><th>NIP</th><th>Jabatan</th><th>Bidang</th>
                            <th>Waktu Pagi</th><th>Waktu Sore</th><th>Keterangan</th><th>Tanggal</th><th>Dibuat Pada</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($riwayat_absensi as $d): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo e($d['nama']); ?></td>
                                <td><?php echo e($d['pangkat']); ?></td>
                                <td class="text-nowrap"><?php echo e($d['nip']); ?></td>
                                <td><?php echo e($d['jabatan']); ?></td>
                                <td><?php echo e($d['bidang']); ?></td>
                                <td class="text-nowrap"><?php echo e($d['waktu_pagi']); ?></td>
                                <td class="text-nowrap"><?php echo e($d['waktu_sore']); ?></td>
                                <td><?php echo e($d['keterangan']); ?></td>
                                <td class="text-nowrap"><?php echo e($d['tanggal_absensi']); ?></td>
                                <td class="text-nowrap small text-muted"><?php echo e($d['created_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php include_once 'footer.php'; ?>
