<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';
tu_aksi_hapus('bidang', 'bidang.php');

$bidang_dan_jabatan = [];
if ($res = $koneksi->query("SELECT id, nama_bidang FROM bidang ORDER BY nama_bidang")) {
    while ($b = $res->fetch_assoc()) {
        $stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM jabatan WHERE bidang = ?");
        $stmt->bind_param('s', $b['nama_bidang']);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $bidang_dan_jabatan[] = ['id' => $b['id'], 'nama' => $b['nama_bidang'], 'jumlah' => (int)($r['total'] ?? 0)];
    }
}

$page_title  = 'Daftar Bidang';
$active_menu = 'tu-kepegawaian';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-buildings me-2"></i>Daftar Bidang</h5>
                <span class="badge bg-primary"><?php echo count($bidang_dan_jabatan); ?> Bidang</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariBidang" class="form-control form-control-sm" placeholder="Cari bidang..." style="max-width:220px">
                <?php if ($rules !== 'Staff') : ?>
                    <a href="tambah_bidang.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Bidang</a>
                <?php endif; ?>
                <a href="jabatan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Jabatan</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelBidang">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama Bidang</th>
                            <th>Jumlah Jabatan</th>
                            <?php if ($rules !== 'Staff') : ?><th style="width:14%" class="text-end">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bidang_dan_jabatan as $i => $b): ?>
                            <tr data-teks="<?php echo e(mb_strtolower($b['nama'])); ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td class="fw-semibold"><?php echo e($b['nama']); ?></td>
                                <td><span class="badge bg-primary rounded-pill"><?php echo $b['jumlah']; ?></span></td>
                                <?php if ($rules !== 'Staff') : ?>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_bidang.php?id=<?php echo (int)$b['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="bidang.php?aksi=hapus&csrf_token=<?php echo e(csrf_token()); ?>&id=<?php echo (int)$b['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus bidang ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$bidang_dan_jabatan): ?>
                            <tr><td colspan="<?php echo $rules !== 'Staff' ? 4 : 3; ?>" class="text-center text-muted py-4">Tidak ada data bidang.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php tu_cari_script('cariBidang', 'tabelBidang'); ?>
<?php include_once 'footer.php'; ?>
