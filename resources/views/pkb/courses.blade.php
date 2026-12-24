@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('pkb') ? 'active' : '' }}"><a href="{{ url('/pkb') }}">Beranda</a></li>
<li class="{{ request()->is('pkb/pengajuan') ? 'active' : '' }}"><a href="{{ url('/pkb/pengajuan') }}">Pengajuan</a></li>
<li class="{{ request()->is('pkb/cek-status') ? 'active' : '' }}"><a href="{{ url('/pkb/cek-status') }}">Cek Status</a></li>
@endsection

@section('title', 'Pelayanan Rekomendasi — PKB ' . $instansi->nama_singkat . '')
@section('meta_description', 'Layanan rekomendasi pengujian kendaraan bermotor ' . $instansi->nama_singkat . ': Mutasi, Numpang Uji, Rubah Bentuk, dan Rubah Sifat.')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Pelayanan Rekomendasi</h1>
                        <p class="mb-0">{{ $instansi->nama_singkat }} menyediakan layanan rekomendasi untuk memudahkan masyarakat dalam mengurus pengujian kendaraan bermotor. Layanan ini membantu Anda untuk mendapatkan informasi yang akurat tentang persyaratan, prosedur, dan biaya pengujian kendaraan bermotor.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/pkb') }}">Beranda</a></li>
                    <li class="current">Rekomendasi</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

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
                            <p class="description">Kami siap membantu Anda dalam mengurus semua dokumen yang diperlukan untuk mutasi kendaraan.</p>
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

                <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-md-0" data-aos="zoom-in" data-aos-delay="200">
                    <div class="course-item">
                        <img src="{{ asset('assets/img/course-2.jpg') }}" class="img-fluid card-photo" alt="...">
                        <div class="course-content">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <p class="category">Numpang Uji</p>
                            </div>

                            <h3><a href="{{ url('/pkb/pengajuan') }}">Numpang Uji Kendaraan Bermotor</a></h3>
                            <p class="description">Manfaatkan layanan numpang uji kendaraan kami untuk menghemat waktu dan tenaga Anda.</p>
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

                <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="300">
                    <div class="course-item">
                        <img src="{{ asset('assets/img/course-3.jpg') }}" class="img-fluid card-photo" alt="...">
                        <div class="course-content">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <p class="category">Rubah Bentuk</p>
                            </div>

                            <h3><a href="{{ url('/pkb/pengajuan') }}">Rubah Bentuk Kendaraan Bermotor</a></h3>
                            <p class="description">Kami siap membantu Anda dalam mengurus semua dokumen yang diperlukan untuk rubah bentuk kendaraan.</p>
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
@endsection
