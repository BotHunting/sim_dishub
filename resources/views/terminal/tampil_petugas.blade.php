@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('terminal') ? 'active' : '' }}"><a href="{{ url('/terminal') }}">Beranda</a></li>
<li class="{{ request()->is('terminal/tampil-terminal') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-terminal') }}">Daftar Terminal</a></li>
<li class="{{ request()->is('terminal/tampil-kendaraan') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-kendaraan') }}">Armada Masuk/Keluar</a></li>
<li class="{{ request()->is('terminal/tampil-petugas') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-petugas') }}">Petugas</a></li>
@endsection

@section('title', 'Petugas')

@section('content')

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Petugas</h1>
                        <p class="mb-0">Hubungi Petugas Terminal {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} melalui informasi kontak yang tersedia.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Petugas</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <section id="trainers" class="section trainers">
        <div class="container">
            <h1>Data Petugas</h1>
            <div class="row gy-5">
                @forelse($petugas as $p)
                    @php
                        // Kolom foto (BLOB) menyimpan nama file; fallback pola lama nip.jpg
                        $fotoNama = trim((string) $p->foto);
                        $fotoUrl  = $fotoNama !== ''
                            ? asset('assets/img/petugas/' . basename($fotoNama))
                            : asset('assets/img/petugas/' . $p->nip . '.jpg');
                    @endphp
                    <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
                        <div class="member-img">
                            <img src="{{ $fotoUrl }}" class="img-fluid foto-pegawai" alt="{{ $p->nama }}">
                            <div class="social">
                                <a href="#"><i class="bi bi-twitter"></i></a>
                                <a href="#"><i class="bi bi-facebook"></i></a>
                                <a href="#"><i class="bi bi-instagram"></i></a>
                                <a href="#"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-info text-center">
                            <h4>{{ $p->nama }}</h4>
                            <span>{{ $p->jabatan }}</span>
                            <p>{{ $p->jadwal_kerja }}</p>
                        </div>
                    </div><!-- End Team Member -->
                @empty
                    <p>Tidak ada data petugas.</p>
                @endforelse
            </div>
        </div>
    </section><!-- /Trainers Section -->

@endsection
