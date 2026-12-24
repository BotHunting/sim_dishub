@extends('layouts.admin')

@section('title', 'Edit ' . $cfg['judul'])
@section('breadcrumb', 'Edit ' . $cfg['judul'])

@section('content')
@php
    $isPelayanan = $cfg['jenis'] === 'pelayanan';
    $isKantor    = $cfg['jenis'] === 'kantor';
    $isTestimoni = !$isPelayanan && !$isKantor;
    $fotoDir     = $cfg['upload']['foto'];
    $gambarDir   = $cfg['upload']['gambar'] ?? null;
    $kembali     = route('pengaturan.layanan.index', $slug);
@endphp
<div class="container-fluid">
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit {{ $cfg['judul'] }}</h5>
                    <a href="{{ $kembali }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <form action="{{ route('pengaturan.layanan.update', [$slug, $row->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="card-body">
                        <div class="row g-3">
                            @if ($isPelayanan)
                                <div class="col-md-6">
                                    <label for="sebutan" class="form-label fw-semibold">Sebutan</label>
                                    <input type="text" class="form-control" id="sebutan" name="sebutan" value="{{ old('sebutan', $row->sebutan) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                                    <input type="number" class="form-control" id="harga" name="harga" min="0" value="{{ old('harga', $row->harga) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="nama" class="form-label fw-semibold">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $row->nama) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="pejabat" class="form-label fw-semibold">Pejabat</label>
                                    <input type="text" class="form-control" id="pejabat" name="pejabat" value="{{ old('pejabat', $row->pejabat) }}" required>
                                </div>
                                <div class="col-12">
                                    <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                                    <textarea id="keterangan" class="form-control" name="keterangan" rows="4" required>{{ old('keterangan', $row->keterangan) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="foto" class="form-label fw-semibold">Foto</label>
                                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                    <div class="form-text">Kosongkan bila tidak ingin mengganti foto lama.</div>
                                    @if ($row->foto)
                                        <div class="mt-2">
                                            <img src="{{ asset('assets/img/' . $fotoDir . '/' . $row->foto) }}" class="img-thumbnail" alt="Foto saat ini" style="max-height:110px;object-fit:cover">
                                            <div class="text-muted small">{{ $row->foto }}</div>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="gambar" class="form-label fw-semibold">Gambar</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                    <div class="form-text">Kosongkan bila tidak ingin mengganti gambar lama.</div>
                                    @if ($row->gambar)
                                        <div class="mt-2">
                                            <img src="{{ asset('assets/img/' . $gambarDir . '/' . $row->gambar) }}" class="img-thumbnail" alt="Gambar saat ini" style="max-height:110px;object-fit:cover">
                                            <div class="text-muted small">{{ $row->gambar }}</div>
                                        </div>
                                    @endif
                                </div>
                            @elseif ($isKantor)
                                <div class="col-md-6">
                                    <label for="nama" class="form-label fw-semibold">Nama Layanan</label>
                                    <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $row->nama) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="jadwal" class="form-label fw-semibold">Jadwal</label>
                                    <input type="text" class="form-control" id="jadwal" name="jadwal" value="{{ old('jadwal', $row->jadwal) }}" required>
                                </div>
                                <div class="col-12">
                                    <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                                    <textarea id="keterangan" class="form-control" name="keterangan" rows="4" required>{{ old('keterangan', $row->keterangan) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="foto" class="form-label fw-semibold">Foto</label>
                                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                    <div class="form-text">Kosongkan bila tidak ingin mengganti foto lama.</div>
                                    @if ($row->foto)
                                        <div class="mt-2">
                                            <img src="{{ asset('assets/img/' . $fotoDir . '/' . $row->foto) }}" class="img-thumbnail" alt="Foto saat ini" style="max-height:110px;object-fit:cover">
                                            <div class="text-muted small">{{ $row->foto }}</div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="col-md-6">
                                    <label for="nama" class="form-label fw-semibold">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $row->nama) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="jabatan" class="form-label fw-semibold">Jabatan</label>
                                    <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ old('jabatan', $row->jabatan) }}" required>
                                </div>
                                <div class="col-12">
                                    <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                                    <textarea id="keterangan" class="form-control" name="keterangan" rows="4" required>{{ old('keterangan', $row->keterangan) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="foto" class="form-label fw-semibold">Foto</label>
                                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                    <div class="form-text">Kosongkan bila tidak ingin mengganti foto lama.</div>
                                    @if ($row->foto)
                                        <div class="mt-2">
                                            <img src="{{ asset('assets/img/' . $fotoDir . '/' . $row->foto) }}" class="img-thumbnail" alt="Foto saat ini" style="max-height:110px;object-fit:cover">
                                            <div class="text-muted small">{{ $row->foto }}</div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="{{ $kembali }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg me-1"></i>Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
