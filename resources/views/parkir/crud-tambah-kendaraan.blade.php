@extends('layouts.admin', ['activeMenu' => 'parkir-data', 'breadcrumb' => 'Input Kendaraan Parkir'])

@section('title', 'Input Kendaraan Parkir — Parkir')

@section('content')
@if(session('flash_success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('flash_error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Input Kendaraan Masuk</h5>
                <a href="{{ url('/parkir/info') }}" class="btn btn-sm btn-outline-secondary">Lihat Data Parkir</a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ url('/parkir/tambah-kendaraan') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nomor_kendaraan" class="form-label">Nomor Kendaraan</label>
                        <input type="text" class="form-control {{ $nomor_err !== '' ? 'is-invalid' : '' }}"
                               id="nomor_kendaraan" name="nomor_kendaraan" autofocus
                               style="text-transform:uppercase" placeholder="Contoh: L1401ZF"
                               value="{{ $nomor_kendaraan }}">
                        <span class="invalid-feedback">{{ $nomor_err }}</span>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                        <select class="form-select {{ $jenis_err !== '' ? 'is-invalid' : '' }}" id="jenis_kendaraan" name="jenis_kendaraan" required>
                            <option value="">Pilih Jenis Kendaraan</option>
                            <option value="Motor" {{ $jenis_kendaraan === 'Motor' ? 'selected' : '' }}>Motor</option>
                            <option value="Mobil" {{ $jenis_kendaraan === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                        </select>
                        <span class="invalid-feedback">{{ $jenis_err }}</span>
                    </div>
                    <div class="mb-3">
                        <label for="lokasi_parkir" class="form-label">Lokasi Parkir</label>
                        <select class="form-select {{ $lokasi_err !== '' ? 'is-invalid' : '' }}" id="lokasi_parkir" name="lokasi_parkir" required>
                            <option value="">Pilih Lokasi Parkir</option>
                            @foreach($daftar_lokasi as $lok)
                                <option value="{{ $lok }}" {{ mb_strtoupper($lok, 'UTF-8') === $last_lokasi ? 'selected' : '' }}>{{ $lok }}</option>
                            @endforeach
                        </select>
                        <span class="invalid-feedback">{{ $lokasi_err }}</span>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1"></i>Catat Kendaraan</button>
                    <a href="{{ url('/parkir/info') }}" class="btn btn-outline-secondary w-100 mt-2">Simpan &amp; Lihat Data Parkir</a>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">5 Riwayat Input Terakhir Hari Ini</h5>
                <span class="badge bg-secondary">{{ $riwayat->count() }} data</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Waktu Masuk</th><th>Nomor Kendaraan</th><th>Jenis</th><th>Lokasi</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $r)
                                <tr>
                                    <td>{{ $r->waktu_masuk }}</td>
                                    <td class="fw-semibold">{{ $r->nomor_kendaraan }}</td>
                                    <td><span class="badge bg-{{ $r->jenis_kendaraan === 'Motor' ? 'info text-dark' : 'primary' }}">{{ $r->jenis_kendaraan }}</span></td>
                                    <td>{{ $r->lokasi_parkir }}</td>
                                    <td><span class="badge bg-success">{{ $r->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada input hari ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
