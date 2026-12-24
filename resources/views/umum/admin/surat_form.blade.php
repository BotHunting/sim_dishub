@extends('layouts.admin', ['activeMenu' => 'tu-surat', 'breadcrumb' => $item ? 'Edit Surat' : 'Tambah Surat'])

@section('title', $item ? 'Edit Surat' : 'Tambah Surat')

@section('content')
@php $isEdit = $item !== null; @endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi {{ $isEdit ? 'bi-pencil-square' : 'bi-plus-lg' }} me-2"></i>{{ $isEdit ? 'Edit Surat Menyurat' : 'Tambah Surat' }}</h5>
                    <a href="{{ url('/umum/admin/surat-menyurat') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @include('umum.admin._flash')
                    <form method="post" action="{{ $isEdit ? url('/umum/admin/edit-surat/' . $item->id) : url('/umum/admin/tambah-surat') }}">
                        @csrf
                        @if ($isEdit) @method('PUT') @endif
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nomor_surat" class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="{{ old('nomor_surat', $item->nomor_surat ?? '') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal', $item->tanggal ?? date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="pengirim" class="form-label fw-semibold">Pengirim</label>
                                <select class="form-select" id="pengirim" name="pengirim">
                                    <option value="">— Pilih —</option>
                                    @foreach ($seksiOptions as $s)
                                        <option value="{{ $s }}" {{ old('pengirim', $item->pengirim ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if ($isEdit)
                                <div class="col-md-4">
                                    <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" name="status" required>
                                        @foreach (['Draft', 'Sent'] as $s)
                                            <option value="{{ $s }}" {{ old('status', $item->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="col-md-6">
                                <label for="penerima" class="form-label fw-semibold">Ditujukan Ke <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="penerima" name="penerima" value="{{ old('penerima', $item->penerima ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="subjek" class="form-label fw-semibold">Subjek <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="subjek" name="subjek" value="{{ old('subjek', $item->subjek ?? '') }}" required>
                            </div>
                            <div class="col-12">
                                <label for="isi" class="form-label fw-semibold">Isi Surat <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="isi" name="isi" rows="5" required>{{ old('isi', $item->isi ?? '') }}</textarea>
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
                                    <label for="file_google_drive" class="form-label fw-semibold">Link Google Drive (File Surat) <span class="text-danger">*</span></label>
                                    <input type="url" class="form-control" id="file_google_drive" name="file_google_drive" value="{{ old('file_google_drive') }}" placeholder="https://drive.google.com/..." required>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Surat' }}</button>
                            <a href="{{ url('/umum/admin/surat-menyurat') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
