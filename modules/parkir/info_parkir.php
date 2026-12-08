<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../assets/config.php';
sim_require_login('../auth/login.php');
$page_title  = 'Lokasi & Data Parkir';
$active_menu = 'parkir-data';

// Statistik ringkas
$stat = ['lokasi' => 0, 'petugas' => 0, 'kendaraan' => 0, 'laporan' => 0];
foreach ([
    'lokasi'    => 'SELECT COUNT(*) c FROM parkir',
    'petugas'   => 'SELECT COUNT(*) c FROM petugas_parkir',
    'kendaraan' => 'SELECT COUNT(*) c FROM kendaraan',
    'laporan'   => 'SELECT COUNT(*) c FROM laporan_parkir',
] as $k => $q) {
    if ($r = $koneksi->query($q)) {
        $stat[$k] = (int)($r->fetch_assoc()['c'] ?? 0);
    }
}

// Data ketiga tab
$daftar_lokasi = [];
if ($r = $koneksi->query("SELECT * FROM parkir ORDER BY lokasi")) {
    while ($row = $r->fetch_assoc()) $daftar_lokasi[] = $row;
}
$daftar_kendaraan = [];
if ($r = $koneksi->query("SELECT * FROM kendaraan ORDER BY waktu_masuk DESC LIMIT 200")) {
    while ($row = $r->fetch_assoc()) $daftar_kendaraan[] = $row;
}
$daftar_petugas = [];
if ($r = $koneksi->query("SELECT * FROM petugas_parkir ORDER BY nama")) {
    while ($row = $r->fetch_assoc()) $daftar_petugas[] = $row;
}
$lokasi_list = array_values(array_unique(array_filter(array_map(fn($l) => $l['lokasi'], $daftar_lokasi))));
sort($lokasi_list);

include_once '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php
    $pesan_map = [
        'hapus_sukses' => ['success', 'Data berhasil dihapus.'],
        'simpan_sukses' => ['success', 'Data berhasil disimpan.'],
        'edit_sukses'   => ['success', 'Data berhasil diperbarui.'],
        'hapus_gagal'   => ['danger', 'Gagal menghapus data.'],
        'simpan_gagal'  => ['danger', 'Gagal menyimpan data.'],
        'edit_gagal'    => ['danger', 'Gagal memperbarui data.'],
    ];
    if (isset($_GET['pesan']) && isset($pesan_map[$_GET['pesan']])):
        [$alert_tipe, $alert_msg] = $pesan_map[$_GET['pesan']];
    ?>
        <div class="alert alert-<?php echo $alert_tipe; ?> alert-dismissible fade show">
            <?php echo $alert_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Kartu Statistik -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-geo-alt fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['lokasi']; ?></div><div class="text-muted small">Lokasi Parkir</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-person-badge fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['petugas']; ?></div><div class="text-muted small">Petugas Parkir</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-car-front fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['kendaraan']; ?></div><div class="text-muted small">Kendaraan Tercatat</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-receipt fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['laporan']; ?></div><div class="text-muted small">Transaksi Retribusi</div></div>
            </div></div>
        </div>
    </div>

    <!-- Kartu Kerja Utama dengan Tabs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="tabParkir" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pane-lokasi" type="button" role="tab">
                        <i class="bi bi-geo-alt me-1"></i>Lokasi Parkir <span class="badge bg-secondary"><?php echo count($daftar_lokasi); ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pane-kendaraan" type="button" role="tab">
                        <i class="bi bi-car-front me-1"></i>Kendaraan &amp; Retribusi <span class="badge bg-secondary"><?php echo count($daftar_kendaraan); ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pane-petugas" type="button" role="tab">
                        <i class="bi bi-person-badge me-1"></i>Petugas Parkir <span class="badge bg-secondary"><?php echo count($daftar_petugas); ?></span>
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">

                <!-- TAB 1: LOKASI PARKIR -->
                <div class="tab-pane fade show active" id="pane-lokasi" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <input type="search" class="form-control form-control-sm" style="max-width:260px" placeholder="Cari lokasi..." data-filter="#tabelLokasi tbody tr">
                        <a href="tambah_parkir.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Lokasi Parkir</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelLokasi">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Lokasi</th><th>Alamat</th><th>Keterangan</th><th style="width:14%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($daftar_lokasi as $i => $l): ?>
                                <tr data-teks="<?php echo e(mb_strtolower($l['lokasi'] . ' ' . $l['alamat'] . ' ' . $l['keterangan'])); ?>">
                                    <td><?php echo $i + 1; ?></td>
                                    <td class="fw-semibold"><?php echo e($l['lokasi']); ?></td>
                                    <td><?php echo e($l['alamat']); ?></td>
                                    <td class="text-muted"><?php echo e($l['keterangan']); ?></td>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_parkir.php?id=<?php echo (int)$l['id']; ?>&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="hapus_parkir.php?id=<?php echo (int)$l['id']; ?>&csrf_token=<?php echo e(csrf_token()); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus lokasi parkir ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($daftar_lokasi)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data lokasi parkir.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 2: KENDARAAN & RETRIBUSI -->
                <div class="tab-pane fade" id="pane-kendaraan" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" style="max-width:220px" id="filterLokasiParkir">
                                <option value="">Semua Lokasi</option>
                                <?php foreach ($lokasi_list as $lok): ?>
                                    <option value="<?php echo e($lok); ?>"><?php echo e($lok); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="search" class="form-control form-control-sm" style="max-width:220px" placeholder="Cari kendaraan..." id="cariKendaraan">
                        </div>
                        <div>
                            <a href="pembayaran.php" class="btn btn-sm btn-success me-1"><i class="bi bi-cash me-1"></i>Proses Retribusi</a>
                            <a href="tambah_kendaraan.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Input Kendaraan</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelKendaraan">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Nomor Kendaraan</th><th>Jenis</th><th>Waktu Masuk</th><th>Lokasi Parkir</th><th>Status</th><th style="width:14%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($daftar_kendaraan as $i => $k): ?>
                                <tr data-teks="<?php echo e(mb_strtolower($k['nomor_kendaraan'] . ' ' . $k['jenis_kendaraan'] . ' ' . $k['lokasi_parkir'])); ?>" data-lokasi="<?php echo e(mb_strtolower($k['lokasi_parkir'])); ?>">
                                    <td><?php echo $i + 1; ?></td>
                                    <td class="fw-semibold"><?php echo e($k['nomor_kendaraan']); ?></td>
                                    <td><span class="badge bg-<?php echo $k['jenis_kendaraan'] === 'Motor' ? 'info text-dark' : 'primary'; ?>"><?php echo e($k['jenis_kendaraan']); ?></span></td>
                                    <td><?php echo e($k['waktu_masuk']); ?></td>
                                    <td><?php echo e($k['lokasi_parkir']); ?></td>
                                    <td><span class="badge bg-<?php echo $k['status'] === 'Masuk' ? 'warning text-dark' : 'success'; ?>"><?php echo e($k['status']); ?></span></td>
                                    <td class="text-end text-nowrap">
                                        <?php if ($k['status'] === 'Masuk'): ?>
                                            <a href="pembayaran.php" class="btn btn-success btn-sm" title="Proses Pembayaran"><i class="bi bi-cash"></i></a>
                                        <?php endif; ?>
                                        <a href="hapus_kendaraan.php?id=<?php echo (int)$k['id']; ?>&csrf_token=<?php echo e(csrf_token()); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data kendaraan ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($daftar_kendaraan)): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kendaraan.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: PETUGAS PARKIR -->
                <div class="tab-pane fade" id="pane-petugas" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <input type="search" class="form-control form-control-sm" style="max-width:260px" placeholder="Cari petugas..." id="cariPetugas">
                        <a href="tambah_petugas.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Petugas</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelPetugas">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Petugas</th><th>NIP</th><th>Jabatan</th><th>Lokasi</th><th>Telepon</th><th style="width:14%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($daftar_petugas as $i => $p): ?>
                                <?php
                                $foto_name = trim((string)$p['foto']);
                                $foto_url  = $foto_name !== '' ? 'assets/img/petugas/' . basename($foto_name) : '';
                                ?>
                                <tr data-teks="<?php echo e(mb_strtolower($p['nama'] . ' ' . $p['nip'] . ' ' . $p['jabatan'] . ' ' . $p['jadwal_kerja'])); ?>">
                                    <td><?php echo $i + 1; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if ($foto_url !== ''): ?>
                                                <img src="<?php echo e($foto_url); ?>" alt="" class="rounded-circle border" width="40" height="40" style="object-fit:cover" onerror="this.style.display='none'">
                                            <?php endif; ?>
                                            <span class="fw-semibold"><?php echo e($p['nama']); ?></span>
                                        </div>
                                    </td>
                                    <td><span class="text-muted"><?php echo e($p['nip']); ?></span></td>
                                    <td><span class="badge bg-info text-dark"><?php echo e($p['jabatan']); ?></span></td>
                                    <td><?php echo e($p['jadwal_kerja']); ?></td>
                                    <td><?php echo e($p['telepon']); ?></td>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_petugas.php?id=<?php echo (int)$p['id']; ?>&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="hapus_petugas.php?id=<?php echo (int)$p['id']; ?>&csrf_token=<?php echo e(csrf_token()); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus petugas ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($daftar_petugas)): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data petugas.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function pasangCari(inputId, tabelId) {
        var input = document.getElementById(inputId);
        if (!input) return;
        input.addEventListener('input', function () {
            var q = input.value.toLowerCase();
            document.querySelectorAll('#' + tabelId + ' tbody tr[data-teks]').forEach(function (tr) {
                tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : '';
            });
        });
    }
    pasangCari('cariPetugas', 'tabelPetugas');

    var cariK = document.getElementById('cariKendaraan');
    var selL   = document.getElementById('filterLokasiParkir');
    if (cariK && selL) {
        function filterKendaraan() {
            var term = selL.value.toLowerCase();
            var q = cariK.value.toLowerCase();
            document.querySelectorAll('#tabelKendaraan tbody tr[data-teks]').forEach(function (tr) {
                var okL = term === '' || (tr.dataset.lokasi || '').indexOf(term) !== -1;
                var okQ = tr.dataset.teks.indexOf(q) !== -1;
                tr.style.display = (okL && okQ) ? '' : 'none';
            });
        }
        cariK.addEventListener('input', filterKendaraan);
        selL.addEventListener('change', filterKendaraan);
    }
});
</script>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
