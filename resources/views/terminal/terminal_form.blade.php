@extends('layouts.admin', ['activeMenu' => 'terminal-data', 'breadcrumb' => $mode === 'tambah' ? 'Tambah Terminal' : 'Edit Terminal'])

@section('title', $mode === 'tambah' ? 'Tambah Terminal' : 'Edit Terminal')

@section('content')
@php $isEdit = $mode === 'edit'; @endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-{{ $isEdit ? 'pencil-square' : 'geo-alt' }} me-2"></i>{{ $isEdit ? 'Edit Terminal' : 'Tambah Terminal Baru' }}</h5>
                    <a href="{{ safe_return_url(request('return'), '/terminal/info-terminal') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>{{ $isEdit ? 'Kembali ke Data Terminal' : 'Kembali ke Data Terminal' }}</a>
                </div>
                <div class="card-body">
                    @if(session('flash_error'))
                        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    @endif
                    <form method="post" enctype="multipart/form-data" action="{{ $isEdit ? url('/terminal/edit-terminal') : url('/terminal/tambah-terminal') }}">
                        @csrf
                        @if($isEdit)<input type="hidden" name="id" value="{{ $row->id }}">@endif
                        <input type="hidden" name="return" value="{{ $returnUrl }}">
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Terminal</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" value="{{ $isEdit ? $row->lokasi : '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat{{ $isEdit ? '' : ' Terminal' }}</label>
                            <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $isEdit ? $row->alamat : '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required>{{ $isEdit ? $row->keterangan : '' }}</textarea>
                        </div>
                        <div class="mb-3">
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
                                            $p = public_path('assets/img/terminal/' . basename($fotoVal));
                                            if (is_file($p)) {
                                                $fotoSrc = asset('assets/img/terminal/' . basename($fotoVal));
                                            }
                                        }
                                    }
                                @endphp
                                @if($fotoSrc !== '')
                                    <div class="mt-2"><img src="{{ $fotoSrc }}" class="rounded border admin-thumb" width="90" height="90" onerror="this.style.display='none'"><div class="form-text">Foto saat ini</div></div>
                                @endif
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Terminal' }}</button>
                        <a href="{{ safe_return_url(request('return'), '/terminal/info-terminal') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
