@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('pkb') ? 'active' : '' }}"><a href="{{ url('/pkb') }}">Beranda</a></li>
<li class="{{ request()->is('pkb/pengajuan') ? 'active' : '' }}"><a href="{{ url('/pkb/pengajuan') }}">Pengajuan</a></li>
<li class="{{ request()->is('pkb/cek-status') ? 'active' : '' }}"><a href="{{ url('/pkb/cek-status') }}">Cek Status</a></li>
@endsection

@section('title', 'Tentang Kami — PKB ' . $instansi->nama_singkat . '')
@section('meta_description', 'Tentang Unit Pelaksana Teknis Pengujian Kendaraan Bermotor ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Tentang Kami</h1>
                        <p class="mb-0">{{ $instansi->nama_singkat }} adalah unit pelaksana teknis di bawah naungan {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} yang bertugas menyelenggarakan pengujian kendaraan bermotor. Kami berkomitmen untuk memberikan pelayanan pengujian kendaraan bermotor yang profesional, berkualitas, dan akuntabel.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/pkb') }}">Beranda</a></li>
                    <li class="current">Tentang</li>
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
                    <h3>Pengujian Kendaraan Bermotor {{ $instansi->nama_daerah }}</h3>
                    <p class="fst-italic">
                    Melayani Pengujian Kendaraan Bermotor dengan Profesional dan Berkualitas.
                    </p>
                    <ul>
                        <li><i class="bi bi-check-circle"></i> <span>Kami juga menyediakan layanan online untuk memudahkan masyarakat dalam mengurus pengujian kendaraan bermotor. Anda dapat melakukan pendaftaran online, mengecek status pengujian, dan membayar biaya pengujian melalui website kami.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>{{ $instansi->nama_singkat }} selalu berusaha untuk meningkatkan kualitas pelayanan dan memberikan kemudahan bagi masyarakat. Kami berkomitmen untuk menjadi mitra terpercaya bagi masyarakat dalam menjaga keselamatan di jalan raya.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Mari bersama-sama kita ciptakan budaya tertib berlalu lintas dengan memastikan kendaraan kita selalu dalam kondisi yang prima.</span></li>
                    </ul>
                </div>

            </div>

        </div>

    </section><!-- /About Us Section -->

    <!-- Counts Section -->
    <section id="counts" class="section counts light-background">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="1232" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Pegawai</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="64" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Mutasi</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="42" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Numpang Uji</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="24" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Rubah Bentuk</p>
                    </div>
                </div><!-- End Stats Item -->

            </div>

        </div>

    </section><!-- /Counts Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Testimoni</h2>
            <p>Apa kata mereka</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="swiper init-swiper">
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

                    <div class="swiper-slide">
                        <div class="testimonial-wrap">
                            <div class="testimonial-item">
                                <img src="{{ asset('assets/img/testimonials/testimonials-1.jpg') }}" class="testimonial-img foto-pegawai" alt="">
                                <h3>Budi Santoso</h3>
                                <h4>Warga {{ $instansi->nama_daerah }}</h4>
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>Pelayanan pengurusan dokumen kendaraan di {{ $instansi->nama_singkat }} sangat membantu. Prosedurnya jelas dan petugasnya ramah, jadi tidak perlu bolak-balik ke kantor.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                            </div>
                        </div>
                    </div><!-- End testimonial item -->

                    <div class="swiper-slide">
                        <div class="testimonial-wrap">
                            <div class="testimonial-item">
                                <img src="{{ asset('assets/img/testimonials/testimonials-2.jpg') }}" class="testimonial-img foto-pegawai" alt="">
                                <h3>Siti Aminah</h3>
                                <h4>Pemilik Kendaraan</h4>
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>Fitur cek status berkas dengan nomor uji membuat saya bisa memantau pengajuan kapan saja tanpa harus datang ke kantor.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                            </div>
                        </div>
                    </div><!-- End testimonial item -->

                    <div class="swiper-slide">
                        <div class="testimonial-wrap">
                            <div class="testimonial-item">
                                <img src="{{ asset('assets/img/testimonials/testimonials-3.jpg') }}" class="testimonial-img foto-pegawai" alt="">
                                <h3>Andi Pratama</h3>
                                <h4>Pengusaha Angkutan</h4>
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>Pengurusan mutasi dan rubah bentuk kendaraan menjadi lebih mudah sejak ada layanan online ini. Sangat praktis untuk pengusaha seperti saya.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                            </div>
                        </div>
                    </div><!-- End testimonial item -->

                    <div class="swiper-slide">
                        <div class="testimonial-wrap">
                            <div class="testimonial-item">
                                <img src="{{ asset('assets/img/testimonials/testimonials-4.jpg') }}" class="testimonial-img foto-pegawai" alt="">
                                <h3>Dewi Lestari</h3>
                                <h4>Ibu Rumah Tangga</h4>
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>Saya senang bisa mengajukan rekomendasi numpang uji dari rumah. Petunjuk di website-nya jelas dan mudah diikuti.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                            </div>
                        </div>
                    </div><!-- End testimonial item -->

                    <div class="swiper-slide">
                        <div class="testimonial-wrap">
                            <div class="testimonial-item">
                                <img src="{{ asset('assets/img/testimonials/testimonials-5.jpg') }}" class="testimonial-img foto-pegawai" alt="">
                                <h3>Rudi Hartono</h3>
                                <h4>Warga {{ $instansi->nama_daerah }}</h4>
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>Pelayanan {{ $instansi->nama_singkat }} untuk pengujian kendaraan bermotor semakin transparan. Terima kasih atas pelayanannya.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                            </div>
                        </div>
                    </div><!-- End testimonial item -->

                </div>
                <div class="swiper-pagination"></div>
            </div>

        </div>

    </section><!-- /Testimonials Section -->
@endsection
