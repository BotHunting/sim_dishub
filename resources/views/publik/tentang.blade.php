@extends('layouts.public')

@section('title', 'Tentang ' . $instansi->nama_singkat . ' - SIM ' . $instansi->nama_singkat . '')
@section('meta_description', 'Tentang Sistem Informasi ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Selamat datang di Sistem Informasi {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}!</h1>
                        <p class="mb-0">Menyambut Era Baru Mobilitas di {{ $instansi->nama_daerah }}: Sistem Informasi {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}.</p>
                        <p class="mb-0">Website ini hadir sebagai wujud komitmen kami untuk menghadirkan layanan publik yang transparan, akuntabel, dan mudah diakses bagi seluruh masyarakat {{ $instansi->nama_daerah }}.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">About Us</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- About Us Section -->
    <section id="about-us" class="section about-us">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
                    <img src="{{ asset('assets/img/about-2.jpg') }}" class="img-fluid content-photo" alt="">
                </div>
                <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">
                    <h3>Sistem Informasi {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}</h3>
                    <p class="fst-italic">
                        Website ini dirancang sebagai gerbang informasi dan layanan terpadu bagi masyarakat {{ $instansi->nama_daerah }} dalam mengakses berbagai kebutuhan terkait transportasi dan perhubungan. Di sini, Anda akan menemukan berbagai informasi penting.</p>
                    <ul>
                        <li><i class="bi bi-check-circle"></i> <span>Informasi terkini: Temukan berita terbaru, pengumuman penting, dan agenda kegiatan {{ $instansi->nama_dinas }}.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Pelayanan publik: Akses berbagai layanan online seperti perizinan, pembayaran retribusi, dan aduan masyarakat.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Data dan statistik: Dapatkan informasi statistik terkini terkait sektor perhubungan di {{ $instansi->nama_daerah }}.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Profil Dinas: Kenali lebih dekat tentang struktur organisasi, tugas pokok dan fungsi, serta program kerja {{ $instansi->nama_dinas }}.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section><!-- /About Us Section -->

    <!-- Counts Section -->
    <section id="counts" class="section counts">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pegawai }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Pegawai</p>
                    </div>
                </div><!-- End Stats Item -->
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pelayanan }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Pelayanan</p>
                    </div>
                </div><!-- End Stats Item -->
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pelayanan_approved }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Selesai</p>
                    </div>
                </div><!-- End Stats Item -->
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ $jumlah_inventaris }}" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Inventaris</p>
                    </div>
                </div><!-- End Stats Item -->
            </div>
        </div>
    </section><!-- /Counts Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Testimonials</h2>
            <p>What are they saying</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper">
                <script type="application/json" class="swiper-config">
                    {
                        "loop": true,
                        "speed": 600,
                        "autoplay": {
                            "delay": 5000
                        },
                        "slidesPerView": "auto",
                        "pagination": {
                            "el": ".swiper-pagination",
                            "type": "bullets",
                            "clickable": true
                        },
                        "breakpoints": {
                            "320": {
                                "slidesPerView": 1,
                                "spaceBetween": 40
                            },
                            "1200": {
                                "slidesPerView": 2,
                                "spaceBetween": 20
                            }
                        }
                    }
                </script>
                <div class="swiper-wrapper">
                    @forelse($testimoni_sistem as $t)
                        <div class="swiper-slide">
                            <div class="testimonial-wrap">
                                <div class="testimonial-item">
                                    <img src="{{ asset('assets/img/testimonials/' . $t->foto) }}" class="testimonial-img foto-pegawai" alt="{{ $t->nama }}">
                                    <h3>{{ $t->nama }}</h3>
                                    <h4>{{ $t->jabatan }}</h4>
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        <i class="bi bi-quote quote-icon-left"></i>
                                        <span>{{ $t->keterangan }}</span>
                                        <i class="bi bi-quote quote-icon-right"></i>
                                    </p>
                                </div>
                            </div>
                        </div><!-- End testimonial item -->
                    @empty
                        <div class="swiper-slide"><p>Tidak ada testimoni yang tersedia.</p></div>
                    @endforelse
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section><!-- /Testimonials Section -->
@endsection
