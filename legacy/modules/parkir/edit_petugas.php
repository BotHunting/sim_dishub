<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../core/upload.php';
require_once('../../assets/config.php');
sim_require_login('../auth/login.php');

$page_title  = 'Edit Petugas Parkir';
$active_menu = 'parkir-data';

$err = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
if ($id <= 0) {
    $_SESSION['flash_error'] = "Data petugas tidak ditemukan.";
    header("Location: info_parkir.php");
    exit();
}

$stmt = $koneksi->prepare("SELECT * FROM petugas_parkir WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    $_SESSION['flash_error'] = "Data petugas tidak ditemukan.";
    header("Location: info_parkir.php");
    exit();
}

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'info_parkir.php'
);

$nama = $row['nama']; $nip = $row['nip']; $jabatan = $row['jabatan'];
$jadwal_kerja = $row['jadwal_kerja']; $telepon = $row['telepon'];

// Lokasi untuk dropdown jadwal kerja
$lokasi_list = [];
if ($r = $koneksi->query("SELECT lokasi FROM parkir ORDER BY lokasi")) {
    while ($l = $r->fetch_assoc()) $lokasi_list[] = $l['lokasi'];
}

// Proses simpan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $nama         = trim($_POST['nama'] ?? '');
    $nip          = trim($_POST['nip'] ?? '');
    $jabatan      = trim($_POST['jabatan'] ?? '');
    $jadwal_kerja = mb_strtoupper(trim($_POST['jadwal_kerja'] ?? ''), 'UTF-8');
    $telepon      = trim($_POST['telepon'] ?? '');

    if ($nama === '') {
        $err = "Nama petugas wajib diisi.";
    } else {
        if (!empty($_FILES['foto']['name'])) {
            $foto_name = sim_save_upload($_FILES['foto'], 'assets/img/petugas/');
            if ($foto_name === null) {
                $err = "Upload foto gagal. Pastikan file gambar maksimal 5MB.";
            }
            if ($err === '') {
                $sql = "UPDATE petugas_parkir SET nama=?, nip=?, jabatan=?, jadwal_kerja=?, telepon=?, foto=? WHERE id=?";
                $stmt = $koneksi->prepare($sql);
                $stmt->bind_param("ssssssi", $nama, $nip, $jabatan, $jadwal_kerja, $telepon, $foto_name, $id);
            }
        } else {
            $sql = "UPDATE petugas_parkir SET nama=?, nip=?, jabatan=?, jadwal_kerja=?, telepon=? WHERE id=?";
            $stmt = $koneksi->prepare($sql);
            $stmt->bind_param("sssssi", $nama, $nip, $jabatan, $jadwal_kerja, $telepon, $id);
        }
        if ($err === '') {
            if ($stmt && $stmt->execute()) {
                $stmt->close();
                $_SESSION['flash_success'] = "Data petugas berhasil diperbarui.";
                $koneksi->close();
                header("Location: info_parkir.php");
                exit();
            }
            $err = "Gagal memperbarui data.";
            if ($stmt) $stmt->close();
        }
    }
}

$foto_url = trim((string)$row['foto']) !== '' ? 'assets/img/petugas/' . basename($row['foto']) : '';

include '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <?php if ($err !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($err); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0">Edit Petugas Parkir</h5></div>
                <div class="card-body">
                    <?php if ($foto_url !== ''): ?>
                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label><br>
                            <img src="<?php echo e($foto_url); ?>" alt="" class="img-thumbnail rounded-circle" style="max-height:100px" onerror="this.style.display='none'">
                        </div>
                    <?php endif; ?>
                    <form method="post" action="" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" required value="<?php echo e($nama); ?>">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nip" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nip" name="nip" value="<?php echo e($nip); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jabatan" class="form-label">Jabatan</label>
                                <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo e($jabatan); ?>">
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
                            <label for="foto" class="form-label">Foto Baru (opsional)</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$koneksi->close();
include '../../views/layouts/admin_footer.php';
?>
