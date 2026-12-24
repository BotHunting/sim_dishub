<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';
tu_aksi_hapus('pegawai', 'pegawai.php');

// Daftar pegawai dikelompokkan per seksi — bidang, dengan pencarian instan global
$groups = [];
if ($res = $koneksi->query("SELECT DISTINCT seksi, bidang FROM pegawai ORDER BY seksi, bidang")) {
    while ($g = $res->fetch_assoc()) {
        $stmt = $koneksi->prepare("SELECT * FROM pegawai WHERE seksi = ? AND bidang = ? ORDER BY nama");
        $stmt->bind_param('ss', $g['seksi'], $g['bidang']);
        $stmt->execute();
        $sub = $stmt->get_result();
        $list = [];
        if ($sub) {
            while ($r = $sub->fetch_assoc()) { $list[] = $r; }
        }
        $stmt->close();
        if ($list) {
            $groups[] = ['seksi' => $g['seksi'], 'bidang' => $g['bidang'], 'rows' => $list];
        }
    }
}

$page_title  = 'Kepegawaian & Jabatan';
$active_menu = 'tu-kepegawaian';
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
                <h5 class="mb-1"><i class="bi bi-people me-2"></i>Daftar Pegawai</h5>
                <span class="badge bg-primary"><?php echo array_sum(array_map(fn($g) => count($g['rows']), $groups)); ?> Pegawai</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariPegawai" class="form-control form-control-sm" placeholder="Cari nama / NIP / jabatan..." style="max-width:240px">
                <?php if ($rules !== 'Staff') : ?>
                    <a href="tambah_pegawai.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
                    <a href="jabatan.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-person-badge me-1"></i>Jabatan</a>
                    <a href="seksi.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-diagram-2 me-1"></i>Seksi</a>
                    <a href="bidang.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-buildings me-1"></i>Bidang</a>
                    <a href="absensi.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-calendar-check me-1"></i>Absensi</a>
                    <a href="absensi_form.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-success"><i class="bi bi-file-earmark-text me-1"></i>Lembar Absen</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <?php if (!$groups): ?>
                <p class="text-center text-muted py-4 mb-0">Tidak ada data pegawai.</p>
            <?php endif; ?>
            <?php foreach ($groups as $g): ?>
                <h6 class="fw-bold text-primary mt-3 mb-2"><i class="bi bi-diagram-3 me-1"></i><?php echo e(trim($g['seksi'] . ' — ' . $g['bidang'], ' —')); ?></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-3 tabel-pegawai">
                        <thead class="table-light">
                            <tr>
                                <th style="width:5%">No</th>
                                <th>Nama</th>
                                <th>Pangkat</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <?php if ($rules !== 'Staff') : ?><th style="width:12%" class="text-end">Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($g['rows'] as $i => $p): ?>
                                <?php $teks = mb_strtolower($p['nama'] . ' ' . $p['pangkat'] . ' ' . $p['nip'] . ' ' . $p['jabatan']); ?>
                                <tr data-teks="<?php echo e($teks); ?>">
                                    <td><?php echo $i + 1; ?></td>
                                    <td class="fw-semibold"><?php echo e($p['nama']); ?></td>
                                    <td><?php echo e($p['pangkat']); ?></td>
                                    <td class="text-nowrap"><?php echo e($p['nip']); ?></td>
                                    <td><?php echo e($p['jabatan']); ?></td>
                                    <?php if ($rules !== 'Staff') : ?>
                                        <td class="text-end text-nowrap">
                                            <a href="edit_pegawai.php?id=<?php echo (int)$p['id']; ?>&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <a href="pegawai.php?aksi=hapus&csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo (int)$p['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('cariPegawai');
    var rows = document.querySelectorAll('.tabel-pegawai tbody tr[data-teks]');
    var groups = document.querySelectorAll('.card-body > h6');
    input.addEventListener('input', function () {
        var q = input.value.toLowerCase();
        rows.forEach(function (tr) { tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : ''; });
        // sembunyikan heading grup yang semua barisnya tersembunyi
        document.querySelectorAll('.card-body > h6').forEach(function (h) {
            var tbl = h.nextElementSibling;
            var visible = tbl && tbl.querySelectorAll('tbody tr:not([style*="none"])').length > 0;
            h.style.display = visible ? '' : 'none';
            if (tbl) tbl.style.display = visible ? '' : 'none';
        });
    });
});
</script>
<?php include_once 'footer.php'; ?>
