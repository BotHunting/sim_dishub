<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once('../../assets/config.php');

$page_title  = 'Input Kendaraan Parkir';
$active_menu = 'parkir-data';

$nomor_kendaraan = $jenis_kendaraan = '';
$nomor_kendaraan_err = $jenis_kendaraan_err = '';

// Ambil data lokasi dari tabel parkir
$result_parkir = $koneksi->query("SELECT * FROM parkir ORDER BY lokasi");
$daftar_lokasi = [];
while ($row = $result_parkir->fetch_assoc()) $daftar_lokasi[] = $row['lokasi'];

$last_lokasi = $_SESSION['last_parkir_lokasi'] ?? '';

// Proses saat formulir disubmit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (empty(trim($_POST["nomor_kendaraan"] ?? ''))) {
        $nomor_kendaraan_err = "Masukkan nomor plat kendaraan.";
    } else {
        $nomor_kendaraan = sim_clean_vehicle_code($_POST["nomor_kendaraan"]);
    }
    if (empty(trim($_POST["jenis_kendaraan"] ?? ''))) {
        $jenis_kendaraan_err = "Pilih jenis kendaraan.";
    } else {
        $jenis_kendaraan = trim($_POST["jenis_kendaraan"]);
    }
    $lokasi_parkir = trim($_POST["lokasi_parkir"] ?? '');

    if (empty($nomor_kendaraan_err) && empty($jenis_kendaraan_err) && $lokasi_parkir !== '') {
        $sql = "INSERT INTO kendaraan (nomor_kendaraan, jenis_kendaraan, waktu_masuk, lokasi_parkir, status) VALUES (?, ?, NOW(), ?, 'Masuk')";
        if ($stmt = $koneksi->prepare($sql)) {
            $stmt->bind_param("sss", $param_nopol, $param_jenis, $param_lokasi);
            $param_nopol = $nomor_kendaraan;
            $param_jenis = $jenis_kendaraan;
            $param_lokasi = mb_strtoupper($lokasi_parkir, 'UTF-8');
            if ($stmt->execute()) {
                $_SESSION['last_parkir_lokasi'] = $param_lokasi;
                $_SESSION['flash_success'] = "Kendaraan " . $nomor_kendaraan . " berhasil dicatat. Silakan lanjut input berikutnya.";
                $nomor_kendaraan = $jenis_kendaraan = '';
                $last_lokasi = $param_lokasi;
            } else {
                $_SESSION['flash_error'] = "Gagal menyimpan data kendaraan.";
            }
            $stmt->close();
        }
        header("Location: tambah_kendaraan.php");
        $koneksi->close();
        exit();
    }
    $lokasi_err = $lokasi_parkir === '' ? "Pilih lokasi parkir." : "";
    $last_lokasi = $lokasi_parkir !== '' ? mb_strtoupper($lokasi_parkir, 'UTF-8') : $last_lokasi;
}

// 5 riwayat input terakhir hari ini
$riwayat_hari_ini = [];
if ($r = $koneksi->query("SELECT * FROM kendaraan WHERE DATE(waktu_masuk) = CURDATE() ORDER BY waktu_masuk DESC LIMIT 5")) {
    while ($row = $r->fetch_assoc()) $riwayat_hari_ini[] = $row;
}

include '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Input Kendaraan Masuk</h5>
                    <a href="info_parkir.php" class="btn btn-sm btn-outline-secondary">Lihat Data Parkir</a>
                </div>
                <div class="card-body">
                    <form method="post" action=""><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="nomor_kendaraan" class="form-label">Nomor Kendaraan</label>
                            <input type="text" class="form-control <?php echo !empty($nomor_kendaraan_err) ? 'is-invalid' : ''; ?>"
                                   id="nomor_kendaraan" name="nomor_kendaraan" autofocus
                                   style="text-transform:uppercase" placeholder="Contoh: L1401ZF"
                                   value="<?php echo e($nomor_kendaraan); ?>">
                            <span class="invalid-feedback"><?php echo e($nomor_kendaraan_err); ?></span>
                        </div>
                        <div class="mb-3">
                            <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                            <select class="form-select <?php echo !empty($jenis_kendaraan_err) ? 'is-invalid' : ''; ?>" id="jenis_kendaraan" name="jenis_kendaraan" required>
                                <option value="">Pilih Jenis Kendaraan</option>
                                <option value="Motor" <?php if ($jenis_kendaraan === 'Motor') echo 'selected'; ?>>Motor</option>
                                <option value="Mobil" <?php if ($jenis_kendaraan === 'Mobil') echo 'selected'; ?>>Mobil</option>
                            </select>
                            <span class="invalid-feedback"><?php echo e($jenis_kendaraan_err); ?></span>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi_parkir" class="form-label">Lokasi Parkir</label>
                            <select class="form-select <?php echo !empty($lokasi_err ?? '') ? 'is-invalid' : ''; ?>" id="lokasi_parkir" name="lokasi_parkir" required>
                                <option value="">Pilih Lokasi Parkir</option>
                                <?php foreach ($daftar_lokasi as $lok): ?>
                                    <option value="<?php echo e($lok); ?>" <?php if (mb_strtoupper($lok,'UTF-8') === $last_lokasi) echo 'selected'; ?>><?php echo e($lok); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="invalid-feedback"><?php echo e($lokasi_err ?? ''); ?></span>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1"></i>Catat Kendaraan</button>
                        <a href="info_parkir.php" class="btn btn-outline-secondary w-100 mt-2">Simpan &amp; Lihat Data Parkir</a>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">5 Riwayat Input Terakhir Hari Ini</h5>
                    <span class="badge bg-secondary"><?php echo count($riwayat_hari_ini); ?> data</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Waktu Masuk</th><th>Nomor Kendaraan</th><th>Jenis</th><th>Lokasi</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($riwayat_hari_ini as $r): ?>
                                <tr>
                                    <td><?php echo e($r['waktu_masuk']); ?></td>
                                    <td class="fw-semibold"><?php echo e($r['nomor_kendaraan']); ?></td>
                                    <td><span class="badge bg-<?php echo $r['jenis_kendaraan'] === 'Motor' ? 'info text-dark' : 'primary'; ?>"><?php echo e($r['jenis_kendaraan']); ?></span></td>
                                    <td><?php echo e($r['lokasi_parkir']); ?></td>
                                    <td><span class="badge bg-success"><?php echo e($r['status']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($riwayat_hari_ini)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada input hari ini.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$koneksi->close();
include '../../views/layouts/admin_footer.php';
?>
