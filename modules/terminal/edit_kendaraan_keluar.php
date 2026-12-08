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
    $stmt = $koneksi->prepare("SELECT * FROM kendaraan_keluar WHERE id = ?");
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
    $nomor     = sim_clean_vehicle_code($_POST['nomor_kendaraan'] ?? '');
    $jenis     = ($j = armada_uc($_POST['jenis_angkutan'] ?? '')) === '' ? null : $j;
    $trayek    = armada_uc($_POST['trayek'] ?? '');
    $berangkat = armada_dt($_POST['waktu_keberangkatan'] ?? '');
    $pk        = filter_input(INPUT_POST, 'jumlah_penumpang_keluar', FILTER_VALIDATE_INT);
    $tujuan    = armada_uc($_POST['tujuan_terminal'] ?? '');
    $asal      = armada_uc($_POST['asal_terminal'] ?? '');
    $retribusi = filter_input(INPUT_POST, 'retribusi', FILTER_VALIDATE_FLOAT);
    $kedatangan = armada_dt($_POST['waktu_kedatangan'] ?? '');
    $pm         = $_POST['jumlah_penumpang_masuk'] ?? '';
    $pm         = $pm === '' ? null : filter_var($pm, FILTER_VALIDATE_INT);

    $gagal = function (string $msg) use ($row): void {
        $_SESSION['flash_error'] = $msg;
        header("Location: edit_kendaraan_keluar.php?id=" . (int)$row['id']);
        exit;
    };

    if ($nomor === '' || $trayek === '' || $berangkat === '' || $pk === null || $pk < 0
        || $tujuan === '' || $asal === '' || $retribusi === null || $retribusi < 0) {
        $gagal('Data form tidak lengkap atau tidak valid.');
    }
    $kedatangan_db = $kedatangan;

    $stmt = $koneksi->prepare("UPDATE kendaraan_keluar SET nomor_kendaraan=?, jenis_angkutan=?, trayek=?, waktu_keberangkatan=?, jumlah_penumpang_keluar=?, tujuan_terminal=?, asal_terminal=?, retribusi=?, waktu_kedatangan=?, jumlah_penumpang_masuk=? WHERE id=?");
    $stmt->bind_param("ssssissdsii", $nomor, $jenis, $trayek, $berangkat, $pk, $tujuan, $asal, $retribusi, $kedatangan_db, $pm, $id);
    $ok = $stmt->execute();
    $err = $stmt->error;
    $stmt->close();

    if (!$ok) {
        error_log('edit_kendaraan_keluar: ' . $err);
        $gagal('Gagal menyimpan perubahan.');
    }
    $_SESSION['flash_success'] = 'Data armada keluar berhasil diperbarui.';
    header("Location: info_terminal.php?pesan=edit_sukses");
    exit;
}

// Opsi tujuan & asal terminal
$lokasi_list = [];
if ($r = $koneksi->query("SELECT lokasi FROM terminal ORDER BY lokasi")) {
    while ($t = $r->fetch_assoc()) $lokasi_list[] = $t['lokasi'];
}
$tujuan_list = $lokasi_list;
if ($row['tujuan_terminal'] !== '' && !in_array($row['tujuan_terminal'], $tujuan_list, true)) $tujuan_list[] = $row['tujuan_terminal'];
if ($row['asal_terminal'] !== '' && !in_array($row['asal_terminal'], $lokasi_list, true)) $lokasi_list[] = $row['asal_terminal'];
sort($tujuan_list); sort($lokasi_list);

// Opsi jenis angkutan dari tarif_terminal
$jenis_list = [];
if ($r = $koneksi->query("SELECT jenis_kendaraan FROM tarif_terminal ORDER BY jenis_kendaraan")) {
    while ($t = $r->fetch_assoc()) $jenis_list[] = $t['jenis_kendaraan'];
}
$current_jenis = $row['jenis_angkutan'] ?? '';
if ($current_jenis !== '' && !in_array($current_jenis, $jenis_list, true)) $jenis_list[] = $current_jenis;
sort($jenis_list);

$page_title  = 'Edit Armada Keluar';
$active_menu = 'terminal-data';
include_once '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Armada Keluar</h5>
                    <a href="<?= e($returnUrl) ?>" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <form method="post"><?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nomor Kendaraan</label>
                                <input type="text" class="form-control" name="nomor_kendaraan" style="text-transform:uppercase" placeholder="Contoh: L1401ZF" value="<?php echo e($row['nomor_kendaraan']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Angkutan</label>
                                <select class="form-select" name="jenis_angkutan">
                                    <option value="">— Tidak Diketahui —</option>
                                    <?php foreach ($jenis_list as $j): ?>
                                        <option value="<?php echo e($j); ?>" <?php echo $j === $current_jenis ? 'selected' : ''; ?>><?php echo e($j); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Trayek</label>
                                <input type="text" class="form-control" name="trayek" style="text-transform:uppercase" value="<?php echo e($row['trayek']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Waktu Keberangkatan</label>
                                <input type="datetime-local" class="form-control" name="waktu_keberangkatan" value="<?php echo e(date('Y-m-d\TH:i', strtotime($row['waktu_keberangkatan']))); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Penumpang Keluar</label>
                                <input type="number" class="form-control" name="jumlah_penumpang_keluar" value="<?php echo (int)$row['jumlah_penumpang_keluar']; ?>" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tujuan Terminal</label>
                                <select class="form-select" name="tujuan_terminal" required>
                                    <?php foreach ($tujuan_list as $lok): ?>
                                        <option value="<?php echo e($lok); ?>" <?php echo $lok === $row['tujuan_terminal'] ? 'selected' : ''; ?>><?php echo e($lok); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Asal Terminal</label>
                                <select class="form-select" name="asal_terminal" required>
                                    <?php foreach ($lokasi_list as $lok): ?>
                                        <option value="<?php echo e($lok); ?>" <?php echo $lok === $row['asal_terminal'] ? 'selected' : ''; ?>><?php echo e($lok); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Retribusi (Rp)</label>
                                <input type="number" class="form-control" name="retribusi" value="<?php echo e($row['retribusi']); ?>" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Waktu Kedatangan <small class="text-muted">(opsional)</small></label>
                                <input type="datetime-local" class="form-control" name="waktu_kedatangan" value="<?php echo $row['waktu_kedatangan'] ? e(date('Y-m-d\TH:i', strtotime($row['waktu_kedatangan']))) : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Penumpang Masuk <small class="text-muted">(opsional)</small></label>
                                <input type="number" class="form-control" name="jumlah_penumpang_masuk" value="<?php echo $row['jumlah_penumpang_masuk'] !== null ? (int)$row['jumlah_penumpang_masuk'] : ''; ?>" min="0">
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
