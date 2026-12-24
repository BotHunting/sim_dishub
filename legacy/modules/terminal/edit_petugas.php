<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once '../../core/upload.php';
require_once '../../assets/config.php';
sim_require_login('../auth/login.php');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
$row = null;
if ($id) {
    $stmt = $koneksi->prepare("SELECT * FROM petugas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
if (!$row) {
    header("Location: laporan.php");
    exit;
}

// URL kembali yang aman (dari parameter return atau referer)
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'laporan.php'
);

// Proses simpan perubahan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $nama         = trim($_POST['nama'] ?? '');
    $nip          = trim($_POST['nip'] ?? '');
    $jabatan      = trim($_POST['jabatan'] ?? '');
    $jadwal_kerja = trim($_POST['jadwal_kerja'] ?? '');
    $telepon      = trim($_POST['telepon'] ?? '');

    $foto_name = null;
    if (!empty($_FILES['foto']['name'])) {
        $foto_name = sim_save_upload($_FILES['foto'], 'assets/img/petugas/');
        if ($foto_name === null) {
            $_SESSION['flash_error'] = 'Upload foto gagal. Pastikan file gambar maksimal 5MB.';
            header("Location: edit_petugas.php?id=" . (int)$row['id']);
            exit;
        }
    }

    if ($foto_name !== null) {
        $stmt = $koneksi->prepare("UPDATE petugas SET nama=?, nip=?, jabatan=?, jadwal_kerja=?, telepon=?, foto=? WHERE id=?");
        $stmt->bind_param("ssssssi", $nama, $nip, $jabatan, $jadwal_kerja, $telepon, $foto_name, $id);
    } else {
        $stmt = $koneksi->prepare("UPDATE petugas SET nama=?, nip=?, jabatan=?, jadwal_kerja=?, telepon=? WHERE id=?");
        $stmt->bind_param("sssssi", $nama, $nip, $jabatan, $jadwal_kerja, $telepon, $id);
    }
    $ok = $stmt && $stmt->execute();
    if ($stmt) $stmt->close();

    $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $ok
        ? 'Data petugas berhasil diperbarui.'
        : 'Gagal memperbarui data petugas.';
    header("Location: laporan.php?edit=" . ($ok ? "success" : "error"));
    exit;
}

$terminal_list = [];
if ($r = $koneksi->query("SELECT lokasi FROM terminal ORDER BY lokasi")) {
    while ($t = $r->fetch_assoc()) $terminal_list[] = $t['lokasi'];
}
if ($row['jadwal_kerja'] !== '' && !in_array($row['jadwal_kerja'], $terminal_list, true)) {
    $terminal_list[] = $row['jadwal_kerja'];
}
sort($terminal_list);

$page_title  = 'Edit Petugas';
$active_menu = 'terminal-laporan';
include_once '../../views/layouts/admin_header.php'; ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Petugas</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali ke Data Petugas</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <form method="post" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" name="nama" value="<?php echo e($row['nama']); ?>" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">NIP</label>
                                <input type="text" class="form-control" name="nip" value="<?php echo e($row['nip']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jabatan</label>
                                <input type="text" class="form-control" name="jabatan" value="<?php echo e($row['jabatan']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Terminal / Jadwal Kerja</label>
                                <select class="form-select" name="jadwal_kerja" required>
                                    <?php foreach ($terminal_list as $lok): ?>
                                        <option value="<?php echo e($lok); ?>" <?php echo $lok === $row['jadwal_kerja'] ? 'selected' : ''; ?>><?php echo e($lok); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Telepon</label>
                                <input type="text" class="form-control" name="telepon" value="<?php echo e($row['telepon']); ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Foto <small class="text-muted">(kosongkan jika tidak diganti)</small></label>
                                <input type="file" class="form-control" name="foto" accept="image/*">
                                <?php
                                $foto_db = trim((string)$row['foto']);
                                $foto_url = $foto_db !== '' ? 'assets/img/petugas/' . basename($foto_db) : '';
                                if ($foto_url !== '' && is_file(__DIR__ . '/' . $foto_url)):
                                ?>
                                    <div class="mt-2"><img src="<?php echo e($foto_url); ?>" class="rounded-circle border" width="80" height="80" style="object-fit:cover"><div class="form-text">Foto saat ini</div></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary ms-2" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
