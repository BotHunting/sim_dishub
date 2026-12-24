@extends('layouts.admin', ['activeMenu' => 'terminal-pengaturan', 'breadcrumb' => 'Pengaturan Biaya Retribusi'])

@section('title', 'Pengaturan Biaya Retribusi')

@section('content')
<div class="container-fluid">
    @if(session('flash_success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('flash_error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tarif per Jenis Angkutan</h5>
                    <span class="badge bg-secondary">{{ $tarif_rows->count() }} jenis</span>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('terminal.pengaturan-biaya.store') }}" id="formTarif">@csrf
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
                                @forelse($tarif_rows as $row)
                                    @php $rid = (int) $row->id; @endphp
                                    <tr>
                                        <td><input type="hidden" name="jenis[{{ $rid }}]" value="{{ $row->jenis_kendaraan }}"><span class="fw-semibold">{{ $row->jenis_kendaraan }}</span></td>
                                        @foreach(['tarif_masuk','tarif_keluar','tarif_inap'] as $col)
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="text" inputmode="numeric" class="form-control text-end rupiah-input"
                                                           name="{{ $col }}[{{ $rid }}]"
                                                           value="{{ number_format((int) $row->$col, 0, ',', '.') }}" required>
                                                </div>
                                            </td>
                                        @endforeach
                                        <td><input type="text" class="form-control form-control-sm" name="keterangan[{{ $rid }}]" value="{{ $row->keterangan }}"></td>
                                        <td class="text-center">
                                            <form method="POST" action="{{ route('terminal.pengaturan-biaya.hapus', $rid) }}" class="d-inline"
                                                  onsubmit="return confirm({{ \Illuminate\Support\Js::from('Yakin ingin menghapus tarif ' . $row->jenis_kendaraan . '?') }})">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada tarif. Tambahkan jenis angkutan baru di bawah.</td></tr>
                                @endforelse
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
                    <form method="post" action="{{ route('terminal.pengaturan-biaya.store') }}">@csrf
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
                            @foreach($tarif_rows as $row)
                                <option value="{{ $row->id }}">{{ $row->jenis_kendaraan }}</option>
                            @endforeach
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
document.querySelectorAll('form').forEach(function (f) {
    f.addEventListener('submit', function () {
        f.querySelectorAll('.rupiah-input').forEach(function (inp) { inp.value = inp.dataset.raw || '0'; });
    });
});

const TARIF = @json($tarif_json);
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
@endpush
