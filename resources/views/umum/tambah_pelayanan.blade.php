@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('umum') ? 'active' : '' }}"><a href="{{ url('/umum') }}">Beranda</a></li>
<li class="{{ request()->is('umum/pelayanan') ? 'active' : '' }}"><a href="{{ url('/umum/pelayanan') }}">Pelayanan Masyarakat</a></li>
<li class="{{ request()->is('umum/transparansi') ? 'active' : '' }}"><a href="{{ url('/umum/transparansi') }}">Transparansi Data</a></li>
<li class="{{ request()->is('publik/kontak') ? 'active' : '' }}"><a href="{{ url('/publik/kontak') }}">Kontak</a></li>
@endsection

@section('title', 'Tambah Pelayanan — ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')

@section('content')
<!-- Page Title -->
<div class="page-title" data-aos="fade">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1>Tambah Data Pelayanan Umum</h1>
                    <p class="mb-0">Ajukan layanan atau laporan kepada {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}. Status pengajuan akan diproses oleh admin.</p>
                </div>
            </div>
        </div>
    </div>
    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><a href="{{ url('/umum') }}">Home</a></li>
                <li><a href="{{ url('/umum/pelayanan') }}">Pelayanan Masyarakat</a></li>
                <li class="current">Tambah Pelayanan</li>
            </ol>
        </div>
    </nav>
</div><!-- End Page Title -->

<div class="container mt-4 mb-5">
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Mohon periksa kembali isian Anda:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <h2 class="mb-3">Form Pengajuan Pelayanan</h2>
    <form method="POST" action="{{ route('umum.tambah-pelayanan.store') }}" class="card shadow-sm p-4">@csrf
        <input type="hidden" name="return" value="{{ $returnUrl }}">
        <div class="form-group">
            <label>Tanggal:</label>
            <input type="text" class="form-control" value="{{ now()->format('Y-m-d H:i:s') }}" readonly>
        </div><br>
        <div class="form-group">
            <label>Perihal:</label>
            <input type="text" name="nama_layanan" class="form-control" value="{{ old('nama_layanan') }}" required>
            @error('nama_layanan')<div class="text-danger small">{{ $message }}</div>@enderror
        </div><br>
        <div class="form-group">
            <label>Deskripsi:</label>
            <textarea name="deskripsi" class="form-control" required>{{ old('deskripsi') }}</textarea>
            @error('deskripsi')<div class="text-danger small">{{ $message }}</div>@enderror
        </div><br>
        <div class="form-group">
            <label>Nama Pemohon:</label>
            <input type="text" name="pemohon" class="form-control" value="{{ old('pemohon') }}" required>
            @error('pemohon')<div class="text-danger small">{{ $message }}</div>@enderror
        </div><br>
        <div class="form-group">
            <label>Link Google Drive (File PDF):</label>
            <input type="url" name="file_google_drive" class="form-control" placeholder="Masukkan link Google Drive" value="{{ old('file_google_drive') }}" required>
            @error('file_google_drive')<div class="text-danger small">{{ $message }}</div>@enderror
        </div><br>
        <!-- CAPTCHA sederhana -->
        <div class="form-group">
            <label for="captcha">Jawab Pertanyaan Berikut: <span class="badge bg-primary fs-6">{{ $captcha }}</span></label>
            <input type="text" class="form-control" id="captcha" name="captcha" placeholder="Jawaban" required>
            @error('captcha')<div class="text-danger small">{{ $message }}</div>@enderror
        </div><br>
        <button type="submit" class="btn btn-primary">Tambah</button>
        <a href="{{ safe_return_url(request('return'), '/umum/pelayanan') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
