<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once('../../assets/config.php');
sim_require_login('../auth/login.php');

$page_title  = 'Pengaturan Biaya Retribusi';
$active_menu = 'terminal-pengaturan';

// Buat tabel tarif otomatis jika belum ada
$koneksi->query("CREATE TABLE IF NOT EXISTS tarif_terminal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_kendaraan VARCHAR(100) NOT NULL UNIQUE,
    tarif_masuk INT NOT NULL DEFAULT 0,
    tarif_keluar INT NOT NULL DEFAULT 0,
    tarif_inap INT NOT NULL DEFAULT 0,
    keterangan VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$jenis_default = [
    'Angkutan Kota / Trayek (Mikrolet)' => [2000, 2000, 5000, 'Angkutan umum dalam kota'],
    'Bus Sedang'                        => [5000, 5000, 15000, 'Bus pariwisata / antar kabupaten'],
    'Bus Besar / AKAP'                  => [10000, 10000, 30000, 'Bus antar kota antar provinsi'],
    'Pick Up / Angkutan Barang'         => [3000, 3000, 10000, 'Angkutan barang & pick up'],
    'Kendaraan Umum Lainnya'            => [2000, 2000, 5000, 'Lainnya'],
];

// Seed default jika tabel kosong
if ((int)($koneksi->query("SELECT COUNT(*) c FROM tarif_terminal")->fetch_assoc()['c'] ?? 0) === 0) {
    $stmt = $koneksi->prepare("INSERT INTO tarif_terminal (jenis_kendaraan, tarif_masuk, tarif_keluar, tarif_inap, keterangan) VALUES (?, ?, ?, ?, ?)");
    foreach ($jenis_default as $jenis => $t) {
        $stmt->bind_param("siiss", $jenis, $t[0], $t[1], $t[2], $t[3]);
        $stmt->execute();
    }
    $stmt->close();
}

// Handler hapus via GET + CSRF (sebelum output)
if (isset($_GET['hapus_id']) && ctype_digit($_GET['hapus_id']) && isset($_GET['csrf_token'])) {
    csrf_verify_request();
    $hid = (int)$_GET['hapus_id'];
    $stmt = $koneksi->prepare("DELETE FROM tarif_terminal WHERE id = ?");
    if ($stmt && $stmt->bind_param("i", $hid) && $stmt->execute()) {
        $_SESSION['flash_success'] = "Tarif berhasil dihapus.";
    } else {
        $_SESSION['flash_error'] = "Gagal menghapus tarif.";
    }
    if ($stmt) $stmt->close();
    $koneksi->close();
    header("Location: pengaturan_biaya.php");
    exit();
}

// Proses POST (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $mode = $_POST['mode'] ?? '';

    if ($mode === 'tambah') {
        $jenis = armada_uc_post($_POST['jenis_kendaraan'] ?? '');
        $tm = (int)preg_replace('/\D/', '', $_POST['tarif_masuk'] ?? '0');
        $tk = (int)preg_replace('/\D/', '', $_POST['tarif_keluar'] ?? '0');
        $ti = (int)preg_replace('/\D/', '', $_POST['tarif_inap'] ?? '0');
        $ket = trim($_POST['keterangan'] ?? '');
        if ($jenis === '') {
            $_SESSION['flash_error'] = "Jenis angkutan wajib diisi.";
        } else {
            $stmt = $koneksi->prepare("INSERT INTO tarif_terminal (jenis_kendaraan, tarif_masuk, tarif_keluar, tarif_inap, keterangan) VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE tarif_masuk=VALUES(tarif_masuk), tarif_keluar=VALUES(tarif_keluar), tarif_inap=VALUES(tarif_inap), keterangan=VALUES(keterangan)");
            $stmt->bind_param("siiis", $jenis, $tm, $tk, $ti, $ket);
            if ($stmt->execute()) {
                $_SESSION['flash_success'] = "Tarif untuk " . $jenis . " berhasil disimpan.";
            } else {
                $_SESSION['flash_error'] = "Gagal menyimpan tarif.";
            }
            $stmt->close();
        }
        header("Location: pengaturan_biaya.php");
        $koneksi->close();
        exit();
    }

    if ($mode === 'simpan_semua') {
        $ok = true;
        $stmt = $koneksi->prepare("INSERT INTO tarif_terminal (jenis_kendaraan, tarif_masuk, tarif_keluar, tarif_inap, keterangan) VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE tarif_masuk=VALUES(tarif_masuk), tarif_keluar=VALUES(tarif_keluar), tarif_inap=VALUES(tarif_inap), keterangan=VALUES(keterangan)");
        foreach (($_POST['jenis'] ?? []) as $id => $jenis) {
            $tm = (int)preg_replace('/\D/', '', $_POST['tarif_masuk'][$id] ?? '0');
            $tk = (int)preg_replace('/\D/', '', $_POST['tarif_keluar'][$id] ?? '0');
            $ti = (int)preg_replace('/\D/', '', $_POST['tarif_inap'][$id] ?? '0');
            $ket = trim($_POST['keterangan'][$id] ?? '');
            $jn = armada_uc_post($jenis);
            $stmt->bind_param("siiis", $jn, $tm, $tk, $ti, $ket);
            if (!$stmt->execute()) $ok = false;
        }
        $stmt->close();
        if ($ok) $_SESSION['flash_success'] = "Seluruh tarif berhasil disimpan.";
        else $_SESSION['flash_error'] = "Sebagian tarif gagal disimpan.";
        header("Location: pengaturan_biaya.php");
        exit();
    }
}

// Ambil semua tarif
$tarif_rows = [];
if ($r = $koneksi->query("SELECT * FROM tarif_terminal ORDER BY jenis_kendaraan")) {
    while ($row = $r->fetch_assoc()) $tarif_rows[] = $row;
}

// Helper uppercase sederhana (hindari dependensi lib terminal)
function armada_uc_post($v) { return mb_strtoupper(trim((string)$v), 'UTF-8'); }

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
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tarif per Jenis Angkutan</h5>
                    <span class="badge bg-secondary"><?php echo count($tarif_rows); ?> jenis</span>
                </div>
                <div class="card-body">
                    <form method="post" action="" id="formTarif"><?php echo csrf_field(); ?>
                        <input type="hidden" name="mode" value="simpan_semua">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Jenis Kendaraan / Angkutan</th>
                                        <th style="width:15%">Tarif Masuk / Rit (Rp)</th>
                                        <th style="width:15%">Tarif Keluar (Rp)</th>
                                        <th style="width:15%">Tarif Inap 24 Jam (Rp)</th>
                                        <th style="width:20%">Keterangan</th>
                                        <th style="width:8%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($tarif_rows as $row): $rid = (int)$row['id']; ?>
                                    <tr>
                                        <td><input type="hidden" name="jenis[<?php echo $rid; ?>]" value="<?php echo e($row['jenis_kendaraan']); ?>"><span class="fw-semibold"><?php echo e($row['jenis_kendaraan']); ?></span></td>
                                        <?php foreach (['tarif_masuk','tarif_keluar','tarif_inap'] as $col): ?>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="text" inputmode="numeric" class="form-control text-end rupiah-input"
                                                           name="<?php echo $col; ?>[<?php echo $rid; ?>]"
                                                           value="<?php echo number_format((int)$row[$col], 0, ',', '.'); ?>" required>
                                                </div>
                                            </td>
                                        <?php endforeach; ?>
                                        <td><input type="text" class="form-control form-control-sm" name="keterangan[<?php echo $rid; ?>]" value="<?php echo e($row['keterangan']); ?>"></td>
                                        <td class="text-center">
                                            <a href="pengaturan_biaya.php?hapus_id=<?php echo $rid; ?>&csrf_token=<?php echo e(csrf_token()); ?>"
                                               class="btn btn-danger btn-sm" title="Hapus"
                                               onclick="return confirm('Yakin ingin menghapus tarif <?php echo e(addslashes($row['jenis_kendaraan'])); ?>?')"><i class="bi bi-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($tarif_rows)): ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada tarif. Tambahkan jenis angkutan baru di bawah.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Semua Tarif</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0">Tambah Jenis Angkutan Baru</h5></div>
                <div class="card-body">
                    <form method="post" action=""><?php echo csrf_field(); ?>
                        <input type="hidden" name="mode" value="tambah">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan / Angkutan</label>
                                <input type="text" class="form-control" id="jenis_kendaraan" name="jenis_kendaraan" style="text-transform:uppercase" placeholder="Contoh: Bus Pariwisata" required>
                            </div>
                            <div class="col-md-7">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Opsional">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tarif Masuk / Rit (Rp)</label>
                                <div class="input-group"><span class="input-group-text">Rp</span><input type="text" inputmode="numeric" class="form-control text-end rupiah-input" name="tarif_masuk" value="0" required></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tarif Keluar (Rp)</label>
                                <div class="input-group"><span class="input-group-text">Rp</span><input type="text" inputmode="numeric" class="form-control text-end rupiah-input" name="tarif_keluar" value="0" required></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tarif Inap 24 Jam (Rp)</label>
                                <div class="input-group"><span class="input-group-text">Rp</span><input type="text" inputmode="numeric" class="form-control text-end rupiah-input" name="tarif_inap" value="0" required></div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success mt-3"><i class="bi bi-plus-lg me-1"></i>Tambah / Perbarui Jenis</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0">Simulator Estimasi Retribusi</h5></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="sim_jenis" class="form-label">Jenis Angkutan</label>
                        <select class="form-select" id="sim_jenis">
                            <?php foreach ($tarif_rows as $row): ?>
                                <option value="<?php echo (int)$row['id']; ?>"><?php echo e($row['jenis_kendaraan']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Aktivitas</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sim_masuk" checked>
                            <label class="form-check-label" for="sim_masuk">Sekali Masuk (per rit)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sim_keluar" checked>
                            <label class="form-check-label" for="sim_keluar">Sekali Keluar / Keberangkatan</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="sim_hari" class="form-label">Lama Inap (hari, opsional)</label>
                        <input type="number" class="form-control" id="sim_hari" min="0" step="1" value="0">
                    </div>
                    <div id="sim_hasil" class="border rounded p-3 bg-light">
                        <div class="small text-muted">Hasil simulasi tampil di sini.</div>
                    </div>
                </div>
            </div>
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body small text-muted">
                    <strong>Ketentuan:</strong> Tarif Masuk &amp; Keluar dihitung <strong>per rit</strong> (satu siklus kedatangan–keberangkatan). Tarif Inap dikenakan per 24 jam armada tersimpan di terminal.
                </div>
            </div>
        </div>
    </div>
</div>
<script>
// Format Rupiah real-time + kirim nilai mentah saat submit
document.querySelectorAll('.rupiah-input').forEach(function (inp) {
    inp.addEventListener('input', function () {
        var digits = inp.value.replace(/\D/g, '');
        inp.dataset.raw = digits;
        inp.value = digits === '' ? '' : parseInt(digits, 10).toLocaleString('id-ID');
    });
    inp.dataset.raw = inp.value.replace(/\D/g, '');
});
document.querySelectorAll('form').forEach(function (f) {
    f.addEventListener('submit', function () {
        f.querySelectorAll('.rupiah-input').forEach(function (inp) { inp.value = inp.dataset.raw || '0'; });
    });
});

const TARIF = <?php echo json_encode(array_column($tarif_rows, null, 'id')); ?>;
function rp(n) { return 'Rp ' + n.toLocaleString('id-ID'); }

function jalankanSimulasi() {
    const row = TARIF[document.getElementById('sim_jenis').value];
    const hari = parseInt(document.getElementById('sim_hari').value) || 0;
    const masuk = document.getElementById('sim_masuk').checked;
    const keluar = document.getElementById('sim_keluar').checked;
    const out = document.getElementById('sim_hasil');
    if (!row) { out.innerHTML = '<div class="small text-muted">Pilih jenis angkutan.</div>'; return; }
    let rincian = [], total = 0;
    if (masuk)  { rincian.push('Tarif masuk: ' + rp(row.tarif_masuk));  total += parseInt(row.tarif_masuk); }
    if (keluar) { rincian.push('Tarif keluar: ' + rp(row.tarif_keluar)); total += parseInt(row.tarif_keluar); }
    if (hari > 0) {
        rincian.push('Inap ' + hari + ' hari × ' + rp(row.tarif_inap) + ' = ' + rp(hari * parseInt(row.tarif_inap)));
        total += hari * parseInt(row.tarif_inap);
    }
    out.innerHTML = rincian.map(r => '<div class="small">• ' + r + '</div>').join('') +
        '<hr class="my-2"><div class="fw-bold text-success fs-5">Total: ' + rp(total) + '</div>';
}
['sim_jenis','sim_hari','sim_masuk','sim_keluar'].forEach(function (id) {
    document.getElementById(id).addEventListener('change', jalankanSimulasi);
    document.getElementById(id).addEventListener('input', jalankanSimulasi);
});
jalankanSimulasi();
</script>
<?php
$koneksi->close();
include '../../views/layouts/admin_footer.php';
?>
