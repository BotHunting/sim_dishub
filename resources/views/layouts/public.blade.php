<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'Sistem Informasi ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah)</title>
    <meta name="description" content="@yield('meta_description', 'Sistem Informasi ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah)">

    <link rel="icon" href="{{ $instansi->favicon_path ? asset($instansi->favicon_path) : asset('assets/img/favicon.png') }}" type="image/png">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/css/main.css') }}?v={{ filemtime(public_path('assets/css/main.css')) }}" rel="stylesheet">
    @stack('styles')
</head>

<body>
    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto">
                <h1 class="">{{ $instansi->nama_singkat }}</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                @hasSection('module_nav')
                    @yield('module_nav')
                @else
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li class="dropdown has-dropdown"><a href="#"><span>Layanan Publik</span> <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <li><a href="{{ url('/umum') }}">Pelayanan Umum &amp; Surat</a></li>
                            <li><a href="{{ url('/terminal') }}">Terminal &amp; Angkutan</a></li>
                            <li><a href="{{ url('/parkir') }}">Perparkiran &amp; Retribusi</a></li>
                            <li><a href="{{ url('/pkb') }}">Pengujian Kendaraan (PKB)</a></li>
                            <li><a href="{{ url('/lalin') }}">Lalu Lintas &amp; CCTV</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ url('/publik/transparansi') }}">Transparansi Data</a></li>
                    <li class="dropdown has-dropdown"><a href="#"><span>Profil &amp; Kontak</span> <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <li><a href="{{ url('/publik/tentang') }}">Tentang {{ $instansi->nama_dinas }}</a></li>
                            <li><a href="{{ url('/publik/pegawai') }}">Direktori Pegawai</a></li>
                            <li><a href="{{ url('/publik/kontak') }}">Kontak &amp; Aduan</a></li>
                            <li><a href="{{ $instansi->website }}" target="_blank">Pemda {{ $instansi->nama_daerah }}</a></li>
                            <li><a href="https://www.facebook.com/dishub.fakfak" target="_blank">Facebook</a></li>
                            <li><a href="https://discord.gg/Zuh4ES92Hm" target="_blank">Discord</a></li>
                            @auth
                                @if(auth()->user()->rules !== 'Staff')
                                    <li><a href="{{ url('/pengaturan/layanan') }}">Setting</a></li>
                                @endif
                            @endauth
                        </ul>
                    </li>
                @endif
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            @auth
                <a class="btn-getstarted" href="{{ url('/dashboard') }}">Dashboard Kerja</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-getstarted" style="border:none;background:none;cursor:pointer;">Logout</button>
                </form>
            @elseif(request()->is('/') || request()->is('index.php'))
                <a class="btn-getstarted" href="{{ route('login') }}">Login Petugas</a>
            @endauth

        </div>
    </header>

    <main class="main">
        @yield('content')
    </main>

    <footer id="footer" class="footer position-relative">
        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="{{ url('/') }}" class="logo d-flex align-items-center">
                        <span class="">{{ $instansi->nama_singkat }}</span>
                    </a>
                    <div class="footer-contact pt-3">
                        <p>{{ $instansi->alamat }}</p>
                        <p>{{ $instansi->nama_daerah }}, Papua Barat {{ $instansi->kode_pos }}</p>
                        <p class="mt-3"><strong>Telepon:</strong> <span>{{ $instansi->telepon }}</span></p>
                        <p><strong>Email:</strong> <span>{{ $instansi->email }}</span></p>
                        <p><strong>Website:</strong> <span>{{ $instansi->website }}</span></p>
                    </div>
                    <div class="social-links d-flex mt-4">
                        <a href="{{ $instansi->website }}" target="_blank"><i class="bi bi-twitter"></i></a>
                        <a href="https://www.facebook.com/dishub.fakfak" target="_blank"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/dishubkab.fakfak/" target="_blank"><i class="bi bi-instagram"></i></a>
                        <a href="https://fakfakkab.go.id/" target="_blank"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="{{ url('/') }}">Beranda</a></li>
                        <li><a href="{{ url('/publik/tentang') }}">Tentang {{ $instansi->nama_dinas }}</a></li>
                        <li><a href="{{ url('/publik/courses') }}">Layanan</a></li>
                        <li><a href="{{ url('/publik/pegawai') }}">Pegawai</a></li>
                        <li><a href="{{ url('/publik/kontak') }}">Kontak</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Layanan Kami</h4>
                    <ul>
                        <li><a href="{{ url('/umum') }}">Umum</a></li>
                        <li><a href="{{ url('/terminal') }}">Terminal</a></li>
                        <li><a href="{{ url('/parkir') }}">Parkir</a></li>
                        <li><a href="http://ngekironline.co.id/" target="_blank">Pengujian</a></li>
                        <li><a href="{{ url('/lalin') }}">Lalu Lintas</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-12 footer-newsletter">
                    <h4>INDEKS KEPUASAN MASYARAKAT</h4>
                    <p>Partisipasi Anda sangat berarti bagi kami. Silakan isi survei kami untuk membantu kami meningkatkan layanan kami.</p>
                    <form action="https://forms.gle/SVx2djjqmf2eywyL9" target="_blank">
                        <input type="submit" value="Isi Survey" class="btn btn-primary">
                    </form>
                </div>
            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>&copy; {{ date('Y') }} Sistem Informasi {{ $instansi->nama_dinas }} {{ $instansi->nama_daerah }}</p>
            <div class="credits">
                <a href="https://bot-hunting.vercel.app/" target="_blank" rel="noopener noreferrer">
                    Bot Hunting Company Limited
                </a>
            </div>
        </div>
    </footer>

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
    <div id="preloader"></div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/vehicle-format.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>
