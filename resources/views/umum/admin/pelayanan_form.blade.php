@extends('layouts.admin', ['activeMenu' => 'tu-pelayanan', 'breadcrumb' => 'Edit Layanan'])

@section('title', 'Edit Layanan')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Layanan Pelayanan</h5>
                    <a href="{{ url('/umum/admin/pelayanan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @include('umum.admin._flash')
                    <form method="post" action="{{ url('/umum/admin/edit-layanan/' . $row->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal', \Illuminate\Support\Carbon::parse($row->tanggal)->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pemohon" class="form-label fw-semibold">Nama Pemohon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pemohon" name="pemohon" value="{{ old('pemohon', $row->pemohon) }}" required>
                            </div>
                            <div class="col-12">
                                <label for="nama_layanan" class="form-label fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan', $row->nama_layanan) }}" required>
                            </div>
                            <div class="col-12">
                                <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $row->deskripsi) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    @foreach (['Pending', 'Approved', 'Rejected'] as $s)
                                        <option value="{{ $s }}" {{ old('status', $row->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="file_google_drive" class="form-label fw-semibold">Link Google Drive <span class="text-danger">*</span></label>
                                <input type="url" class="form-control" id="file_google_drive" name="file_google_drive" value="{{ old('file_google_drive', $row->file_google_drive) }}" placeholder="https://drive.google.com/..." required>
                                <div class="form-text">Link dokumen terkait permohonan.</div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                            <a href="{{ url('/umum/admin/pelayanan') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
