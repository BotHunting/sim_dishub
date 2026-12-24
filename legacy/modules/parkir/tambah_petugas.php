<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../core/upload.php';
require_once('../../assets/config.php');
sim_require_login('../auth/login.php');

$page_title  = 'Tambah Petugas Parkir';
$active_menu = 'parkir-data';

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'info_parkir.php'
);

$nama = $nip = $jabatan = $jadwal_kerja = $telepon = '';
$err = '';

// Ambil data pegawai & lokasi untuk dropdown
$pegawai_list = [];
if ($r = $koneksi->query("SELECT id, nama, nip, jabatan FROM pegawai ORDER BY nama")) {
    while ($row = $r->fetch_assoc()) $pegawai_list[] = $row;
}
$lokasi_list = [];
if ($r = $koneksi->query("SELECT lokasi FROM parkir ORDER BY lokasi")) {
    while ($row = $r->fetch_assoc()) $lokasi_list[] = $row['lokasi'];
}

// Proses simpan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id_pegawai  = (int)($_POST['pegawai'] ?? 0);
    $nama        = trim($_POST['nama'] ?? '');
    $nip         = trim($_POST['nip'] ?? '');
    $jabatan     = trim($_POST['jabatan'] ?? '');
    $jadwal_kerja = mb_strtoupper(trim($_POST['jadwal_kerja'] ?? ''), 'UTF-8');
    $telepon     = trim($_POST['telepon'] ?? '');

    if ($id_pegawai <= 0 || $nama === '') {
        $err = "Pilih pegawai terlebih dahulu.";
    } else {
        $foto_name = null;
        if (!empty($_FILES['foto']['name'])) {
            $foto_name = sim_save_upload($_FILES['foto'], 'assets/img/petugas/');
            if ($foto_name === null) {
                $err = "Upload foto gagal. Pastikan file gambar maksimal 5MB.";
            }
        }
        if ($err === '') {
            $sql = "INSERT INTO petugas_parkir (nama, nip, jabatan, jadwal_kerja, telepon, foto) VALUES (?, ?, ?, ?, ?, ?)";
            if ($stmt = $koneksi->prepare($sql)) {
                $stmt->bind_param("ssssss", $nama, $nip, $jabatan, $jadwal_kerja, $telepon, $foto_name);
                if ($stmt->execute()) {
                    $_SESSION['flash_success'] = "Petugas " . $nama . " berhasil ditambahkan.";
                    $stmt->close();
                    $koneksi->close();
                    header("Location: info_parkir.php");
                    exit();
                }
                $err = "Gagal menyimpan data.";
                $stmt->close();
            }
        }
    }
}

include '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <?php if ($err !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($err); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0">Tambah Petugas Parkir</h5></div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="pegawai" class="form-label">Pilih Pegawai</label>
                            <select class="form-select" id="pegawai" name="pegawai" required>
                                <option value="">Pilih Pegawai</option>
                                <?php foreach ($pegawai_list as $p): ?>
                                    <option value="<?php echo (int)$p['id']; ?>"
                                            data-nama="<?php echo e($p['nama']); ?>"
                                            data-nip="<?php echo e($p['nip']); ?>"
                                            data-jabatan="<?php echo e($p['jabatan']); ?>">
                                        <?php echo e($p['nama']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo e($nama); ?>" readonly>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nip" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nip" name="nip" value="<?php echo e($nip); ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jabatan" class="form-label">Jabatan</label>
                                <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo e($jabatan); ?>" readonly>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="jadwal_kerja" class="form-label">Lokasi Tugas (Jadwal Kerja)</label>
                            <select class="form-select" id="jadwal_kerja" name="jadwal_kerja">
                                <option value="">Pilih Lokasi Parkir</option>
                                <?php foreach ($lokasi_list as $lok): ?>
                                    <option value="<?php echo e($lok); ?>" <?php if (mb_strtoupper($lok,'UTF-8') === mb_strtoupper($jadwal_kerja,'UTF-8')) echo 'selected'; ?>><?php echo e($lok); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="telepon" class="form-label">Telepon</label>
                            <input type="text" class="form-control" id="telepon" name="telepon" value="<?php echo e($telepon); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Petugas</button>
                        <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('pegawai').addEventListener('change', function () {
    var opt = this.options[this.selectedIndex];
    document.getElementById('nama').value     = opt.dataset.nama || '';
    document.getElementById('nip').value      = opt.dataset.nip || '';
    document.getElementById('jabatan').value  = opt.dataset.jabatan || '';
});
</script>
<?php
$koneksi->close();
include '../../views/layouts/admin_footer.php';
?>
