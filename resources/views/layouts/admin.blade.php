<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Workspace') | {{ $instansi->nama_singkat }}</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('assets/vendor/tom-select/tom-select.bootstrap5.min.css') }}">
    <style>
        :root { --aw-sidebar-w: 264px; --aw-blue: #2980b9; --aw-dark: #17233b; }
        .aw-sidebar {
            position: fixed; top: 0; left: 0; bottom: 0; width: var(--aw-sidebar-w);
            background: var(--aw-dark); overflow-y: auto; z-index: 1040;
            transition: transform .25s ease;
        }
        .aw-sidebar .aw-brand {
            display: flex; align-items: center; gap: .6rem;
            padding: 1rem 1.1rem; color: #fff; font-weight: 700; text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,.08); font-size: 1rem;
        }
        .aw-sidebar .aw-brand i { color: #6dd5fa; font-size: 1.4rem; }
        .aw-sidebar .nav-link {
            color: rgba(255,255,255,.75); padding: .55rem 1.1rem; font-size: .9rem;
            display: flex; align-items: center; gap: .6rem; text-decoration: none;
        }
        .aw-sidebar .nav-link:hover { background: rgba(41,128,185,.18); color: #fff !important; }
        .aw-sidebar .nav-link.active { background: var(--aw-blue); color: #fff !important; }
        .aw-sidebar .nav-link i { width: 1.2rem; text-align: center; }
        .aw-sidebar .aw-group {
            color: rgba(255,255,255,.6); font-size: .7rem; text-transform: uppercase;
            letter-spacing: .08em; padding: .9rem 1.1rem .3rem;
        }
        .aw-sidebar .collapse .nav-link { padding-left: 2.4rem; font-size: .85rem; }
        .aw-topbar {
            position: fixed; top: 0; left: var(--aw-sidebar-w); right: 0; height: 58px;
            background: #fff; border-bottom: 1px solid #e5e7eb; display: flex;
            align-items: center; gap: .75rem; padding: 0 1.25rem; z-index: 1030;
        }
        .aw-content { margin-left: var(--aw-sidebar-w); margin-top: 58px; padding: 1.5rem; min-height: calc(100vh - 58px); }
        @media (max-width: 991.98px) {
            .aw-sidebar { transform: translateX(-100%); }
            .aw-sidebar.show { transform: translateX(0); box-shadow: 0 0 40px rgba(0,0,0,.4); }
            .aw-topbar { left: 0; }
            .aw-content { margin-left: 0; }
        }
        /* Standardisasi thumbnail & avatar admin */
        .admin-thumb {
            max-width: 100%; max-height: 180px; width: auto; height: auto;
            object-fit: cover; border-radius: 8px;
        }
        .admin-thumb-sm { max-width: 96px; max-height: 72px; }
        .foto-pegawai-sm {
            flex-shrink: 0; min-width: 64px;
            width: 64px; height: 64px; aspect-ratio: 1 / 1;
            object-fit: cover; object-position: top center; border-radius: 50%;
        }
        img.img-fallback {
            object-fit: contain !important; background: #f1f5f9;
        }
    </style>
    @stack('styles')
</head>
<body data-img-placeholder="{{ asset('assets/img/placeholder.svg') }}">
@php
    $active = $activeMenu ?? '';
    $grpActive = function (string $prefix) use ($active): bool {
        return $active === $prefix || str_starts_with($active, $prefix . '-');
    };
    $isActive = fn (string $key): string => $active === $key ? ' active' : '';
    $openIf = fn (bool $cond): string => $cond ? 'true' : 'false';
    $user = auth()->user();
@endphp

<nav class="aw-sidebar" id="awSidebar">
    <a class="aw-brand" href="{{ url('/dashboard') }}">
        <i class="bi bi-hdd-network"></i> SIM {{ $instansi->nama_singkat }}
    </a>
    <div class="aw-group">Utama</div>
    <a class="nav-link{{ $isActive('dashboard') }}" href="{{ url('/dashboard') }}"><i class="bi bi-grid-1x2"></i> Command Center</a>

    <div class="aw-group">Tata Usaha</div>
    <a class="nav-link{{ $grpActive('tu') ? ' active' : '' }}" data-bs-toggle="collapse" href="#grpTu" role="button" aria-expanded="{{ $openIf($grpActive('tu')) }}">
        <i class="bi bi-briefcase"></i> Tata Usaha <i class="bi bi-chevron-down ms-auto"></i>
    </a>
    <div class="collapse{{ $grpActive('tu') ? ' show' : '' }}" id="grpTu">
        <a class="nav-link{{ $isActive('tu') }}" href="{{ url('/umum/admin') }}">Dashboard TU</a>
        <a class="nav-link{{ $isActive('tu-pelayanan') }}" href="{{ url('/umum/admin/pelayanan') }}">Pelayanan Masyarakat</a>
        <a class="nav-link{{ $isActive('tu-surat') }}" href="{{ url('/umum/admin/disposisi') }}">Disposisi &amp; Surat</a>
        <a class="nav-link{{ $isActive('tu-spt') }}" href="{{ url('/umum/admin/pengawasan') }}">SPT / Pengawasan</a>
        <a class="nav-link{{ $isActive('tu-kepegawaian') }}" href="{{ url('/umum/admin/pegawai') }}">Kepegawaian &amp; Jabatan</a>
        <a class="nav-link{{ $isActive('tu-inventaris') }}" href="{{ url('/umum/admin/pengelolaan') }}">Inventaris &amp; Peminjaman</a>
        <a class="nav-link{{ $isActive('tu-laporan') }}" href="{{ url('/umum/admin/laporan') }}">Laporan Tata Usaha</a>
    </div>

    <div class="aw-group">Pengujian (PKB)</div>
    <a class="nav-link{{ $grpActive('pkb') ? ' active' : '' }}" data-bs-toggle="collapse" href="#grpPkb" role="button" aria-expanded="{{ $openIf($grpActive('pkb')) }}">
        <i class="bi bi-clipboard-check"></i> PKB <i class="bi bi-chevron-down ms-auto"></i>
    </a>
    <div class="collapse{{ $grpActive('pkb') ? ' show' : '' }}" id="grpPkb">
        <a class="nav-link{{ $isActive('pkb') }}" href="{{ url('/pkb/dashboard') }}">Dashboard PKB</a>
        <a class="nav-link{{ $isActive('pkb-mutasi') }}" href="{{ url('/pkb/dashboard?layanan=mutasi') }}">Rekap Mutasi</a>
        <a class="nav-link{{ $isActive('pkb-numpang') }}" href="{{ url('/pkb/dashboard?layanan=numpang') }}">Rekap Numpang Uji</a>
        <a class="nav-link{{ $isActive('pkb-rubah') }}" href="{{ url('/pkb/dashboard?layanan=rubah') }}">Rubah Bentuk &amp; Sifat</a>
        <a class="nav-link{{ $isActive('pkb-pegawai') }}" href="{{ url('/pkb/pegawai') }}">Data Pegawai PKB</a>
    </div>

    <div class="aw-group">Terminal</div>
    <a class="nav-link{{ $grpActive('terminal') ? ' active' : '' }}" data-bs-toggle="collapse" href="#grpTerminal" role="button" aria-expanded="{{ $openIf($grpActive('terminal')) }}">
        <i class="bi bi-bus-front"></i> Terminal <i class="bi bi-chevron-down ms-auto"></i>
    </a>
    <div class="collapse{{ $grpActive('terminal') ? ' show' : '' }}" id="grpTerminal">
        <a class="nav-link{{ $isActive('terminal-data') }}" href="{{ url('/terminal/info') }}">Data Terminal</a>
        <a class="nav-link{{ $isActive('terminal-armada') }}" href="{{ url('/terminal/armada') }}">Armada Masuk &amp; Keluar</a>
        <a class="nav-link{{ $isActive('terminal-laporan') }}" href="{{ url('/terminal/laporan') }}">Petugas &amp; Laporan</a>
        <a class="nav-link{{ $isActive('terminal-pengaturan') }}" href="{{ url('/terminal/pengaturan-biaya') }}">Pengaturan Biaya Retribusi</a>
    </div>

    <div class="aw-group">Parkir</div>
    <a class="nav-link{{ $grpActive('parkir') ? ' active' : '' }}" data-bs-toggle="collapse" href="#grpParkir" role="button" aria-expanded="{{ $openIf($grpActive('parkir')) }}">
        <i class="bi bi-p-square"></i> Parkir <i class="bi bi-chevron-down ms-auto"></i>
    </a>
    <div class="collapse{{ $grpActive('parkir') ? ' show' : '' }}" id="grpParkir">
        <a class="nav-link{{ $isActive('parkir-data') }}" href="{{ url('/parkir/info') }}">Lokasi &amp; Data Parkir</a>
        <a class="nav-link{{ $isActive('parkir-laporan') }}" href="{{ url('/parkir/laporan') }}">Laporan Retribusi</a>
        <a class="nav-link{{ $isActive('parkir-pengaturan') }}" href="{{ url('/parkir/pengaturan-biaya') }}">Pengaturan Biaya Parkir</a>
    </div>

    <div class="aw-group">Lalu Lintas</div>
    <a class="nav-link{{ $grpActive('lalin') ? ' active' : '' }}" data-bs-toggle="collapse" href="#grpLalin" role="button" aria-expanded="{{ $openIf($grpActive('lalin')) }}">
        <i class="bi bi-camera-video"></i> Lalin <i class="bi bi-chevron-down ms-auto"></i>
    </a>
    <div class="collapse{{ $grpActive('lalin') ? ' show' : '' }}" id="grpLalin">
        <a class="nav-link{{ $isActive('lalin-kelola') }}" href="{{ url('/lalin/cctv') }}">Kelola Kamera / Video CCTV</a>
    </div>

    <div class="aw-group">Sistem</div>
    <a class="nav-link{{ $grpActive('sistem') ? ' active' : '' }}" data-bs-toggle="collapse" href="#grpSistem" role="button" aria-expanded="{{ $openIf($grpActive('sistem')) }}">
        <i class="bi bi-gear"></i> Sistem <i class="bi bi-chevron-down ms-auto"></i>
    </a>
    <div class="collapse{{ $grpActive('sistem') ? ' show' : '' }}" id="grpSistem">
        @if($user?->isKepala())
            <a class="nav-link{{ $isActive('sistem-akun') }}" href="{{ url('/pengaturan/akun') }}">Manajemen Akun Admin</a>
            <a class="nav-link{{ $isActive('sistem-audit') }}" href="{{ url('/pengaturan/audit-log') }}">Audit Log Aktivitas</a>
            <a class="nav-link{{ $isActive('sistem-identitas') }}" href="{{ url('/pengaturan/identitas') }}">Identitas Website</a>
        @endif
        <a class="nav-link{{ $isActive('sistem-layanan') }}" href="{{ url('/pengaturan/layanan') }}">Pengaturan Layanan &amp; Testimoni</a>
    </div>
</nav>

<header class="aw-topbar">
    <button class="btn btn-sm btn-outline-secondary d-lg-none" id="awToggle" type="button" aria-label="Menu">
        <i class="bi bi-list"></i>
    </button>
    <nav aria-label="breadcrumb" class="flex-grow-1">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item active">@yield('breadcrumb', 'Admin Workspace')</li>
        </ol>
    </nav>
    <span class="small text-muted d-none d-md-inline">{{ $user?->nama }} — {{ $user?->rules }}</span>
    <a href="{{ url('/') }}" class="btn btn-sm btn-outline-primary d-none d-md-inline-flex">
        <i class="bi bi-box-arrow-up-right me-1"></i> Beranda
    </a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
        </button>
    </form>
</header>

<div class="aw-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('awToggle')?.addEventListener('click', function () {
        document.getElementById('awSidebar').classList.toggle('show');
    });
</script>
<script src="{{ asset('assets/vendor/tom-select/tom-select.complete.min.js') }}"></script>
<script src="{{ asset('assets/js/searchable-select.js') }}"></script>
<script src="{{ asset('assets/js/live-clock.js') }}"></script>
<script src="{{ asset('assets/js/img-fallback.js') }}"></script>
@stack('scripts')
</body>
</html>
