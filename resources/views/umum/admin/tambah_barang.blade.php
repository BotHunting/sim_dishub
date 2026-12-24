@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Tambah Barang Inventaris</h5>
                    <a href="{{ $returnUrl }}" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @if ($error !== '')<div class="alert alert-danger">{{ $error }}</div>@endif
                    <form method="POST" action="{{ url('/umum/admin/tambah-barang') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="return" value="{{ $returnUrl }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nomor_inventaris" class="form-label fw-semibold">Nomor Inventaris <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_inventaris" name="nomor_inventaris" value="{{ $old['nomor_inventaris'] ?? '' }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nama_barang" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="{{ $old['nama_barang'] ?? '' }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="jumlah" class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="jumlah" name="jumlah" min="0" value="{{ $old['jumlah'] ?? '' }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="kondisi" class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                                <select class="form-select" id="kondisi" name="kondisi" required>
                                    @foreach (['Baik', 'Rusak', 'Rusak Berat'] as $k)
                                        <option value="{{ $k }}" {{ ($old['kondisi'] ?? 'Baik') === $k ? 'selected' : '' }}>{{ $k }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="tahun" class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="tahun" name="tahun" value="{{ $old['tahun'] ?? '' }}" required>
                            </div>
                            <div class="col-12">
                                <label for="foto" class="form-label fw-semibold">Foto Barang <small class="text-muted fw-normal">(opsional, maks gambar jpg/png/gif/webp 5MB)</small></label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Barang</button>
                            <a href="{{ $returnUrl }}" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
