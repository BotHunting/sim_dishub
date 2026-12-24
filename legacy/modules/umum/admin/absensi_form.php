<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';

$pegawai_list = [];
if ($res = $koneksi->query("SELECT id, nama FROM pegawai ORDER BY nama")) {
    while ($r = $res->fetch_assoc()) { $pegawai_list[] = $r; }
}

$page_title  = 'Form Cetak Absensi Harian';
$active_menu = 'tu-kepegawaian';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Form Cetak Absensi Harian</h5>
                    <a href="absensi.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <form method="post" action="cetak_absensi.php"><?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Pilih Pegawai</label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="select-all">
                                    <label class="form-check-label fw-semibold" for="select-all">Pilih Semua</label>
                                </div>
                                <div class="row g-2">
                                    <?php foreach ($pegawai_list as $p): ?>
                                        <div class="col-md-6 col-lg-4">
                                            <div class="border rounded p-2 h-100 d-flex align-items-center gap-2">
                                                <input class="form-check-input mt-0" type="checkbox" name="pegawai[]" value="<?php echo (int)$p['id']; ?>" id="pegawai_<?php echo (int)$p['id']; ?>">
                                                <label class="form-check-label flex-grow-1" for="pegawai_<?php echo (int)$p['id']; ?>"><?php echo e($p['nama']); ?></label>
                                                <select class="form-select form-select-sm" style="max-width:130px" name="status_<?php echo (int)$p['id']; ?>">
                                                    <option value="hadir">Hadir</option>
                                                    <option value="Izin">Izin</option>
                                                    <option value="Cuti">Cuti</option>
                                                    <option value="Sakit">Sakit</option>
                                                    <option value="Dinas Luar">Dinas Luar</option>
                                                    <option value="Tanpa Keterangan">Tanpa Keterangan</option>
                                                </select>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Cetak Absensi</button>
                            <a href="pegawai.php" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('select-all').addEventListener('change', function () {
    document.querySelectorAll('[name="pegawai[]"]').forEach(function (cb) { cb.checked = this.checked; }, this);
});
</script>
<?php include_once 'footer.php'; ?>
