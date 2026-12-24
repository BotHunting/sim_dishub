<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../assets/config.php';

// URL kembali yang aman
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'peminjaman.php'
);

// Proses form SEBELUM output HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id_barang  = (int)($_POST['id_barang'] ?? 0);
    $id_pegawai = (int)($_POST['id_pegawai'] ?? 0);

    if ($id_barang > 0 && $id_pegawai > 0) {
        $stmt = $koneksi->prepare("INSERT INTO pinjaman (id_barang, id_pegawai) VALUES (?, ?)");
        if ($stmt && $stmt->bind_param('ii', $id_barang, $id_pegawai) && $stmt->execute()) {
            sim_audit_log($koneksi, 'umum', 'pinjam', 'pinjaman', $stmt->insert_id,
                "Pinjam barang #{$id_barang} oleh pegawai #{$id_pegawai}");
            $_SESSION['flash_success'] = 'Peminjaman barang berhasil disimpan.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan peminjaman.';
        }
        if ($stmt) $stmt->close();
    } else {
        $_SESSION['flash_error'] = 'Pilih barang dan pegawai terlebih dahulu.';
    }
    header('Location: ' . $returnUrl);
    exit;
}

// Prefill barang dari pengelolaan (?id=)
$prefill_barang = (int)($_GET['id'] ?? 0);

$barang_list = [];
if ($res = $koneksi->query("SELECT id, nama_barang, nomor_inventaris FROM pengelolaan ORDER BY nama_barang")) {
    while ($r = $res->fetch_assoc()) { $barang_list[] = $r; }
}
$pegawai_list = [];
if ($res = $koneksi->query("SELECT id, nama FROM pegawai ORDER BY nama")) {
    while ($r = $res->fetch_assoc()) { $pegawai_list[] = $r; }
}

$page_title  = 'Pinjam Barang';
$active_menu = 'tu-inventaris';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <?php if (!empty($_SESSION['flash_success'])): ?>
                <div class="alert alert-success alert-dismissible fade show"><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if (!empty($_SESSION['flash_error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-box-arrow-in-right me-2"></i>Pinjam Barang Inventaris</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <form method="POST" action="pinjam_barang.php"><?php echo csrf_field(); ?>
                        <input type="hidden" name="return" value="<?= e($returnUrl) ?>">
                        <div class="mb-3">
                            <label for="id_barang" class="form-label fw-semibold">Pilih Barang <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_barang" name="id_barang" required>
                                <option value="" selected disabled>-- Pilih Barang --</option>
                                <?php foreach ($barang_list as $b): ?>
                                    <option value="<?php echo (int)$b['id']; ?>" <?php echo $prefill_barang === (int)$b['id'] ? 'selected' : ''; ?>>
                                        <?php echo e($b['nama_barang']); ?> (<?php echo e($b['nomor_inventaris']); ?>)
                                    </option>
                                <?php endforeach; ?>
                                <?php if (!$barang_list): ?><option disabled>Tidak ada barang tersedia</option><?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="id_pegawai" class="form-label fw-semibold">Pilih Pegawai <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_pegawai" name="id_pegawai" required>
                                <option value="" selected disabled>-- Pilih Pegawai --</option>
                                <?php foreach ($pegawai_list as $p): ?>
                                    <option value="<?php echo (int)$p['id']; ?>"><?php echo e($p['nama']); ?></option>
                                <?php endforeach; ?>
                                <?php if (!$pegawai_list): ?><option disabled>Tidak ada pegawai tersedia</option><?php endif; ?>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Peminjaman</button>
                            <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
