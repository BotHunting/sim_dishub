@php
    // Partial form input Kendaraan KELUAR.
    // Variabel: $act (URL POST), $sid (suffix ID), $tarif_keluar, $terminal_lokasi,
    //           $nomor_masuk (list ['nomor','jenis']), $last_asal, $return (opsional)
    $sid = $sid ?? '';
    $isKepala = auth()->user()?->rules === 'Kepala';
@endphp
<form method="post" action="{{ $act }}">
    @csrf
    <input type="hidden" name="armada_mode" value="keluar">
    <input type="hidden" name="return" value="{{ $return ?? '' }}">
    <div class="mb-3">
        <label for="nomor_kendaraan{{ $sid }}" class="form-label">Nomor Kendaraan (dari armada masuk):</label>
        <select id="nomor_kendaraan{{ $sid }}" name="nomor_kendaraan" class="form-select" required autofocus
                data-searchable data-search-placeholder="Cari nomor / trayek / asal terminal...">
            <option value="">Pilih Nomor Kendaraan</option>
            @foreach($nomor_masuk as $item)
                <option value="{{ $item['nomor'] }}" data-jenis-angkutan="{{ $item['jenis'] }}" data-cari="{{ $item['cari'] ?? $item['nomor'] }}">{{ $item['nomor'] }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="trayek{{ $sid }}" class="form-label">Trayek:</label>
        <input type="text" id="trayek{{ $sid }}" name="trayek" class="form-control" style="text-transform:uppercase" placeholder="Contoh: {{ strtoupper($instansi->nama_daerah) }} - KOKAS" required>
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
        <label for="asal_terminal{{ $sid }}" class="form-label">Asal Terminal:</label>
        <input type="text" id="asal_terminal{{ $sid }}" name="asal_terminal" class="form-control" style="text-transform:uppercase" value="{{ $last_asal ?? '' }}" required>
        <div class="form-text">Terisi otomatis saat nomor kendaraan dipilih.</div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="waktu_keberangkatan{{ $sid }}" class="form-label">Waktu Keberangkatan:</label>
            <input type="datetime-local" id="waktu_keberangkatan{{ $sid }}" name="waktu_keberangkatan" class="form-control" required step="1"
                data-live-clock="true"{{ $isKepala ? '' : ' data-live-clock-locked readonly' }}>
        </div>
        <div class="col-md-6">
            <label for="jumlah_penumpang_keluar{{ $sid }}" class="form-label">Jumlah Penumpang Keluar:</label>
            <input type="number" id="jumlah_penumpang_keluar{{ $sid }}" name="jumlah_penumpang_keluar" class="form-control" min="0" required>
        </div>
    </div>
    <div class="row g-3 mt-0">
        <div class="col-md-6">
            <label for="tujuan_terminal{{ $sid }}" class="form-label">Tujuan Terminal:</label>
            <select id="tujuan_terminal{{ $sid }}" name="tujuan_terminal" class="form-select" required>
                @foreach($terminal_lokasi as $lok)
                    <option value="{{ $lok }}">{{ $lok }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="jenis_angkutan{{ $sid }}" class="form-label">Jenis Angkutan:</label>
            <select id="jenis_angkutan{{ $sid }}" name="jenis_angkutan" class="form-select">
                <option value="">Pilih Jenis Angkutan</option>
                @foreach($tarif_keluar as $jenis => $tk)
                    <option value="{{ $jenis }}" data-tarif-keluar="{{ $tk }}">{{ $jenis }}</option>
                @endforeach
            </select>
            <div class="form-text" id="hint_jenis{{ $sid }}"></div>
        </div>
    </div>
    <div class="row g-3 mt-0">
        <div class="col-md-6">
            <label for="retribusi{{ $sid }}" class="form-label">Retribusi (Rp):</label>
            <input type="number" id="retribusi{{ $sid }}" name="retribusi" class="form-control" value="2000" min="0" required>
            <div class="form-text">Terisi otomatis sesuai jenis angkutan, tetap bisa diubah.</div>
        </div>
    </div>
    <hr>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan &amp; Input Berikutnya</button>
    <button type="submit" name="lihat_data" value="1" class="btn btn-outline-secondary ms-2"><i class="bi bi-table me-1"></i>Simpan &amp; Lihat Data</button>
</form>
<script>
(function () {
    var sid = '{{ $sid }}';
    var base = '{{ url('/') }}';
    function $(id) { return document.getElementById(id + sid); }
    function getField(endpoint, targetId) {
        var nomor = $('nomor_kendaraan').value;
        if (!nomor) return;
        var xhr = new XMLHttpRequest();
        xhr.open('GET', base + endpoint + '?nomor_kendaraan=' + encodeURIComponent(nomor), true);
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
        var hint = document.getElementById('hint_jenis' + sid);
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
        getField('/terminal/get-trayek', 'trayek');
        getField('/terminal/get-waktu-kedatangan', 'waktu_kedatangan');
        getField('/terminal/get-penumpang-masuk', 'jumlah_penumpang_masuk');
        getField('/terminal/get-asal-terminal', 'asal_terminal');
        autoIsiJenisAngkutan();
    });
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
