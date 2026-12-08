<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'pengelolaan.php'
);

// Aksi kembalikan barang (digabung dari proses_kembalikan.php)
if (($_GET['aksi'] ?? '') === 'kembalikan') {
    csrf_verify_request();
    $id_pinjam = (int)($_GET['id'] ?? 0);
    $stmt = $koneksi->prepare("UPDATE pinjaman SET waktu_kembali = NOW(), status = 'Sudah Dikembalikan' WHERE id = ?");
    $stmt->bind_param('i', $id_pinjam);
    if ($stmt->execute()) {
        sim_audit_log($koneksi, 'umum', 'kembalikan', 'pinjaman', $id_pinjam, 'Pengembalian barang pinjaman');
        $_SESSION['flash_success'] = 'Barang berhasil ditandai sudah dikembalikan.';
    } else {
        $_SESSION['flash_error'] = 'Gagal mengembalikan barang.';
    }
    $stmt->close();
    header('Location: ' . $returnUrl);
    exit;
}

// Peminjaman aktif + riwayat (bisa difilter ?status=aktif|riwayat)
$mode = ($_GET['status'] ?? 'aktif') === 'riwayat' ? 'riwayat' : 'aktif';
$rows = [];
$sql = "SELECT pinjaman.id, pengelolaan.nama_barang, pegawai.nama AS nama_pegawai,
               pinjaman.waktu_pinjam, pinjaman.waktu_kembali, pinjaman.status
        FROM pinjaman
        INNER JOIN pengelolaan ON pinjaman.id_barang = pengelolaan.id
        INNER JOIN pegawai ON pinjaman.id_pegawai = pegawai.id
        WHERE pinjaman.status " . ($mode === 'riwayat' ? "= 'Sudah Dikembalikan'" : "= 'Belum Dikembalikan'") . "
        ORDER BY pinjaman.waktu_pinjam DESC";
if ($res = $koneksi->query($sql)) {
    while ($r = $res->fetch_assoc()) { $rows[] = $r; }
}

$stat_aktif = 0;
if ($r = $koneksi->query("SELECT COUNT(*) FROM pinjaman WHERE status = 'Belum Dikembalikan'")) {
    $stat_aktif = (int)$r->fetch_row()[0];
}

$page_title  = 'Peminjaman Barang';
$active_menu = 'tu-inventaris';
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
                <h5 class="mb-1"><i class="bi bi-arrow-left-right me-2"></i>Peminjaman Barang</h5>
                <span class="badge bg-warning text-dark"><?php echo $stat_aktif; ?> Belum Dikembalikan</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <div class="btn-group btn-group-sm">
                    <a href="peminjaman.php?status=aktif&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-<?php echo $mode === 'aktif' ? 'primary' : 'outline-primary'; ?>">Aktif</a>
                    <a href="peminjaman.php?status=riwayat&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-<?php echo $mode === 'riwayat' ? 'primary' : 'outline-primary'; ?>">Riwayat</a>
                </div>
                <input type="search" id="cariPinjam" class="form-control form-control-sm" placeholder="Cari barang / pegawai..." style="max-width:220px">
                <?php if ($rules !== 'Staff') : ?>
                    <a href="pinjam_barang.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Pinjam</a>
                    <a href="riwayat_pinjam.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Log</a>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelPinjam">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama Barang</th>
                            <th>Pegawai</th>
                            <th>Waktu Pinjam</th>
                            <th>Waktu Kembali</th>
                            <th>Status</th>
                            <?php if ($rules !== 'Staff') : ?><th style="width:12%" class="text-end">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $i => $row): ?>
                            <?php $teks = mb_strtolower($row['nama_barang'] . ' ' . $row['nama_pegawai'] . ' ' . $row['status']); ?>
                            <tr data-teks="<?php echo e($teks); ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo e($row['nama_barang']); ?></td>
                                <td><?php echo e($row['nama_pegawai']); ?></td>
                                <td class="text-nowrap"><?php echo e($row['waktu_pinjam']); ?></td>
                                <td class="text-nowrap"><?php echo e($row['waktu_kembali']); ?></td>
                                <td><?php echo tu_badge($row['status']); ?></td>
                                <?php if ($rules !== 'Staff') : ?>
                                    <td class="text-end text-nowrap">
                                        <?php if ($row['status'] === 'Belum Dikembalikan') : ?>
                                            <a href="peminjaman.php?aksi=kembalikan&id=<?php echo (int)$row['id']; ?>&csrf_token=<?php echo e(csrf_token()); ?>" class="btn btn-warning btn-sm" title="Kembalikan" onclick="return confirm('Tandai barang sudah dikembalikan?')"><i class="bi bi-arrow-counterclockwise"></i></a>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="<?php echo $rules !== 'Staff' ? 7 : 6; ?>" class="text-center text-muted py-4">Tidak ada data <?php echo $mode === 'riwayat' ? 'riwayat' : 'peminjaman aktif'; ?>.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php tu_cari_script('cariPinjam', 'tabelPinjam'); ?>
<?php include_once 'footer.php'; ?>
