@extends('layouts.public', ['breadcrumb' => 'Petugas'])

@section('module_nav')
<li class="{{ request()->is('parkir') ? 'active' : '' }}"><a href="{{ url('/parkir') }}">Beranda</a></li>
<li class="{{ request()->is('parkir/tampil-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-parkir') }}">Lokasi Parkir</a></li>
<li class="{{ request()->is('parkir/daftar-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-parkir') }}">Daftar Parkir</a></li>
<li class="{{ request()->is('parkir/tampil-petugas') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-petugas') }}">Daftar Petugas</a></li>
<li class="{{ request()->is('parkir/daftar-kendaraan') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-kendaraan') }}">Daftar Kendaraan</a></li>
@endsection

@section('title', 'Petugas Parkir — Kontak Petugas ' . $instansi->nama_singkat . '')
@section('meta_description', 'Hubungi petugas parkir ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . ' melalui informasi kontak yang tersedia.')

@section('content')
<div class="page-title" data-aos="fade">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1>Petugas</h1>
                    <p class="mb-0">Hubungi Petugas Parkir {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} melalui informasi kontak yang tersedia.</p>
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
</div>

<section id="trainers" class="section trainers">
    <div class="container">
        <h1>Data Petugas</h1>
        <div class="row gy-5">
            @forelse($petugas as $p)
                <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
                    <div class="member-img">
                        <img src="{{ asset('assets/img/petugas/' . $p->nip . '.jpg') }}" class="img-fluid foto-pegawai" alt="{{ $p->nama }}">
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
                </div>
            @empty
                <p>Tidak ada data petugas.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
