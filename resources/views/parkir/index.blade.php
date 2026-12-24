@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('parkir') ? 'active' : '' }}"><a href="{{ url('/parkir') }}">Beranda</a></li>
<li class="{{ request()->is('parkir/tampil-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-parkir') }}">Lokasi Parkir</a></li>
<li class="{{ request()->is('parkir/daftar-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-parkir') }}">Daftar Parkir</a></li>
<li class="{{ request()->is('parkir/tampil-petugas') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-petugas') }}">Daftar Petugas</a></li>
<li class="{{ request()->is('parkir/daftar-kendaraan') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-kendaraan') }}">Daftar Kendaraan</a></li>
@endsection

@section('title', 'Parkir Cerdas ' . $instansi->nama_singkat . ' — Solusi Parkir Mudah dan Aman')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section">
        <img src="{{ asset('assets/img/hero-bg.jpg') }}" class="hero-banner-img" alt="" data-aos="fade-in">
        <div class="container">
            <h2 data-aos="fade-up" data-aos-delay="100" class="">Parkir Cerdas {{ $instansi->nama_singkat }}<br>Solusi Parkir Mudah dan Aman di {{ $instansi->nama_daerah }}</h2>
            <p data-aos="fade-up" data-aos-delay="200">Parkir Bebas Hambatan dengan Parkir {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}!</p>
            <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
                @if($is_logged_in)
                    <a href="{{ url('/parkir/tambah-kendaraan') }}" class="btn-get-started">Tambah Kendaraan</a>
                @else
                    <a href="{{ url('/parkir/tampil-parkir') }}" class="btn-get-started">Lihat Lokasi Parkir</a>
                @endif
            </div>
        </div>
    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
                    <img src="{{ asset('assets/img/about.jpg') }}" class="img-fluid content-photo" alt="">
                </div>
                <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">
                    <h3>Aplikasi Parkir Resmi {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}!</h3>
                    <p class="fst-italic">
                        Temukan Tempat Parkir Terdekat dengan Mudah, Bayar Parkir Tanpa Ribet, Langsung dari Ponsel Anda.</p>
                    <ul>
                        <li><i class="bi bi-check-circle"></i> <span>Cari Tempat Parkir: Temukan tempat parkir terdekat dengan mudah dan cepat.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Pembayaran Cashless: Bayar parkir tanpa uang tunai, aman dan praktis.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Riwayat Parkir: Pantau riwayat parkir Anda dengan mudah.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Notifikasi: Dapatkan notifikasi informasi penting terkait parkir.</span></li>
                    </ul>
                    <a href="#" class="read-more"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section><!-- /About Section -->

    <!-- Counts Section -->
    <section id="counts" class="section counts">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_petugas }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p class="">Petugas</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_lokasi }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p class="">Lokasi</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_masuk }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p class="">Parkir</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_keluar }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p class="">Keluar</p>
                    </div>
                </div><!-- End Stats Item -->
            </div>
        </div>
    </section><!-- /Counts Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="section why-us">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="why-box">
                        <h3>Dukungan Petugas</h3>
                        <p>
                            Dapatkan bantuan dari petugas parkir jika Anda membutuhkan.
                        </p>
                        <div class="text-center">
                            <a href="#" class="more-btn"><span>Learn More</span> <i class="bi bi-chevron-right"></i></a>
                        </div>
                    </div>
                </div><!-- End Why Box -->

                <div class="col-lg-8 d-flex align-items-stretch">
                    <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="col-xl-4">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-clipboard-data"></i>
                                <h4>Hemat Waktu</h4>
                                <p>Tidak perlu lagi mencari tempat parkir berlama-lama</p>
                            </div>
                        </div><!-- End Icon Box -->

                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-gem"></i>
                                <h4>Hemat Biaya</h4>
                                <p>Hindari denda parkir karena lupa waktu</p>
                            </div>
                        </div><!-- End Icon Box -->

                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-inboxes"></i>
                                <h4>Lebih Aman</h4>
                                <p>Parkir di tempat yang terjamin keamanannya</p>
                            </div>
                        </div><!-- End Icon Box -->
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /Why Us Section -->
@endsection
