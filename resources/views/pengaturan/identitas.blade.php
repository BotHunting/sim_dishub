@extends('layouts.admin')

@section('title', 'Identitas Website & Instansi')
@section('breadcrumb', 'Identitas Website')

@section('content')
@if (session('flash_success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="POST" action="{{ route('pengaturan.identitas.update') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">

        {{-- Kartu 1: Identitas Daerah & Dinas --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header"><h5 class="mb-0"><i class="bi bi-building me-2"></i>Identitas Daerah &amp; Dinas</h5></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Singkat Navbar</label>
                        <input type="text" name="nama_singkat" class="form-control text-uppercase" maxlength="100" value="{{ old('nama_singkat', $instansi->nama_singkat) }}" placeholder="Contoh: DISHUB FAKFAK" required>
                        <div class="form-text">Tampil di navbar &amp; footer situs.</div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Dinas</label>
                            <input type="text" name="nama_dinas" class="form-control" maxlength="150" value="{{ old('nama_dinas', $instansi->nama_dinas) }}" placeholder="Contoh: Dinas Perhubungan" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Pemda</label>
                            <input type="text" name="nama_pemda" class="form-control" maxlength="150" value="{{ old('nama_pemda', $instansi->nama_pemda) }}" placeholder="Contoh: Pemerintah Kabupaten Fakfak">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Nama Daerah</label>
                        <input type="text" name="nama_daerah" class="form-control" maxlength="100" value="{{ old('nama_daerah', $instansi->nama_daerah) }}" placeholder="Contoh: Kabupaten Fakfak" required>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Tagline Hero Beranda</label>
                        <textarea name="tagline_hero" class="form-control" rows="2" maxlength="500">{{ old('tagline_hero', $instansi->tagline_hero) }}</textarea>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Visi Singkat</label>
                        <textarea name="visi_singkat" class="form-control" rows="2" maxlength="500">{{ old('visi_singkat', $instansi->visi_singkat) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu 2: Kontak & Zona Waktu --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header"><h5 class="mb-0"><i class="bi bi-telephone me-2"></i>Kontak &amp; Zona Waktu</h5></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="2" maxlength="255">{{ old('alamat', $instansi->alamat) }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" name="kode_pos" class="form-control" maxlength="10" value="{{ old('kode_pos', $instansi->kode_pos) }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control" maxlength="30" value="{{ old('telepon', $instansi->telepon) }}">
                        </div>
                    </div>
                    <div class="row g-3 mt-0">
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" maxlength="100" value="{{ old('email', $instansi->email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Website</label>
                            <input type="url" name="website" class="form-control" maxlength="150" value="{{ old('website', $instansi->website) }}">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Zona Waktu</label>
                        <select name="zona_waktu" class="form-select" required>
                            @foreach ($zonaList as $tz)
                                @php
                                    $tzLabel = ['Asia/Jakarta' => 'WIB — Asia/Jakarta', 'Asia/Makassar' => 'WITA — Asia/Makassar', 'Asia/Jayapura' => 'WIT — Asia/Jayapura'][$tz];
                                @endphp
                                <option value="{{ $tz }}" {{ old('zona_waktu', $instansi->zona_waktu) === $tz ? 'selected' : '' }}>{{ $tzLabel }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Digunakan sebagai zona waktu default aplikasi/live clock.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu 3: Logo, Favicon & Pimpinan --}}
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-images me-2"></i>Logo, Favicon &amp; Pimpinan</h5>
                    <button type="submit" form="form-reset-identitas" class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Kembalikan seluruh identitas website ke pengaturan default dan hapus logo/favicon kustom?')">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset ke Default
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Logo Instansi</label>
                            <input type="file" name="logo" class="form-control" accept=".png,.jpg,.jpeg,.webp,.ico">
                            <div class="form-text">PNG/JPG/WEBP/ICO, maks 2 MB.</div>
                            @if ($instansi->logo_path)
                                <img src="{{ asset($instansi->logo_path) }}" alt="Logo" class="img-fluid mt-2 border rounded p-1" style="max-height:56px">
                            @else
                                <div class="text-muted small mt-2">Belum ada logo kustom — navbar memakai teks nama instansi.</div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Favicon</label>
                            <input type="file" name="favicon" class="form-control" accept=".png,.jpg,.jpeg,.webp,.ico">
                            <div class="form-text">PNG/JPG/WEBP/ICO, maks 2 MB.</div>
                            @if ($instansi->favicon_path)
                                <img src="{{ asset($instansi->favicon_path) }}" alt="Favicon" class="mt-2 border rounded p-1" style="width:32px;height:32px">
                            @else
                                <div class="text-muted small mt-2">Belum ada favicon kustom.</div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nama Kepala Dinas</label>
                            <input type="text" name="nama_kepala" class="form-control" maxlength="150" value="{{ old('nama_kepala', $instansi->nama_kepala) }}" placeholder="Untuk kop/tanda tangan cetak">
                            <label class="form-label mt-3">NIP Kepala Dinas</label>
                            <input type="text" name="nip_kepala" class="form-control" maxlength="50" value="{{ old('nip_kepala', $instansi->nip_kepala) }}">
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('/pengaturan/layanan') }}" class="btn btn-outline-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </div>
</form>

<form id="form-reset-identitas" method="POST" action="{{ route('pengaturan.identitas.reset') }}">
    @csrf
</form>
@endsection
