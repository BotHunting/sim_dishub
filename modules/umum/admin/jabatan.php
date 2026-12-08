<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';
tu_aksi_hapus('jabatan', 'jabatan.php');

// Struktur bidang -> seksi -> jabatan (dengan jumlah pegawai)
$jabatan_per_bidang = [];
if ($res = $koneksi->query("SELECT * FROM bidang ORDER BY nama_bidang")) {
    while ($b = $res->fetch_assoc()) {
        $nama_bidang = $b['nama_bidang'];
        $per_seksi = [];
        $stmt = $koneksi->prepare("SELECT * FROM seksi WHERE bidang = ? ORDER BY nama_seksi");
        $stmt->bind_param('s', $nama_bidang);
        $stmt->execute();
        $res_seksi = $stmt->get_result();
        if ($res_seksi) {
            while ($s = $res_seksi->fetch_assoc()) {
                $stmt_j = $koneksi->prepare("SELECT j.*, (SELECT COUNT(*) FROM pegawai WHERE jabatan = j.nama_jabatan) AS jumlah_pegawai FROM jabatan j WHERE j.bidang = ? AND j.seksi = ? ORDER BY j.nama_jabatan");
                $stmt_j->bind_param('ss', $nama_bidang, $s['nama_seksi']);
                $stmt_j->execute();
                $rj = $stmt_j->get_result();
                $list = [];
                if ($rj) { while ($j = $rj->fetch_assoc()) { $list[] = $j; } }
                $stmt_j->close();
                if ($list) { $per_seksi[$s['nama_seksi']] = $list; }
            }
        }
        $stmt->close();
        if ($per_seksi) { $jabatan_per_bidang[$nama_bidang] = $per_seksi; }
    }
}

$page_title  = 'Jabatan, Seksi & Bidang';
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
                <h5 class="mb-1"><i class="bi bi-person-badge me-2"></i>Struktur Jabatan</h5>
                <span class="badge bg-primary"><?php echo count($jabatan_per_bidang); ?> Bidang</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariJabatan" class="form-control form-control-sm" placeholder="Cari jabatan..." style="max-width:220px">
                <?php if ($rules !== 'Staff') : ?>
                    <a href="tambah_jabatan.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Jabatan</a>
                    <a href="tambah_seksi.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Seksi</a>
                    <a href="tambah_bidang.php?return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Bidang</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <?php if (!$jabatan_per_bidang): ?>
                <p class="text-center text-muted py-4 mb-0">Tidak ada data jabatan.</p>
            <?php endif; ?>
            <?php foreach ($jabatan_per_bidang as $bidang => $seksi_list): ?>
                <div class="tuple-bidang">
                <h6 class="fw-bold text-primary mt-3 mb-2"><i class="bi bi-buildings me-1"></i><?php echo e($bidang); ?></h6>
                <?php foreach ($seksi_list as $seksi => $jabatan_list): ?>
                <div class="tuple-seksi">
                    <h6 class="fw-semibold text-secondary mb-1" style="font-size:.85rem"><i class="bi bi-diagram-3 me-1"></i><?php echo e($seksi); ?></h6>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-hover align-middle mb-0 tabel-jabatan">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:5%">No</th>
                                    <th>Jabatan</th>
                                    <th>Anjab</th>
                                    <th>Jumlah Pegawai</th>
                                    <?php if ($rules !== 'Staff') : ?><th style="width:14%" class="text-end">Aksi</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jabatan_list as $idx => $j): ?>
                                    <?php $teks = mb_strtolower($j['nama_jabatan'] . ' ' . $j['seksi'] . ' ' . $j['bidang']); ?>
                                    <tr data-teks="<?php echo e($teks); ?>">
                                        <td><?php echo $idx + 1; ?></td>
                                        <td class="fw-semibold"><?php echo e($j['nama_jabatan']); ?></td>
                                        <td>
                                            <?php if (!empty($j['anjab'])): ?>
                                                <?php $anjab_href = (strpos($j['anjab'], 'http') === 0) ? $j['anjab'] : '../view_file.php?file=' . urlencode(basename($j['anjab'])); ?>
                                                <a href="<?php echo e($anjab_href); ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info"><i class="bi bi-file-earmark-text me-1"></i>ANJAB</a>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-primary rounded-pill"><?php echo (int)$j['jumlah_pegawai']; ?></span></td>
                                        <?php if ($rules !== 'Staff') : ?>
                                            <td class="text-end text-nowrap">
                                                <a href="edit_jabatan.php?id=<?php echo (int)$j['id']; ?>&return=<?php echo e(urlencode((string)($_SERVER['REQUEST_URI'] ?? ''))); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                <a href="jabatan.php?aksi=hapus&csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo (int)$j['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus jabatan ini?')"><i class="bi bi-trash"></i></a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('cariJabatan');
    var rows = document.querySelectorAll('.tabel-jabatan tbody tr[data-teks]');
    input.addEventListener('input', function () {
        var q = input.value.toLowerCase();
        rows.forEach(function (tr) { tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : ''; });
        document.querySelectorAll('.tuple-seksi').forEach(function (blk) {
            var visible = blk.querySelectorAll('tbody tr:not([style*="none"])').length > 0;
            blk.style.display = visible ? '' : 'none';
        });
        document.querySelectorAll('.tuple-bidang').forEach(function (blk) {
            var visible = blk.querySelectorAll('.tuple-seksi:not([style*="none"])').length > 0;
            blk.style.display = visible ? '' : 'none';
        });
    });
});
</script>
<?php include_once 'footer.php'; ?>
