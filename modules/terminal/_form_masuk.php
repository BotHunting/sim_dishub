<?php
/**
 * Partial form input Kendaraan MASUK.
 * Variabel opsional:
 *   $armada_form_action  : URL tujuan POST (kosong = halaman ini sendiri)
 *   $armada_id_suffix    : suffix ID elemen (untuk multi-form satu halaman)
 * Memerlukan $koneksi (mysqli) untuk opsi terminal.
 */
$sid   = $armada_id_suffix ?? '';
$act   = $armada_form_action ?? '';
$lastT = $_SESSION['last_terminal'] ?? '';
$lastA = $_SESSION['last_asal'] ?? '';

// Tarif retribusi terminal untuk auto-estimasi
$tarif_terminal = [];
$koneksi->query("CREATE TABLE IF NOT EXISTS tarif_terminal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_kendaraan VARCHAR(100) NOT NULL UNIQUE,
    tarif_masuk INT NOT NULL DEFAULT 0,
    tarif_keluar INT NOT NULL DEFAULT 0,
    tarif_inap INT NOT NULL DEFAULT 0,
    keterangan VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
if ($r = $koneksi->query("SELECT jenis_kendaraan, tarif_masuk FROM tarif_terminal ORDER BY jenis_kendaraan")) {
    while ($row = $r->fetch_assoc()) $tarif_terminal[$row['jenis_kendaraan']] = (int)$row['tarif_masuk'];
}
?>
<form method="post" action="<?php echo e($act); ?>"><?php echo csrf_field(); ?>
    <input type="hidden" name="armada_mode" value="masuk">
    <div class="mb-3">
        <label for="nomor_kendaraan<?php echo $sid; ?>" class="form-label">Nomor Kendaraan:</label>
        <input type="text" id="nomor_kendaraan<?php echo $sid; ?>" name="nomor_kendaraan" class="form-control" style="text-transform:uppercase" placeholder="Contoh: L1401ZF" autocomplete="off" autofocus required>
    </div>
    <div class="mb-3">
        <label for="trayek<?php echo $sid; ?>" class="form-label">Trayek:</label>
        <input type="text" id="trayek<?php echo $sid; ?>" name="trayek" class="form-control" style="text-transform:uppercase" placeholder="Contoh: FAKFAK - KOKAS" required>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="waktu_kedatangan<?php echo $sid; ?>" class="form-label">Waktu Kedatangan:</label>
            <input type="datetime-local" id="waktu_kedatangan<?php echo $sid; ?>" name="waktu_kedatangan" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="jumlah_penumpang_masuk<?php echo $sid; ?>" class="form-label">Jumlah Penumpang Masuk:</label>
            <input type="number" id="jumlah_penumpang_masuk<?php echo $sid; ?>" name="jumlah_penumpang_masuk" class="form-control" min="0" required>
        </div>
    </div>
    <div class="mb-3 mt-3">
        <label for="asal_terminal<?php echo $sid; ?>" class="form-label">Terminal Sekarang:</label>
        <select id="asal_terminal<?php echo $sid; ?>" name="asal_terminal" class="form-select" required>
            <?php
            $r = $koneksi->query("SELECT lokasi FROM terminal ORDER BY lokasi");
            if ($r) {
                while ($t = $r->fetch_assoc()) {
                    $sel = ($t['lokasi'] === $lastT) ? 'selected' : '';
                    echo '<option value="' . e($t['lokasi']) . '" ' . $sel . '>' . e($t['lokasi']) . '</option>';
                }
            }
            ?>
        </select>
    </div>
    <div class="row g-3 mt-0">
        <div class="col-md-6">
            <label for="jenis_angkutan<?php echo $sid; ?>" class="form-label">Jenis Angkutan:</label>
            <select id="jenis_angkutan<?php echo $sid; ?>" name="jenis_angkutan" class="form-select">
                <option value="">Pilih Jenis Angkutan</option>
                <?php foreach ($tarif_terminal as $jenis => $tm): ?>
                    <option value="<?php echo e($jenis); ?>" data-tarif-masuk="<?php echo $tm; ?>"><?php echo e($jenis); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label for="tarif_masuk_estimasi<?php echo $sid; ?>" class="form-label">Estimasi Tarif Masuk (Rp):</label>
            <input type="text" id="tarif_masuk_estimasi<?php echo $sid; ?>" class="form-control" readonly disabled placeholder="Otomatis sesuai jenis angkutan">
        </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan &amp; Input Berikutnya</button>
    <button type="submit" name="lihat_data" value="1" class="btn btn-outline-secondary ms-2"><i class="bi bi-table me-1"></i>Simpan &amp; Lihat Data</button>
</form>
<script>
(function () {
    var now = new Date();
    var pad = function (n) { return String(n).padStart(2, '0'); };
    var lokal = now.getFullYear() + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate())
        + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
    var el = document.getElementById('waktu_kedatangan<?php echo $sid; ?>');
    if (el) el.value = lokal;
    var nk = document.getElementById('nomor_kendaraan<?php echo $sid; ?>');
    if (nk) nk.focus();
    var ja = document.getElementById('jenis_angkutan<?php echo $sid; ?>');
    var est = document.getElementById('tarif_masuk_estimasi<?php echo $sid; ?>');
    if (ja && est) {
        ja.addEventListener('change', function () {
            var tarif = parseInt(this.options[this.selectedIndex].dataset.tarifMasuk || '0', 10);
            est.value = tarif > 0 ? 'Rp ' + tarif.toLocaleString('id-ID') : '';
        });
    }
})();
</script>
