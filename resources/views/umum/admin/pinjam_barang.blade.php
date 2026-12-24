@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            @if (session('flash_success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if (session('flash_error'))
                <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-box-arrow-in-right me-2"></i>Pinjam Barang Inventaris</h5>
                    <a href="{{ $returnUrl }}" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ url('/umum/admin/pinjam-barang') }}">
                        @csrf
                        <input type="hidden" name="return" value="{{ $returnUrl }}">
                        <div class="mb-3">
                            <label for="id_barang" class="form-label fw-semibold">Pilih Barang <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_barang" name="id_barang" required>
                                <option value="" selected disabled>-- Pilih Barang --</option>
                                @foreach ($barangList as $b)
                                    <option value="{{ (int) $b->id }}" {{ $prefill === (int) $b->id ? 'selected' : '' }}>
                                        {{ $b->nama_barang }} ({{ $b->nomor_inventaris }})
                                    </option>
                                @endforeach
                                @if ($barangList->isEmpty())<option disabled>Tidak ada barang tersedia</option>@endif
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="id_pegawai" class="form-label fw-semibold">Pilih Pegawai <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_pegawai" name="id_pegawai" required>
                                <option value="" selected disabled>-- Pilih Pegawai --</option>
                                @foreach ($pegawaiList as $p)
                                    <option value="{{ (int) $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                                @if ($pegawaiList->isEmpty())<option disabled>Tidak ada pegawai tersedia</option>@endif
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Peminjaman</button>
                            <a href="{{ $returnUrl }}" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
