@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('umum') ? 'active' : '' }}"><a href="{{ url('/umum') }}">Beranda</a></li>
<li class="{{ request()->is('umum/pelayanan') ? 'active' : '' }}"><a href="{{ url('/umum/pelayanan') }}">Pelayanan Masyarakat</a></li>
<li class="{{ request()->is('umum/transparansi') ? 'active' : '' }}"><a href="{{ url('/umum/transparansi') }}">Transparansi Data</a></li>
<li class="{{ request()->is('publik/kontak') ? 'active' : '' }}"><a href="{{ url('/publik/kontak') }}">Kontak</a></li>
@endsection

@section('title', 'Pelayanan Masyarakat — ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')

@section('content')
<!-- Page Title -->
<div class="page-title" data-aos="fade">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1>Pelayanan Masyarakat</h1>
                    <p class="mb-0">Website ini dibuat untuk memberikan informasi dan layanan kepada masyarakat terkait dengan tugas dan fungsi {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}.</p>
                </div>
            </div>
        </div>
    </div>
    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><a href="{{ url('/umum') }}">Home</a></li>
                <li class="current">Pelayanan Masyarakat</li>
            </ol>
        </div>
    </nav>
</div><!-- End Page Title -->

<div class="container mt-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <h2>Pelayanan Masyarakat</h2>
    <a href="{{ url('/umum/tambah-pelayanan', ['return' => request()->getRequestUri()]) }}" class="btn btn-primary mb-3">Tambah Pelayanan</a>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Perihal</th>
                    <th>Deskripsi</th>
                    <th>Pemohon</th>
                    <th>Status</th>
                    <th>File</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelayanan as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->tanggal }}</td>
                        <td>{{ $data->nama_layanan }}</td>
                        <td>{{ $data->deskripsi }}</td>
                        <td>{{ $data->pemohon }}</td>
                        <td>{{ $data->status }}</td>
                        <td>
                            @if(!empty($data->file_google_drive))
                                <a href="{{ $data->file_google_drive }}" target="_blank" class="btn btn-info">View</a>
                            @else
                                Tidak ada file
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Tidak ada data pelayanan masyarakat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
