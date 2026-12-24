@extends('layouts.admin', ['activeMenu' => 'tu-kepegawaian', 'breadcrumb' => $item ? 'Edit Bidang' : 'Tambah Bidang'])

@section('title', $item ? 'Edit Bidang' : 'Tambah Bidang')

@section('content')
@php $isEdit = $item !== null; @endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi {{ $isEdit ? 'bi-pencil-square' : 'bi-plus-lg' }} me-2"></i>{{ $isEdit ? 'Edit Bidang' : 'Tambah Bidang' }}</h5>
                    <a href="{{ $returnUrl }}" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @include('umum.admin._flash')
                    <form method="post" action="{{ $isEdit ? url('/umum/admin/edit-bidang/' . $item->id) : url('/umum/admin/tambah-bidang') }}">
                        @csrf
                        @if ($isEdit) @method('PUT') @endif
                        <div class="mb-3">
                            <label for="nama_bidang" class="form-label fw-semibold">Nama Bidang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_bidang" name="nama_bidang" value="{{ old('nama_bidang', $item->nama_bidang ?? '') }}" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
                            <a href="{{ $returnUrl }}" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
