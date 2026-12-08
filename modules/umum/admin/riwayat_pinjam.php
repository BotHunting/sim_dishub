<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';

$rows = [];
$sql = "SELECT pinjaman.id, pengelolaan.nama_barang, pegawai.nama AS nama_pegawai,
               pinjaman.waktu_pinjam, pinjaman.waktu_kembali, pinjaman.status
        FROM pinjaman
        INNER JOIN pengelolaan ON pinjaman.id_barang = pengelolaan.id
        INNER JOIN pegawai ON pinjaman.id_pegawai = pegawai.id
        WHERE pinjaman.status = 'Sudah Dikembalikan'
        ORDER BY pinjaman.waktu_kembali DESC";
if ($res = $koneksi->query($sql)) {
    while ($r = $res->fetch_assoc()) { $rows[] = $r; }
}

$page_title  = 'Riwayat Peminjaman';
$active_menu = 'tu-inventaris';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h5>
                <span class="badge bg-success"><?php echo count($rows); ?> Sudah Dikembalikan</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariRiwayat" class="form-control form-control-sm" placeholder="Cari barang / pegawai..." style="max-width:220px">
                <a href="peminjaman.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelRiwayat">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama Barang</th>
                            <th>Pegawai</th>
                            <th>Waktu Pinjam</th>
                            <th>Waktu Kembali</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $i => $row): ?>
                            <?php $teks = mb_strtolower($row['nama_barang'] . ' ' . $row['nama_pegawai']); ?>
                            <tr data-teks="<?php echo e($teks); ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo e($row['nama_barang']); ?></td>
                                <td><?php echo e($row['nama_pegawai']); ?></td>
                                <td class="text-nowrap"><?php echo e($row['waktu_pinjam']); ?></td>
                                <td class="text-nowrap"><?php echo e($row['waktu_kembali']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat peminjaman yang sudah dikembalikan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php tu_cari_script('cariRiwayat', 'tabelRiwayat'); ?>
<?php include_once 'footer.php'; ?>
