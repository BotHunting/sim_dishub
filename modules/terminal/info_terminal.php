<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../assets/config.php';
require_once __DIR__ . '/_kendaraan_lib.php';
armada_ensure_jenis($koneksi);
sim_require_login('../auth/login.php');
$page_title  = 'Data Terminal & Armada';
$active_menu = 'terminal-data';

// Statistik ringkas
$stat = ['terminal' => 0, 'masuk' => 0, 'keluar' => 0, 'petugas' => 0];
foreach ([
    'terminal' => 'SELECT COUNT(*) c FROM terminal',
    'masuk'    => 'SELECT COUNT(*) c FROM kendaraan_masuk',
    'keluar'   => 'SELECT COUNT(*) c FROM kendaraan_keluar',
    'petugas'  => 'SELECT COUNT(*) c FROM petugas',
] as $k => $q) {
    if ($r = $koneksi->query($q)) {
        $stat[$k] = (int)($r->fetch_assoc()['c'] ?? 0);
    }
}

// Data untuk ketiga tab
$daftar_terminal = [];
if ($r = $koneksi->query("SELECT * FROM terminal ORDER BY lokasi")) {
    while ($row = $r->fetch_assoc()) $daftar_terminal[] = $row;
}
$armada_masuk = [];
if ($r = $koneksi->query("SELECT * FROM kendaraan_masuk ORDER BY waktu_kedatangan DESC LIMIT 200")) {
    while ($row = $r->fetch_assoc()) $armada_masuk[] = $row;
}
$armada_keluar = [];
if ($r = $koneksi->query("SELECT * FROM kendaraan_keluar ORDER BY waktu_keberangkatan DESC LIMIT 200")) {
    while ($row = $r->fetch_assoc()) $armada_keluar[] = $row;
}
// Daftar lokasi terminal untuk filter & select
$lokasi_terminal = array_values(array_unique(array_filter(array_map(
    fn($t) => $t['lokasi'], $daftar_terminal
))));
sort($lokasi_terminal);

include_once '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['pesan'])):
        $pesan_map = [
            'hapus_sukses' => ['success', 'Data berhasil dihapus.'],
            'simpan_sukses' => ['success', 'Data berhasil disimpan.'],
            'edit_sukses'   => ['success', 'Data berhasil diperbarui.'],
            'hapus_gagal'   => ['danger', 'Gagal menghapus data.'],
            'simpan_gagal'  => ['danger', 'Gagal menyimpan data.'],
            'edit_gagal'    => ['danger', 'Gagal memperbarui data.'],
        ];
        [$alert_tipe, $alert_msg] = $pesan_map[$_GET['pesan']] ?? ['info', 'Status: ' . e($_GET['pesan'])];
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
                <div><div class="fs-4 fw-bold"><?php echo $stat['terminal']; ?></div><div class="text-muted small">Terminal Aktif</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-box-arrow-in-down fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['masuk']; ?></div><div class="text-muted small">Armada Masuk</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-box-arrow-up fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['keluar']; ?></div><div class="text-muted small">Armada Keluar</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-person-badge fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['petugas']; ?></div><div class="text-muted small">Petugas Terminal</div></div>
            </div></div>
        </div>
    </div>

    <!-- Kartu Kerja Utama dengan Tabs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="tabTerminal" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-daftar" data-bs-toggle="tab" data-bs-target="#pane-terminal" type="button" role="tab">
                        <i class="bi bi-geo-alt me-1"></i>Daftar Terminal <span class="badge bg-secondary"><?php echo count($daftar_terminal); ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-masuk" data-bs-toggle="tab" data-bs-target="#pane-masuk" type="button" role="tab">
                        <i class="bi bi-box-arrow-in-down me-1"></i>Armada Masuk <span class="badge bg-secondary"><?php echo count($armada_masuk); ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-keluar" data-bs-toggle="tab" data-bs-target="#pane-keluar" type="button" role="tab">
                        <i class="bi bi-box-arrow-up me-1"></i>Armada Keluar <span class="badge bg-secondary"><?php echo count($armada_keluar); ?></span>
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">

                <!-- TAB 1: DAFTAR TERMINAL -->
                <div class="tab-pane fade show active" id="pane-terminal" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <input type="search" class="form-control form-control-sm" style="max-width:260px" placeholder="Cari terminal..." data-filter="#tabelTerminal tbody tr">
                        <a href="tambah_terminal.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Terminal</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelTerminal">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Lokasi</th><th>Alamat</th><th>Keterangan</th><th style="width:14%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($daftar_terminal as $i => $t): ?>
                                <tr data-teks="<?php echo e(mb_strtolower($t['lokasi'] . ' ' . $t['alamat'] . ' ' . $t['keterangan'])); ?>">
                                    <td><?php echo $i + 1; ?></td>
                                    <td class="fw-semibold"><?php echo e($t['lokasi']); ?></td>
                                    <td><?php echo e($t['alamat']); ?></td>
                                    <td class="text-muted"><?php echo e($t['keterangan']); ?></td>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_terminal.php?id=<?php echo (int)$t['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="hapus_terminal.php?id=<?php echo (int)$t['id']; ?>&csrf_token=<?php echo e(csrf_token()); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus terminal ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($daftar_terminal)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data terminal.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 2: ARMADA MASUK -->
                <div class="tab-pane fade" id="pane-masuk" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" style="max-width:220px" id="filterTerminalMasuk">
                                <option value="">Semua Terminal</option>
                                <?php foreach ($lokasi_terminal as $lok): ?>
                                    <option value="<?php echo e($lok); ?>"><?php echo e($lok); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="search" class="form-control form-control-sm" style="max-width:220px" placeholder="Cari kendaraan..." id="cariMasuk">
                        </div>
                        <a href="form_tambah_kendaraan_masuk.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Catat Armada Masuk</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelMasuk">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Nomor Kendaraan</th><th>Trayek</th><th>Waktu Kedatangan</th><th>Penumpang</th><th>Asal Terminal</th><th style="width:14%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($armada_masuk as $i => $k): ?>
                                <tr data-teks="<?php echo e(mb_strtolower($k['nomor_kendaraan'] . ' ' . ($k['jenis_angkutan'] ?? '') . ' ' . $k['trayek'] . ' ' . $k['asal_terminal'])); ?>" data-terminal="<?php echo e(mb_strtolower($k['asal_terminal'])); ?>">
                                    <td><?php echo $i + 1; ?></td>
                                    <td class="fw-semibold"><?php echo e($k['nomor_kendaraan']); ?>
                                        <?php if (!empty($k['jenis_angkutan'])): ?><span class="badge bg-info text-dark"><?php echo e($k['jenis_angkutan']); ?></span><?php endif; ?></td>
                                    <td><?php echo e($k['trayek']); ?></td>
                                    <td><?php echo e($k['waktu_kedatangan']); ?></td>
                                    <td><?php echo (int)$k['jumlah_penumpang_masuk']; ?></td>
                                    <td><?php echo e($k['asal_terminal']); ?></td>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_kendaraan_masuk.php?id=<?php echo (int)$k['id']; ?>&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="hapus_kendaraan_masuk.php?id=<?php echo (int)$k['id']; ?>&csrf_token=<?php echo e(csrf_token()); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data armada masuk ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($armada_masuk)): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data armada masuk.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: ARMADA KELUAR -->
                <div class="tab-pane fade" id="pane-keluar" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <input type="search" class="form-control form-control-sm" style="max-width:260px" placeholder="Cari kendaraan / tujuan..." id="cariKeluar">
                        <a href="form_tambah_kendaraan_keluar.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Catat Armada Keluar</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelKeluar">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:5%">No</th><th>Nomor Kendaraan</th><th>Trayek</th><th>Waktu Berangkat</th>
                                    <th>Penumpang</th><th>Tujuan</th><th>Asal Terminal</th><th>Retribusi</th><th style="width:14%" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($armada_keluar as $i => $k): ?>
                                <tr data-teks="<?php echo e(mb_strtolower($k['nomor_kendaraan'] . ' ' . ($k['jenis_angkutan'] ?? '') . ' ' . $k['trayek'] . ' ' . $k['tujuan_terminal'] . ' ' . $k['asal_terminal'])); ?>">
                                    <td><?php echo $i + 1; ?></td>
                                    <td class="fw-semibold"><?php echo e($k['nomor_kendaraan']); ?>
                                        <?php if (!empty($k['jenis_angkutan'])): ?><span class="badge bg-info text-dark"><?php echo e($k['jenis_angkutan']); ?></span><?php endif; ?></td>
                                    <td><?php echo e($k['trayek']); ?></td>
                                    <td><?php echo e($k['waktu_keberangkatan']); ?></td>
                                    <td><?php echo (int)$k['jumlah_penumpang_keluar']; ?></td>
                                    <td><?php echo e($k['tujuan_terminal']); ?></td>
                                    <td><?php echo e($k['asal_terminal']); ?></td>
                                    <td>Rp <?php echo number_format((float)$k['retribusi'], 0, ',', '.'); ?></td>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_kendaraan_keluar.php?id=<?php echo (int)$k['id']; ?>&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="hapus_kendaraan_keluar.php?id=<?php echo (int)$k['id']; ?>&csrf_token=<?php echo e(csrf_token()); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data armada keluar ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($armada_keluar)): ?>
                                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data armada keluar.</td></tr>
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
    // Filter pencarian generik untuk tabel (berdasarkan data-teks)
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
    pasangCari('cariMasuk', 'tabelMasuk');
    pasangCari('cariKeluar', 'tabelKeluar');

    // Filter terminal untuk armada masuk (kombinasi dengan teks)
    var sel = document.getElementById('filterTerminalMasuk');
    var cari = document.getElementById('cariMasuk');
    if (sel && cari) {
        function filterMasuk() {
            var term = sel.value.toLowerCase();
            var q = cari.value.toLowerCase();
            document.querySelectorAll('#tabelMasuk tbody tr[data-teks]').forEach(function (tr) {
                var okTerm = term === '' || (tr.dataset.terminal || '').indexOf(term) !== -1;
                var okQ = tr.dataset.teks.indexOf(q) !== -1;
                tr.style.display = (okTerm && okQ) ? '' : 'none';
            });
        }
        sel.addEventListener('change', filterMasuk);
        cari.addEventListener('input', filterMasuk);
    }
});
</script>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
