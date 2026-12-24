<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once('../../assets/config.php');
sim_require_login('../auth/login.php');

$page_title  = 'Pengaturan Biaya Parkir';
$active_menu = 'parkir-pengaturan';

// Buat tabel tarif otomatis jika belum ada
$koneksi->query("CREATE TABLE IF NOT EXISTS tarif_parkir (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_kendaraan VARCHAR(50) NOT NULL UNIQUE,
    tarif_jam_pertama INT NOT NULL DEFAULT 0,
    tarif_per_jam INT NOT NULL DEFAULT 0,
    batas_maksimal_24jam INT NOT NULL DEFAULT 0,
    tarif_lebih_24jam INT NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$jenis_list = ['Motor', 'Mobil', 'Truk/Bus'];
$default    = [
    'Motor'   => [2000, 2000, 10000, 10000],
    'Mobil'   => [3000, 3000, 20000, 20000],
    'Truk/Bus'=> [5000, 5000, 40000, 40000],
];

// Seed default jika tabel kosong
if (($koneksi->query("SELECT COUNT(*) c FROM tarif_parkir")->fetch_assoc()['c'] ?? 0) == 0) {
    $stmt = $koneksi->prepare("INSERT INTO tarif_parkir (jenis_kendaraan, tarif_jam_pertama, tarif_per_jam, batas_maksimal_24jam, tarif_lebih_24jam) VALUES (?, ?, ?, ?, ?)");
    foreach ($default as $jenis => $t) {
        $stmt->bind_param("siiii", $jenis, $t[0], $t[1], $t[2], $t[3]);
        $stmt->execute();
    }
    $stmt->close();
}

// Ambil tarif saat ini
$tarif = [];
if ($r = $koneksi->query("SELECT * FROM tarif_parkir")) {
    while ($row = $r->fetch_assoc()) $tarif[$row['jenis_kendaraan']] = $row;
}
// Pastikan semua jenis ada di array (fallback default)
foreach ($jenis_list as $j) {
    if (!isset($tarif[$j])) {
        $d = $default[$j];
        $tarif[$j] = ['jenis_kendaraan' => $j, 'tarif_jam_pertama' => $d[0], 'tarif_per_jam' => $d[1], 'batas_maksimal_24jam' => $d[2], 'tarif_lebih_24jam' => $d[3]];
    }
}

$msg = '';
// Proses simpan (self-posting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $ok = true;
    $stmt = $koneksi->prepare("INSERT INTO tarif_parkir (jenis_kendaraan, tarif_jam_pertama, tarif_per_jam, batas_maksimal_24jam, tarif_lebih_24jam) VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE tarif_jam_pertama=VALUES(tarif_jam_pertama), tarif_per_jam=VALUES(tarif_per_jam), batas_maksimal_24jam=VALUES(batas_maksimal_24jam), tarif_lebih_24jam=VALUES(tarif_lebih_24jam)");
    foreach ($jenis_list as $j) {
        $jp = (int)preg_replace('/\D/', '', $_POST['tarif_jam_pertama'][$j] ?? '0');
        $pj = (int)preg_replace('/\D/', '', $_POST['tarif_per_jam'][$j] ?? '0');
        $bm = (int)preg_replace('/\D/', '', $_POST['batas_maksimal_24jam'][$j] ?? '0');
        $t24 = (int)preg_replace('/\D/', '', $_POST['tarif_lebih_24jam'][$j] ?? '0');
        $stmt->bind_param("siiii", $j, $jp, $pj, $bm, $t24);
        if (!$stmt->execute()) $ok = false;
        $tarif[$j] = ['jenis_kendaraan' => $j, 'tarif_jam_pertama' => $jp, 'tarif_per_jam' => $pj, 'batas_maksimal_24jam' => $bm, 'tarif_lebih_24jam' => $t24];
    }
    $stmt->close();
    $msg = $ok ? 'success' : 'danger';
    if ($ok) $_SESSION['flash_success'] = "Pengaturan biaya parkir berhasil disimpan.";
    else $_SESSION['flash_error'] = "Gagal menyimpan pengaturan biaya parkir.";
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
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0">Tarif Retribusi per Jenis Kendaraan</h5></div>
                <div class="card-body">
                    <form method="post" action="" id="formTarif"><?php echo csrf_field(); ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Jenis Kendaraan</th>
                                        <th style="width:18%">Tarif Jam Pertama (Rp)</th>
                                        <th style="width:18%">Tarif Per Jam Berikutnya (Rp)</th>
                                        <th style="width:18%">Batas Maks 24 Jam (Rp)<br><small class="text-muted fw-normal">0 = tanpa batas</small></th>
                                        <th style="width:18%">Tarif Tambahan per Hari &gt;24 Jam (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($jenis_list as $j): $t = $tarif[$j]; ?>
                                    <tr>
                                        <td class="fw-semibold"><?php echo e($j); ?></td>
                                        <?php foreach (['tarif_jam_pertama','tarif_per_jam','batas_maksimal_24jam','tarif_lebih_24jam'] as $col): ?>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="text" inputmode="numeric" class="form-control text-end rupiah-input"
                                                           name="<?php echo $col; ?>[<?php echo e($j); ?>]"
                                                           data-target="rp-<?php echo md5($j . $col); ?>"
                                                           value="<?php echo number_format((int)$t[$col], 0, ',', '.'); ?>" required>
                                                </div>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Pengaturan Tarif</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0">Simulator Kalkulator Tarif</h5></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="sim_jenis" class="form-label">Jenis Kendaraan</label>
                        <select class="form-select" id="sim_jenis">
                            <?php foreach ($jenis_list as $j): ?>
                                <option value="<?php echo e($j); ?>"><?php echo e($j); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="sim_jam" class="form-label">Durasi Parkir (jam)</label>
                        <input type="number" class="form-control" id="sim_jam" min="1" step="1" value="2">
                    </div>
                    <div id="sim_hasil" class="border rounded p-3 bg-light">
                        <div class="small text-muted mb-2">Hasil simulasi akan tampil di sini.</div>
                    </div>
                </div>
            </div>
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body small text-muted">
                    <strong>Ketentuan perhitungan:</strong><br>
                    • Durasi dibulatkan ke atas per jam (min. 1 jam).<br>
                    • ≤24 jam: <code>jam pertama + (jam−1) × per jam</code>, dibatasi Batas Maks 24 Jam.<br>
                    • &gt;24 jam: hari penuh × tarif tambahan/hari + sisa jam (tetap dibatasi maks harian).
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
document.getElementById('formTarif').addEventListener('submit', function () {
    document.querySelectorAll('.rupiah-input').forEach(function (inp) {
        inp.value = inp.dataset.raw || '0';
    });
});

// Data tarif dari PHP untuk simulator & referensi
const TARIF = <?php echo json_encode(array_map(function ($t) {
    return [
        'tarif_jam_pertama'   => (int)$t['tarif_jam_pertama'],
        'tarif_per_jam'       => (int)$t['tarif_per_jam'],
        'batas_maksimal_24jam'=> (int)$t['batas_maksimal_24jam'],
        'tarif_lebih_24jam'   => (int)$t['tarif_lebih_24jam'],
    ];
}, $tarif)); ?>;

function rp(n) { return 'Rp ' + n.toLocaleString('id-ID'); }

function hitungTarif(t, durasiJam) {
    durasiJam = Math.max(1, Math.ceil(durasiJam));
    let rincian = [], total = 0;
    if (durasiJam <= 24) {
        let biaya = t.tarif_jam_pertama + (durasiJam - 1) * t.tarif_per_jam;
        rincian.push('Jam pertama: ' + rp(t.tarif_jam_pertama));
        if (durasiJam > 1) rincian.push('Jam berikutnya (' + (durasiJam - 1) + ' jam): ' + rp((durasiJam - 1) * t.tarif_per_jam));
        if (t.batas_maksimal_24jam > 0 && biaya > t.batas_maksimal_24jam) {
            rincian.push('<span class="text-danger">Dibatasi maks 24 jam: ' + rp(t.batas_maksimal_24jam) + '</span>');
            biaya = t.batas_maksimal_24jam;
        }
        total = biaya;
    } else {
        let sisaJam = durasiJam % 24, hari = Math.floor(durasiJam / 24);
        let biayaHari = t.tarif_lebih_24jam > 0 ? t.tarif_lebih_24jam : (t.batas_maksimal_24jam > 0 ? t.batas_maksimal_24jam : 0);
        total += hari * biayaHari;
        rincian.push(hari + ' hari penuh × ' + rp(biayaHari) + ' = ' + rp(hari * biayaHari));
        if (sisaJam > 0) {
            let biayaSisa = t.tarif_jam_pertama + (sisaJam - 1) * t.tarif_per_jam;
            if (t.batas_maksimal_24jam > 0 && biayaSisa > t.batas_maksimal_24jam) biayaSisa = t.batas_maksimal_24jam;
            total += biayaSisa;
            rincian.push('Sisa ' + sisaJam + ' jam: ' + rp(biayaSisa));
        }
    }
    return { total, rincian };
}

function jalankanSimulasi() {
    const jenis = document.getElementById('sim_jenis').value;
    const jam = parseFloat(document.getElementById('sim_jam').value) || 0;
    const t = TARIF[jenis];
    const out = document.getElementById('sim_hasil');
    if (!t || jam <= 0) { out.innerHTML = '<div class="small text-muted">Masukkan durasi jam.</div>'; return; }
    const h = Math.floor(jam), m = Math.round((jam - h) * 60);
    const durasiTeks = h + ' Jam' + (m > 0 ? ' ' + m + ' Menit' : '');
    const res = hitungTarif(t, jam);
    out.innerHTML = '<div class="fw-bold mb-1">Durasi: ' + durasiTeks + '</div>' +
        res.rincian.map(r => '<div class="small">• ' + r + '</div>').join('') +
        '<hr class="my-2"><div class="fw-bold text-success fs-5">Total: ' + rp(res.total) + '</div>';
}
document.getElementById('sim_jenis').addEventListener('change', jalankanSimulasi);
document.getElementById('sim_jam').addEventListener('input', jalankanSimulasi);
jalankanSimulasi();
</script>
<?php
$koneksi->close();
include '../../views/layouts/admin_footer.php';
?>
