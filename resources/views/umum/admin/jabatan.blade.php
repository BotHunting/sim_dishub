@extends('layouts.admin', ['activeMenu' => 'tu-kepegawaian', 'breadcrumb' => 'Jabatan, Seksi & Bidang'])

@section('title', 'Jabatan, Seksi & Bidang')

@section('content')
@php
    $returnParam = '?return=' . urlencode(request()->fullUrl());
@endphp
<div class="container-fluid">
    @include('umum.admin._flash')

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-person-badge me-2"></i>Struktur Jabatan</h5>
                <span class="badge bg-primary">{{ count($jabatanPerBidang) }} Bidang</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariJabatan" class="form-control form-control-sm" placeholder="Cari jabatan..." style="max-width:220px">
                @if (! $isStaff)
                    <a href="{{ url('/umum/admin/tambah-jabatan' . $returnParam) }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Jabatan</a>
                    <a href="{{ url('/umum/admin/tambah-seksi' . $returnParam) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Seksi</a>
                    <a href="{{ url('/umum/admin/tambah-bidang' . $returnParam) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Bidang</a>
                @endif
            </div>
        </div>
        <div class="card-body">
            @if (empty($jabatanPerBidang))
                <p class="text-center text-muted py-4 mb-0">Tidak ada data jabatan.</p>
            @endif
            @foreach ($jabatanPerBidang as $bidang => $seksiList)
                <div class="tuple-bidang">
                    <h6 class="fw-bold text-primary mt-3 mb-2"><i class="bi bi-buildings me-1"></i>{{ $bidang }}</h6>
                    @foreach ($seksiList as $seksi => $jabatanList)
                        <div class="tuple-seksi">
                            <h6 class="fw-semibold text-secondary mb-1" style="font-size:.85rem"><i class="bi bi-diagram-3 me-1"></i>{{ $seksi }}</h6>
                            <div class="table-responsive mb-3">
                                <table class="table table-sm table-hover align-middle mb-0 tabel-jabatan">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:5%">No</th>
                                            <th>Jabatan</th>
                                            <th>Anjab</th>
                                            <th>Jumlah Pegawai</th>
                                            @if (! $isStaff)<th style="width:14%" class="text-end">Aksi</th>@endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($jabatanList as $idx => $j)
                                            @php $teks = mb_strtolower($j->nama_jabatan . ' ' . $j->seksi . ' ' . $j->bidang); @endphp
                                            <tr data-teks="{{ $teks }}">
                                                <td>{{ $idx + 1 }}</td>
                                                <td class="fw-semibold">{{ $j->nama_jabatan }}</td>
                                                <td>
                                                    @if (! empty($j->anjab))
                                                        @php
                                                            $anjabHref = str_starts_with($j->anjab, 'http')
                                                                ? $j->anjab
                                                                : url('/umum/admin/view-file?file=' . urlencode(basename($j->anjab)));
                                                        @endphp
                                                        <a href="{{ $anjabHref }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info"><i class="bi bi-file-earmark-text me-1"></i>ANJAB</a>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif
                                                </td>
                                                <td><span class="badge bg-primary rounded-pill">{{ (int) $j->jumlah_pegawai }}</span></td>
                                                @if (! $isStaff)
                                                    <td class="text-end text-nowrap">
                                                        <a href="{{ url('/umum/admin/edit-jabatan/' . $j->id . $returnParam) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                        <form method="POST" action="{{ url('/umum/admin/jabatan/' . $j->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jabatan ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                                        </form>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('cariJabatan');
    var rows = document.querySelectorAll('.tabel-jabatan tbody tr[data-teks]');
    if (!input) return;
    input.addEventListener('input', function () {
        var q = input.value.toLowerCase();
        rows.forEach(function (tr) { tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : ''; });
        document.querySelectorAll('.tuple-seksi').forEach(function (blk) {
            var visible = blk.querySelectorAll('tbody tr:not([style*="none"])').length > 0;
            blk.style.display = visible ? '' : 'none';
        });
        document.querySelectorAll('.tuple-bidang').forEach(function (blk) {
            var visible = blk.querySelectorAll('.tuple-seksi:not([style*="none"])').length > 0;
            blk.style.display = visible ? '' : 'none';
        });
    });
});
</script>
@endpush
@endsection
