@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Pegawai PKB' : 'Edit Pegawai PKB')
@section('breadcrumb', $mode === 'create' ? 'Tambah Pegawai PKB' : 'Edit Pegawai PKB')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-{{ $mode === 'create' ? 'person-plus' : 'pencil-square' }} me-2"></i>{{ $mode === 'create' ? 'Tambah Pegawai Baru' : 'Edit Pegawai' }}</h5>
                    <a href="{{ url('/pkb/pegawai') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Data Pegawai</a>
                </div>
                <div class="card-body">
                    <form action="{{ url('/pkb/proses') }}?aksi={{ $mode === 'create' ? 'simpan' : 'update' }}" method="POST" enctype="multipart/form-data">@csrf
                        @if($mode === 'edit')
                            <input type="hidden" name="id" value="{{ (int) $pegawai->id }}">
                        @endif
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Pegawai</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="{{ $mode === 'edit' ? $pegawai->nama : '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan / Tugas</label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ $mode === 'edit' ? $pegawai->jabatan : '' }}" placeholder="mis. Kepala UPT, Penguji Kendaraan, Administrasi" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi / Keterangan</label>
                            <textarea id="deskripsi" class="form-control" name="deskripsi" rows="3" required>{{ $mode === 'edit' ? $pegawai->deskripsi : '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Pegawai @if($mode === 'edit')<small class="text-muted">(kosongkan jika tidak diganti)</small>@endif</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" {{ $mode === 'create' ? 'required' : '' }}>
                            @if($mode === 'create')
                                <div class="form-text">Format JPG/PNG/GIF, maks 2MB.</div>
                            @endif
                            @if($mode === 'edit' && !empty($ada_foto))
                                <div class="mt-2">
                                    <img src="{{ asset($foto_path) }}" alt="Foto saat ini" class="rounded border" width="90" height="90" style="object-fit:cover">
                                    <div class="form-text">Foto saat ini</div>
                                </div>
                            @endif
                        </div>
                        <hr>
                        <h6 class="text-muted">Media Sosial (opsional)</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="twitter" class="form-label">Twitter (URL)</label>
                                <input type="url" class="form-control" id="twitter" name="twitter" value="{{ $mode === 'edit' ? $pegawai->twitter : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="facebook" class="form-label">Facebook (URL)</label>
                                <input type="url" class="form-control" id="facebook" name="facebook" value="{{ $mode === 'edit' ? $pegawai->facebook : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="instagram" class="form-label">Instagram (URL)</label>
                                <input type="url" class="form-control" id="instagram" name="instagram" value="{{ $mode === 'edit' ? $pegawai->instagram : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="linkedin" class="form-label">LinkedIn (URL)</label>
                                <input type="url" class="form-control" id="linkedin" name="linkedin" value="{{ $mode === 'edit' ? $pegawai->linkedin : '' }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $mode === 'create' ? 'Simpan Pegawai' : 'Simpan Perubahan' }}</button>
                        <a href="{{ url('/pkb/pegawai') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
