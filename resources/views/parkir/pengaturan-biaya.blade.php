@extends('layouts.admin', ['activeMenu' => 'parkir-pengaturan', 'breadcrumb' => 'Pengaturan Biaya Parkir'])

@section('title', 'Pengaturan Biaya Parkir')

@section('content')
<div class="container-fluid">
    @if (session('flash_success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('flash_error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0">Tarif Retribusi per Jenis Kendaraan</h5></div>
                <div class="card-body">
                    <form method="post" action="{{ route('parkir.pengaturan-biaya.update') }}" id="formTarif">@csrf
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
                                @foreach ($jenis_list as $j)
                                    @php $t = $tarif->get($j); @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $j }}</td>
                                        @foreach (['tarif_jam_pertama','tarif_per_jam','batas_maksimal_24jam','tarif_lebih_24jam'] as $col)
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="text" inputmode="numeric" class="form-control text-end rupiah-input"
                                                           name="{{ $col }}[{{ $j }}]"
                                                           value="{{ number_format((int) $t->{$col}, 0, ',', '.') }}" required>
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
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
                            @foreach ($jenis_list as $j)
                                <option value="{{ $j }}">{{ $j }}</option>
                            @endforeach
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
@endsection

@push('scripts')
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

// Data tarif dari server untuk simulator & referensi
const TARIF = @json($tarif_js);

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
@endpush
