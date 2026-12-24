@extends('layouts.admin', ['activeMenu' => 'tu-kepegawaian', 'breadcrumb' => 'Kepegawaian & Jabatan'])

@section('title', 'Kepegawaian & Jabatan')

@section('content')
@php
    $totalPegawai = collect($groups)->sum(fn ($g) => $g['rows']->count());
    $returnParam = '?return=' . urlencode(request()->fullUrl());
@endphp
<div class="container-fluid">
    @include('umum.admin._flash')

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-people me-2"></i>Daftar Pegawai</h5>
                <span class="badge bg-primary">{{ $totalPegawai }} Pegawai</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariPegawai" class="form-control form-control-sm" placeholder="Cari nama / NIP / jabatan..." style="max-width:240px">
                @if (! $isStaff)
                    <a href="{{ url('/umum/admin/tambah-pegawai' . $returnParam) }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
                    <a href="{{ url('/umum/admin/jabatan' . $returnParam) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-person-badge me-1"></i>Jabatan</a>
                    <a href="{{ url('/umum/admin/seksi' . $returnParam) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-diagram-2 me-1"></i>Seksi</a>
                    <a href="{{ url('/umum/admin/bidang' . $returnParam) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-buildings me-1"></i>Bidang</a>
                    <a href="{{ url('/umum/admin/absensi' . $returnParam) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-calendar-check me-1"></i>Absensi</a>
                    <a href="{{ url('/umum/admin/absensi-form' . $returnParam) }}" class="btn btn-sm btn-success"><i class="bi bi-file-earmark-text me-1"></i>Lembar Absen</a>
                @endif
            </div>
        </div>
        <div class="card-body">
            @if (empty($groups))
                <p class="text-center text-muted py-4 mb-0">Tidak ada data pegawai.</p>
            @endif
            @foreach ($groups as $g)
                <h6 class="fw-bold text-primary mt-3 mb-2"><i class="bi bi-diagram-3 me-1"></i>{{ trim($g['seksi'] . ' — ' . $g['bidang'], ' —') }}</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-3 tabel-pegawai">
                        <thead class="table-light">
                            <tr>
                                <th style="width:5%">No</th>
                                <th>Nama</th>
                                <th>Pangkat</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                @if (! $isStaff)<th style="width:12%" class="text-end">Aksi</th>@endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($g['rows'] as $i => $p)
                                @php $teks = mb_strtolower($p->nama . ' ' . $p->pangkat . ' ' . $p->nip . ' ' . $p->jabatan); @endphp
                                <tr data-teks="{{ $teks }}">
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $p->nama }}</td>
                                    <td>{{ $p->pangkat }}</td>
                                    <td class="text-nowrap">{{ $p->nip }}</td>
                                    <td>{{ $p->jabatan }}</td>
                                    @if (! $isStaff)
                                        <td class="text-end text-nowrap">
                                            <a href="{{ url('/umum/admin/edit-pegawai/' . $p->id . $returnParam) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <form method="POST" action="{{ url('/umum/admin/pegawai/' . $p->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
            @endforeach
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('cariPegawai');
    var rows = document.querySelectorAll('.tabel-pegawai tbody tr[data-teks]');
    if (!input) return;
    input.addEventListener('input', function () {
        var q = input.value.toLowerCase();
        rows.forEach(function (tr) { tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : ''; });
        // sembunyikan heading grup yang semua barisnya tersembunyi
        document.querySelectorAll('.card-body > h6').forEach(function (h) {
            var tbl = h.nextElementSibling;
            var visible = tbl && tbl.querySelectorAll('tbody tr:not([style*="none"])').length > 0;
            h.style.display = visible ? '' : 'none';
            if (tbl) tbl.style.display = visible ? '' : 'none';
        });
    });
});
</script>
@endpush
@endsection
