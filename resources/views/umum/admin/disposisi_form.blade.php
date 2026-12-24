@extends('layouts.admin', ['activeMenu' => 'tu-surat', 'breadcrumb' => $item ? 'Edit Disposisi' : 'Tambah Disposisi'])

@section('title', $item ? 'Edit Disposisi' : 'Tambah Disposisi')

@section('content')
@php $isEdit = $item !== null; @endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi {{ $isEdit ? 'bi-pencil-square' : 'bi-plus-lg' }} me-2"></i>{{ $isEdit ? 'Edit Disposisi' : 'Tambah Disposisi' }}</h5>
                    <a href="{{ url('/umum/admin/disposisi') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @include('umum.admin._flash')
                    <form method="post" action="{{ $isEdit ? url('/umum/admin/edit-disposisi/' . $item->id) : url('/umum/admin/tambah-disposisi') }}">
                        @csrf
                        @if ($isEdit) @method('PUT') @endif
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal', $item->tanggal ?? date('Y-m-d')) }}" required>
                            </div>
                            @if ($isEdit)
                                <div class="col-md-6">
                                    <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" name="status">
                                        @foreach (['Pending', 'Approved', 'Rejected'] as $s)
                                            <option value="{{ $s }}" {{ old('status', $item->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="col-md-6">
                                <label for="pengirim" class="form-label fw-semibold">Pengirim @unless ($isEdit)<span class="text-danger">*</span>@endunless</label>
                                <select class="form-select" id="pengirim" name="pengirim" {{ $isEdit ? '' : 'required' }}>
                                    <option value="">— Pilih —</option>
                                    @foreach ($seksiOptions as $s)
                                        <option value="{{ $s }}" {{ old('pengirim', $item->pengirim ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="penerima" class="form-label fw-semibold">{{ $isEdit ? 'Ditujukan Ke' : 'Ditujukan ke' }} @unless ($isEdit)<span class="text-danger">*</span>@endunless</label>
                                <select class="form-select" id="penerima" name="penerima" {{ $isEdit ? '' : 'required' }}>
                                    <option value="">— Pilih —</option>
                                    @foreach ($seksiOptions as $s)
                                        <option value="{{ $s }}" {{ old('penerima', $item->penerima ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="judul" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $item->judul ?? '') }}" required>
                            </div>
                            <div class="col-12">
                                <label for="isi" class="form-label fw-semibold">{{ $isEdit ? 'Isi Disposisi' : 'Isi' }} <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="isi" name="isi" rows="{{ $isEdit ? 5 : 4 }}" required>{{ old('isi', $item->isi ?? '') }}</textarea>
                            </div>
                            <div class="col-12">
                                @if ($isEdit)
                                    <label class="form-label fw-semibold">File / Link Sebelumnya</label>
                                    @if (! empty($item->file_google_drive))
                                        <div><a href="{{ $item->file_google_drive }}" class="btn btn-sm btn-outline-info" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat File</a></div>
                                    @else
                                        <span class="text-muted small">Tidak ada file sebelumnya.</span>
                                    @endif
                                    <div class="form-text mt-2">Link Google Drive baru (opsional — kosongkan bila tidak ingin mengubah).</div>
                                    <input type="url" class="form-control" name="file_google_drive" value="{{ old('file_google_drive', $item->file_google_drive) }}" placeholder="https://drive.google.com/...">
                                @else
                                    <label for="file_google_drive" class="form-label fw-semibold">Link Google Drive <span class="text-danger">*</span></label>
                                    <input type="url" class="form-control" id="file_google_drive" name="file_google_drive" value="{{ old('file_google_drive') }}" placeholder="https://drive.google.com/..." required>
                                    <div class="form-text">Pastikan file sudah diupload ke Google Drive.</div>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Disposisi' }}</button>
                            <a href="{{ url('/umum/admin/disposisi') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
