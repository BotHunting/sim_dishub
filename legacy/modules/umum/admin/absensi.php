<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

function acak_waktu_pagi(): string
{
    return sprintf('%02d:%02d', 7, rand(0, 30));
}
function acak_waktu_sore(): string
{
    return sprintf('%02d:%02d', 16, rand(30, 59));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $tanggal = trim((string)($_POST['tanggal'] ?? ''));
    if ($tanggal === '') {
        $_SESSION['flash_error'] = 'Tanggal tidak boleh kosong.';
        header('Location: absensi.php');
        exit;
    }

    $stmt = $koneksi->prepare("SELECT COUNT(*) AS jumlah FROM riwayat_absensi WHERE tanggal_absensi = ?");
    $stmt->bind_param('s', $tanggal);
    $stmt->execute();
    $jumlah = (int)$stmt->get_result()->fetch_assoc()['jumlah'];
    $stmt->close();

    if ($jumlah > 0) {
        $_SESSION['flash_error'] = 'Data absensi untuk tanggal tersebut sudah ada. Hapus data terlebih dahulu.';
        header('Location: absensi.php');
        exit;
    }

    $ok = true;
    foreach ((array)($_POST['pegawai'] ?? []) as $pegawai_id) {
        $pegawai_id = (int)$pegawai_id;
        $status = (string)($_POST['status_' . $pegawai_id] ?? 'Tanpa Keterangan');

        $stmt = $koneksi->prepare("SELECT nama, pangkat, nip, jabatan, bidang FROM pegawai WHERE id = ?");
        $stmt->bind_param('i', $pegawai_id);
        $stmt->execute();
        $info = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$info) { continue; }

        $waktu_pagi = $status === 'hadir' ? acak_waktu_pagi() : '00:00';
        $waktu_sore = $status === 'hadir' ? acak_waktu_sore() : '00:00';

        $stmt = $koneksi->prepare("INSERT INTO riwayat_absensi (nama, pangkat, nip, jabatan, bidang, waktu_pagi, waktu_sore, keterangan, tanggal_absensi) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssssss', $info['nama'], $info['pangkat'], $info['nip'], $info['jabatan'], $info['bidang'], $waktu_pagi, $waktu_sore, $status, $tanggal);
        if (!$stmt->execute()) { $ok = false; }
        $stmt->close();
    }

    if ($ok) {
        $_SESSION['flash_success'] = 'Data absensi berhasil disimpan.';
    } else {
        $_SESSION['flash_error'] = 'Sebagian data absensi gagal disimpan.';
    }
    header('Location: absensi.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $tanggal_hapus = trim((string)($_POST['tanggal_hapus'] ?? ''));
    if ($tanggal_hapus !== '') {
        $stmt = $koneksi->prepare("DELETE FROM riwayat_absensi WHERE tanggal_absensi = ?");
        $stmt->bind_param('s', $tanggal_hapus);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash_success'] = 'Data absensi tanggal tersebut berhasil dihapus.';
    } else {
        $_SESSION['flash_error'] = 'Pilih tanggal untuk menghapus data absensi.';
    }
    header('Location: absensi.php');
    exit;
}

$pegawai_list = [];
if ($res = $koneksi->query("SELECT id, nama FROM pegawai ORDER BY nama")) {
    while ($r = $res->fetch_assoc()) { $pegawai_list[] = $r; }
}

$page_title  = 'Absensi Pegawai';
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
            <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Input Absensi Pegawai</h5>
            <div class="d-flex gap-2">
                <a href="absensi_form.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-text me-1"></i>Lembar Absen</a>
                <a href="laporan_absensi.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan Absensi</a>
            </div>
        </div>
        <div class="card-body">
            <form method="post" action="absensi.php"><?php echo csrf_field(); ?>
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
                                            <option value="Tanpa Keterangan">Keterangan</option>
                                        </select>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary" name="simpan"><i class="bi bi-check-lg me-1"></i>Simpan Absensi</button>
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapusModal"><i class="bi bi-trash me-1"></i>Hapus per Tanggal</button>
                    <a href="pegawai.php" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="hapusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Data Absen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="post" action="absensi.php"><?php echo csrf_field(); ?>
                <div class="modal-body">
                    <label for="tanggal_hapus" class="form-label fw-semibold">Tanggal untuk Menghapus Data</label>
                    <input type="date" class="form-control" id="tanggal_hapus" name="tanggal_hapus" required>
                    <p class="text-muted small mt-2 mb-0">Semua data absensi pada tanggal tersebut akan dihapus.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" name="hapus">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('select-all').addEventListener('change', function () {
    document.querySelectorAll('[name="pegawai[]"]').forEach(function (cb) { cb.checked = this.checked; }, this);
});
document.getElementById('hapusModal').addEventListener('show.bs.modal', function () {
    document.getElementById('tanggal_hapus').value = document.getElementById('tanggal').value;
});
</script>
<?php include_once 'footer.php'; ?>
