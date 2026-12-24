@extends('layouts.admin', ['activeMenu' => 'tu-spt', 'breadcrumb' => 'SPT / Pengawasan'])

@section('title', 'SPT / Pengawasan')

@section('content')
<div class="container-fluid">
    @include('umum.admin._flash')

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-clipboard2-check me-2"></i>Surat Perintah Tugas</h5>
                <span class="badge bg-warning text-dark">{{ $rows->count() }} Perlu Tindakan</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariSpt" class="form-control form-control-sm" placeholder="Cari nomor / jenis..." style="max-width:220px">
                @if (! $isStaff)
                    <a href="{{ url('/umum/admin/tambah-pengawasan') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah SPT</a>
                    <a href="{{ url('/umum/admin/riwayat-spt') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Riwayat</a>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelSpt">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nomor Surat</th>
                            <th>Jenis SPT</th>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Lampiran</th>
                            @if (! $isStaff)<th style="width:12%" class="text-end">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $i => $row)
                            @php $teks = mb_strtolower($row->nomor_surat . ' ' . $row->jenis_pengawasan . ' ' . $row->tanggal . ' ' . $row->deskripsi . ' ' . $row->status); @endphp
                            <tr data-teks="{{ $teks }}">
                                <td>{{ $i + 1 }}</td>
                                <td class="text-nowrap">{{ $row->nomor_surat }}</td>
                                <td>{{ $row->jenis_pengawasan }}</td>
                                <td class="text-nowrap">{{ $row->tanggal }}</td>
                                <td class="text-muted small">{{ \Illuminate\Support\Str::limit($row->deskripsi, 80) }}</td>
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
                                        <a href="{{ url('/umum/admin/edit-pengawasan/' . $row->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/umum/admin/pengawasan/' . $row->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        @if ($rows->isEmpty())
                            <tr><td colspan="{{ ! $isStaff ? 8 : 7 }}" class="text-center text-muted py-4">Tidak ada SPT berstatus Pending/Rejected.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('umum.admin._cari_script', ['inputId' => 'cariSpt', 'tableId' => 'tabelSpt'])
@endsection
