@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('umum') ? 'active' : '' }}"><a href="{{ url('/umum') }}">Beranda</a></li>
<li class="{{ request()->is('umum/pelayanan') ? 'active' : '' }}"><a href="{{ url('/umum/pelayanan') }}">Pelayanan Masyarakat</a></li>
<li class="{{ request()->is('umum/transparansi') ? 'active' : '' }}"><a href="{{ url('/umum/transparansi') }}">Transparansi Data</a></li>
<li class="{{ request()->is('publik/kontak') ? 'active' : '' }}"><a href="{{ url('/publik/kontak') }}">Kontak</a></li>
@endsection

@section('title', 'Pelayanan Umum & Surat — ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')
@section('meta_description', 'Website Tata Usaha ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . ' — informasi dan layanan publik.')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section">
        <img src="{{ asset('assets/img/hero-bg.jpg') }}" class="hero-banner-img" alt="" data-aos="fade-in">
        <div class="container">
            <h2 data-aos="fade-up" data-aos-delay="100">Selamat datang di website Tata Usaha,<br>{{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}</h2>
            <p data-aos="fade-up" data-aos-delay="200">Website ini dibuat untuk memberikan informasi dan layanan kepada masyarakat terkait dengan tugas dan fungsi {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}</p>
            <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ url('/umum/pelayanan') }}" class="btn-get-started">Pelayanan Masyarakat</a>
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
                    <h3>Fitur Utama</h3>
                    <p class="fst-italic">
                        Tata Usaha {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} berkomitmen untuk memberikan pelayanan terbaik kepada masyarakat.
                    </p>
                    <ul>
                        <li><i class="bi bi-check-circle"></i> <span>Fitur untuk mengelola disposisi surat, baik untuk membuat, menyetujui, atau menolak disposisi.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Fitur untuk membuat, mengirim, dan melacak surat-menyurat yang dikelola oleh {{ $instansi->nama_dinas }}.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Fitur untuk menghasilkan laporan-laporan terkait aktivitas dan kinerja {{ $instansi->nama_dinas }}.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Fitur untuk mengelola inventaris dan barang-barang milik {{ $instansi->nama_dinas }}.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Fitur untuk memantau aktivitas dan kinerja {{ $instansi->nama_dinas }} secara berkala.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Fitur untuk memberikan layanan publik kepada masyarakat terkait dengan sektor perhubungan.</span></li>
                    </ul>
                    <a href="{{ url('/umum/transparansi') }}" class="read-more"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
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
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pegawai }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Pegawai</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pelayanan }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Pelayanan</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pelayanan_approved }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Selesai</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ $jumlah_inventaris }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Inventaris</p>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /Counts Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="section why-us">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="why-box">
                        <h3>Tata Usaha</h3>
                        <p>
                            Website ini diharapkan dapat menjadi sumber informasi yang bermanfaat bagi masyarakat dan menjadi alat yang efektif untuk meningkatkan pelayanan publik {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}.
                        </p>
                        <div class="text-center">
                            <a href="{{ url('/publik/tentang') }}" class="more-btn"><span>Learn More</span> <i class="bi bi-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 d-flex align-items-stretch">
                    <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-clipboard-data"></i>
                                <h4>Pengembangan Sarpras</h4>
                                <p>{{ $instansi->tagline_hero }}</p>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-gem"></i>
                                <h4>Perizinan</h4>
                                <p>Melangkah Maju Bersama: Dapatkan Izin Usaha Transportasi Anda dengan Mudah dan Cepat</p>
                            </div>
                        </div>
                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-inboxes"></i>
                                <h4>Penegakan Hukum</h4>
                                <p>Tertib Lalu Lintas, {{ $instansi->nama_daerah }} Makin Keren: Bersama Menjaga Keselamatan dan Kenyamanan di Jalan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /Why Us Section -->
@endsection
