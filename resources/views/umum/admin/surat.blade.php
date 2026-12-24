@extends('layouts.admin', ['activeMenu' => 'tu-surat', 'breadcrumb' => 'Surat Menyurat'])

@section('title', 'Surat Menyurat')

@section('content')
<div class="container-fluid">
    @include('umum.admin._flash')

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-envelope me-2"></i>Surat Menyurat</h5>
                <span class="badge bg-warning text-dark">{{ $rows->count() }} Draft</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariSurat" class="form-control form-control-sm" placeholder="Cari no. surat / subjek..." style="max-width:220px">
                @if (! $isStaff)
                    <a href="{{ url('/umum/admin/tambah-surat') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Surat</a>
                    <a href="{{ url('/umum/admin/riwayat-surat') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Riwayat</a>
                    <a href="{{ url('/umum/admin/disposisi') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-diagram-3 me-1"></i>Disposisi</a>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelSurat">
                    <thead class="table-light">
                        <tr>
                            <th>No. Surat</th>
                            <th>Tanggal</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Subjek</th>
                            <th>Isi</th>
                            <th>Status</th>
                            <th>Lampiran</th>
                            @if (! $isStaff)<th style="width:12%" class="text-end">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php $teks = mb_strtolower($row->nomor_surat . ' ' . $row->tanggal . ' ' . $row->pengirim . ' ' . $row->penerima . ' ' . $row->subjek . ' ' . $row->isi . ' ' . $row->status); @endphp
                            <tr data-teks="{{ $teks }}">
                                <td class="text-nowrap">{{ $row->nomor_surat }}</td>
                                <td class="text-nowrap">{{ $row->tanggal }}</td>
                                <td>{{ $row->pengirim }}</td>
                                <td>{{ $row->penerima }}</td>
                                <td>{{ $row->subjek }}</td>
                                <td class="text-muted small">{{ \Illuminate\Support\Str::limit($row->isi, 80) }}</td>
                                <td>{!! \App\Services\TataUsahaService::badge($row->status) !!}</td>
                                <td>
                                    @if (! empty($row->file_google_drive))
                                        <a href="{{ $row->file_google_drive }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener" title="Lihat Lampiran"><i class="bi bi-paperclip"></i></a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                @if (! $isStaff)
                                    <td class="text-end text-nowrap">
                                        <a href="{{ url('/umum/admin/edit-surat/' . $row->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/umum/admin/surat/' . $row->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        @if ($rows->isEmpty())
                            <tr><td colspan="{{ ! $isStaff ? 9 : 8 }}" class="text-center text-muted py-4">Tidak ada surat berstatus Draft.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('umum.admin._cari_script', ['inputId' => 'cariSurat', 'tableId' => 'tabelSurat'])
@endsection
