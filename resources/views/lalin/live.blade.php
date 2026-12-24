@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('lalin') ? 'active' : '' }}"><a href="{{ url('/lalin') }}">Beranda</a></li>
<li class="{{ request()->is('lalin/live') ? 'active' : '' }}"><a href="{{ url('/lalin/live') }}">Live CCTV</a></li>
<li class="{{ request()->is('lalin/layanan') ? 'active' : '' }}"><a href="{{ url('/lalin/layanan') }}">Layanan</a></li>
<li class="{{ request()->is('lalin/kontak') ? 'active' : '' }}"><a href="{{ url('/lalin/kontak') }}">Kontak &amp; Pengaduan</a></li>
@endsection

@section('title', 'Live CCTV — ' . $instansi->nama_singkat . '')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Live CCTV</h1>
                        <p class="mb-0">Pantau layanan {{ $instansi->nama_singkat }} secara langsung melalui CCTV yang tersedia di berbagai lokasi strategis.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Live CCTV</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Section Live CCTV -->
    <section id="live-cctv" class="section courses">
        @auth
            <div class="col-lg-12 text-center mb-4">
                <a href="{{ url('/lalin/cctv') }}" class="btn btn-primary">+ Tambah Video</a>
            </div>
        @endauth
        @if (session('status'))
            <div class="container"><div class="alert alert-success">{{ session('status') }}</div></div>
        @endif
        @if (session('pesan'))
            <div class="container"><div class="alert alert-info">{{ session('pesan') }}</div></div>
        @endif
        <div class="container">
            <div class="row">
                @forelse($videos as $video)
                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                        <div class="course-item w-100">
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $video->link_embed }}" title="{{ $video->lokasi }}" allowfullscreen></iframe>
                            </div>
                            <div class="course-content">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="m-0"><a href="#">{{ $video->lokasi }}</a></h3>
                                    @auth
                                        <div>
                                            <a href="{{ url('/lalin/edit_video?id=' . $video->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form method="POST" action="{{ url('/lalin/hapus_video') }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus video ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $video->id }}">
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">Tidak ada data CCTV yang tersedia.</p>
                @endforelse
            </div>
        </div>
    </section><!-- End Section Live CCTV -->
@endsection
