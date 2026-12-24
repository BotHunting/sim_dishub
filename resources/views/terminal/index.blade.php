@extends('layouts.public', ['breadcrumb' => 'Terminal'])

@section('module_nav')
<li class="{{ request()->is('terminal') ? 'active' : '' }}"><a href="{{ url('/terminal') }}">Beranda</a></li>
<li class="{{ request()->is('terminal/tampil-terminal') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-terminal') }}">Daftar Terminal</a></li>
<li class="{{ request()->is('terminal/tampil-kendaraan') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-kendaraan') }}">Armada Masuk/Keluar</a></li>
<li class="{{ request()->is('terminal/tampil-petugas') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-petugas') }}">Petugas</a></li>
@endsection

@section('title', 'Terminal Penumpang — ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')

@section('content')

  <!-- Hero Section -->
  <section id="hero" class="hero section">

    <img src="{{ asset('assets/img/hero-bg.jpg') }}" class="hero-banner-img" alt="" data-aos="fade-in">

    <div class="container">
      <h2 data-aos="fade-up" data-aos-delay="100">Terminal Penumpang,<br>{{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}</h2>
      <p data-aos="fade-up" data-aos-delay="200">Bingung mau bepergian jauh tapi takut kehabisan tiket? Atau pusing cari
        informasi seputar terminal? Website Sistem Terminal {{ $instansi->nama_dinas }} hadir sebagai solusi cerdas untuk Anda!
      </p>
      <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
        @auth
          <a href="{{ url('/terminal/tambah-kendaraan') }}" class="btn-get-started">Tambah Kendaraan</a>
        @else
          <a href="{{ url('/terminal/tampil-terminal') }}" class="btn-get-started">Lihat Terminal</a>
        @endauth
      </div>
    </div>

  </section><!-- /Hero Section -->

  <!-- About Section -->
  <section id="about" class="about section">

    <div class="container">

      <div class="row gy-4">

        <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
          <img src="{{ asset('assets/img/about.jpg') }}" class="img-fluid content-photo" alt="">
        </div>

        <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">
          <h3>Bernavigasi Lancar di Terminal - Website Sistem Terminal {{ $instansi->nama_dinas }}!</h3>
          <p class="fst-italic">
            Selamat datang di website resmi Sistem Terminal {{ $instansi->nama_dinas }}! Di sini, perjalanan Anda akan terasa
            lebih mudah dan terencana. Website kami dirancang khusus untuk memenuhi kebutuhan Anda, para pengguna setia
            terminal.</p>
          <ul>
            <li><i class="bi bi-check-circle"></i> <span>Statistik Real-time: Lihat statistik jumlah penumpang,
                kendaraan, dan pendapatan terminal secara langsung.</span></li>
            <li><i class="bi bi-check-circle"></i> <span>Tetap Terhubung: Dapatkan berita terbaru terkait terminal dan
                {{ $instansi->nama_dinas }}.</span></li>
            <li><i class="bi bi-check-circle"></i> <span>Jangkau Kami: Hubungi {{ $instansi->nama_dinas }} dan terminal melalui
                informasi kontak yang tersedia.</span></li>
          </ul>
          <a href="#" class="read-more"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
        </div>

      </div>

    </div>

  </section><!-- /About Section -->

  <!-- Counts Section -->
  <section id="counts" class="section counts">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="row gy-4">

        <div class="col-lg-3 col-md-6">
          <div class="stats-item text-center w-100 h-100">
            <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_petugas }}"
              data-purecounter-duration="1" class="purecounter"></span>
            <p>Petugas</p>
          </div>
        </div><!-- End Stats Item -->

        <div class="col-lg-3 col-md-6">
          <div class="stats-item text-center w-100 h-100">
            <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_terminal }}"
              data-purecounter-duration="1" class="purecounter"></span>
            <p>Terminal</p>
          </div>
        </div><!-- End Stats Item -->

        <div class="col-lg-3 col-md-6">
          <div class="stats-item text-center w-100 h-100">
            <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_armada }}"
              data-purecounter-duration="1" class="purecounter"></span>
            <p>Armada</p>
          </div>
        </div><!-- End Stats Item -->

        <div class="col-lg-3 col-md-6">
          <div class="stats-item text-center w-100 h-100">
            <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_berangkat }}"
              data-purecounter-duration="1" class="purecounter"></span>
            <p>Berangkat</p>
          </div>
        </div><!-- End Stats Item -->

      </div>

    </div>

  </section><!-- /Counts Section -->

  <!-- Why Us Section -->
  <section id="why-us" class="section why-us">

    <div class="container">

      <div class="row gy-4">

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="why-box">
            <h3>Rencanakan perjalanan Anda dengan cerdas</h3>
            <p>
              Website ini juga responsif, sehingga dapat diakses dengan mudah melalui smartphone, tablet, maupun
              komputer Anda.
            </p>
            <div class="text-center">
              <a href="#" class="more-btn"><span>Learn More</span> <i class="bi bi-chevron-right"></i></a>
            </div>
          </div>
        </div><!-- End Why Box -->

        <div class="col-lg-8 d-flex align-items-stretch">
          <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">

            <div class="col-xl-4">
              <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                <i class="bi bi-clipboard-data"></i>
                <h4>Terminal Sekitar Anda</h4>
                <p>Cari tahu alamat, jam operasional, dan fasilitas terminal yang dikelola {{ $instansi->nama_dinas }}</p>
              </div>
            </div><!-- End Icon Box -->

            <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
              <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                <i class="bi bi-gem"></i>
                <h4>Menuju Tujuan Tepat Waktu</h4>
                <p>Akses jadwal keberangkatan dan informasi trayek dengan mudah</p>
              </div>
            </div><!-- End Icon Box -->

            <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
              <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                <i class="bi bi-inboxes"></i>
                <h4>Layanan Lengkap</h4>
                <p>Pelajari berbagai layanan yang tersedia di terminal, seperti pembelian tiket, penitipan barang, dan
                  pusat informasi perjalanan</p>
              </div>
            </div><!-- End Icon Box -->

          </div>
        </div>

      </div>

    </div>

  </section><!-- /Why Us Section -->

@endsection
