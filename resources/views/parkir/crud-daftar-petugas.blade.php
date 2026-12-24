@extends('layouts.admin', ['activeMenu' => 'parkir-data', 'breadcrumb' => 'Daftar Petugas Parkir'])

@section('title', 'Daftar dan Tambah Petugas — Parkir')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar dan Tambah Petugas Baru</h1>
        <p class="text-muted mb-0">Kelola data petugas retribusi parkir.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ safe_return_url(request('return'), '/parkir/info') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <a href="{{ url('/parkir/tambah-petugas') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah dari Pegawai</a>
    </div>
</div>

@if(!empty($success))
    <div class="alert alert-success alert-dismissible fade show">{{ $success }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(!empty($errors))
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header"><h5 class="mb-0">Tambah Petugas</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ url('/parkir/daftar-petugas') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Nama Petugas</label>
                        <input type="text" class="form-control" name="nama" value="{{ $form['nama'] }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jabatan Petugas</label>
                        <input type="text" class="form-control" name="jabatan" value="{{ $form['jabatan'] }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">NIP Petugas</label>
                        <input type="text" class="form-control" name="nip" value="{{ $form['nip'] }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jadwal Kerja Petugas</label>
                        <select class="form-select" name="jadwal_kerja" required>
                            <option value="" disabled {{ $form['jadwal_kerja'] === '' ? 'selected' : '' }}>Pilih Jadwal Kerja</option>
                            @foreach($lokasi_list as $lok)
                                <option value="{{ $lok }}" {{ $form['jadwal_kerja'] === $lok ? 'selected' : '' }}>{{ $lok }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telepon Petugas</label>
                        <input type="text" class="form-control" name="telepon" value="{{ $form['telepon'] }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Tambah Petugas</button>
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
                            <tr>
                                <th>No.</th><th>Nama</th><th>NIP</th><th>Jabatan</th>
                                <th>Jadwal Kerja</th><th>Telepon</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($petugas as $i => $p)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $p->nama }}</td>
                                    <td>{{ $p->nip }}</td>
                                    <td>{{ $p->jabatan }}</td>
                                    <td>{{ $p->jadwal_kerja }}</td>
                                    <td>{{ $p->telepon }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ url('/parkir/edit-petugas?id=' . $p->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form method="POST" action="{{ url('/parkir/hapus-petugas/' . $p->id) }}" class="d-inline"
                                              onsubmit="return confirm('Hapus petugas {{ $p->nama }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data petugas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
