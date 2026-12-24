@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('lalin') ? 'active' : '' }}"><a href="{{ url('/lalin') }}">Beranda</a></li>
<li class="{{ request()->is('lalin/live') ? 'active' : '' }}"><a href="{{ url('/lalin/live') }}">Live CCTV</a></li>
<li class="{{ request()->is('lalin/layanan') ? 'active' : '' }}"><a href="{{ url('/lalin/layanan') }}">Layanan</a></li>
<li class="{{ request()->is('lalin/kontak') ? 'active' : '' }}"><a href="{{ url('/lalin/kontak') }}">Kontak &amp; Pengaduan</a></li>
@endsection

@section('title', 'Layanan CCTV — ' . $instansi->nama_singkat . '')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Layanan CCTV</h1>
                        <p class="mb-0">Informasi mengenai layanan pemantauan CCTV di {{ $instansi->nama_singkat }} untuk mendukung transparansi, efisiensi, dan keamanan.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Layanan</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <section id="layanan-info" class="section">
        <div class="container" data-aos="fade-up">
            <div class="row gy-4">
                <div class="col-lg-12">

                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h3 class="card-title">Manfaat CCTV Pelayanan</h3>
                            <p class="card-text">{{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} menyediakan fasilitas CCTV untuk memantau berbagai aktivitas pelayanan dan pengujian kendaraan bermotor di kantor. Dengan adanya CCTV, diharapkan pelayanan dapat berjalan lebih transparan dan aman. Berikut adalah beberapa manfaat CCTV di kantor kami:</p>
                            <ul>
                                <li>Memonitor jalannya pelayanan pengujian kendaraan secara real-time.</li>
                                <li>Meningkatkan keamanan di area kantor.</li>
                                <li>Mendokumentasikan proses pengujian kendaraan bermotor.</li>
                                <li>Mendukung pengawasan operasional yang lebih efisien.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h3 class="card-title">Pengaduan Masyarakat</h3>
                            <p class="card-text">Untuk meningkatkan kualitas pelayanan, masyarakat dapat melaporkan masalah atau keluhan terkait pengujian kendaraan atau pengawasan yang berkaitan dengan CCTV yang ada. Berikut adalah cara pengaduan yang dapat dilakukan:</p>
                            <ul>
                                <li>Melalui Funpage Facebook <a href="https://www.facebook.com/dishub.fakfak" target="_blank">Disini</a></li>
                                <li>Melalui email ke alamat <a href="mailto:{{ $instansi->email }}">{{ $instansi->email }}</a></li>
                                <li>Melalui hotline ATCS di nomor telepon <b>{{ $instansi->telepon }}</b></li>
                            </ul>
                            <p>Semua pengaduan yang diterima akan ditindaklanjuti untuk memastikan pelayanan berjalan dengan baik dan sesuai dengan harapan masyarakat.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
