@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('lalin') ? 'active' : '' }}"><a href="{{ url('/lalin') }}">Beranda</a></li>
<li class="{{ request()->is('lalin/live') ? 'active' : '' }}"><a href="{{ url('/lalin/live') }}">Live CCTV</a></li>
<li class="{{ request()->is('lalin/layanan') ? 'active' : '' }}"><a href="{{ url('/lalin/layanan') }}">Layanan</a></li>
<li class="{{ request()->is('lalin/kontak') ? 'active' : '' }}"><a href="{{ url('/lalin/kontak') }}">Kontak &amp; Pengaduan</a></li>
@endsection

@section('title', 'Lalu Lintas & CCTV — ' . $instansi->nama_singkat . '')
@section('meta_description', 'Pantau kondisi lalu lintas dan CCTV secara real-time — ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '.')

@section('content')
    <!-- Hero Section -->
    <section class="hero section" style="position: relative; min-height: 480px; display: flex; align-items: center; overflow: hidden;">
        <img src="{{ asset('assets/img/lalin/atcs.jpg') }}" alt="Ruang Kontrol ATCS" class="img-fluid w-100" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;">
        <div style="position: absolute; inset: 0; background: linear-gradient(rgba(15, 23, 42, 0.68), rgba(15, 23, 42, 0.55));"></div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row justify-content-center text-center">
                <div class="col-lg-9">
                    <h1 class="text-white mb-3" data-aos="fade-up">Area Traffic Control System</h1>
                    <p class="text-white-50 fs-5 mb-4" data-aos="fade-up" data-aos-delay="100">{{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} — Pantau kondisi lalu lintas dan CCTV secara real-time.</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap" data-aos="fade-up" data-aos-delay="200">
                        <a href="{{ url('/lalin/live') }}" class="btn btn-primary btn-lg">Live CCTV</a>
                        <a href="{{ url('/lalin/kontak') }}" class="btn btn-outline-light btn-lg">Kontak &amp; Pengaduan</a>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /Hero Section -->

    <!-- Fitur Utama -->
    <section class="section">
        <div class="container">
            <div class="row gy-4">

                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="display-4 text-primary mb-2"><i class="bi bi-camera-video"></i></div>
                        <h3 class="h5">Live CCTV</h3>
                        <p class="text-muted mb-3">Pantau persimpangan dan ruas jalan utama secara langsung.</p>
                        <span class="badge text-bg-success align-self-center">{{ $total_cctv }} Kamera Aktif</span>
                        <div class="mt-3"><a href="{{ url('/lalin/live') }}" class="btn btn-sm btn-outline-primary">Lihat Live</a></div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="display-4 text-info mb-2"><i class="bi bi-info-circle"></i></div>
                        <h3 class="h5">Informasi Layanan</h3>
                        <p class="text-muted mb-3">Detail layanan manajemen lalu lintas dan pemanfaatan CCTV.</p>
                        <span class="badge text-bg-info align-self-center">Layanan Publik</span>
                        <div class="mt-3"><a href="{{ url('/lalin/layanan') }}" class="btn btn-sm btn-outline-primary">Selengkapnya</a></div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="display-4 text-success mb-2"><i class="bi bi-headset"></i></div>
                        <h3 class="h5">Kontak &amp; Pengaduan</h3>
                        <p class="text-muted mb-3">Sampaikan masukan, laporan, atau pengaduan layanan {{ $instansi->nama_singkat }}.</p>
                        <span class="badge text-bg-success align-self-center">Siap Melayani</span>
                        <div class="mt-3"><a href="{{ url('/lalin/kontak') }}" class="btn btn-sm btn-outline-primary">Hubungi Kami</a></div>
                    </div>
                </div>

            </div>
        </div>
    </section><!-- /Fitur Utama -->

    <!-- Tentang Singkat -->
    <section class="section light-background">
        <div class="container">
            <div class="row gy-4 align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h2>Sistem Informasi Lalu Lintas</h2>
                    <p class="fst-italic">Mewujudkan lalu lintas yang tertib, aman, dan informatif bagi seluruh masyarakat {{ $instansi->nama_daerah }}.</p>
                    <p>Sistem ini menyediakan informasi dan layanan terkait manajemen lalu lintas, pemantauan CCTV area strategis, serta kanal pengaduan masyarakat secara langsung.</p>
                    <a href="{{ url('/lalin/tentang_atcs') }}" class="btn btn-primary">Tentang ATCS</a>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="{{ asset('assets/img/lalin/index.jpg') }}" class="img-fluid rounded shadow-sm" alt="ATCS {{ $instansi->nama_singkat }}">
                </div>
            </div>
        </div>
    </section><!-- /Tentang Singkat -->
@endsection
