@extends('layouts.admin', ['activeMenu' => 'tu-kepegawaian', 'breadcrumb' => $item ? 'Edit Pegawai' : 'Tambah Pegawai'])

@section('title', $item ? 'Edit Pegawai' : 'Tambah Pegawai')

@section('content')
@php $isEdit = $item !== null; @endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi {{ $isEdit ? 'bi-pencil-square' : 'bi-person-plus' }} me-2"></i>{{ $isEdit ? 'Edit Pegawai' : 'Tambah Pegawai' }}</h5>
                    <a href="{{ $returnUrl }}" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @include('umum.admin._flash')
                    <form method="post" action="{{ $isEdit ? url('/umum/admin/edit-pegawai/' . $item->id) : url('/umum/admin/tambah-pegawai') }}">
                        @csrf
                        @if ($isEdit) @method('PUT') @endif
                        <input type="hidden" name="return" value="{{ $returnUrl }}">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="nama" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $item->nama ?? '') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="pangkat" class="form-label fw-semibold">Pangkat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pangkat" name="pangkat" value="{{ old('pangkat', $item->pangkat ?? '') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="nip" class="form-label fw-semibold">NIP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip', $item->nip ?? '') }}" maxlength="30" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                            </div>
                            <div class="col-md-8">
                                <label for="jabatan" class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jabatan" name="jabatan" required>
                                    <option value="">— Pilih Jabatan —</option>
                                    @foreach ($jabatanOptions as $j)
                                        <option value="{{ $j }}" {{ old('jabatan', $item->jabatan ?? '') === $j ? 'selected' : '' }}>{{ $j }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Seksi &amp; Bidang terisi otomatis, tetap dapat diubah.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="seksi" class="form-label fw-semibold">Seksi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="seksi" name="seksi" value="{{ old('seksi', $item->seksi ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="bidang" class="form-label fw-semibold">Bidang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="bidang" name="bidang" value="{{ old('bidang', $item->bidang ?? '') }}" required>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pegawai' }}</button>
                            <a href="{{ $returnUrl }}" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.getElementById('jabatan').addEventListener('change', function () {
    var jabatan = encodeURIComponent(this.value);
    fetch('{{ url('/umum/admin/get-bidang') }}?jabatan=' + jabatan).then(function (r) { return r.json(); }).then(function (d) {
        document.getElementById('bidang').value = (d.bidang || '').trim();
    });
    fetch('{{ url('/umum/admin/get-seksi') }}?jabatan=' + jabatan).then(function (r) { return r.json(); }).then(function (d) {
        document.getElementById('seksi').value = (d.seksi || '').trim();
    });
});
</script>
@endpush
@endsection
