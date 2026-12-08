<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';
tu_aksi_hapus('pengelolaan', 'pengelolaan.php');

// URL kembali yang aman (untuk konsistensi, walau ini halaman daftar)
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'pengelolaan.php'
);

// Data inventaris + pencarian instan (client-side)
$rows = [];
$stmt = $koneksi->prepare("SELECT * FROM pengelolaan ORDER BY tahun DESC");
$stmt->execute();
$res = $stmt->get_result();
if ($res) {
    while ($r = $res->fetch_assoc()) { $rows[] = $r; }
}
$stmt->close();

$page_title  = 'Inventaris & Peminjaman';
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
        <div class="card-header">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <h5 class="mb-0"><i class="bi bi-boxes me-2"></i>Pengelolaan Inventaris</h5>
                    <span class="badge bg-primary"><?php echo count($rows); ?> Item</span>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="search" id="cariBarang" class="form-control form-control-sm" placeholder="Cari nama / nomor inventaris..." style="max-width:240px">
                    <a href="peminjaman.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-left-right me-1"></i>Peminjaman</a>
                    <?php if ($rules !== 'Staff') : ?>
                        <a href="tambah_barang.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Barang</a>
                        <a href="laporan_inventaris.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelBarang">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nomor Inventaris</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Tahun</th>
                            <th>Foto</th>
                            <?php if ($rules !== 'Staff') : ?><th style="width:12%" class="text-end">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $i => $row): ?>
                            <?php $teks = mb_strtolower($row['nomor_inventaris'] . ' ' . $row['nama_barang'] . ' ' . $row['jumlah'] . ' ' . $row['kondisi'] . ' ' . $row['tahun']); ?>
                            <tr data-teks="<?php echo e($teks); ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td class="text-nowrap"><?php echo e($row['nomor_inventaris']); ?></td>
                                <td><?php echo e($row['nama_barang']); ?></td>
                                <td><?php echo (int)$row['jumlah']; ?></td>
                                <td><?php echo tu_badge($row['kondisi']); ?></td>
                                <td><?php echo (int)$row['tahun']; ?></td>
                                <td>
                                    <?php
                                    $foto_path = !empty($row['foto']) ? '../templates/pengelolaan/' . basename((string)$row['foto']) : '';
                                    $foto_alt  = 'Foto ' . e($row['nama_barang']);
                                    if ($foto_path && file_exists($foto_path)): ?>
                                        <a href="<?php echo e($foto_path); ?>" target="_blank" rel="noopener" class="d-inline-block" title="<?php echo $foto_alt; ?>">
                                            <img src="<?php echo e($foto_path); ?>" alt="<?php echo $foto_alt; ?>" class="img-thumbnail" style="max-height:60px;max-width:80px;object-fit:cover;cursor:zoom-in" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                        </a>
                                        <span class="text-muted small d-none">-</span>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($rules !== 'Staff') : ?>
                                    <td class="text-end text-nowrap">
                                        <a href="pinjam_barang.php?id=<?php echo (int)$row['id']; ?>&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-info btn-sm" title="Pinjam"><i class="bi bi-box-arrow-in-right"></i></a>
                                        <a href="edit_barang.php?id=<?php echo (int)$row['id']; ?>&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="pengelolaan.php?aksi=hapus&csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo (int)$row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus barang ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="<?php echo $rules !== 'Staff' ? 8 : 7; ?>" class="text-center text-muted py-4">Tidak ada data barang.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php tu_cari_script('cariBarang', 'tabelBarang'); ?>
<?php include_once 'footer.php'; ?>
