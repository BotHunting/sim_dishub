@extends('layouts.public')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section">
        <img src="{{ asset('assets/img/hero-bg.jpg') }}" class="hero-banner-img" alt="" data-aos="fade-in">
        <div class="container">
            <h2 data-aos="fade-up" data-aos-delay="100">Sistem Informasi,<br>{{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}</h2>
            <p data-aos="fade-up" data-aos-delay="200">{{ $instansi->tagline_hero }}</p>
            <div class="hero-actions" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ url('/umum') }}" class="btn-get-started">Ajukan / Cek Layanan</a>
                <a href="{{ url('/publik/transparansi') }}" class="btn-hero-ghost">Transparansi Data <i class="bi bi-arrow-right"></i></a>
            </div>
            <nav class="sim-chips" aria-label="Pintasan layanan" data-aos="fade-up" data-aos-delay="400">
                <a class="sim-chip" href="{{ url('/pkb/cek-status') }}"><i class="bi bi-clipboard2-check"></i> Cek Status PKB</a>
                <a class="sim-chip" href="{{ url('/parkir/tampil-parkir') }}"><i class="bi bi-p-square"></i> Lokasi Parkir</a>
                <a class="sim-chip" href="{{ url('/terminal') }}"><i class="bi bi-bus-front"></i> Jadwal / Armada Terminal</a>
                <a class="sim-chip" href="{{ url('/lalin/live') }}"><i class="bi bi-camera-video"></i> Live CCTV</a>
                <a class="sim-chip" href="{{ url('/umum') }}"><i class="bi bi-building"></i> Pelayanan Umum</a>
            </nav>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about section">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
                    <img src="{{ asset('assets/img/about.jpg') }}" class="img-fluid content-photo" alt="">
                </div>
                <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">
                    <h3>Visi dan Misi</h3>
                    <p class="fst-italic">
                        Menjadi {{ $instansi->nama_dinas }} yang unggul dalam mewujudkan sistem transportasi yang aman, efisien,
                        dan berkelanjutan untuk mendukung pembangunan daerah {{ $instansi->nama_daerah }}.
                    </p>
                    <ul>
                        <li><i class="bi bi-check-circle"></i> <span>Meningkatkan kualitas pelayanan dan keselamatan transportasi.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Mengembangkan sistem transportasi yang terintegrasi dan berkelanjutan.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Meningkatkan peran serta masyarakat dalam penyelenggaraan transportasi.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Mewujudkan tata kelola pemerintahan yang baik dan bersih di bidang perhubungan.</span></li>
                    </ul>
                    <a href="{{ url('/publik/tentang') }}" class="read-more"><span>Selengkapnya</span><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Counts Section -->
    <section id="counts" class="section counts">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span class="sim-kpi-icon"><i class="bi bi-people"></i></span>
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pegawai }}" data-purecounter-duration="1" class="purecounter">{{ $total_pegawai }}</span>
                        <p class="">Pegawai</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span class="sim-kpi-icon"><i class="bi bi-clipboard2-pulse"></i></span>
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pelayanan }}" data-purecounter-duration="1" class="purecounter">{{ $total_pelayanan }}</span>
                        <p class="">Pelayanan</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span class="sim-kpi-icon"><i class="bi bi-patch-check"></i></span>
                        <span data-purecounter-start="0" data-purecounter-end="{{ $total_pelayanan_approved }}" data-purecounter-duration="1" class="purecounter">{{ $total_pelayanan_approved }}</span>
                        <p class="">Selesai</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span class="sim-kpi-icon"><i class="bi bi-box-seam"></i></span>
                        <span data-purecounter-start="0" data-purecounter-end="{{ $jumlah_inventaris }}" data-purecounter-duration="1" class="purecounter">{{ $jumlah_inventaris }}</span>
                        <p class="">Inventaris</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section id="why-us" class="section why-us">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="why-box">
                        <h3>{{ $instansi->nama_singkat }}</h3>
                        <p>
                            {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} selalu berbenah dan berinovasi untuk memberikan pelayanan
                            terbaik bagi masyarakat. Mari bersama-sama membangun {{ $instansi->nama_daerah }} yang terhubung, aman, dan nyaman
                            untuk masa depan yang lebih gemilang.
                        </p>
                        <div class="text-center">
                            <a href="{{ url('/publik/tentang') }}" class="more-btn"><span>Selengkapnya</span> <i class="bi bi-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 d-flex align-items-stretch">
                    <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-clipboard-data"></i>
                                <h4>Pengembangan Sarpras</h4>
                                <p>{{ $instansi->tagline_hero }}</p>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-gem"></i>
                                <h4>Perizinan</h4>
                                <p>Melangkah Maju Bersama: Dapatkan Izin Usaha Transportasi Anda dengan Mudah dan Cepat</p>
                            </div>
                        </div>
                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-inboxes"></i>
                                <h4>Penegakan Hukum</h4>
                                <p>Tertib Lalu Lintas, {{ $instansi->nama_daerah }} Makin Keren: Bersama Menjaga Keselamatan dan Kenyamanan di Jalan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Layanan</h2>
                <p>Pelayanan {{ $instansi->nama_dinas }}</p>
            </div>
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="features-item">
                        <span class="sim-badge">Aktif</span>
                        <i class="bi bi-building"></i>
                        <h3><a href="{{ url('/umum') }}" class="stretched-link">Pelayanan Umum</a></h3>
                        <p>Layanan administrasi, surat menyurat, dan informasi umum</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="features-item">
                        <span class="sim-badge">Aktif</span>
                        <i class="bi bi-truck"></i>
                        <h3><a href="{{ url('/terminal') }}" class="stretched-link">Terminal</a></h3>
                        <p>Layanan terminal, retribusi, dan manajemen angkutan</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="features-item">
                        <span class="sim-badge">Aktif</span>
                        <i class="bi bi-p-square"></i>
                        <h3><a href="{{ url('/parkir') }}" class="stretched-link">Perparkiran</a></h3>
                        <p>Layanan parkir, retribusi, dan manajemen area parkir</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="features-item">
                        <span class="sim-badge">Aktif</span>
                        <i class="bi bi-clipboard-check"></i>
                        <h3><a href="{{ url('/pkb') }}" class="stretched-link">Pengujian Kendaraan</a></h3>
                        <p>Layanan uji berkala, numpang uji, dan mutasi kendaraan</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="features-item">
                        <span class="sim-badge">Aktif</span>
                        <i class="bi bi-signpost-split"></i>
                        <h3><a href="{{ url('/lalin') }}" class="stretched-link">Lalu Lintas</a></h3>
                        <p>Manajemen lalu lintas dan rekayasa jalan</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                    <div class="features-item">
                        <span class="sim-badge">Terbuka</span>
                        <i class="bi bi-eye"></i>
                        <h3><a href="{{ url('/publik/transparansi') }}" class="stretched-link">Transparansi Data</a></h3>
                        <p>Akses data pelayanan, retribusi, dan kepegawaian secara terbuka</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section id="courses" class="courses section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Layanan</h2>
            <p class="">Layanan Unggulan</p>
        </div>
        <div class="container">
            <div class="row">
                @forelse($testimoni_pelayanan as $row)
                    @php
                        $nama_layanan = mb_strtolower((string) $row->nama);
                        $url_layanan = str_contains($nama_layanan, 'parkir') ? url('/parkir')
                            : (str_contains($nama_layanan, 'terminal') ? url('/terminal')
                            : ((str_contains($nama_layanan, 'kendaraan') || str_contains($nama_layanan, 'pengujian')) ? url('/pkb')
                            : url('/publik/events')));
                    @endphp
                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                        <div class="course-item">
                            <img src="{{ asset('assets/img/pelayanan/' . $row->gambar) }}" class="img-fluid card-photo" alt="">
                            <div class="course-content">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <p class="category">{{ $row->sebutan }}</p>
                                    <p class="price">Rp {{ number_format((float)($row->harga ?? 0), 0, ',', '.') }}</p>
                                </div>
                                <h3><a href="{{ $url_layanan }}">{{ $row->nama }}</a></h3>
                                <p class="description">{{ $row->keterangan }}</p>
                                <div class="trainer d-flex justify-content-between align-items-center">
                                    <div class="trainer-profile d-flex align-items-center">
                                        <img src="{{ asset('assets/img/trainers/' . $row->foto) }}" class="img-fluid foto-pegawai-sm" alt="">
                                        <a href="{{ url('/publik/pegawai') }}" class="trainer-link">{{ $row->pejabat }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Data tidak ditemukan.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Trainers Index Section -->
    <section id="trainers-index" class="section trainers-index">
        <div class="container section-title" data-aos="fade-up">
            <h2>Testimoni</h2>
            <p class="">Apa Kata Masyarakat</p>
        </div>
        <div class="container">
            <div class="row">
                @forelse($testimoni_home as $row)
                    <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                        <div class="member">
                            <img src="{{ asset('assets/img/testihome/' . $row->foto) }}" class="img-fluid foto-pegawai" alt="">
                            <div class="member-content">
                                <h4>{{ $row->nama }}</h4>
                                <span>{{ $row->jabatan }}</span>
                                <p>{{ $row->keterangan }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Belum ada testimoni.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
