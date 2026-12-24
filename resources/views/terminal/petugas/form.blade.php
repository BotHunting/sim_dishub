@extends('layouts.admin', ['activeMenu' => 'terminal-laporan', 'breadcrumb' => $mode === 'tambah' ? 'Tambah Petugas' : 'Edit Petugas'])

@section('title', $mode === 'tambah' ? 'Tambah Petugas' : 'Edit Petugas')

@section('content')
@php $isEdit = $mode === 'edit'; @endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-{{ $isEdit ? 'pencil-square' : 'person-plus' }} me-2"></i>{{ $isEdit ? 'Edit Petugas' : 'Tambah Petugas Terminal' }}</h5>
                    <a href="{{ safe_return_url(request('return'), '/terminal/laporan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>{{ $isEdit ? 'Kembali ke Data Petugas' : 'Kembali ke Data Petugas' }}</a>
                </div>
                <div class="card-body">
                    @if(session('flash_error'))
                        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    @endif
                    <form method="post" enctype="multipart/form-data" action="{{ $isEdit ? url('/terminal/edit-petugas') : url('/terminal/tambah-petugas') }}" id="petugasForm">
                        @csrf
                        @if($isEdit)<input type="hidden" name="id" value="{{ $row->id }}">@endif
                        <input type="hidden" name="return" value="{{ $returnUrl }}">
                        @if(!$isEdit)
                            <input type="hidden" name="nama" id="nama_pegawai" value="">
                            <div class="mb-3">
                                <label for="pegawai" class="form-label">Pilih Pegawai</label>
                                <select class="form-select" id="pegawai" name="pegawai" required>
                                    <option value="">Pilih Pegawai</option>
                                    @foreach($pegawai_list as $pg)
                                        <option value="{{ $pg->id }}" data-nip="{{ $pg->nip }}" data-jabatan="{{ $pg->jabatan }}">{{ $pg->nama }}</option>
                                    @endforeach
                                </select>
                                @if($pegawai_list->isEmpty())<div class="form-text text-danger">Tidak ada data pegawai.</div>@endif
                            </div>
                        @endif
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label">Nama</label>
                                @if($isEdit)
                                    <input type="text" class="form-control" id="nama" name="nama" value="{{ $row->nama }}" required>
                                @else
                                    <input type="text" class="form-control" id="nama" value="" readonly>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="nip" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nip" name="nip" value="{{ $isEdit ? $row->nip : '' }}" {{ $isEdit ? 'required' : 'readonly' }}>
                            </div>
                            <div class="col-md-6">
                                <label for="jabatan" class="form-label">Jabatan</label>
                                <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ $isEdit ? $row->jabatan : '' }}" {{ $isEdit ? 'required' : 'readonly' }}>
                            </div>
                            <div class="col-md-6">
                                <label for="jadwal_kerja" class="form-label">Terminal / Jadwal Kerja</label>
                                <select class="form-select" id="jadwal_kerja" name="jadwal_kerja" required>
                                    @foreach($terminal_list as $lok)
                                        <option value="{{ $lok }}" {{ $isEdit && $lok === $row->jadwal_kerja ? 'selected' : '' }}>{{ $lok }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="text" class="form-control" id="telepon" name="telepon" value="{{ $isEdit ? $row->telepon : '' }}" required>
                            </div>
                            <div class="col-12">
                                <label for="foto" class="form-label">Link Foto (URL) — kosongkan jika tidak diganti</label>
                                <input type="url" class="form-control" id="foto" name="foto" placeholder="https://example.com/foto.jpg" value="{{ old('foto', $row->foto ?? '') }}">
                                <div class="form-text">Kosongkan jika tidak diganti. Wajib URL http:// atau https://.</div>
                                @if($isEdit)
                                    @php
                                        $fotoVal = trim((string) ($row->foto ?? ''));
                                        $fotoSrc = '';
                                        if ($fotoVal !== '') {
                                            if (str_starts_with($fotoVal, 'http://') || str_starts_with($fotoVal, 'https://')) {
                                                $fotoSrc = $fotoVal;
                                            } else {
                                                $p = public_path('assets/img/petugas/' . basename($fotoVal));
                                                if (is_file($p)) {
                                                    $fotoSrc = asset('assets/img/petugas/' . basename($fotoVal));
                                                }
                                            }
                                        }
                                    @endphp
                                    @if($fotoSrc !== '')
                                        <div class="mt-2"><img src="{{ $fotoSrc }}" class="foto-pegawai-sm border" onerror="this.style.display='none'"><div class="form-text">Foto saat ini</div></div>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Petugas' }}</button>
                        <a href="{{ safe_return_url(request('return'), '/terminal/laporan') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@if(!$isEdit)
<script>
document.getElementById('pegawai').addEventListener('change', function () {
    var opt = this.options[this.selectedIndex];
    document.getElementById('nip').value = opt.dataset.nip || '';
    document.getElementById('jabatan').value = opt.dataset.jabatan || '';
    document.getElementById('nama_pegawai').value = opt.textContent.trim();
    // juga isi field nama yang terlihat
    document.getElementById('nama').value = opt.textContent.trim();
});
</script>
@endif
@endsection
