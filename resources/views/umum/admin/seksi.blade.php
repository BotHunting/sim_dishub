@extends('layouts.admin', ['activeMenu' => 'tu-kepegawaian', 'breadcrumb' => 'Daftar Seksi'])

@section('title', 'Daftar Seksi')

@section('content')
<div class="container-fluid">
    @include('umum.admin._flash')

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-diagram-3 me-2"></i>Daftar Seksi</h5>
                <span class="badge bg-primary">{{ $daftarSeksi->count() }} Seksi</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariSeksi" class="form-control form-control-sm" placeholder="Cari seksi / bidang..." style="max-width:220px">
                @if (! $isStaff)
                    <a href="{{ url('/umum/admin/tambah-seksi') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Seksi</a>
                @endif
                <a href="{{ url('/umum/admin/jabatan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Jabatan</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelSeksi">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama Seksi</th>
                            <th>Bidang</th>
                            <th>Jumlah Jabatan</th>
                            @if (! $isStaff)<th style="width:14%" class="text-end">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarSeksi as $i => $seksi)
                            @php $teks = mb_strtolower($seksi->nama_seksi . ' ' . $seksi->bidang); @endphp
                            <tr data-teks="{{ $teks }}">
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $seksi->nama_seksi }}</td>
                                <td>{{ $seksi->bidang }}</td>
                                <td><span class="badge bg-primary rounded-pill">{{ (int) $seksi->jumlah_jabatan }}</span></td>
                                @if (! $isStaff)
                                    <td class="text-end text-nowrap">
                                        <a href="{{ url('/umum/admin/edit-seksi/' . $seksi->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/umum/admin/seksi/' . $seksi->id) }}" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus seksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        @if ($daftarSeksi->isEmpty())
                            <tr><td colspan="{{ ! $isStaff ? 5 : 4 }}" class="text-center text-muted py-4">Tidak ada data seksi.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('umum.admin._cari_script', ['inputId' => 'cariSeksi', 'tableId' => 'tabelSeksi'])
@endsection
