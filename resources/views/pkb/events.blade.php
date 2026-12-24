@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('pkb') ? 'active' : '' }}"><a href="{{ url('/pkb') }}">Beranda</a></li>
<li class="{{ request()->is('pkb/pengajuan') ? 'active' : '' }}"><a href="{{ url('/pkb/pengajuan') }}">Pengajuan</a></li>
<li class="{{ request()->is('pkb/cek-status') ? 'active' : '' }}"><a href="{{ url('/pkb/cek-status') }}">Cek Status</a></li>
@endsection

@section('title', 'Pelayanan — PKB ' . $instansi->nama_singkat . '')
@section('meta_description', 'Jam pelayanan ' . $instansi->nama_singkat . ' — pelayanan administrasi dan pelaksanaan pengujian kendaraan bermotor.')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Pelayanan</h1>
                        <p class="mb-0">{{ $instansi->nama_singkat }} berkomitmen untuk memberikan pelayanan yang mudah diakses bagi masyarakat. Kami menyediakan jam pelayanan yang fleksibel untuk memudahkan Anda dalam mengurus pengujian kendaraan bermotor.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/pkb') }}">Beranda</a></li>
                    <li class="current">Pelayanan</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Events Section -->
    <section id="events" class="events section">

        <div class="container" data-aos="fade-up">

            <div class="row">
                <div class="col-md-6 d-flex align-items-stretch">
                    <div class="card">
                        <div class="card-img">
                            <img src="{{ asset('assets/img/events-item-1.jpg') }}" class="card-photo" alt="...">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><a href="">Pelayanan Administrasi</a></h5>
                            <p class="fst-italic text-center">Senin - Jumat: 08:00 - 12:00 WIB</p>
                            <p class="card-text">{{ $instansi->nama_singkat }} berkomitmen untuk memberikan pelayanan terbaik bagi masyarakat. Kami menyediakan jam pelayanan yang fleksibel untuk memudahkan Anda dalam mengurus pengujian kendaraan bermotor</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-stretch">
                    <div class="card">
                        <div class="card-img">
                            <img src="{{ asset('assets/img/events-item-2.jpg') }}" class="card-photo" alt="...">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><a href="">Pelaksanaan Pengujian</a></h5>
                            <p class="fst-italic text-center">Senin - Jumat: 09:00 - Selesai</p>
                            <p class="card-text">Kami sarankan Anda untuk datang lebih awal untuk menghindari antrian panjang</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </section><!-- /Events Section -->
@endsection
