@extends('layouts.admin', ['activeMenu' => 'parkir-data', 'breadcrumb' => 'Edit Petugas Parkir'])

@section('title', 'Edit Petugas Parkir — Parkir')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header"><h5 class="mb-0">Edit Petugas Parkir</h5></div>
            <div class="card-body">
                @if($err !== '')
                    <div class="alert alert-danger alert-dismissible fade show">{{ $err }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @if($foto_url !== '')
                    <div class="mb-3">
                        <label class="form-label">Foto Saat Ini</label><br>
                        <img src="{{ $foto_url }}" alt="" class="img-thumbnail rounded-circle" style="max-height:100px" onerror="this.style.display='none'">
                    </div>
                @endif
                <form method="POST" action="{{ url('/parkir/edit-petugas?id=' . $id) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $id }}">
                    <input type="hidden" name="return" value="{{ $return_url }}">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required value="{{ $nama }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nip" class="form-label">NIP</label>
                            <input type="text" class="form-control" id="nip" name="nip" value="{{ $nip }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ $jabatan }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="jadwal_kerja" class="form-label">Lokasi Tugas (Jadwal Kerja)</label>
                        <select class="form-select" id="jadwal_kerja" name="jadwal_kerja">
                            <option value="">Pilih Lokasi Parkir</option>
                            @foreach($lokasi_list as $lok)
                                <option value="{{ $lok }}" {{ mb_strtoupper($lok, 'UTF-8') === mb_strtoupper($jadwal_kerja, 'UTF-8') ? 'selected' : '' }}>{{ $lok }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="telepon" class="form-label">Telepon</label>
                        <input type="text" class="form-control" id="telepon" name="telepon" value="{{ $telepon }}">
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Baru (opsional)</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                    <a href="{{ safe_return_url(request('return'), '/parkir/info') }}" class="btn btn-outline-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
