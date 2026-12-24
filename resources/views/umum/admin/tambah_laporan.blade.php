@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Tambah Laporan</h5>
                    <a href="{{ url('/umum/admin/laporan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @if ($error !== '')<div class="alert alert-danger">{{ $error }}</div>@endif
                    <form method="post" action="{{ url('/umum/admin/tambah-laporan') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nomor_surat" class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="{{ $old['nomor_surat'] ?? '' }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $old['tanggal'] ?? '' }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="jenis_laporan" class="form-label fw-semibold">Jenis Laporan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis_laporan" name="jenis_laporan" required>
                                    <option value="">— Pilih —</option>
                                    @foreach (['Harian','Mingguan','Bulanan','Tahunan'] as $j)
                                        <option value="{{ $j }}" {{ ($old['jenis_laporan'] ?? '') === $j ? 'selected' : '' }}>{{ $j }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="isi" class="form-label fw-semibold">Isi Laporan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="isi" name="isi" rows="5" required>{{ $old['isi'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">— Pilih —</option>
                                    @foreach (['Pending','Approved','Rejected'] as $s)
                                        <option value="{{ $s }}" {{ ($old['status'] ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label for="file_google_drive" class="form-label fw-semibold">Link Google Drive <span class="text-danger">*</span></label>
                                <input type="url" class="form-control" id="file_google_drive" name="file_google_drive" value="{{ $old['file_google_drive'] ?? '' }}" placeholder="https://drive.google.com/..." required>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Laporan</button>
                            <a href="{{ url('/umum/admin/laporan') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
