@extends('layouts.admin', ['activeMenu' => 'tu-surat', 'breadcrumb' => 'Riwayat Disposisi'])

@section('title', 'Riwayat Disposisi')

@section('content')
<div class="container-fluid">
    @include('umum.admin._flash')

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-clock-history me-2"></i>Riwayat Disposisi</h5>
                <span class="badge bg-success">{{ $rows->count() }} Data</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <form method="get" action="{{ url('/umum/admin/riwayat-disposisi') }}" class="d-flex align-items-center gap-2 mb-0">
                    <label class="form-label fw-semibold mb-0 small">Bulan:</label>
                    <select name="month" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                        @if (empty($months))
                            <option value="{{ $bulan }}">{{ \Illuminate\Support\Carbon::parse($bulan . '-01')->format('F Y') }}</option>
                        @endif
                        @foreach ($months as $k => $name)
                            <option value="{{ $k }}" {{ $k === $bulan ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </form>
                <input type="search" id="cariRiwayat" class="form-control form-control-sm" placeholder="Cari..." style="max-width:200px">
                <a href="{{ url('/umum/admin/disposisi') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelRiwayat">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Judul</th>
                            <th>Isi</th>
                            <th>Status</th>
                            <th>File</th>
                            @if (! $isStaff)<th style="width:12%" class="text-end">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php $teks = mb_strtolower($row->tanggal . ' ' . $row->pengirim . ' ' . $row->penerima . ' ' . $row->judul . ' ' . $row->isi . ' ' . $row->status); @endphp
                            <tr data-teks="{{ $teks }}">
                                <td class="text-nowrap">{{ $row->tanggal }}</td>
                                <td>{{ $row->pengirim }}</td>
                                <td>{{ $row->penerima }}</td>
                                <td>{{ $row->judul }}</td>
                                <td class="text-muted small">{{ \Illuminate\Support\Str::limit($row->isi, 80) }}</td>
                                <td>{!! \App\Services\TataUsahaService::badge($row->status) !!}</td>
                                <td>
                                    @if (! empty($row->file_google_drive))
                                        <a href="{{ $row->file_google_drive }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener"><i class="bi bi-paperclip"></i></a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                @if (! $isStaff)
                                    <td class="text-end text-nowrap">
                                        <a href="{{ url('/umum/admin/edit-disposisi/' . $row->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/umum/admin/disposisi/' . $row->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        @if ($rows->isEmpty())
                            <tr><td colspan="{{ ! $isStaff ? 8 : 7 }}" class="text-center text-muted py-4">Tidak ada data disposisi pada bulan ini.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('umum.admin._cari_script', ['inputId' => 'cariRiwayat', 'tableId' => 'tabelRiwayat'])
@endsection
