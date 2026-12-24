@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('pkb') ? 'active' : '' }}"><a href="{{ url('/pkb') }}">Beranda</a></li>
<li class="{{ request()->is('pkb/pengajuan') ? 'active' : '' }}"><a href="{{ url('/pkb/pengajuan') }}">Pengajuan</a></li>
<li class="{{ request()->is('pkb/cek-status') ? 'active' : '' }}"><a href="{{ url('/pkb/cek-status') }}">Cek Status</a></li>
@endsection

@section('title', 'Pengujian Kendaraan Bermotor (PKB) — ' . $instansi->nama_singkat . '')
@section('meta_description', 'Sistem Informasi Pengujian Kendaraan Bermotor ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section">
        <img src="{{ asset('assets/img/hero-bg.jpg') }}" class="hero-banner-img" alt="" data-aos="fade-in">
        <div class="container">
            <h2 data-aos="fade-up" data-aos-delay="100">Unit Pelaksana Teknis<br>Pengujian Kendaraan Bermotor
            </h2>
            <p data-aos="fade-up" data-aos-delay="200">Selamat datang di website pengurusan rekomendasi seputar pengujian kendaraan bermotor!</p>
            <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ url('/pkb/pengajuan') }}" class="btn-get-started">Ajukan Rekomendasi</a>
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
                    <h3>Dengan menggunakan website</h3>
                    <p class="fst-italic">
                        Anda dapat mengurus pengujian kendaraan bermotor dengan mudah, cepat, dan hemat biaya. Kami juga
                        menyediakan fitur-fitur unggulan seperti:
                    </p>
                    <ul>
                        <li><i class="bi bi-check-circle"></i> <span><strong>Mutasi Kendaraan Bermotor</strong> — rekomendasi mutasi masuk dan keluar daerah.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span><strong>Numpang Uji</strong> — rekomendasi uji kendaraan di luar daerah asal.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span><strong>Rubah Bentuk &amp; Sifat</strong> — rekomendasi perubahan bentuk atau sifat kendaraan.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span><strong>Cek Status Berkas</strong> — lacak pengajuan Anda cukup dengan Nomor Uji.</span></li>
                    </ul>
                    <a href="{{ url('/pkb/about') }}" class="read-more"><span>Selengkapnya</span><i class="bi bi-arrow-right"></i></a>
                </div>

            </div>

        </div>

    </section><!-- /About Section -->

    <!-- Counts Section -->
    <section id="counts" class="section counts light-background">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <!-- Menampilkan jumlah pegawai yang bukan pensiun -->
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pegawai }}"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p>Pegawai</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <!-- Menampilkan jumlah mutasi -->
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_mutasi }}"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p>Mutasi</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <!-- Menampilkan jumlah numpang uji -->
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_numpanguji }}"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p>Numpang Uji</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <!-- Menampilkan jumlah Rubah Bentuk -->
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_rubah_bentuk }}"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p>Rubah Bentuk</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <!-- Menampilkan jumlah Rubah Sifat -->
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_rubah_sifat }}"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p>Rubah Sifat</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <!-- Menampilkan jumlah Tidak Aktif -->
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_tidak_aktif }}"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p>Tidak Aktif</p>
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
                        <h3>Selamat datang di website PKB</h3>
                        <p>
                            Di website ini, Anda dapat menemukan informasi lengkap tentang berbagai jenis pengujian
                            kendaraan bermotor, seperti pengujian emisi, pengujian KIR, dan pengujian laik jalan. Kami
                            juga menyediakan rekomendasi terbaik untuk bengkel dan tempat pengujian kendaraan bermotor
                            yang berkualitas.
                        </p>
                        <div class="text-center">
                            <a href="{{ url('/pkb/courses') }}" class="more-btn"><span>Pelajari Lebih Lanjut</span> <i class="bi bi-chevron-right"></i></a>
                        </div>
                    </div>
                </div><!-- End Why Box -->

                <div class="col-lg-8 d-flex align-items-stretch">
                    <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">

                        <div class="col-xl-4">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-clipboard-data"></i>
                                <h4>Kualitas</h4>
                                <p>Kami ingin membantu Anda dalam menjaga kendaraan Anda tetap prima dan aman di jalan
                                </p>
                            </div>
                        </div><!-- End Icon Box -->

                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-gem"></i>
                                <h4>Akurasi</h4>
                                <p>Anda dapat menemukan informasi penting tentang pengujian kendaraan bermotor dan
                                    mendapatkan rekomendasi terbaik untuk tempat pengujian</p>
                            </div>
                        </div><!-- End Icon Box -->

                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-inboxes"></i>
                                <h4>Keselamatan</h4>
                                <p>Mari kita jaga bersama kesehatan dan keselamatan di jalan dengan memastikan kendaraan
                                    kita terawat dengan baik</p>
                            </div>
                        </div><!-- End Icon Box -->

                    </div>
                </div>

            </div>

        </div>

    </section><!-- /Why Us Section -->

    <!-- Features Section -->
    <section id="features" class="features section">

        <div class="container">

            <div class="row gy-4">

                <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="features-item">
                        <i class="bi bi-calendar-check" style="color: #ffbb2c;"></i>
                        <h3><a href="{{ url('/pkb/pengajuan') }}" class="stretched-link">Rekomendasi Online</a></h3>
                    </div>
                </div><!-- End Feature Item -->

                <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="features-item">
                        <i class="bi bi-truck" style="color: #5578ff;"></i>
                        <h3><a href="{{ url('/pkb/pengajuan') }}" class="stretched-link">Numpang Uji</a></h3>
                    </div>
                </div><!-- End Feature Item -->

                <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="features-item">
                        <i class="bi bi-arrow-left-right" style="color: #e80368;"></i>
                        <h3><a href="{{ url('/pkb/pengajuan') }}" class="stretched-link">Mutasi</a></h3>
                    </div>
                </div><!-- End Feature Item -->

                <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="features-item">
                        <i class="bi bi-tools" style="color: #e361ff;"></i>
                        <h3><a href="{{ url('/pkb/pengajuan') }}" class="stretched-link">Rubah Bentuk</a></h3>
                    </div>
                </div><!-- End Feature Item -->

                <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="features-item">
                        <i class="bi bi-gear" style="color: #47aeff;"></i>
                        <h3><a href="{{ url('/pkb/pengajuan') }}" class="stretched-link">Rubah Sifat</a></h3>
                    </div>
                </div><!-- End Feature Item -->

            </div>

        </div>

    </section><!-- /Features Section -->

    <!-- Courses Section -->
    <section id="courses" class="courses section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Pelayanan</h2>
            <p>Pelayanan Rekomendasi</p>
        </div><!-- End Section Title -->

        <div class="container">

            <div class="row">

                <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="course-item">
                        <img src="{{ asset('assets/img/course-1.jpg') }}" class="img-fluid card-photo" alt="...">
                        <div class="course-content">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <p class="category">Mutasi</p>
                            </div>

                            <h3><a href="{{ url('/pkb/pengajuan') }}">Mutasi Kendaraan Bermotor</a></h3>
                            <p class="description">Kami siap membantu Anda dalam mengurus semua dokumen yang diperlukan
                                untuk mutasi kendaraan.</p>
                            <div class="trainer d-flex justify-content-between align-items-center">
                                <div class="trainer-profile d-flex align-items-center">
                                    <img src="{{ asset('assets/img/trainers/trainer-1-2.jpg') }}" class="img-fluid foto-pegawai-sm" alt="">
                                    <a href="" class="trainer-link">Yulianto</a>
                                </div>
                                <div class="trainer-rank d-flex align-items-center">
                                    <i class="bi bi-person user-icon"></i>&nbsp;50
                                    &nbsp;&nbsp;
                                    <i class="bi bi-heart heart-icon"></i>&nbsp;65
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- End Course Item-->

                <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-md-0" data-aos="zoom-in"
                    data-aos-delay="200">
                    <div class="course-item">
                        <img src="{{ asset('assets/img/course-2.jpg') }}" class="img-fluid card-photo" alt="...">
                        <div class="course-content">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <p class="category">Numpang Uji</p>
                            </div>

                            <h3><a href="{{ url('/pkb/pengajuan') }}">Numpang Uji Kendaraan Bermotor</a></h3>
                            <p class="description">Manfaatkan layanan numpang uji kendaraan kami untuk menghemat waktu
                                dan tenaga Anda.</p>
                            <div class="trainer d-flex justify-content-between align-items-center">
                                <div class="trainer-profile d-flex align-items-center">
                                    <img src="{{ asset('assets/img/trainers/trainer-2-2.jpg') }}" class="img-fluid foto-pegawai-sm" alt="">
                                    <a href="" class="trainer-link">Silfi Maulidatur Rohmah</a>
                                </div>
                                <div class="trainer-rank d-flex align-items-center">
                                    <i class="bi bi-person user-icon"></i>&nbsp;35
                                    &nbsp;&nbsp;
                                    <i class="bi bi-heart heart-icon"></i>&nbsp;42
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- End Course Item-->

                <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in"
                    data-aos-delay="300">
                    <div class="course-item">
                        <img src="{{ asset('assets/img/course-3.jpg') }}" class="img-fluid card-photo" alt="...">
                        <div class="course-content">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <p class="category">Rubah Bentuk</p>
                            </div>

                            <h3><a href="{{ url('/pkb/pengajuan') }}">Rubah Bentuk Kendaraan Bermotor</a></h3>
                            <p class="description">Kami siap membantu Anda dalam mengurus semua dokumen yang diperlukan
                                untuk rubah bentuk kendaraan.</p>
                            <div class="trainer d-flex justify-content-between align-items-center">
                                <div class="trainer-profile d-flex align-items-center">
                                    <img src="{{ asset('assets/img/trainers/trainer-3-2.jpg') }}" class="img-fluid foto-pegawai-sm" alt="">
                                    <a href="" class="trainer-link">Patriot Teguh</a>
                                </div>
                                <div class="trainer-rank d-flex align-items-center">
                                    <i class="bi bi-person user-icon"></i>&nbsp;20
                                    &nbsp;&nbsp;
                                    <i class="bi bi-heart heart-icon"></i>&nbsp;85
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- End Course Item-->

            </div>

        </div>

    </section><!-- /Courses Section -->

    <!-- Trainers Index Section -->
    <section id="trainers-index" class="section trainers-index">

        <div class="container">

            <div class="row">

                <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                    <div class="member">
                        <img src="{{ asset('assets/img/trainers/trainer-1.jpg') }}" class="img-fluid foto-pegawai" alt="">
                        <div class="member-content">
                            <h4>Dwi Feri Ardiansyah</h4>
                            <span>Kepala {{ $instansi->nama_singkat }}</span>
                            <p>
                                Saya harap website ini dapat membantu masyarakat dalam mengurus pengujian kendaraan
                                bermotor dengan lebih mudah dan nyaman
                            </p>
                            <div class="social">
                                <a href=""><i class="bi bi-twitter-x"></i></a>
                                <a href=""><i class="bi bi-facebook"></i></a>
                                <a href=""><i class="bi bi-instagram"></i></a>
                                <a href=""><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div><!-- End Team Member -->

                <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
                    <div class="member">
                        <img src="{{ asset('assets/img/trainers/trainer-2.jpg') }}" class="img-fluid foto-pegawai" alt="">
                        <div class="member-content">
                            <h4>Yulianto</h4>
                            <span>Administrasi Pengujian</span>
                            <p>
                                Website ini dibuat untuk membantu masyarakat dalam mendapatkan informasi tentang
                                persyaratan, prosedur, dan biaya pengujian kendaraan bermotor
                            </p>
                            <div class="social">
                                <a href=""><i class="bi bi-twitter-x"></i></a>
                                <a href=""><i class="bi bi-facebook"></i></a>
                                <a href=""><i class="bi bi-instagram"></i></a>
                                <a href=""><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div><!-- End Team Member -->

                <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
                    <div class="member">
                        <img src="{{ asset('assets/img/trainers/trainer-3.jpg') }}" class="img-fluid foto-pegawai" alt="">
                        <div class="member-content">
                            <h4>Patriot Teguh</h4>
                            <span>Penguji Kendaraan Bermotor</span>
                            <p>
                                Saya harap website ini dapat membantu masyarakat dalam memahami pentingnya menjaga
                                kondisi kendaraan agar selalu prima dan aman di jalan
                            </p>
                            <div class="social">
                                <a href=""><i class="bi bi-twitter-x"></i></a>
                                <a href=""><i class="bi bi-facebook"></i></a>
                                <a href=""><i class="bi bi-instagram"></i></a>
                                <a href=""><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div><!-- End Team Member -->

            </div>

        </div>

    </section><!-- /Trainers Index Section -->
@endsection
