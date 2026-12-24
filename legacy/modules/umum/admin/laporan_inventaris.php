<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
include_once '_tu.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'pengelolaan.php'
);

$tahun = [];
if ($res = $koneksi->query("SELECT DISTINCT tahun FROM pengelolaan ORDER BY tahun DESC")) {
    while ($r = $res->fetch_assoc()) { $tahun[] = $r['tahun']; }
}
$pegawai = [];
if ($res = $koneksi->query("SELECT id, nama, pangkat, nip, jabatan FROM pegawai ORDER BY nama")) {
    while ($r = $res->fetch_assoc()) { $pegawai[] = $r; }
}

$laporan_inventaris = null;
$pembuat = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tampilkan_periode'])) {
    $start_date = (int)($_POST['start_date'] ?? 0);
    $end_date   = (int)($_POST['end_date'] ?? 0);
    $pid        = (int)($_POST['pembuat_laporan'] ?? 0);

    $stmt = $koneksi->prepare("SELECT * FROM pengelolaan WHERE tahun BETWEEN ? AND ? ORDER BY tahun DESC, nama_barang");
    $stmt->bind_param('ii', $start_date, $end_date);
    $stmt->execute();
    $laporan_inventaris = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    foreach ($pegawai as $p) {
        if ((int)$p['id'] === $pid) { $pembuat = $p; break; }
    }
}

$page_title  = 'Laporan Inventaris';
$active_menu = 'tu-laporan';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0"><i class="bi bi-boxes me-2"></i>Laporan Inventaris</h5>
            <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
        <div class="card-body">
            <form method="post" action="laporan_inventaris.php" class="row g-3 align-items-end">
                <?php echo csrf_field(); ?>
                <div class="col-md-3">
                    <label for="start_date" class="form-label fw-semibold">Dari Tahun</label>
                    <select class="form-select" id="start_date" name="start_date" required>
                        <?php foreach ($tahun as $t): ?><option value="<?php echo (int)$t; ?>"><?php echo (int)$t; ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label fw-semibold">Sampai Tahun</label>
                    <select class="form-select" id="end_date" name="end_date" required>
                        <?php foreach ($tahun as $t): ?><option value="<?php echo (int)$t; ?>"><?php echo (int)$t; ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="pembuat_laporan" class="form-label fw-semibold">Pembuat Laporan</label>
                    <select class="form-select" id="pembuat_laporan" name="pembuat_laporan" required>
                        <?php foreach ($pegawai as $p): ?><option value="<?php echo (int)$p['id']; ?>"><?php echo e($p['nama']); ?> — <?php echo e($p['jabatan']); ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100" name="tampilkan_periode"><i class="bi bi-search me-1"></i>Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($laporan_inventaris !== null): ?>
    <div class="card border-0 shadow-sm mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Hasil — <?php echo (int)($_POST['start_date'] ?? 0); ?> s/d <?php echo (int)($_POST['end_date'] ?? 0); ?></h6>
            <?php if ($laporan_inventaris && $pembuat): ?>
            <form method="post" action="cetak_inventaris.php"><?php echo csrf_field(); ?>
                <input type="hidden" name="start_date" value="<?php echo (int)$_POST['start_date']; ?>">
                <input type="hidden" name="end_date" value="<?php echo (int)$_POST['end_date']; ?>">
                <input type="hidden" name="jabatan" value="<?php echo e($pembuat['jabatan']); ?>">
                <input type="hidden" name="nama" value="<?php echo e($pembuat['nama']); ?>">
                <input type="hidden" name="pangkat" value="<?php echo e($pembuat['pangkat']); ?>">
                <input type="hidden" name="nip" value="<?php echo e($pembuat['nip']); ?>">
                <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
            </form>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <?php if (!$laporan_inventaris): ?>
                <p class="text-center text-muted py-4 mb-0">Tidak ada data inventaris yang ditemukan.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th><th>Nomor Inventaris</th><th>Nama Barang</th>
                            <th>Jumlah</th><th>Kondisi</th><th>Tahun</th><th>Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($laporan_inventaris as $d): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td class="text-nowrap"><?php echo e($d['nomor_inventaris']); ?></td>
                                <td><?php echo e($d['nama_barang']); ?></td>
                                <td><?php echo (int)$d['jumlah']; ?></td>
                                <td><?php echo tu_badge($d['kondisi']); ?></td>
                                <td><?php echo (int)$d['tahun']; ?></td>
                                <td>
                                    <?php if (!empty($d['foto'])): ?>
                                        <img src="../pengelolaan/<?php echo e(basename((string)$d['foto'])); ?>" alt="" class="img-thumbnail" style="max-height:60px;max-width:80px;object-fit:cover">
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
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
