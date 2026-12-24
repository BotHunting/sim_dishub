@extends('layouts.admin', ['activeMenu' => 'parkir-data', 'breadcrumb' => 'Lokasi & Data Parkir'])

@section('title', 'Lokasi & Data Parkir')

@section('content')
<div class="container-fluid">
    @if (session('flash_success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('flash_error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @php
        $pesan_map = [
            'hapus_sukses' => ['success', 'Data berhasil dihapus.'],
            'simpan_sukses' => ['success', 'Data berhasil disimpan.'],
            'edit_sukses'   => ['success', 'Data berhasil diperbarui.'],
            'hapus_gagal'   => ['danger', 'Gagal menghapus data.'],
            'simpan_gagal'  => ['danger', 'Gagal menyimpan data.'],
            'edit_gagal'    => ['danger', 'Gagal memperbarui data.'],
        ];
        $pesan = request('pesan');
    @endphp
    @if ($pesan && isset($pesan_map[$pesan]))
        @php [$alert_tipe, $alert_msg] = $pesan_map[$pesan]; @endphp
        <div class="alert alert-{{ $alert_tipe }} alert-dismissible fade show">
            {{ $alert_msg }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Kartu Statistik -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-geo-alt fs-5"></i></div>
                <div><div class="fs-4 fw-bold">{{ $stat['lokasi'] }}</div><div class="text-muted small">Lokasi Parkir</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-person-badge fs-5"></i></div>
                <div><div class="fs-4 fw-bold">{{ $stat['petugas'] }}</div><div class="text-muted small">Petugas Parkir</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-car-front fs-5"></i></div>
                <div><div class="fs-4 fw-bold">{{ $stat['kendaraan'] }}</div><div class="text-muted small">Kendaraan Tercatat</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-receipt fs-5"></i></div>
                <div><div class="fs-4 fw-bold">{{ $stat['laporan'] }}</div><div class="text-muted small">Transaksi Retribusi</div></div>
            </div></div>
        </div>
    </div>

    <!-- Kartu Kerja Utama dengan Tabs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="tabParkir" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pane-lokasi" type="button" role="tab">
                        <i class="bi bi-geo-alt me-1"></i>Lokasi Parkir <span class="badge bg-secondary">{{ $daftar_lokasi->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pane-kendaraan" type="button" role="tab">
                        <i class="bi bi-car-front me-1"></i>Kendaraan &amp; Retribusi <span class="badge bg-secondary">{{ $daftar_kendaraan->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pane-petugas" type="button" role="tab">
                        <i class="bi bi-person-badge me-1"></i>Petugas Parkir <span class="badge bg-secondary">{{ $daftar_petugas->count() }}</span>
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">

                <!-- TAB 1: LOKASI PARKIR -->
                <div class="tab-pane fade show active" id="pane-lokasi" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <input type="search" class="form-control form-control-sm" style="max-width:260px" placeholder="Cari lokasi..." data-filter="#tabelLokasi tbody tr">
                        <a href="{{ url('/parkir/tambah-parkir') }}?return={{ urlencode('/parkir/info') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Lokasi Parkir</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelLokasi">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Lokasi</th><th>Alamat</th><th>Keterangan</th><th style="width:14%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            @forelse ($daftar_lokasi as $i => $l)
                                <tr data-teks="{{ mb_strtolower($l->lokasi . ' ' . $l->alamat . ' ' . $l->keterangan) }}">
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $l->lokasi }}</td>
                                    <td>{{ $l->alamat }}</td>
                                    <td class="text-muted">{{ $l->keterangan }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ url('/parkir/edit-parkir?id=' . $l->id . '&return=' . urlencode('/parkir/info')) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/parkir/hapus-parkir/' . $l->id) }}" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus lokasi parkir ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data lokasi parkir.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 2: KENDARAAN & RETRIBUSI -->
                <div class="tab-pane fade" id="pane-kendaraan" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" style="max-width:220px" id="filterLokasiParkir">
                                <option value="">Semua Lokasi</option>
                                @foreach ($lokasi_list as $lok)
                                    <option value="{{ $lok }}">{{ $lok }}</option>
                                @endforeach
                            </select>
                            <input type="search" class="form-control form-control-sm" style="max-width:220px" placeholder="Cari kendaraan..." id="cariKendaraan">
                        </div>
                        <div>
                            <a href="{{ url('/parkir/pembayaran') }}" class="btn btn-sm btn-success me-1"><i class="bi bi-cash me-1"></i>Proses Retribusi</a>
                            <a href="{{ url('/parkir/tambah-kendaraan') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Input Kendaraan</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelKendaraan">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Nomor Kendaraan</th><th>Jenis</th><th>Waktu Masuk</th><th>Lokasi Parkir</th><th>Status</th><th style="width:14%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            @forelse ($daftar_kendaraan as $i => $k)
                                <tr data-teks="{{ mb_strtolower($k->nomor_kendaraan . ' ' . $k->jenis_kendaraan . ' ' . $k->lokasi_parkir) }}" data-lokasi="{{ mb_strtolower($k->lokasi_parkir) }}">
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $k->nomor_kendaraan }}</td>
                                    <td><span class="badge bg-{{ $k->jenis_kendaraan === 'Motor' ? 'info text-dark' : 'primary' }}">{{ $k->jenis_kendaraan }}</span></td>
                                    <td>{{ $k->waktu_masuk }}</td>
                                    <td>{{ $k->lokasi_parkir }}</td>
                                    <td><span class="badge bg-{{ $k->status === 'Masuk' ? 'warning text-dark' : 'success' }}">{{ $k->status }}</span></td>
                                    <td class="text-end text-nowrap">
                                        @if ($k->status === 'Masuk')
                                            <a href="{{ url('/parkir/pembayaran') }}" class="btn btn-success btn-sm" title="Proses Pembayaran"><i class="bi bi-cash"></i></a>
                                        @endif
                                        <form method="POST" action="{{ url('/parkir/hapus-kendaraan/' . $k->id) }}" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data kendaraan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kendaraan.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: PETUGAS PARKIR -->
                <div class="tab-pane fade" id="pane-petugas" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <input type="search" class="form-control form-control-sm" style="max-width:260px" placeholder="Cari petugas..." id="cariPetugas">
                        <a href="{{ url('/parkir/tambah-petugas') }}?return={{ urlencode('/parkir/info') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Petugas</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelPetugas">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Petugas</th><th>NIP</th><th>Jabatan</th><th>Lokasi</th><th>Telepon</th><th style="width:14%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            @forelse ($daftar_petugas as $i => $p)
                                @php
                                    $foto_name = trim((string) $p->foto);
                                    $foto_url  = $foto_name !== '' ? asset('assets/img/petugas/' . basename($foto_name)) : '';
                                @endphp
                                <tr data-teks="{{ mb_strtolower($p->nama . ' ' . $p->nip . ' ' . $p->jabatan . ' ' . $p->jadwal_kerja) }}">
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if ($foto_url !== '')
                                                <img src="{{ $foto_url }}" alt="" class="rounded-circle border" width="40" height="40" style="object-fit:cover" onerror="this.style.display='none'">
                                            @endif
                                            <span class="fw-semibold">{{ $p->nama }}</span>
                                        </div>
                                    </td>
                                    <td><span class="text-muted">{{ $p->nip }}</span></td>
                                    <td><span class="badge bg-info text-dark">{{ $p->jabatan }}</span></td>
                                    <td>{{ $p->jadwal_kerja }}</td>
                                    <td>{{ $p->telepon }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ url('/parkir/edit-petugas?id=' . $p->id . '&return=' . urlencode('/parkir/info')) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/parkir/hapus-petugas/' . $p->id) }}" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus petugas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data petugas.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function pasangCari(inputId, tabelId) {
        var input = document.getElementById(inputId);
        if (!input) return;
        input.addEventListener('input', function () {
            var q = input.value.toLowerCase();
            document.querySelectorAll('#' + tabelId + ' tbody tr[data-teks]').forEach(function (tr) {
                tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : '';
            });
        });
    }
    pasangCari('cariPetugas', 'tabelPetugas');

    var cariK = document.getElementById('cariKendaraan');
    var selL   = document.getElementById('filterLokasiParkir');
    if (cariK && selL) {
        function filterKendaraan() {
            var term = selL.value.toLowerCase();
            var q = cariK.value.toLowerCase();
            document.querySelectorAll('#tabelKendaraan tbody tr[data-teks]').forEach(function (tr) {
                var okL = term === '' || (tr.dataset.lokasi || '').indexOf(term) !== -1;
                var okQ = tr.dataset.teks.indexOf(q) !== -1;
                tr.style.display = (okL && okQ) ? '' : 'none';
            });
        }
        cariK.addEventListener('input', filterKendaraan);
        selL.addEventListener('change', filterKendaraan);
    }
});
</script>
@endpush
@endsection
