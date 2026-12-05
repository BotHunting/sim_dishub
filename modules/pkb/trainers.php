<?php
require_once __DIR__ . '/_init.php';
sim_require_login('../auth/login.php');
$page_title  = 'Data Pegawai PKB';
$active_menu = 'pkb-pegawai';
include('../../views/layouts/admin_header.php');

// Seluruh data pegawai PKB (aktif & pensiun) untuk tabel manajemen
$pegawai = [];
if ($res = $koneksi->query("SELECT * FROM pegawai_pkb ORDER BY jabatan, nama")) {
    while ($row = $res->fetch_assoc()) {
        $pegawai[] = $row;
    }
}

// Warna badge jabatan
$warna_jabatan = function (string $jabatan): string {
    $j = strtolower($jabatan);
    if (str_contains($j, 'pensiun')) return 'secondary';
    if (str_contains($j, 'kepala') || str_contains($j, 'kadis') || str_contains($j, 'upt')) return 'primary';
    if (str_contains($j, 'penguji') || str_contains($j, ' teknisi') || str_contains($j, 'teknis')) return 'success';
    if (str_contains($j, 'administrasi') || str_contains($j, 'tata usaha') || str_contains($j, 'tu')) return 'info';
    return 'warning';
};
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
                <h5 class="mb-1"><i class="bi bi-people me-2"></i>Daftar Pegawai &amp; Penguji Dishub Fakfak</h5>
                <span class="badge bg-primary"><?php echo count($pegawai); ?> Pegawai</span>
            </div>
            <div class="d-flex gap-2">
                <input type="search" id="filterPegawai" class="form-control form-control-sm" placeholder="Cari nama / jabatan..." style="max-width:220px">
                <a href="tambah_pegawai.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Pegawai</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelPegawai">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th style="width:8%">Foto</th>
                            <th>Nama Pegawai</th>
                            <th>Jabatan / Tugas</th>
                            <th style="width:14%" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($pegawai as $i => $p): ?>
                        <?php
                        $foto_path = 'assets/img/trainers/' . basename((string)$p['foto']);
                        $foto_url  = is_file(__DIR__ . '/' . $foto_path) ? $foto_path : '';
                        $inisial   = mb_strtoupper(mb_substr(trim($p['nama']), 0, 1));
                        ?>
                        <tr data-teks="<?php echo e(mb_strtolower($p['nama'] . ' ' . $p['jabatan'])); ?>">
                            <td><?php echo $i + 1; ?></td>
                            <td>
                                <?php if ($foto_url !== ''): ?>
                                    <img src="<?php echo e($foto_url); ?>" alt="" class="rounded-circle border" width="45" height="45" style="object-fit:cover">
                                <?php else: ?>
                                    <span class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width:45px;height:45px"><?php echo e($inisial); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold"><?php echo e($p['nama']); ?></div>
                                <div class="text-muted small text-truncate" style="max-width:280px"><?php echo e($p['deskripsi']); ?></div>
                            </td>
                            <td><span class="badge bg-<?php echo e($warna_jabatan($p['jabatan'])); ?>"><?php echo e($p['jabatan']); ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="edit_pegawai.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <a href="proses.php?aksi=hapus&id=<?php echo (int)$p['id']; ?>&csrf_token=<?php echo e(csrf_token()); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus pegawai ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pegawai)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pegawai.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('filterPegawai');
    var rows = document.querySelectorAll('#tabelPegawai tbody tr[data-teks]');
    if (input) {
        input.addEventListener('input', function () {
            var q = input.value.toLowerCase();
            rows.forEach(function (tr) {
                tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : '';
            });
        });
    }
});
</script>

<?php include('../../views/layouts/admin_footer.php'); ?>
