<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once('../../assets/config.php');

$page_title  = 'Laporan Retribusi Parkir';
$active_menu = 'parkir-laporan';

$bulan  = isset($_GET['bulan']) && ctype_digit($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
$tahun  = isset($_GET['tahun']) && ctype_digit($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$lokasi = isset($_GET['lokasi']) ? trim($_GET['lokasi']) : '';

// Query laporan_parkir berdasarkan filter
if ($lokasi !== '') {
    $sql = "SELECT * FROM laporan_parkir WHERE bulan_laporan = ? AND tahun_laporan = ? AND lokasi_parkir = ? ORDER BY waktu_keluar DESC";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("iis", $bulan, $tahun, $lokasi);
} else {
    $sql = "SELECT * FROM laporan_parkir WHERE bulan_laporan = ? AND tahun_laporan = ? ORDER BY waktu_keluar DESC";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ii", $bulan, $tahun);
}
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// Ringkasan
$total_pemasukan = 0; $total_transaksi = 0;
$rows_laporan = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rows_laporan[] = $row;
        $total_pemasukan += (int)$row['biaya_parkir'];
        $total_transaksi++;
    }
}

// Daftar petugas untuk cetak
$result_petugas = $koneksi->query("SELECT * FROM petugas_parkir ORDER BY nama");
$daftar_petugas = [];
if ($result_petugas) {
    while ($p = $result_petugas->fetch_assoc()) $daftar_petugas[] = $p;
}

$nama_bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$bulan] ?? '';

include '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-3">
            <form method="get" action="" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="bulan" class="form-label small mb-1">Bulan</label>
                    <select name="bulan" id="bulan" class="form-select form-select-sm">
                        <?php $bulan_id = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo $i === $bulan ? 'selected' : ''; ?>><?php echo $bulan_id[$i]; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="tahun" class="form-label small mb-1">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select form-select-sm">
                        <?php $thn_sekarang = (int)date('Y'); for ($i = $thn_sekarang; $i >= $thn_sekarang - 5; $i--): ?>
                            <option value="<?php echo $i; ?>" <?php echo $i === $tahun ? 'selected' : ''; ?>><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="lokasi" class="form-label small mb-1">Lokasi Parkir</label>
                    <select name="lokasi" id="lokasi" class="form-select form-select-sm">
                        <option value="">Semua Lokasi</option>
                        <?php
                        $lokasi_distinct = $koneksi->query("SELECT DISTINCT lokasi_parkir FROM laporan_parkir ORDER BY lokasi_parkir");
                        if ($lokasi_distinct) {
                            while ($l = $lokasi_distinct->fetch_assoc()):
                                $lv = $l['lokasi_parkir']; ?>
                                <option value="<?php echo e($lv); ?>" <?php echo $lv === $lokasi ? 'selected' : ''; ?>><?php echo e($lv); ?></option>
                            <?php endwhile;
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel me-1"></i>Tampilkan Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Total Transaksi</div>
                <div class="fs-4 fw-bold"><?php echo $total_transaksi; ?></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Total Pemasukan</div>
                <div class="fs-4 fw-bold text-success">Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Periode</div>
                <div class="fw-bold"><?php echo $nama_bulan . ' ' . $tahun . ($lokasi !== '' ? ' — ' . $lokasi : ''); ?></div>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">Rekapitulasi Retribusi Parkir</h5>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nomor Kendaraan</th>
                            <th>Jenis</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th class="text-end">Biaya Parkir</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows_laporan as $i => $row): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td class="fw-semibold"><?php echo e($row['nomor_kendaraan']); ?></td>
                            <td><?php echo e($row['jenis_kendaraan']); ?></td>
                            <td><?php echo e($row['waktu_masuk']); ?></td>
                            <td><?php echo e($row['waktu_keluar']); ?></td>
                            <td class="text-end">Rp <?php echo number_format((int)$row['biaya_parkir'], 0, ',', '.'); ?></td>
                            <td><?php echo e($row['lokasi_parkir']); ?></td>
                            <td><span class="badge bg-<?php echo $row['status'] === 'Keluar' ? 'secondary' : 'success'; ?>"><?php echo e($row['status']); ?></span></td>
                            <td><?php echo e($row['nama']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rows_laporan)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data parkir untuk periode ini.</td></tr>
                    <?php endif; ?>
                    </tbody>
                    <?php if (!empty($rows_laporan)): ?>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Total:</td>
                            <td class="text-end fw-bold">Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-3">
        <div class="card-body">
            <form action="cetak_laporan.php" method="get" target="_blank" class="row g-2 align-items-end">
                <input type="hidden" name="bulan" value="<?php echo (int)$bulan; ?>">
                <input type="hidden" name="tahun" value="<?php echo (int)$tahun; ?>">
                <input type="hidden" name="lokasi" value="<?php echo e($lokasi); ?>">
                <div class="col-md-4">
                    <label for="petugas" class="form-label small mb-1">Pilih Petugas (untuk cetak resmi)</label>
                    <select name="petugas" id="petugas" class="form-select form-select-sm">
                        <?php foreach ($daftar_petugas as $p): ?>
                            <option value="<?php echo (int)$p['id']; ?>"><?php echo e($p['nama']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Cetak Laporan Resmi</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
$koneksi->close();
include '../../views/layouts/admin_footer.php';
?>
