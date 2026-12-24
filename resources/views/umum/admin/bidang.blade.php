@extends('layouts.admin', ['activeMenu' => 'tu-kepegawaian', 'breadcrumb' => 'Daftar Bidang'])

@section('title', 'Daftar Bidang')

@section('content')
<div class="container-fluid">
    @include('umum.admin._flash')

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-buildings me-2"></i>Daftar Bidang</h5>
                <span class="badge bg-primary">{{ count($daftar) }} Bidang</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariBidang" class="form-control form-control-sm" placeholder="Cari bidang..." style="max-width:220px">
                @if (! $isStaff)
                    <a href="{{ url('/umum/admin/tambah-bidang') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Bidang</a>
                @endif
                <a href="{{ url('/umum/admin/jabatan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Jabatan</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelBidang">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama Bidang</th>
                            <th>Jumlah Jabatan</th>
                            @if (! $isStaff)<th style="width:14%" class="text-end">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftar as $i => $b)
                            <tr data-teks="{{ mb_strtolower($b['nama']) }}">
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $b['nama'] }}</td>
                                <td><span class="badge bg-primary rounded-pill">{{ $b['jumlah'] }}</span></td>
                                @if (! $isStaff)
                                    <td class="text-end text-nowrap">
                                        <a href="{{ url('/umum/admin/edit-bidang/' . $b['id']) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/umum/admin/bidang/' . $b['id']) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus bidang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        @if (empty($daftar))
                            <tr><td colspan="{{ ! $isStaff ? 4 : 3 }}" class="text-center text-muted py-4">Tidak ada data bidang.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('umum.admin._cari_script', ['inputId' => 'cariBidang', 'tableId' => 'tabelBidang'])
@endsection
