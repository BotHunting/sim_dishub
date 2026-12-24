@extends('layouts.public')

@section('title', 'Services - SIM ' . $instansi->nama_singkat . '')
@section('meta_description', 'Layanan ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Services</h1>
                        <p class="mb-0">{{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} berkomitmen untuk memberikan pelayanan terbaik bagi masyarakat. Kami terus berbenah dan berinovasi untuk menghadirkan layanan yang cepat, mudah, dan memuaskan.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Services</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Courses Section -->
    <section id="courses" class="courses section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Services</h2>
            <p>Popular Services</p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="row">
                @forelse($testimoni_pelayanan as $t)
                    @php
                        $nama_layanan = mb_strtolower((string) $t->nama);
                        $url_layanan = str_contains($nama_layanan, 'parkir') ? url('/parkir')
                            : (str_contains($nama_layanan, 'terminal') ? url('/terminal')
                            : ((str_contains($nama_layanan, 'kendaraan') || str_contains($nama_layanan, 'pengujian')) ? url('/pkb')
                            : url('/publik/events')));
                    @endphp
                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                        <div class="course-item">
                            <img src="{{ asset('assets/img/pelayanan/' . $t->gambar) }}" class="img-fluid card-photo" alt="">
                            <div class="course-content">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <p class="category">{{ $t->sebutan }}</p>
                                    <p class="price">Rp {{ number_format((float) $t->harga, 0, ',', '.') }}</p>
                                </div>
                                <h3><a href="{{ $url_layanan }}">{{ $t->nama }}</a></h3>
                                <p class="description">{{ $t->keterangan }}</p>
                                <div class="trainer d-flex justify-content-between align-items-center">
                                    <div class="trainer-profile d-flex align-items-center">
                                        <img src="{{ asset('assets/img/trainers/' . $t->foto) }}" class="img-fluid foto-pegawai-sm" alt="">
                                        <a href="{{ url('/publik/pegawai') }}" class="trainer-link">{{ $t->pejabat }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Course Item-->
                @empty
                    <div class="col-12"><p>Data tidak ditemukan.</p></div>
                @endforelse
            </div>
        </div>
    </section><!-- /Courses Section -->
@endsection
