@extends('layouts.admin', ['activeMenu' => 'tu-pelayanan', 'breadcrumb' => 'Pelayanan Masyarakat'])

@section('title', 'Pelayanan Masyarakat')

@section('content')
@php $isStaff = $isStaff ?? (auth()->user()?->rules === 'Staff'); @endphp
<div class="container-fluid">
    @include('umum.admin._flash')

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-clipboard-list me-2"></i>Pelayanan Masyarakat</h5>
                <span class="badge bg-warning text-dark">{{ $rows->count() }} Pending</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariPelayanan" class="form-control form-control-sm" placeholder="Cari layanan / pemohon..." style="max-width:220px">
                @if (! $isStaff)
                    <a href="{{ url('/umum/admin/riwayat-pelayanan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Riwayat</a>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelPelayanan">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Tanggal</th>
                            <th>Nama Layanan</th>
                            <th>Deskripsi</th>
                            <th>Pemohon</th>
                            <th>Status</th>
                            <th>Lampiran</th>
                            @if ($isKepala)<th style="width:12%" class="text-end">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $i => $row)
                            @php $teks = mb_strtolower($row->tanggal . ' ' . $row->nama_layanan . ' ' . $row->deskripsi . ' ' . $row->pemohon . ' ' . $row->status); @endphp
                            <tr data-teks="{{ $teks }}">
                                <td>{{ $i + 1 }}</td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $row->nama_layanan }}</td>
                                <td class="text-muted small">{{ \Illuminate\Support\Str::limit($row->deskripsi, 80) }}</td>
                                <td>{{ $row->pemohon }}</td>
                                <td>{!! \App\Services\TataUsahaService::badge($row->status) !!}</td>
                                <td>
                                    @if (! empty($row->file_google_drive))
                                        <a href="{{ $row->file_google_drive }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener"><i class="bi bi-file-earmark-arrow-down"></i></a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                @if ($isKepala)
                                    <td class="text-end text-nowrap">
                                        <a href="{{ url('/umum/admin/edit-layanan/' . $row->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/umum/admin/pelayanan/' . $row->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        @if ($rows->isEmpty())
                            <tr><td colspan="{{ $isKepala ? 8 : 7 }}" class="text-center text-muted py-4">Tidak ada pelayanan berstatus Pending.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('umum.admin._cari_script', ['inputId' => 'cariPelayanan', 'tableId' => 'tabelPelayanan'])
@endsection
