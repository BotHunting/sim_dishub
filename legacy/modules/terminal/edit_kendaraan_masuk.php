<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
require_once '../../assets/config.php';
require_once __DIR__ . '/_kendaraan_lib.php';
armada_ensure_jenis($koneksi);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
$row = null;
if ($id) {
    $stmt = $koneksi->prepare("SELECT * FROM kendaraan_masuk WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
if (!$row) {
    header("Location: info_terminal.php");
    exit;
}

// URL kembali yang aman (dari parameter return atau referer)
$returnUrl = sim_safe_return_url(
    $_GET['return'] ?? $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? ''),
    'info_terminal.php'
);

// Proses simpan perubahan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $nomor    = sim_clean_vehicle_code($_POST['nomor_kendaraan'] ?? '');
    $jenis    = ($j = armada_uc($_POST['jenis_angkutan'] ?? '')) === '' ? null : $j;
    $trayek   = armada_uc($_POST['trayek'] ?? '');
    $waktu    = armada_dt($_POST['waktu_kedatangan'] ?? '');
    $penumpang = filter_input(INPUT_POST, 'jumlah_penumpang_masuk', FILTER_VALIDATE_INT);
    $asal     = armada_uc($_POST['asal_terminal'] ?? '');

    $gagal = function (string $msg) use ($row): void {
        $_SESSION['flash_error'] = $msg;
        header("Location: edit_kendaraan_masuk.php?id=" . (int)$row['id']);
        exit;
    };

    if ($nomor === '' || $trayek === '' || $waktu === '' || $penumpang === null || $penumpang < 0 || $asal === '') {
        $gagal('Data form tidak lengkap atau tidak valid.');
    }
    $waktu = (string)$waktu;

    $stmt = $koneksi->prepare("UPDATE kendaraan_masuk SET nomor_kendaraan=?, jenis_angkutan=?, trayek=?, waktu_kedatangan=?, jumlah_penumpang_masuk=?, asal_terminal=? WHERE id=?");
    $stmt->bind_param("ssssisi", $nomor, $jenis, $trayek, $waktu, $penumpang, $asal, $id);
    $ok = $stmt->execute();
    $err = $stmt->error;
    $stmt->close();

    if (!$ok) {
        error_log('edit_kendaraan_masuk: ' . $err);
        $gagal('Gagal menyimpan perubahan.');
    }
    $_SESSION['flash_success'] = 'Data armada masuk berhasil diperbarui.';
    header("Location: info_terminal.php?pesan=edit_sukses");
    exit;
}
// Opsi jenis angkutan dari tarif_terminal
$jenis_list = [];
if ($r = $koneksi->query("SELECT jenis_kendaraan FROM tarif_terminal ORDER BY jenis_kendaraan")) {
    while ($t = $r->fetch_assoc()) $jenis_list[] = $t['jenis_kendaraan'];
}
$current_jenis = $row['jenis_angkutan'] ?? '';
if ($current_jenis !== '' && !in_array($current_jenis, $jenis_list, true)) $jenis_list[] = $current_jenis;
sort($jenis_list);

$page_title  = 'Edit Armada Masuk';
$active_menu = 'terminal-data';
include_once '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Armada Masuk</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <form method="post"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Nomor Kendaraan</label>
                            <input type="text" class="form-control" name="nomor_kendaraan" style="text-transform:uppercase" placeholder="Contoh: L1401ZF" value="<?php echo e($row['nomor_kendaraan']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Angkutan</label>
                            <select class="form-select" name="jenis_angkutan">
                                <option value="">— Tidak Diketahui —</option>
                                <?php foreach ($jenis_list as $j): ?>
                                    <option value="<?php echo e($j); ?>" <?php echo $j === $current_jenis ? 'selected' : ''; ?>><?php echo e($j); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Trayek</label>
                            <input type="text" class="form-control" name="trayek" style="text-transform:uppercase" value="<?php echo e($row['trayek']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Waktu Kedatangan</label>
                            <input type="datetime-local" class="form-control" name="waktu_kedatangan" value="<?php echo e(date('Y-m-d\TH:i', strtotime($row['waktu_kedatangan']))); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Penumpang Masuk</label>
                            <input type="number" class="form-control" name="jumlah_penumpang_masuk" value="<?php echo (int)$row['jumlah_penumpang_masuk']; ?>" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Asal Terminal</label>
                            <select class="form-select" name="asal_terminal" required>
                                <?php
                                $lokasi_list = [];
                                if ($r = $koneksi->query("SELECT lokasi FROM terminal ORDER BY lokasi")) {
                                    while ($t = $r->fetch_assoc()) $lokasi_list[] = $t['lokasi'];
                                }
                                if ($row['asal_terminal'] !== '' && !in_array($row['asal_terminal'], $lokasi_list, true)) {
                                    $lokasi_list[] = $row['asal_terminal']; // data lama tetap bisa dipilih
                                }
                                sort($lokasi_list);
                                foreach ($lokasi_list as $lok) {
                                    $sel = $lok === $row['asal_terminal'] ? 'selected' : '';
                                    echo '<option value="' . e($lok) . '" ' . $sel . '>' . e($lok) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="<?= e($returnUrl) ?>" class="btn btn-outline-secondary ms-2" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
