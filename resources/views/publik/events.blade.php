@extends('layouts.public')

@section('title', 'Pelayanan - SIM ' . $instansi->nama_singkat . '')
@section('meta_description', 'Mitra Anda dalam mewujudkan mobilitas yang aman, nyaman, dan ramah lingkungan')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Pelayanan</h1>
                        <p class="mb-0">Mitra Anda dalam Mewujudkan Mobilitas yang Aman, Nyaman, dan Ramah Lingkungan</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Pelayanan</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Events Section -->
    <section id="events" class="events section">
        <div class="container" data-aos="fade-up">
            <div class="row">
                @forelse($pelayanan_kantor as $p)
                    <div class="col-md-6 d-flex align-items-stretch">
                        <div class="card">
                            <div class="card-img">
                                <img src="{{ asset('assets/img/servis/' . $p->foto) }}" class="card-photo" alt="{{ $p->nama }}">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $p->nama }}</h5>
                                <p class="fst-italic text-center">{{ $p->jadwal }}</p>
                                <p class="card-text">{{ $p->keterangan }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><p>Data tidak ditemukan.</p></div>
                @endforelse
            </div>
        </div>
    </section><!-- /Events Section -->
@endsection
