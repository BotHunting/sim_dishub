@extends('layouts.admin')

@section('title', $cfg['judul'])
@section('breadcrumb', $cfg['judul'])

@section('content')
@php
    $isPelayanan = $cfg['jenis'] === 'pelayanan';
    $isKantor    = $cfg['jenis'] === 'kantor';
    $isTestimoni = !$isPelayanan && !$isKantor;
    $fotoDir     = $cfg['upload']['foto'];
    $gambarDir   = $cfg['upload']['gambar'] ?? null;
    $colspan     = $isPelayanan ? 5 : 4;
@endphp
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi {{ $cfg['icon'] }} me-2"></i>{{ $cfg['judul'] }}</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pengaturan.layanan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Pengaturan</a>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDaftar" type="button"><i class="bi bi-list-ul me-1"></i>Daftar {{ $isTestimoni ? 'Testimoni' : 'Layanan' }} <span class="badge bg-secondary">{{ $items->count() }}</span></button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabTambah" type="button"><i class="bi bi-plus-lg me-1"></i>Tambah {{ $isTestimoni ? 'Testimoni' : 'Layanan' }}</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tabDaftar">
                            @if ($items->isEmpty())
                                <p class="text-muted text-center py-4">{{ $cfg['kosong'] }}</p>
                            @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        @if ($isPelayanan)
                                            <tr><th style="width:5%">No</th><th>Layanan</th><th>Harga</th><th>Keterangan</th><th style="width:16%" class="text-end">Aksi</th></tr>
                                        @elseif ($isKantor)
                                            <tr><th style="width:5%">No</th><th>Nama Layanan</th><th>Jadwal</th><th>Keterangan</th><th style="width:16%" class="text-end">Aksi</th></tr>
                                        @else
                                            <tr><th style="width:5%">No</th><th>Nama &amp; Jabatan</th><th>Keterangan</th><th style="width:16%" class="text-end">Aksi</th></tr>
                                        @endif
                                    </thead>
                                    <tbody>
                                    @foreach ($items as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            @if ($isPelayanan)
                                                <td>
                                                    <div class="fw-semibold">{{ $row->nama }}</div>
                                                    <div class="text-muted small">{{ $row->sebutan }} · {{ $row->pejabat }}</div>
                                                </td>
                                                <td>Rp {{ number_format((float) $row->harga, 0, ',', '.') }}</td>
                                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($row->keterangan, 100) }}</td>
                                            @elseif ($isKantor)
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        @if ($row->foto)
                                                            <img src="{{ asset('assets/img/' . $fotoDir . '/' . $row->foto) }}" class="rounded" style="width:44px;height:44px;object-fit:cover" alt="">
                                                        @endif
                                                        <span class="fw-semibold">{{ $row->nama }}</span>
                                                    </div>
                                                </td>
                                                <td><span class="badge bg-info text-dark">{{ $row->jadwal }}</span></td>
                                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($row->keterangan, 100) }}</td>
                                            @else
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        @if ($row->foto)
                                                            <img src="{{ asset('assets/img/' . $fotoDir . '/' . $row->foto) }}" class="rounded" style="width:38px;height:38px;object-fit:cover" alt="">
                                                        @endif
                                                        <div><div class="fw-semibold">{{ $row->nama }}</div><div class="text-muted small">{{ $row->jabatan }}</div></div>
                                                    </div>
                                                </td>
                                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($row->keterangan, 120) }}</td>
                                            @endif
                                            <td class="text-end text-nowrap">
                                                <a href="{{ route('pengaturan.layanan.edit', [$slug, $row->id]) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                @php $msgHapus = 'Yakin ingin menghapus ' . ($isTestimoni ? 'testimoni' : 'layanan') . ' ' . $row->nama . '?'; @endphp
                                                <form action="{{ route('pengaturan.layanan.destroy', [$slug, $row->id]) }}" method="POST" class="d-inline" onsubmit="return confirm({!! \Illuminate\Support\Js::from($msgHapus) !!})">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @endif
                        </div>
                        <div class="tab-pane fade" id="tabTambah">
                            <form action="{{ route('pengaturan.layanan.store', $slug) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                                @csrf
                                @if ($isPelayanan)
                                    <div class="col-md-6"><label class="form-label">Sebutan</label><input type="text" class="form-control" name="sebutan" value="{{ old('sebutan') }}" required></div>
                                    <div class="col-md-6"><label class="form-label">Harga (Rp)</label><input type="number" class="form-control" name="harga" min="0" value="{{ old('harga') }}" required></div>
                                    <div class="col-md-6"><label class="form-label">Nama</label><input type="text" class="form-control" name="nama" value="{{ old('nama') }}" required></div>
                                    <div class="col-md-6"><label class="form-label">Pejabat</label><input type="text" class="form-control" name="pejabat" value="{{ old('pejabat') }}" required></div>
                                    <div class="col-12"><label class="form-label">Keterangan</label><textarea class="form-control" name="keterangan" rows="3" required>{{ old('keterangan') }}</textarea></div>
                                    <div class="col-md-6"><label class="form-label">Foto</label><input type="file" class="form-control" name="foto" accept="image/*" required></div>
                                    <div class="col-md-6"><label class="form-label">Gambar</label><input type="file" class="form-control" name="gambar" accept="image/*" required></div>
                                @elseif ($isKantor)
                                    <div class="col-md-6"><label class="form-label">Nama Layanan</label><input type="text" class="form-control" name="nama" value="{{ old('nama') }}" required></div>
                                    <div class="col-md-6"><label class="form-label">Jadwal</label><input type="text" class="form-control" name="jadwal" placeholder="cth: Senin–Jumat, 08.00–16.00 WIT" value="{{ old('jadwal') }}" required></div>
                                    <div class="col-12"><label class="form-label">Keterangan</label><textarea class="form-control" name="keterangan" rows="3" required>{{ old('keterangan') }}</textarea></div>
                                    <div class="col-md-6"><label class="form-label">Foto</label><input type="file" class="form-control" name="foto" accept="image/*" required></div>
                                @else
                                    <div class="col-md-6"><label class="form-label">Nama</label><input type="text" class="form-control" name="nama" value="{{ old('nama') }}" required></div>
                                    <div class="col-md-6"><label class="form-label">Jabatan</label><input type="text" class="form-control" name="jabatan" value="{{ old('jabatan') }}" required></div>
                                    <div class="col-12"><label class="form-label">Keterangan</label><textarea class="form-control" name="keterangan" rows="4" required>{{ old('keterangan') }}</textarea></div>
                                    <div class="col-md-6"><label class="form-label">Foto</label><input type="file" class="form-control" name="foto" accept="image/*" required></div>
                                @endif
                                <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $isTestimoni ? 'Simpan Testimoni' : 'Simpan Layanan' }}</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
