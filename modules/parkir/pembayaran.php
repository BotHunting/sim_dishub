<?php
require_once '../../core/auth.php';
require_once '../../core/Csrf.php';
require_once('../../assets/config.php');
sim_require_login('../auth/login.php');

// Dropdown: hanya kendaraan yang masih parkir (status Masuk)
$result_kendaraan = $koneksi->query("SELECT * FROM kendaraan WHERE status = 'Masuk' ORDER BY waktu_masuk ASC");
$result_petugas   = $koneksi->query("SELECT * FROM petugas_parkir ORDER BY nama");

// Aktivitas hari ini: kendaraan masih Masuk + transaksi Keluar hari ini (dari laporan_parkir)
$aktivitas = [];
if ($r = $koneksi->query("SELECT nomor_kendaraan, jenis_kendaraan, waktu_masuk, lokasi_parkir, status, NULL AS waktu_keluar, 'kendaraan' AS sumber FROM kendaraan WHERE status = 'Masuk'")) {
    while ($row = $r->fetch_assoc()) $aktivitas[] = $row;
}
if ($r = $koneksi->query("SELECT nomor_kendaraan, jenis_kendaraan, waktu_masuk, waktu_keluar, lokasi_parkir, status, 'laporan' AS sumber FROM laporan_parkir WHERE DATE(waktu_keluar) = CURDATE() ORDER BY waktu_keluar DESC")) {
    while ($row = $r->fetch_assoc()) $aktivitas[] = $row;
}
usort($aktivitas, function ($a, $b) {
    $ta = strtotime($a['waktu_keluar'] ?? $a['waktu_masuk']);
    $tb = strtotime($b['waktu_keluar'] ?? $b['waktu_masuk']);
    return $tb <=> $ta;
});
$aktivitas = array_slice($aktivitas, 0, 50);

// Tarif parkir dari tabel tarif_parkir (dibuat otomatis oleh pengaturan_biaya.php)
$tarif_js = [];
if ($r = $koneksi->query("SELECT jenis_kendaraan, tarif_jam_pertama, tarif_per_jam, batas_maksimal_24jam, tarif_lebih_24jam FROM tarif_parkir")) {
    while ($row = $r->fetch_assoc()) {
        $tarif_js[$row['jenis_kendaraan']] = [
            'tarif_jam_pertama'    => (int)$row['tarif_jam_pertama'],
            'tarif_per_jam'        => (int)$row['tarif_per_jam'],
            'batas_maksimal_24jam' => (int)$row['batas_maksimal_24jam'],
            'tarif_lebih_24jam'    => (int)$row['tarif_lebih_24jam'],
        ];
    }
}
// Fallback tarif bawaan jika tabel belum ada
$tarif_js += [
    'Motor'    => ['tarif_jam_pertama' => 2000, 'tarif_per_jam' => 2000, 'batas_maksimal_24jam' => 10000, 'tarif_lebih_24jam' => 10000],
    'Mobil'    => ['tarif_jam_pertama' => 3000, 'tarif_per_jam' => 3000, 'batas_maksimal_24jam' => 20000, 'tarif_lebih_24jam' => 20000],
    'Truk/Bus' => ['tarif_jam_pertama' => 5000, 'tarif_per_jam' => 5000, 'batas_maksimal_24jam' => 40000, 'tarif_lebih_24jam' => 40000],
];

$page_title  = 'Pembayaran Retribusi Parkir';
$active_menu = 'parkir-data';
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
                <div class="card-header"><h5 class="mb-0">Proses Pembayaran</h5></div>
                <div class="card-body">
                    <form method="post" action="proses_pembayaran.php"><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="kendaraan" class="form-label">Pilih Kendaraan:</label>
                            <select class="form-select" id="kendaraan" name="kendaraan" required>
                                <option value="">Pilih Kendaraan</option>
                                <?php if ($result_kendaraan && $result_kendaraan->num_rows > 0):
                                    while ($row_kendaraan = $result_kendaraan->fetch_assoc()): ?>
                                        <option value="<?php echo (int)$row_kendaraan['id']; ?>"
                                                data-waktu-masuk="<?php echo e($row_kendaraan['waktu_masuk']); ?>"
                                                data-lokasi="<?php echo e($row_kendaraan['lokasi_parkir']); ?>"
                                                data-jenis="<?php echo e($row_kendaraan['jenis_kendaraan']); ?>">
                                            <?php echo e($row_kendaraan['nomor_kendaraan'] . ' - ' . $row_kendaraan['jenis_kendaraan']); ?>
                                        </option>
                                    <?php endwhile;
                                endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="waktu_masuk" class="form-label">Waktu Masuk:</label>
                            <input type="text" class="form-control" id="waktu_masuk" name="waktu_masuk" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi_parkir" class="form-label">Lokasi Parkir:</label>
                            <input type="text" class="form-control" id="lokasi_parkir" name="lokasi_parkir" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="biaya" class="form-label">Biaya yang Harus Dibayar:</label>
                            <input type="text" class="form-control fw-bold" id="biaya" name="biaya" readonly>
                            <div id="rincian_biaya" class="form-text"></div>
                        </div>
                        <div class="mb-3">
                            <label for="waktu_keluar" class="form-label">Waktu Keluar:</label>
                            <input type="text" class="form-control" id="waktu_keluar" name="waktu_keluar" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="petugas" class="form-label">Pilih Petugas:</label>
                            <select class="form-select" id="petugas" name="petugas" required>
                                <option value="">Pilih Petugas</option>
                                <?php if ($result_petugas && $result_petugas->num_rows > 0):
                                    while ($row_petugas = $result_petugas->fetch_assoc()): ?>
                                        <option value="<?php echo (int)$row_petugas['id']; ?>">
                                            <?php echo e($row_petugas['nama'] . ' - ' . $row_petugas['jabatan']); ?>
                                        </option>
                                    <?php endwhile;
                                endif; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-cash me-1"></i>Proses Pembayaran</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Aktivitas Kendaraan Hari Ini</h5>
                    <span class="badge bg-primary"><?php echo count($aktivitas); ?> data</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Nomor Kendaraan</th><th>Jenis</th><th>Waktu Masuk</th><th>Waktu Keluar</th><th>Lokasi</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($aktivitas as $row): ?>
                                <tr>
                                    <td class="fw-semibold"><?php echo e($row['nomor_kendaraan']); ?></td>
                                    <td><?php echo e($row['jenis_kendaraan']); ?></td>
                                    <td><?php echo e($row['waktu_masuk']); ?></td>
                                    <td><?php echo e($row['waktu_keluar'] ?? '-'); ?></td>
                                    <td><?php echo e($row['lokasi_parkir']); ?></td>
                                    <td>
                                        <?php if ($row['status'] === 'Masuk'): ?>
                                            <span class="badge bg-warning text-dark">Masuk</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Keluar</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($aktivitas)): ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada aktivitas kendaraan.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const TARIF = <?php echo json_encode($tarif_js); ?>;
    const kendaraanSelect  = document.getElementById('kendaraan');
    const biayaInput       = document.getElementById('biaya');
    const waktuKeluarInput = document.getElementById('waktu_keluar');
    const lokasiInput      = document.getElementById('lokasi_parkir');
    const rincianDiv       = document.getElementById('rincian_biaya');

    function rp(n) { return 'Rp ' + n.toLocaleString('id-ID'); }

    // Kalkulasi tarif sesuai pengaturan_biaya.php
    function hitungTarif(t, durasiJam) {
        durasiJam = Math.max(1, Math.ceil(durasiJam));
        let rincian = [], total = 0;
        if (durasiJam <= 24) {
            let biaya = t.tarif_jam_pertama + (durasiJam - 1) * t.tarif_per_jam;
            rincian.push('Jam pertama: ' + rp(t.tarif_jam_pertama));
            if (durasiJam > 1) rincian.push('Jam berikutnya (' + (durasiJam - 1) + ' jam): ' + rp((durasiJam - 1) * t.tarif_per_jam));
            if (t.batas_maksimal_24jam > 0 && biaya > t.batas_maksimal_24jam) {
                rincian.push('Dibatasi maks 24 jam: ' + rp(t.batas_maksimal_24jam));
                biaya = t.batas_maksimal_24jam;
            }
            total = biaya;
        } else {
            let sisaJam = durasiJam % 24, hari = Math.floor(durasiJam / 24);
            let biayaHari = t.tarif_lebih_24jam > 0 ? t.tarif_lebih_24jam : (t.batas_maksimal_24jam > 0 ? t.batas_maksimal_24jam : 0);
            total += hari * biayaHari;
            rincian.push(hari + ' hari penuh × ' + rp(biayaHari));
            if (sisaJam > 0) {
                let biayaSisa = t.tarif_jam_pertama + (sisaJam - 1) * t.tarif_per_jam;
                if (t.batas_maksimal_24jam > 0 && biayaSisa > t.batas_maksimal_24jam) biayaSisa = t.batas_maksimal_24jam;
                total += biayaSisa;
                rincian.push('Sisa ' + sisaJam + ' jam: ' + rp(biayaSisa));
            }
        }
        return { total, rincian };
    }

    kendaraanSelect.addEventListener('change', function() {
        const opt = kendaraanSelect.options[kendaraanSelect.selectedIndex];
        if (!opt || !opt.value) {
            biayaInput.value = ''; rincianDiv.innerHTML = '';
            document.getElementById('waktu_masuk').value = ''; lokasiInput.value = ''; return;
        }
        const waktuMasukStr = opt.getAttribute('data-waktu-masuk') || '';
        const waktuMasuk = new Date(waktuMasukStr.replace(' ', 'T'));
        document.getElementById('waktu_masuk').value = isNaN(waktuMasuk) ? waktuMasukStr : waktuMasuk.toLocaleString('id-ID');
        lokasiInput.value = opt.getAttribute('data-lokasi') || '';
        const jenisKendaraan = opt.getAttribute('data-jenis') || '';
        const menit = isNaN(waktuMasuk) ? 0 : Math.max(0, Math.floor((new Date() - waktuMasuk) / 60000));
        const jam = menit / 60;
        const h = Math.floor(jam), m = Math.round((jam - h) * 60);
        const durasiTeks = h + ' Jam' + (h >= 24 ? ' (' + Math.floor(h / 24) + ' Hari ' + (h % 24) + ' Jam)' : '') + (m > 0 ? ' ' + m + ' Menit' : '');
        const t = TARIF[jenisKendaraan];
        if (t) {
            const res = hitungTarif(t, jam);
            biayaInput.value = res.total;
            rincianDiv.innerHTML = '<strong>Durasi: ' + durasiTeks + '</strong><br>' +
                res.rincian.map(r => '• ' + r).join('<br>');
        } else {
            biayaInput.value = 0;
            rincianDiv.innerHTML = 'Tarif untuk jenis kendaraan ini belum diatur.';
        }
    });
    updateClock();
    setInterval(updateClock, 1000);
    function updateClock() {
        const now = new Date();
        waktuKeluarInput.value = `${now.getHours().toString().padStart(2,'0')}:${now.getMinutes().toString().padStart(2,'0')}:${now.getSeconds().toString().padStart(2,'0')}`;
    }
</script>
<?php
$koneksi->close();
include '../../views/layouts/admin_footer.php';
?>
