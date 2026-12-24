@extends('layouts.public')

@section('title', 'Direktori Pegawai - SIM ' . $instansi->nama_singkat . '')
@section('meta_description', 'Direktori pegawai ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Bersama Membangun Mobilitas {{ $instansi->nama_daerah }} yang Lebih Baik!</h1>
                        <p class="mb-0">Tim yang solid dan profesional: Kami terdiri dari para ASN dan tenaga honorer yang berkomitmen untuk memberikan pelayanan terbaik bagi masyarakat {{ $instansi->nama_daerah }}.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Pegawai</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Trainers Section -->
    <section id="trainers" class="section trainers">
        <div class="container">
            <div class="row gy-5">
                @forelse($testimoni_pegawai as $t)
                    <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
                        <div class="member-img">
                            <img src="{{ asset('assets/img/team/' . $t->foto) }}" class="img-fluid foto-pegawai" alt="">
                        </div>
                        <div class="member-info text-center">
                            <h4>{{ $t->nama }}</h4>
                            <span>{{ $t->jabatan }}</span>
                            <p>{{ $t->keterangan }}</p>
                        </div>
                    </div><!-- End Team Member -->
                @empty
                    <div class="col-12"><p>Data tidak ditemukan.</p></div>
                @endforelse
            </div>
        </div>
    </section><!-- /Trainers Section -->
@endsection
