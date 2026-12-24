@extends('layouts.admin', ['activeMenu' => 'tu-kepegawaian', 'breadcrumb' => $item ? 'Edit Jabatan' : 'Tambah Jabatan'])

@section('title', $item ? 'Edit Jabatan' : 'Tambah Jabatan')

@section('content')
@php $isEdit = $item !== null; @endphp
<div class="container-fluid">
    @include('umum.admin._flash')
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi {{ $isEdit ? 'bi-pencil-square' : 'bi-plus-lg' }} me-2"></i>{{ $isEdit ? 'Edit Jabatan' : 'Tambah Jabatan' }}</h5>
                    <a href="{{ $returnUrl }}" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ $isEdit ? url('/umum/admin/edit-jabatan/' . $item->id) : url('/umum/admin/tambah-jabatan') }}">
                        @csrf
                        @if ($isEdit) @method('PUT') @endif
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="bidang" class="form-label fw-semibold">Bidang <span class="text-danger">*</span></label>
                                <select class="form-select" id="bidang" name="bidang" required>
                                    <option value="">— Pilih Bidang —</option>
                                    @foreach ($bidangOptions as $b)
                                        <option value="{{ $b }}" {{ old('bidang', $item->bidang ?? '') === $b ? 'selected' : '' }}>{{ $b }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="seksi" class="form-label fw-semibold">Seksi <span class="text-danger">*</span></label>
                                <select class="form-select" id="seksi" name="seksi" required>
                                    <option value="">— Pilih Seksi —</option>
                                    @foreach ($seksiOptions as $s)
                                        <option value="{{ $s }}" {{ old('seksi', $item->seksi ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label for="nama_jabatan" class="form-label fw-semibold">Nama Jabatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_jabatan" name="nama_jabatan" value="{{ old('nama_jabatan', $item->nama_jabatan ?? '') }}" required>
                            </div>
                            @unless ($isEdit)
                                <div class="col-md-4">
                                    <label for="link_google_drive" class="form-label fw-semibold">Link Google Drive (ANJAB) <span class="text-danger">*</span></label>
                                    <input type="url" class="form-control" id="link_google_drive" name="link_google_drive" value="{{ old('link_google_drive') }}" placeholder="https://drive.google.com/..." required>
                                </div>
                            @endunless
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" name="simpan_perubahan" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
                            <a href="{{ $returnUrl }}" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

            @if ($isEdit)
                <div class="card border-0 shadow-sm">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>ANJAB / Link Google Drive</h6>
                    </div>
                    <div class="card-body">
                        @if (! empty($item->anjab))
                            @php
                                $anjabHref = str_starts_with($item->anjab, 'http')
                                    ? $item->anjab
                                    : url('/umum/admin/view-file?file=' . urlencode(basename($item->anjab)));
                            @endphp
                            <p class="mb-2">File saat ini: <a href="{{ $anjabHref }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat ANJAB</a></p>
                        @endif
                        <form method="post" action="{{ url('/umum/admin/edit-jabatan/' . $item->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="link_google_drive" class="form-label fw-semibold">Link Google Drive / File ANJAB</label>
                                <input type="text" class="form-control" id="link_google_drive" name="link_google_drive" value="{{ old('link_google_drive', $item->anjab) }}">
                            </div>
                            <button type="submit" name="simpan_link" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan Link</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
