<?php
require_once '../../core/auth.php';
require_once '../../assets/config.php';
require_once __DIR__ . '/_kendaraan_lib.php';
armada_ensure_jenis($koneksi);
sim_require_login('../auth/login.php');
$page_title  = 'Petugas & Laporan Terminal';
$active_menu = 'terminal-laporan';

// Data petugas
$petugas = [];
if ($r = $koneksi->query("SELECT * FROM petugas ORDER BY nama")) {
    while ($row = $r->fetch_assoc()) $petugas[] = $row;
}

// Parameter laporan
$bulan = isset($_GET['bulan']) && ctype_digit($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
$tahun = isset($_GET['tahun']) && ctype_digit($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$asal_terminal = isset($_GET['asal_terminal']) ? trim($_GET['asal_terminal']) : '';
$petugas_id = isset($_GET['petugas_id']) && ctype_digit((string)$_GET['petugas_id']) ? (int)$_GET['petugas_id'] : 0;

if ($asal_terminal !== '') {
    $stmt = $koneksi->prepare("SELECT * FROM kendaraan_keluar WHERE MONTH(waktu_keberangkatan)=? AND YEAR(waktu_keberangkatan)=? AND asal_terminal=? ORDER BY waktu_keberangkatan DESC");
    $stmt->bind_param("iis", $bulan, $tahun, $asal_terminal);
} else {
    $stmt = $koneksi->prepare("SELECT * FROM kendaraan_keluar WHERE MONTH(waktu_keberangkatan)=? AND YEAR(waktu_keberangkatan)=? ORDER BY waktu_keberangkatan DESC");
    $stmt->bind_param("ii", $bulan, $tahun);
}
$stmt->execute();
$laporan_rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$total_retribusi = array_sum(array_map(fn($r) => (float)$r['retribusi'], $laporan_rows));
$total_penumpang = array_sum(array_map(fn($r) => (int)$r['jumlah_penumpang_keluar'], $laporan_rows));

// Opsi terminal untuk filter
$lokasi_terminal = [];
if ($r = $koneksi->query("SELECT DISTINCT asal_terminal FROM kendaraan_keluar WHERE asal_terminal <> '' ORDER BY asal_terminal")) {
    while ($row = $r->fetch_assoc()) $lokasi_terminal[] = $row['asal_terminal'];
}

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
    $alert = null;
    if (($_GET['delete'] ?? '') === 'success') $alert = ['success', 'Petugas berhasil dihapus.'];
    elseif (($_GET['delete'] ?? '') === 'error') $alert = ['danger', 'Gagal menghapus petugas.'];
    elseif (($_GET['edit'] ?? '') === 'success') $alert = ['success', 'Data petugas berhasil diperbarui.'];
    if ($alert):
    ?>
        <div class="alert alert-<?php echo $alert[0]; ?> alert-dismissible fade show">
            <?php echo $alert[1]; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Manajemen Petugas -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-person-badge me-2"></i>Data Petugas Terminal</h5>
                <span class="badge bg-primary"><?php echo count($petugas); ?> Petugas</span>
            </div>
            <div class="d-flex gap-2">
                <input type="search" class="form-control form-control-sm" style="max-width:200px" placeholder="Cari petugas..." id="cariPetugas">
                <a href="tambah_petugas.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Petugas</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelPetugas">
                    <thead class="table-light">
                        <tr><th style="width:5%">No</th><th>Petugas</th><th>NIP</th><th>Jabatan</th><th>Terminal</th><th>Telepon</th><th style="width:14%" class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($petugas as $i => $p): ?>
                        <?php
                        $foto_name = trim((string)$p['foto']);
                        $foto_url  = $foto_name !== '' ? 'assets/img/petugas/' . basename($foto_name) : '';
                        $inisial   = mb_strtoupper(mb_substr(trim($p['nama']), 0, 1));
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
                    <?php if (empty($petugas)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data petugas.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Laporan Retribusi -->
    <div class="card border-0 shadow-sm">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Rekapitulasi Laporan Retribusi &amp; Arus Terminal</h5>
        </div>
        <div class="card-body">
            <form method="get" class="row g-2 align-items-end mb-3">
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Bulan</label>
                    <select name="bulan" class="form-select form-select-sm">
                        <?php
                        $nama_bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        for ($m = 1; $m <= 12; $m++) {
                            echo '<option value="' . $m . '"' . ($bulan === $m ? ' selected' : '') . '>' . $nama_bulan[$m] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Tahun</label>
                    <select name="tahun" class="form-select form-select-sm">
                        <?php for ($y = (int)date('Y'); $y >= (int)date('Y') - 10; $y--): ?>
                            <option value="<?php echo $y; ?>" <?php echo $tahun === $y ? 'selected' : ''; ?>><?php echo $y; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label small mb-1">Terminal</label>
                    <select name="asal_terminal" class="form-select form-select-sm">
                        <option value="">Semua Terminal</option>
                        <?php foreach ($lokasi_terminal as $lok): ?>
                            <option value="<?php echo e($lok); ?>" <?php echo $asal_terminal === $lok ? 'selected' : ''; ?>><?php echo e($lok); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label small mb-1">Petugas</label>
                    <select name="petugas_id" class="form-select form-select-sm">
                        <option value="0">Semua / Pilih Petugas</option>
                        <?php foreach ($petugas as $pt): ?>
                            <option value="<?php echo (int)$pt['id']; ?>" <?php echo $petugas_id === (int)$pt['id'] ? 'selected' : ''; ?>><?php echo e($pt['nama']); ?> — <?php echo e($pt['jabatan']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i>Tampilkan</button>
                    <a href="laporan.php" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
                <div class="col-12 col-md-2 text-md-end">
                    <a href="cetak_laporan.php" id="linkCetakLaporan" target="_blank" class="btn btn-sm btn-success"><i class="bi bi-printer me-1"></i>Cetak Laporan</a>
                </div>
            </form>

            <div class="row g-3 mb-3">
                <div class="col-6 col-lg-3">
                    <div class="border rounded p-3 text-center">
                        <div class="fs-4 fw-bold text-primary"><?php echo count($laporan_rows); ?></div>
                        <div class="text-muted small">Total Keberangkatan</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border rounded p-3 text-center">
                        <div class="fs-4 fw-bold text-success"><?php echo number_format($total_penumpang, 0, ',', '.'); ?></div>
                        <div class="text-muted small">Total Penumpang</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border rounded p-3 text-center">
                        <div class="fs-4 fw-bold text-warning">Rp <?php echo number_format($total_retribusi, 0, ',', '.'); ?></div>
                        <div class="text-muted small">Total Retribusi</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border rounded p-3 text-center">
                        <div class="fs-4 fw-bold text-info"><?php echo $nama_bulan[$bulan] . ' ' . $tahun; ?></div>
                        <div class="text-muted small">Periode</div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th><th>Nomor Kendaraan</th><th>Jenis Angkutan</th><th>Trayek</th><th>Waktu Berangkat</th>
                            <th>Penumpang</th><th>Tujuan</th><th>Asal Terminal</th><th>Retribusi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($laporan_rows as $i => $row): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td class="fw-semibold"><?php echo e($row['nomor_kendaraan']); ?></td>
                            <td><?php echo !empty($row['jenis_angkutan']) ? '<span class="badge bg-info text-dark">' . e($row['jenis_angkutan']) . '</span>' : '<span class="text-muted">-</span>'; ?></td>
                            <td><?php echo e($row['trayek']); ?></td>
                            <td><?php echo e($row['waktu_keberangkatan']); ?></td>
                            <td><?php echo (int)$row['jumlah_penumpang_keluar']; ?></td>
                            <td><?php echo e($row['tujuan_terminal']); ?></td>
                            <td><?php echo e($row['asal_terminal']); ?></td>
                            <td>Rp <?php echo number_format((float)$row['retribusi'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($laporan_rows)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data untuk periode ini.</td></tr>
                    <?php endif; ?>
                    </tbody>
                    <?php if (!empty($laporan_rows)): ?>
                    <tfoot class="table-light fw-semibold">
                        <tr>
                            <td colspan="5" class="text-end">Total</td>
                            <td><?php echo $total_penumpang; ?></td>
                            <td colspan="2"></td>
                            <td>Rp <?php echo number_format($total_retribusi, 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Sinkronkan tautan Cetak Laporan dengan nilai dropdown secara real-time,
    // sehingga petugas_id (dan filter lain) selalu terkirim walau "Tampilkan" belum diklik.
    var linkCetak = document.getElementById('linkCetakLaporan');
    var formFilter = linkCetak ? linkCetak.closest('form') : null;
    if (!linkCetak || !formFilter) return;

    function updateLinkCetak() {
        var params = new URLSearchParams();
        ['bulan', 'tahun', 'asal_terminal', 'petugas_id'].forEach(function (name) {
            var el = formFilter.querySelector('[name="' + name + '"]');
            if (el && el.value !== '') params.set(name, el.value);
        });
        linkCetak.href = 'cetak_laporan.php?' + params.toString();
    }

    formFilter.querySelectorAll('select[name]').forEach(function (el) {
        el.addEventListener('change', updateLinkCetak);
    });
    updateLinkCetak();

    var input = document.getElementById('cariPetugas');
    if (input) {
        input.addEventListener('input', function () {
            var q = input.value.toLowerCase();
            document.querySelectorAll('#tabelPetugas tbody tr[data-teks]').forEach(function (tr) {
                tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : '';
            });
        });
    }
});
</script>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
