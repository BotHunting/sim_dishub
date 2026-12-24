@extends('layouts.admin', ['activeMenu' => 'terminal-laporan', 'breadcrumb' => 'Petugas & Laporan Terminal'])

@section('title', 'Petugas & Laporan Terminal')

@section('content')
<div class="container-fluid">
    @if(session('flash_success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('flash_error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @php
        $alert = null;
        if (request('delete') === 'success') $alert = ['success', 'Petugas berhasil dihapus.'];
        elseif (request('delete') === 'error') $alert = ['danger', 'Gagal menghapus petugas.'];
        elseif (request('edit') === 'success') $alert = ['success', 'Data petugas berhasil diperbarui.'];
    @endphp
    @if($alert)
        <div class="alert alert-{{ $alert[0] }} alert-dismissible fade show">
            {{ $alert[1] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Manajemen Petugas -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-person-badge me-2"></i>Data Petugas Terminal</h5>
                <span class="badge bg-primary">{{ $petugas->count() }} Petugas</span>
            </div>
            <div class="d-flex gap-2">
                <input type="search" class="form-control form-control-sm" style="max-width:200px" placeholder="Cari petugas..." id="cariPetugas">
                <a href="{{ url('/terminal/tambah-petugas') }}?return={{ urlencode(request()->fullUrl()) }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Petugas</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelPetugas">
                    <thead class="table-light">
                        <tr><th style="width:5%">No</th><th>Petugas</th><th>NIP</th><th>Jabatan</th><th>Terminal</th><th>Telepon</th><th style="width:14%" class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                    @forelse($petugas as $i => $p)
                        @php
                            $foto_name = trim((string) $p->foto);
                            $foto_url  = $foto_name !== '' ? asset('assets/img/petugas/' . basename($foto_name)) : '';
                        @endphp
                        <tr data-teks="{{ mb_strtolower($p->nama . ' ' . $p->nip . ' ' . $p->jabatan . ' ' . $p->jadwal_kerja) }}">
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($foto_url !== '')
                                        <img src="{{ $foto_url }}" alt="" class="foto-pegawai-sm border" onerror="this.style.display='none'">
                                    @endif
                                    <span class="fw-semibold">{{ $p->nama }}</span>
                                </div>
                            </td>
                            <td><span class="text-muted">{{ $p->nip }}</span></td>
                            <td><span class="badge bg-info text-dark">{{ $p->jabatan }}</span></td>
                            <td>{{ $p->jadwal_kerja }}</td>
                            <td>{{ $p->telepon }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ url('/terminal/edit-petugas?id=' . $p->id . '&return=' . urlencode(request()->fullUrl())) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ url('/terminal/hapus-petugas') }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus petugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $p->id }}">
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

    <!-- Laporan Retribusi -->
    <div class="card border-0 shadow-sm">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Rekapitulasi Laporan Retribusi &amp; Arus Terminal</h5>
        </div>
        <div class="card-body">
            <form method="get" class="row g-2 align-items-end mb-3">
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Bulan</label>
                    <select name="bulan" class="form-select form-select-sm">
                        @foreach($nama_bulan as $m => $nama)
                            <option value="{{ $m }}" {{ $bulan === $m ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Tahun</label>
                    <select name="tahun" class="form-select form-select-sm">
                        @for($y = (int) date('Y'); $y >= (int) date('Y') - 10; $y--)
                            <option value="{{ $y }}" {{ $tahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label small mb-1">Terminal</label>
                    <select name="asal_terminal" class="form-select form-select-sm">
                        <option value="">Semua Terminal</option>
                        @foreach($lokasi_terminal as $lok)
                            <option value="{{ $lok }}" {{ $asal_terminal === $lok ? 'selected' : '' }}>{{ $lok }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label small mb-1">Petugas</label>
                    <select name="petugas_id" class="form-select form-select-sm">
                        <option value="0">Semua / Pilih Petugas</option>
                        @foreach($petugas as $pt)
                            <option value="{{ $pt->id }}" {{ $petugas_id === (int) $pt->id ? 'selected' : '' }}>{{ $pt->nama }} — {{ $pt->jabatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i>Tampilkan</button>
                    <a href="{{ url('/terminal/laporan') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
                <div class="col-12 col-md-2 text-md-end">
                    <a href="{{ url('/terminal/cetak-laporan') }}" id="linkCetakLaporan" target="_blank" class="btn btn-sm btn-success"><i class="bi bi-printer me-1"></i>Cetak Laporan</a>
                </div>
            </form>

            <div class="row g-3 mb-3">
                <div class="col-6 col-lg-3">
                    <div class="border rounded p-3 text-center">
                        <div class="fs-4 fw-bold text-primary">{{ $laporan_rows->count() }}</div>
                        <div class="text-muted small">Total Keberangkatan</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border rounded p-3 text-center">
                        <div class="fs-4 fw-bold text-success">{{ number_format($total_penumpang, 0, ',', '.') }}</div>
                        <div class="text-muted small">Total Penumpang</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border rounded p-3 text-center">
                        <div class="fs-4 fw-bold text-warning">Rp {{ number_format($total_retribusi, 0, ',', '.') }}</div>
                        <div class="text-muted small">Total Retribusi</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border rounded p-3 text-center">
                        <div class="fs-4 fw-bold text-info">{{ $nama_bulan[$bulan] . ' ' . $tahun }}</div>
                        <div class="text-muted small">Periode</div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th><th>Nomor Kendaraan</th><th>Jenis Angkutan</th><th>Trayek</th><th>Waktu Berangkat</th>
                            <th>Penumpang</th><th>Tujuan</th><th>Asal Terminal</th><th>Retribusi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($laporan_rows as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $row->nomor_kendaraan }}</td>
                            <td>@if(!empty($row->jenis_angkutan))<span class="badge bg-info text-dark">{{ $row->jenis_angkutan }}</span>@else<span class="text-muted">-</span>@endif</td>
                            <td>{{ $row->trayek }}</td>
                            <td>{{ $row->waktu_keberangkatan }}</td>
                            <td>{{ (int) $row->jumlah_penumpang_keluar }}</td>
                            <td>{{ $row->tujuan_terminal }}</td>
                            <td>{{ $row->asal_terminal }}</td>
                            <td>Rp {{ number_format((float) $row->retribusi, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data untuk periode ini.</td></tr>
                    @endforelse
                    </tbody>
                    @if($laporan_rows->isNotEmpty())
                    <tfoot class="table-light fw-semibold">
                        <tr>
                            <td colspan="5" class="text-end">Total</td>
                            <td>{{ $total_penumpang }}</td>
                            <td colspan="2"></td>
                            <td>Rp {{ number_format($total_retribusi, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Sinkronkan tautan Cetak Laporan dengan nilai dropdown secara real-time,
    // sehingga petugas_id (dan filter lain) selalu terkirim walau "Tampilkan" belum diklik.
    var linkCetak = document.getElementById('linkCetakLaporan');
    var formFilter = linkCetak ? linkCetak.closest('form') : null;
    if (!linkCetak || !formFilter) return;

    function updateLinkCetak() {
        var params = new URLSearchParams();
        ['bulan', 'tahun', 'asal_terminal', 'petugas_id'].forEach(function (name) {
            var el = formFilter.querySelector('[name="' + name + '"]');
            if (el && el.value !== '') params.set(name, el.value);
        });
        linkCetak.href = '{{ url('/terminal/cetak-laporan') }}?' + params.toString();
    }

    formFilter.querySelectorAll('select[name]').forEach(function (el) {
        el.addEventListener('change', updateLinkCetak);
    });
    updateLinkCetak();

    var input = document.getElementById('cariPetugas');
    if (input) {
        input.addEventListener('input', function () {
            var q = input.value.toLowerCase();
            document.querySelectorAll('#tabelPetugas tbody tr[data-teks]').forEach(function (tr) {
                tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : '';
            });
        });
    }
});
</script>
@endpush
