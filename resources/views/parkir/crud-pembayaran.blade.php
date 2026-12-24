@extends('layouts.admin', ['activeMenu' => 'parkir-data', 'breadcrumb' => 'Pembayaran Retribusi Parkir'])

@section('title', 'Pembayaran Retribusi Parkir — Parkir')

@section('content')
@php $isKepala = auth()->user()?->rules === 'Kepala'; @endphp
@if(session('flash_success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('flash_error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Proses Pembayaran</h5>
                <a href="{{ safe_return_url(request('return'), '/parkir/info') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ url('/parkir/proses-pembayaran') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="kendaraan" class="form-label">Pilih Kendaraan:</label>
                        <select class="form-select" id="kendaraan" name="kendaraan" required
                                data-searchable data-search-placeholder="Cari nomor / jenis / lokasi parkir...">
                            <option value="">Pilih Kendaraan</option>
                            @foreach($kendaraan as $k)
                                <option value="{{ $k->id }}"
                                        data-waktu-masuk="{{ $k->waktu_masuk }}"
                                        data-lokasi="{{ $k->lokasi_parkir }}"
                                        data-jenis="{{ $k->jenis_kendaraan }}"
                                        data-cari="{{ $k->nomor_kendaraan . ' ' . $k->jenis_kendaraan . ' ' . $k->lokasi_parkir }}">
                                    {{ $k->nomor_kendaraan . ' - ' . $k->jenis_kendaraan }}
                                </option>
                            @endforeach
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
                        <input type="text" class="form-control" id="waktu_keluar" name="waktu_keluar"{{ $isKepala ? ' data-live-clock' : ' data-live-clock data-live-clock-locked readonly' }}>
                    </div>
                    <div class="mb-3">
                        <label for="petugas" class="form-label">Pilih Petugas:</label>
                        <select class="form-select" id="petugas" name="petugas" required>
                            <option value="">Pilih Petugas</option>
                            @foreach($petugas as $p)
                                <option value="{{ $p->id }}">{{ $p->nama . ' - ' . $p->jabatan }}</option>
                            @endforeach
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
                <span class="badge bg-primary">{{ $aktivitas->count() }} data</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Nomor Kendaraan</th><th>Jenis</th><th>Waktu Masuk</th><th>Waktu Keluar</th><th>Lokasi</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($aktivitas as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row->nomor_kendaraan }}</td>
                                    <td>{{ $row->jenis_kendaraan }}</td>
                                    <td>{{ $row->waktu_masuk }}</td>
                                    <td>{{ $row->waktu_keluar ?? '-' }}</td>
                                    <td>{{ $row->lokasi_parkir }}</td>
                                    <td>
                                        @if($row->status === 'Masuk')
                                            <span class="badge bg-warning text-dark">Masuk</span>
                                        @else
                                            <span class="badge bg-success">Keluar</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada aktivitas kendaraan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const TARIF = @json($tarif_js);
    const kendaraanSelect  = document.getElementById('kendaraan');
    const biayaInput       = document.getElementById('biaya');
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
    // Jam berjalan Waktu Keluar ditangani live-clock.js (data-live-clock)
</script>
@endpush
