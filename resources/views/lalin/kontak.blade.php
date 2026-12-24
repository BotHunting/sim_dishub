@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('lalin') ? 'active' : '' }}"><a href="{{ url('/lalin') }}">Beranda</a></li>
<li class="{{ request()->is('lalin/live') ? 'active' : '' }}"><a href="{{ url('/lalin/live') }}">Live CCTV</a></li>
<li class="{{ request()->is('lalin/layanan') ? 'active' : '' }}"><a href="{{ url('/lalin/layanan') }}">Layanan</a></li>
<li class="{{ request()->is('lalin/kontak') ? 'active' : '' }}"><a href="{{ url('/lalin/kontak') }}">Kontak &amp; Pengaduan</a></li>
@endsection

@section('title', 'Kontak Kami — ' . $instansi->nama_singkat . '')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Kontak Kami</h1>
                        <p class="mb-0">Hubungi kami untuk pertanyaan, laporan, atau saran terkait layanan CCTV di {{ $instansi->nama_singkat }}.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Kontak</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <div class="col-lg-6">
                    <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="200">
                        <i class="bi bi-geo-alt"></i>
                        <h3>Alamat</h3>
                        <p>{{ $instansi->alamat . ', ' . $instansi->kode_pos }}</p>
                    </div>
                </div><!-- End Info Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="300">
                        <i class="bi bi-telephone"></i>
                        <h3>Telepon</h3>
                        <p>{{ $instansi->telepon }}</p>
                    </div>
                </div><!-- End Info Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="400">
                        <i class="bi bi-envelope"></i>
                        <h3>Email</h3>
                        <p>{{ $instansi->email }}</p>
                    </div>
                </div><!-- End Info Item -->

            </div>

            <div class="row gy-4 mt-1">
                <div class="col-lg-12" data-aos="fade-up" data-aos-delay="300">
                    <form action="{{ route('lalin.kontak.store') }}" method="post" class="php-email-form">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <input type="text" name="nama" class="form-control" placeholder="Nama Anda" value="{{ old('nama') }}" required>
                                @error('nama')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" name="email" placeholder="Email Anda" value="{{ old('email') }}" required>
                                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-12">
                                <input type="text" class="form-control" name="subjek" placeholder="Subjek" value="{{ old('subjek') }}" required>
                                @error('subjek')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-12">
                                <textarea class="form-control" name="pesan" rows="6" placeholder="Pesan" required>{{ old('pesan') }}</textarea>
                                @error('pesan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-12 text-center">
                                @if (!empty($message))
                                    <div class="alert alert-info my-3">{{ $message }}</div>
                                @endif
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Pesan Anda telah terkirim. Terima kasih!</div>
                                <button type="submit">Kirim Pesan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section><!-- /Contact Section -->
@endsection
