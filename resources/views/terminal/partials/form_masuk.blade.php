@php
    // Partial form input Kendaraan MASUK.
    // Variabel: $act (URL POST), $sid (suffix ID), $tarif_masuk, $terminal_lokasi,
    //           $last_terminal, $return (opsional)
    $sid = $sid ?? '';
@endphp
<form method="post" action="{{ $act }}">
    @csrf
    <input type="hidden" name="armada_mode" value="masuk">
    <input type="hidden" name="return" value="{{ $return ?? '' }}">
    <div class="mb-3">
        <label for="nomor_kendaraan{{ $sid }}" class="form-label">Nomor Kendaraan:</label>
        <input type="text" id="nomor_kendaraan{{ $sid }}" name="nomor_kendaraan" class="form-control" style="text-transform:uppercase" placeholder="Contoh: L1401ZF" autocomplete="off" autofocus required>
    </div>
    <div class="mb-3">
        <label for="trayek{{ $sid }}" class="form-label">Trayek:</label>
        <input type="text" id="trayek{{ $sid }}" name="trayek" class="form-control" style="text-transform:uppercase" placeholder="Contoh: FAKFAK - KOKAS" required>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="waktu_kedatangan{{ $sid }}" class="form-label">Waktu Kedatangan:</label>
            <input type="datetime-local" id="waktu_kedatangan{{ $sid }}" name="waktu_kedatangan" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="jumlah_penumpang_masuk{{ $sid }}" class="form-label">Jumlah Penumpang Masuk:</label>
            <input type="number" id="jumlah_penumpang_masuk{{ $sid }}" name="jumlah_penumpang_masuk" class="form-control" min="0" required>
        </div>
    </div>
    <div class="mb-3 mt-3">
        <label for="asal_terminal{{ $sid }}" class="form-label">Terminal Sekarang:</label>
        <select id="asal_terminal{{ $sid }}" name="asal_terminal" class="form-select" required>
            @foreach($terminal_lokasi as $lok)
                <option value="{{ $lok }}" {{ $lok === ($last_terminal ?? '') ? 'selected' : '' }}>{{ $lok }}</option>
            @endforeach
        </select>
    </div>
    <div class="row g-3 mt-0">
        <div class="col-md-6">
            <label for="jenis_angkutan{{ $sid }}" class="form-label">Jenis Angkutan:</label>
            <select id="jenis_angkutan{{ $sid }}" name="jenis_angkutan" class="form-select">
                <option value="">Pilih Jenis Angkutan</option>
                @foreach($tarif_masuk as $jenis => $tm)
                    <option value="{{ $jenis }}" data-tarif-masuk="{{ $tm }}">{{ $jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="tarif_masuk_estimasi{{ $sid }}" class="form-label">Estimasi Tarif Masuk (Rp):</label>
            <input type="text" id="tarif_masuk_estimasi{{ $sid }}" class="form-control" readonly disabled placeholder="Otomatis sesuai jenis angkutan">
        </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan &amp; Input Berikutnya</button>
    <button type="submit" name="lihat_data" value="1" class="btn btn-outline-secondary ms-2"><i class="bi bi-table me-1"></i>Simpan &amp; Lihat Data</button>
</form>
<script>
(function () {
    var sid = '{{ $sid }}';
    var now = new Date();
    var pad = function (n) { return String(n).padStart(2, '0'); };
    var lokal = now.getFullYear() + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate())
        + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
    var el = document.getElementById('waktu_kedatangan' + sid);
    if (el && !el.value) el.value = lokal;
    var nk = document.getElementById('nomor_kendaraan' + sid);
    if (nk) nk.focus();
    var ja = document.getElementById('jenis_angkutan' + sid);
    var est = document.getElementById('tarif_masuk_estimasi' + sid);
    if (ja && est) {
        ja.addEventListener('change', function () {
            var tarif = parseInt(this.options[this.selectedIndex].dataset.tarifMasuk || '0', 10);
            est.value = tarif > 0 ? 'Rp ' + tarif.toLocaleString('id-ID') : '';
        });
    }
})();
</script>
