@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Laporan</h5>
                    <a href="{{ url('/umum/admin/laporan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @if ($error !== '')<div class="alert alert-danger">{{ $error }}</div>@endif
                    <form method="post" action="{{ url('/umum/admin/edit-laporan') }}?id={{ (int) $row->id }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ (int) $row->id }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $row->tanggal }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="jenis_laporan" class="form-label fw-semibold">Jenis Laporan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis_laporan" name="jenis_laporan">
                                    @foreach (['Harian', 'Mingguan', 'Bulanan', 'Tahunan'] as $j)
                                        <option value="{{ $j }}" {{ $row->jenis_laporan === $j ? 'selected' : '' }}>{{ $j }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nomor_surat" value="{{ $row->nomor_surat }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select" name="status">
                                    @foreach (['Pending', 'Approved', 'Rejected'] as $s)
                                        <option value="{{ $s }}" {{ $row->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="isi" class="form-label fw-semibold">Isi Laporan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="isi" name="isi" rows="4" required>{{ $row->isi }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">File / Link Sebelumnya</label>
                                @if (! empty($row->file_google_drive))
                                    <div><a href="{{ $row->file_google_drive }}" class="btn btn-sm btn-outline-info" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat File</a></div>
                                @else
                                    <span class="text-muted small">Tidak ada file sebelumnya.</span>
                                @endif
                                <div class="form-text mt-2">Link Google Drive baru (opsional — kosongkan bila tidak ingin mengubah).</div>
                                <input type="url" class="form-control" name="file_google_drive" value="{{ $row->file_google_drive }}" placeholder="https://drive.google.com/...">
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                            <a href="{{ url('/umum/admin/laporan') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
