@extends('layouts.admin', ['activeMenu' => 'parkir-data', 'breadcrumb' => 'Daftar Lokasi Parkir'])

@section('title', 'Daftar dan Tambah Lokasi — Parkir')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar dan Tambah Lokasi</h1>
        <p class="text-muted mb-0">Kelola nama lokasi parkir resmi {{ $instansi->nama_singkat }}.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ safe_return_url(request('return'), '/parkir/info') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <a href="{{ url('/parkir/tambah-parkir') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Lokasi Lengkap</a>
    </div>
</div>

@if(session('flash_success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('flash_error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header"><h5 class="mb-0">Tambah Lokasi</h5></div>
            <div class="card-body">
                @if(!empty($errors))
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @if(!empty($message))
                    <div class="alert alert-success">{{ $message }}</div>
                @endif
                <form method="POST" action="{{ url('/parkir/daftar-lokasi') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="lokasi" class="form-label">Lokasi:</label>
                        <input type="text" class="form-control" name="lokasi" id="lokasi" value="{{ $lokasi }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Tambah Lokasi</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>No</th><th>Lokasi</th><th>Alamat</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse($daftar as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $row->lokasi }}</td>
                                    <td>{{ $row->alamat }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ url('/parkir/edit-lokasi?id=' . $row->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="{{ url('/parkir/edit-parkir?id=' . $row->id) }}" class="btn btn-sm btn-outline-secondary">Lengkap</a>
                                        <form method="POST" action="{{ url('/parkir/hapus-lokasi/' . $row->id) }}" class="d-inline"
                                              onsubmit="return confirm('Hapus lokasi {{ $row->lokasi }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data lokasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
