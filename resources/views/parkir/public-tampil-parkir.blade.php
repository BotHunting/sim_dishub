@extends('layouts.public', ['breadcrumb' => 'Parkir'])

@section('module_nav')
<li class="{{ request()->is('parkir') ? 'active' : '' }}"><a href="{{ url('/parkir') }}">Beranda</a></li>
<li class="{{ request()->is('parkir/tampil-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-parkir') }}">Lokasi Parkir</a></li>
<li class="{{ request()->is('parkir/daftar-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-parkir') }}">Daftar Parkir</a></li>
<li class="{{ request()->is('parkir/tampil-petugas') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-petugas') }}">Daftar Petugas</a></li>
<li class="{{ request()->is('parkir/daftar-kendaraan') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-kendaraan') }}">Daftar Kendaraan</a></li>
@endsection

@section('title', 'Informasi Parkir — Lokasi Parkir ' . $instansi->nama_singkat . '')
@section('meta_description', 'Temukan tempat parkir terdekat dengan mudah. Parkir mudah dan aman di ' . $instansi->nama_daerah . '.')

@section('content')
<div class="page-title" data-aos="fade">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1>Informasi Parkir</h1>
                    <p class="mb-0">Temukan Tempat Parkir Terdekat dengan Mudah. Parkir Mudah dan Aman di {{ $instansi->nama_daerah }}!</p>
                </div>
            </div>
        </div>
    </div>
    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li class="current">Parkir</li>
            </ol>
        </div>
    </nav>
</div>

<section id="courses-list" class="section courses-list">
    <div class="container">
        <div class="row">
            @forelse($parkir as $p)
                <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="course-item">
                        <img src="{{ asset('assets/img/parkir/' . $p->lokasi . '.jpg') }}" class="img-fluid card-photo" alt="{{ $p->lokasi }}">
                        <div class="course-content">
                            <h3>{{ $p->lokasi }}</h3>
                            <p class="description">{{ $p->alamat }}</p>
                            <p class="description">{{ $p->keterangan }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p>Tidak ada data Parkir.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
