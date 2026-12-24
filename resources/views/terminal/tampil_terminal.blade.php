@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('terminal') ? 'active' : '' }}"><a href="{{ url('/terminal') }}">Beranda</a></li>
<li class="{{ request()->is('terminal/tampil-terminal') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-terminal') }}">Daftar Terminal</a></li>
<li class="{{ request()->is('terminal/tampil-kendaraan') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-kendaraan') }}">Armada Masuk/Keluar</a></li>
<li class="{{ request()->is('terminal/tampil-petugas') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-petugas') }}">Petugas</a></li>
@endsection

@section('title', 'Informasi Terminal')

@section('content')

  <!-- Page Title -->
  <div class="page-title" data-aos="fade">
    <div class="heading">
      <div class="container">
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-8">
            <h1>Informasi Terminal</h1>
            <p class="mb-0">Rencanakan perjalanan Anda dengan cerdas. Akses website Sistem Terminal {{ $instansi->nama_dinas }} sekarang!</p>
          </div>
        </div>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="{{ url('/') }}">Home</a></li>
          <li class="current">Terminal</li>
        </ol>
      </div>
    </nav>
  </div><!-- End Page Title -->

  <!-- Courses List Section -->
  <section id="courses-list" class="section courses-list">
    <div class="container">
      <div class="row">
        @forelse($terminals as $t)
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('assets/img/terminal/' . $t->lokasi . '.jpg') }}" class="img-fluid card-photo" alt="{{ $t->lokasi }}">
              <div class="course-content">
                <h3>{{ $t->lokasi }}</h3>
                <p class="description">{{ $t->alamat }}</p>
                <p class="description">{{ $t->keterangan }}</p>
              </div>
            </div>
          </div>
        @empty
          <p>Tidak ada data terminal.</p>
        @endforelse
      </div>
    </div>
  </section><!-- /Courses List Section -->

@endsection
