@extends('layouts.admin', ['activeMenu' => 'terminal-data', 'breadcrumb' => 'Data Terminal & Armada'])

@section('title', 'Data Terminal & Armada')

@section('content')
@php
    $pesanMap = [
        'hapus_sukses' => ['success', 'Data berhasil dihapus.'],
        'simpan_sukses' => ['success', 'Data berhasil disimpan.'],
        'edit_sukses'   => ['success', 'Data berhasil diperbarui.'],
        'hapus_gagal'   => ['danger', 'Gagal menghapus data.'],
        'simpan_gagal'  => ['danger', 'Gagal menyimpan data.'],
        'edit_gagal'    => ['danger', 'Gagal memperbarui data.'],
    ];
    $pesan = request()->query('pesan');
    [$alertTipe, $alertMsg] = $pesanMap[$pesan] ?? ['info', 'Status: ' . $pesan];
    $currentUrl = request()->getRequestUri();
@endphp

@if(session('flash_success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('flash_success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('flash_error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('flash_error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if($pesan)
    <div class="alert alert-{{ $alertTipe }} alert-dismissible fade show">
        {{ $alertMsg }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Kartu Statistik -->
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-geo-alt fs-5"></i></div>
            <div><div class="fs-4 fw-bold">{{ $stat['terminal'] }}</div><div class="text-muted small">Terminal Aktif</div></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-box-arrow-in-down fs-5"></i></div>
            <div><div class="fs-4 fw-bold">{{ $stat['masuk'] }}</div><div class="text-muted small">Armada Masuk</div></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-box-arrow-up fs-5"></i></div>
            <div><div class="fs-4 fw-bold">{{ $stat['keluar'] }}</div><div class="text-muted small">Armada Keluar</div></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-person-badge fs-5"></i></div>
            <div><div class="fs-4 fw-bold">{{ $stat['petugas'] }}</div><div class="text-muted small">Petugas Terminal</div></div>
        </div></div>
    </div>
</div>

<!-- Kartu Kerja Utama dengan Tabs -->
<div class="card border-0 shadow-sm">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" id="tabTerminal" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-daftar" data-bs-toggle="tab" data-bs-target="#pane-terminal" type="button" role="tab">
                    <i class="bi bi-geo-alt me-1"></i>Daftar Terminal <span class="badge bg-secondary">{{ $daftar_terminal->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-masuk" data-bs-toggle="tab" data-bs-target="#pane-masuk" type="button" role="tab">
                    <i class="bi bi-box-arrow-in-down me-1"></i>Armada Masuk <span class="badge bg-secondary">{{ $armada_masuk->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-keluar" data-bs-toggle="tab" data-bs-target="#pane-keluar" type="button" role="tab">
                    <i class="bi bi-box-arrow-up me-1"></i>Armada Keluar <span class="badge bg-secondary">{{ $armada_keluar->count() }}</span>
                </button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">

            <!-- TAB 1: DAFTAR TERMINAL -->
            <div class="tab-pane fade show active" id="pane-terminal" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <input type="search" class="form-control form-control-sm" style="max-width:260px" placeholder="Cari terminal..." data-filter="#tabelTerminal tbody tr">
                    <a href="{{ url('/terminal/tambah-terminal') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Terminal</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelTerminal">
                        <thead class="table-light">
                            <tr><th style="width:5%">No</th><th>Lokasi</th><th>Alamat</th><th>Keterangan</th><th style="width:14%" class="text-end">Aksi</th></tr>
                        </thead>
                        <tbody>
                        @forelse($daftar_terminal as $i => $t)
                            <tr data-teks="{{ mb_strtolower($t->lokasi . ' ' . $t->alamat . ' ' . $t->keterangan) }}">
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $t->lokasi }}</td>
                                <td>{{ $t->alamat }}</td>
                                <td class="text-muted">{{ $t->keterangan }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ url('/terminal/edit-terminal') }}?id={{ $t->id }}&return={{ urlencode($currentUrl) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ url('/terminal/hapus-terminal') }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus terminal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $t->id }}">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data terminal.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 2: ARMADA MASUK -->
            <div class="tab-pane fade" id="pane-masuk" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" style="max-width:220px" id="filterTerminalMasuk">
                            <option value="">Semua Terminal</option>
                            @foreach($lokasi_terminal as $lok)
                                <option value="{{ $lok }}">{{ $lok }}</option>
                            @endforeach
                        </select>
                        <input type="search" class="form-control form-control-sm" style="max-width:220px" placeholder="Cari kendaraan..." id="cariMasuk">
                    </div>
                    <a href="{{ url('/terminal/form-tambah-kendaraan-masuk') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Catat Armada Masuk</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelMasuk">
                        <thead class="table-light">
                            <tr><th style="width:5%">No</th><th>Nomor Kendaraan</th><th>Trayek</th><th>Waktu Kedatangan</th><th>Penumpang</th><th>Asal Terminal</th><th style="width:14%" class="text-end">Aksi</th></tr>
                        </thead>
                        <tbody>
                        @forelse($armada_masuk as $i => $k)
                            <tr data-teks="{{ mb_strtolower($k->nomor_kendaraan . ' ' . ($k->jenis_angkutan ?? '') . ' ' . $k->trayek . ' ' . $k->asal_terminal) }}" data-terminal="{{ mb_strtolower($k->asal_terminal) }}">
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $k->nomor_kendaraan }}
                                    @if(!empty($k->jenis_angkutan))<span class="badge bg-info text-dark">{{ $k->jenis_angkutan }}</span>@endif</td>
                                <td>{{ $k->trayek }}</td>
                                <td>{{ $k->waktu_kedatangan }}</td>
                                <td>{{ (int) $k->jumlah_penumpang_masuk }}</td>
                                <td>{{ $k->asal_terminal }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ url('/terminal/edit-kendaraan-masuk') }}?id={{ $k->id }}&return={{ urlencode($currentUrl) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ url('/terminal/hapus-kendaraan-masuk') }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data armada masuk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $k->id }}">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data armada masuk.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 3: ARMADA KELUAR -->
            <div class="tab-pane fade" id="pane-keluar" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <input type="search" class="form-control form-control-sm" style="max-width:260px" placeholder="Cari kendaraan / tujuan..." id="cariKeluar">
                    <a href="{{ url('/terminal/form-tambah-kendaraan-keluar') }}?return={{ urlencode($currentUrl) }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Catat Armada Keluar</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelKeluar">
                        <thead class="table-light">
                            <tr>
                                <th style="width:5%">No</th><th>Nomor Kendaraan</th><th>Trayek</th><th>Waktu Berangkat</th>
                                <th>Penumpang</th><th>Tujuan</th><th>Asal Terminal</th><th>Retribusi</th><th style="width:14%" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($armada_keluar as $i => $k)
                            <tr data-teks="{{ mb_strtolower($k->nomor_kendaraan . ' ' . ($k->jenis_angkutan ?? '') . ' ' . $k->trayek . ' ' . $k->tujuan_terminal . ' ' . $k->asal_terminal) }}">
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $k->nomor_kendaraan }}
                                    @if(!empty($k->jenis_angkutan))<span class="badge bg-info text-dark">{{ $k->jenis_angkutan }}</span>@endif</td>
                                <td>{{ $k->trayek }}</td>
                                <td>{{ $k->waktu_keberangkatan }}</td>
                                <td>{{ (int) $k->jumlah_penumpang_keluar }}</td>
                                <td>{{ $k->tujuan_terminal }}</td>
                                <td>{{ $k->asal_terminal }}</td>
                                <td>Rp {{ number_format((float) $k->retribusi, 0, ',', '.') }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ url('/terminal/edit-kendaraan-keluar') }}?id={{ $k->id }}&return={{ urlencode($currentUrl) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ url('/terminal/hapus-kendaraan-keluar') }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data armada keluar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $k->id }}">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data armada keluar.</td></tr>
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
document.addEventListener('DOMContentLoaded', function () {
    // Filter pencarian generik untuk tabel (berdasarkan data-teks)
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
    pasangCari('cariMasuk', 'tabelMasuk');
    pasangCari('cariKeluar', 'tabelKeluar');

    // Filter terminal untuk armada masuk (kombinasi dengan teks)
    var sel = document.getElementById('filterTerminalMasuk');
    var cari = document.getElementById('cariMasuk');
    if (sel && cari) {
        function filterMasuk() {
            var term = sel.value.toLowerCase();
            var q = cari.value.toLowerCase();
            document.querySelectorAll('#tabelMasuk tbody tr[data-teks]').forEach(function (tr) {
                var okTerm = term === '' || (tr.dataset.terminal || '').indexOf(term) !== -1;
                var okQ = tr.dataset.teks.indexOf(q) !== -1;
                tr.style.display = (okTerm && okQ) ? '' : 'none';
            });
        }
        sel.addEventListener('change', filterMasuk);
        cari.addEventListener('input', filterMasuk);
    }
});
</script>
@endpush
