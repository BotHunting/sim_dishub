<?php
/**
 * Partial form input Kendaraan KELUAR.
 * Variabel opsional:
 *   $armada_form_action  : URL tujuan POST (kosong = halaman ini sendiri)
 *   $armada_id_suffix    : suffix ID elemen (untuk multi-form satu halaman)
 * Memerlukan $koneksi (mysqli).
 */
$sid   = $armada_id_suffix ?? '';
$act   = $armada_form_action ?? '';
$lastA = $_SESSION['last_asal'] ?? '';

// Tarif retribusi terminal untuk auto-fill retribusi
require_once __DIR__ . '/_kendaraan_lib.php';
armada_ensure_jenis($koneksi);
$koneksi->query("CREATE TABLE IF NOT EXISTS tarif_terminal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_kendaraan VARCHAR(100) NOT NULL UNIQUE,
    tarif_masuk INT NOT NULL DEFAULT 0,
    tarif_keluar INT NOT NULL DEFAULT 0,
    tarif_inap INT NOT NULL DEFAULT 0,
    keterangan VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$tarif_keluar = [];
if ($r = $koneksi->query("SELECT jenis_kendaraan, tarif_keluar FROM tarif_terminal ORDER BY jenis_kendaraan")) {
    while ($row = $r->fetch_assoc()) $tarif_keluar[$row['jenis_kendaraan']] = (int)$row['tarif_keluar'];
}
?>
<form method="post" action="<?php echo e($act); ?>"><?php echo csrf_field(); ?>
    <input type="hidden" name="armada_mode" value="keluar">
    <div class="mb-3">
        <label for="nomor_kendaraan<?php echo $sid; ?>" class="form-label">Nomor Kendaraan (dari armada masuk):</label>
        <select id="nomor_kendaraan<?php echo $sid; ?>" name="nomor_kendaraan" class="form-select" required autofocus>
            <option value="">Pilih Nomor Kendaraan</option>
            <?php
            // Peta jenis angkutan terakhir per nomor kendaraan:
            // prioritaskan kendaraan_masuk (non-kosong terbaru), fallback ke kendaraan_keluar.
            $jenis_per_nopol = [];
            if ($r = $koneksi->query("SELECT nomor_kendaraan, jenis_angkutan FROM kendaraan_masuk ORDER BY waktu_kedatangan DESC")) {
                while ($row = $r->fetch_assoc()) {
                    $nk = $row['nomor_kendaraan'];
                    if (!isset($jenis_per_nopol[$nk]) && trim((string)$row['jenis_angkutan']) !== '') {
                        $jenis_per_nopol[$nk] = $row['jenis_angkutan'];
                    }
                }
            }
            if ($r = $koneksi->query("SELECT nomor_kendaraan, jenis_angkutan FROM kendaraan_keluar ORDER BY waktu_keberangkatan DESC")) {
                while ($row = $r->fetch_assoc()) {
                    $nk = $row['nomor_kendaraan'];
                    if (!isset($jenis_per_nopol[$nk]) && trim((string)$row['jenis_angkutan']) !== '') {
                        $jenis_per_nopol[$nk] = $row['jenis_angkutan'];
                    }
                }
            }
            $r = $koneksi->query("SELECT nomor_kendaraan FROM kendaraan_masuk ORDER BY waktu_kedatangan DESC");
            if ($r) {
                $seen = [];
                while ($row = $r->fetch_assoc()) {
                    $nk = $row['nomor_kendaraan'];
                    if (isset($seen[$nk])) continue;
                    $seen[$nk] = true;
                    $ja = $jenis_per_nopol[$nk] ?? '';
                    echo '<option value="' . e($nk) . '" data-jenis-angkutan="' . e($ja) . '">' . e($nk) . '</option>';
                }
            }
            ?>
        </select>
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
        <label for="asal_terminal<?php echo $sid; ?>" class="form-label">Asal Terminal:</label>
        <input type="text" id="asal_terminal<?php echo $sid; ?>" name="asal_terminal" class="form-control" style="text-transform:uppercase" value="<?php echo e($lastA); ?>" required>
        <div class="form-text">Terisi otomatis saat nomor kendaraan dipilih.</div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="waktu_keberangkatan<?php echo $sid; ?>" class="form-label">Waktu Keberangkatan:</label>
            <input type="datetime-local" id="waktu_keberangkatan<?php echo $sid; ?>" name="waktu_keberangkatan" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="jumlah_penumpang_keluar<?php echo $sid; ?>" class="form-label">Jumlah Penumpang Keluar:</label>
            <input type="number" id="jumlah_penumpang_keluar<?php echo $sid; ?>" name="jumlah_penumpang_keluar" class="form-control" min="0" required>
        </div>
    </div>
    <div class="row g-3 mt-0">
        <div class="col-md-6">
            <label for="tujuan_terminal<?php echo $sid; ?>" class="form-label">Tujuan Terminal:</label>
            <select id="tujuan_terminal<?php echo $sid; ?>" name="tujuan_terminal" class="form-select" required>
                <?php
                $r = $koneksi->query("SELECT lokasi FROM terminal ORDER BY lokasi");
                if ($r) {
                    while ($t = $r->fetch_assoc()) {
                        echo '<option value="' . e($t['lokasi']) . '">' . e($t['lokasi']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>
        <div class="col-md-6">
            <label for="jenis_angkutan<?php echo $sid; ?>" class="form-label">Jenis Angkutan:</label>
            <select id="jenis_angkutan<?php echo $sid; ?>" name="jenis_angkutan" class="form-select">
                <option value="">Pilih Jenis Angkutan</option>
                <?php foreach ($tarif_keluar as $jenis => $tk): ?>
                    <option value="<?php echo e($jenis); ?>" data-tarif-keluar="<?php echo $tk; ?>"><?php echo e($jenis); ?></option>
                <?php endforeach; ?>
            </select>
            <div class="form-text" id="hint_jenis<?php echo $sid; ?>"></div>
        </div>
    </div>
    <div class="row g-3 mt-0">
        <div class="col-md-6">
            <label for="retribusi<?php echo $sid; ?>" class="form-label">Retribusi (Rp):</label>
            <input type="number" id="retribusi<?php echo $sid; ?>" name="retribusi" class="form-control" value="2000" min="0" required>
            <div class="form-text">Terisi otomatis sesuai jenis angkutan, tetap bisa diubah.</div>
        </div>
    </div>
    <hr>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan &amp; Input Berikutnya</button>
    <button type="submit" name="lihat_data" value="1" class="btn btn-outline-secondary ms-2"><i class="bi bi-table me-1"></i>Simpan &amp; Lihat Data</button>
</form>
<script>
(function () {
    var sid = '<?php echo $sid; ?>';
    function $(id) { return document.getElementById(id + sid); }
    function getField(endpoint, targetId) {
        var nomor = $('nomor_kendaraan').value;
        if (!nomor) return;
        var xhr = new XMLHttpRequest();
        xhr.open('GET', endpoint + '?nomor_kendaraan=' + encodeURIComponent(nomor), true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                var el = $(targetId);
                if (el) el.value = xhr.responseText;
            }
        };
        xhr.send();
    }
    function autoIsiJenisAngkutan() {
        var nomor = $('nomor_kendaraan').value;
        var opt = $('nomor_kendaraan').options[$('nomor_kendaraan').selectedIndex];
        var jaSelect = $('jenis_angkutan');
        var ret = $('retribusi');
        var hint = document.getElementById('hint_jenis<?php echo $sid; ?>');
        if (!jaSelect) return;
        var jenisData = opt && opt.dataset ? (opt.dataset.jenisAngkutan || '') : '';
        if (nomor && jenisData !== '') {
            // Cocokkan case-insensitive dengan opsi dropdown jenis angkutan
            for (var i = 0; i < jaSelect.options.length; i++) {
                if (jaSelect.options[i].value.toLowerCase() === jenisData.toLowerCase()) {
                    jaSelect.selectedIndex = i;
                    break;
                }
            }
            jaSelect.dispatchEvent(new Event('change'));
            if (hint) hint.textContent = 'Terisi otomatis dari data kendaraan masuk (dapat diubah jika perlu).';
        } else {
            jaSelect.selectedIndex = 0;
            if (ret) ret.value = '';
            if (hint) hint.textContent = nomor ? 'Data masuk belum mencatat jenis angkutan, silakan pilih manual.' : '';
        }
    }
    $('nomor_kendaraan').addEventListener('change', function () {
        getField('get_trayek.php', 'trayek');
        getField('get_waktu_kedatangan.php', 'waktu_kedatangan');
        getField('get_penumpang_masuk.php', 'jumlah_penumpang_masuk');
        getField('get_asal_terminal.php', 'asal_terminal');
        autoIsiJenisAngkutan();
    });
    var now = new Date();
    var pad = function (n) { return String(n).padStart(2, '0'); };
    var el = $('waktu_keberangkatan');
    if (el) el.value = now.getFullYear() + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate())
        + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
    var nk = $('nomor_kendaraan');
    if (nk) nk.focus();
    var ja = $('jenis_angkutan');
    var ret = $('retribusi');
    if (ja && ret) {
        ja.addEventListener('change', function () {
            var tarif = parseInt(this.options[this.selectedIndex].dataset.tarifKeluar || '0', 10);
            if (tarif > 0) ret.value = tarif;
        });
    }
})();
</script>
