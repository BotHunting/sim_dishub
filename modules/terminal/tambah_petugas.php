<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../core/upload.php';
require_once '../../assets/config.php';
sim_require_login('../auth/login.php');

// Proses simpan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $nama         = trim($_POST['nama'] ?? '');
    $nip          = trim($_POST['nip'] ?? '');
    $jabatan      = trim($_POST['jabatan'] ?? '');
    $jadwal_kerja = trim($_POST['jadwal_kerja'] ?? '');
    $telepon      = trim($_POST['telepon'] ?? '');

    $gagal = function (string $msg): void {
        $_SESSION['flash_error'] = $msg;
        header("Location: tambah_petugas.php");
        exit;
    };

    if ($nama === '' || $nip === '' || $jabatan === '' || $telepon === '') {
        $gagal('Data form tidak lengkap. Periksa kembali isian.');
    }

    $foto_name = null;
    if (!empty($_FILES['foto']['name'])) {
        $foto_name = sim_save_upload($_FILES['foto'], 'assets/img/petugas/');
        if ($foto_name === null) {
            $gagal('Upload foto gagal. Pastikan file gambar maksimal 5MB.');
        }
    }

    $stmt = $koneksi->prepare("INSERT INTO petugas (nama, nip, jabatan, jadwal_kerja, telepon, foto) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        error_log('tambah_petugas prepare: ' . $koneksi->error);
        $gagal('Terjadi kesalahan sistem. Silakan coba lagi.');
    }
    $stmt->bind_param("ssssss", $nama, $nip, $jabatan, $jadwal_kerja, $telepon, $foto_name);
    if (!$stmt->execute()) {
        error_log('tambah_petugas execute: ' . $stmt->error);
        $err = $stmt->error;
        $stmt->close();
        $gagal('Gagal menyimpan data petugas.');
    }
    $stmt->close();

    $_SESSION['flash_success'] = 'Petugas berhasil ditambahkan.';
    header("Location: laporan.php");
    exit;
}

$page_title  = 'Tambah Petugas';
$active_menu = 'terminal-laporan';

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'laporan.php'
);

include_once '../../views/layouts/admin_header.php';

// Opsi pegawai & terminal untuk form
$pegawai_list = [];
if ($r = $koneksi->query("SELECT id, nama, nip, jabatan FROM pegawai ORDER BY nama")) {
    while ($row = $r->fetch_assoc()) $pegawai_list[] = $row;
}
$terminal_list = [];
if ($r = $koneksi->query("SELECT lokasi FROM terminal ORDER BY lokasi")) {
    while ($row = $r->fetch_assoc()) $terminal_list[] = $row['lokasi'];
}
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Tambah Petugas Terminal</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali ke Data Petugas</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <form method="post" enctype="multipart/form-data" id="petugasForm"><?php echo csrf_field(); ?>
                        <input type="hidden" name="nama" id="nama_pegawai" value="">
                        <div class="mb-3">
                            <label for="pegawai" class="form-label">Pilih Pegawai</label>
                            <select class="form-select" id="pegawai" name="pegawai" required>
                                <option value="">Pilih Pegawai</option>
                                <?php foreach ($pegawai_list as $pg): ?>
                                    <option value="<?php echo (int)$pg['id']; ?>" data-nip="<?php echo e($pg['nip']); ?>" data-jabatan="<?php echo e($pg['jabatan']); ?>"><?php echo e($pg['nama']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($pegawai_list)): ?><div class="form-text text-danger">Tidak ada data pegawai.</div><?php endif; ?>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nip" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nip" name="nip" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="jabatan" class="form-label">Jabatan</label>
                                <input type="text" class="form-control" id="jabatan" name="jabatan" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="jadwal_kerja" class="form-label">Terminal / Jadwal Kerja</label>
                                <select class="form-select" id="jadwal_kerja" name="jadwal_kerja" required>
                                    <?php foreach ($terminal_list as $lok): ?>
                                        <option value="<?php echo e($lok); ?>"><?php echo e($lok); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="text" class="form-control" id="telepon" name="telepon" required>
                            </div>
                            <div class="col-12">
                                <label for="foto" class="form-label">Foto</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <div class="form-text">JPG/PNG maks 5MB.</div>
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Petugas</button>
                        <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary ms-2" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('pegawai').addEventListener('change', function () {
    var opt = this.options[this.selectedIndex];
    document.getElementById('nip').value = opt.dataset.nip || '';
    document.getElementById('jabatan').value = opt.dataset.jabatan || '';
    document.getElementById('nama_pegawai').value = opt.textContent.trim();
});
</script>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
