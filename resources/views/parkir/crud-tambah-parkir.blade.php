@extends('layouts.admin', ['activeMenu' => 'parkir-data', 'breadcrumb' => 'Tambah Lokasi Parkir'])

@section('title', 'Tambah Lokasi Parkir — Parkir')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header"><h5 class="mb-0">Tambah Lokasi Parkir</h5></div>
            <div class="card-body">
                @if($err !== '')
                    <div class="alert alert-danger alert-dismissible fade show">{{ $err }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                <form method="POST" action="{{ url('/parkir/tambah-parkir') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="return" value="{{ $return_url }}">
                    <div class="mb-3">
                        <label for="lokasi" class="form-label">Lokasi Parkir</label>
                        <input type="text" class="form-control" id="lokasi" name="lokasi" required
                               style="text-transform:uppercase" placeholder="Contoh: PELABUHAN {{ strtoupper($instansi->nama_daerah) }}" value="{{ $lokasi }}">
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" required value="{{ $alamat }}">
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ $keterangan }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Lokasi</button>
                    <a href="{{ safe_return_url(request('return'), '/parkir/info') }}" class="btn btn-outline-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
