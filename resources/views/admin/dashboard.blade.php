@extends('layouts.admin', ['activeMenu' => 'dashboard', 'breadcrumb' => 'Command Center'])

@section('title', 'Command Center — Admin Workspace')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Selamat datang, {{ auth()->user()->username }}</h1>
        <p class="text-muted mb-0">Peran: <span class="badge bg-primary">{{ $role_label }}</span> — berikut hal yang perlu tindakan Anda.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ url('/umum/admin/tambah-surat') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Surat</a>
        <a href="{{ url('/umum/admin/pelayanan') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i> Pelayanan</a>
        <a href="{{ url('/pkb/pengajuan') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i> Input PKB</a>
        <a href="{{ url('/lalin/cctv') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i> Upload CCTV</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ url('/umum/admin/pelayanan') }}" class="text-decoration-none">
            <div class="card border-warning h-100"><div class="card-body text-center">
                <h2 class="mb-0 text-warning">{{ $stat['pelayanan_pending'] }}</h2>
                <small class="text-muted">Pelayanan Pending</small>
            </div></div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ url('/umum/admin/disposisi') }}" class="text-decoration-none">
            <div class="card border-warning h-100"><div class="card-body text-center">
                <h2 class="mb-0 text-warning">{{ $stat['disposisi_pending'] }}</h2>
                <small class="text-muted">Disposisi Belum Selesai</small>
            </div></div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ url('/umum/admin/peminjaman') }}" class="text-decoration-none">
            <div class="card border-info h-100"><div class="card-body text-center">
                <h2 class="mb-0 text-info">{{ $stat['pinjaman_aktif'] }}</h2>
                <small class="text-muted">Peminjaman Aktif</small>
            </div></div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ url('/pkb/dashboard') }}" class="text-decoration-none">
            <div class="card border-danger h-100"><div class="card-body text-center">
                <h2 class="mb-0 text-danger">{{ $stat['pkb_pending'] }}</h2>
                <small class="text-muted">Pengajuan PKB</small>
            </div></div>
        </a>
    </div>
</div>

<h5 class="mb-3">Modul Kerja</h5>
<div class="row g-3">
    @php
        $modul = [
            ['Tata Usaha', 'Surat, disposisi, kepegawaian & inventaris', '/umum/admin', 'bi-briefcase', '#5578ff'],
            ['Terminal & Angkutan', 'Armada, retribusi & jadwal terminal', '/terminal/info-terminal', 'bi-bus-front', '#e80368'],
            ['Perparkiran & Retribusi', 'Lokasi parkir, pembayaran & laporan', '/parkir/info', 'bi-p-circle', '#47aeff'],
            ['Pengujian Kendaraan (PKB)', 'Rekomendasi mutasi, numpang uji & rubah', '/pkb/dashboard', 'bi-car-front', '#e361ff'],
            ['Lalu Lintas & CCTV', 'Live CCTV, ATCS & rekayasa lalu lintas', '/lalin/cctv', 'bi-camera-video', '#ffbb2c'],
        ];
    @endphp
    @foreach($modul as [$judul, $desc, $url, $icon, $warna])
        <div class="col-lg-4 col-md-6">
            <a href="{{ url($url) }}" class="text-decoration-none">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi {{ $icon }} fs-2" style="color:{{ $warna }}"></i>
                        <div>
                            <h6 class="mb-1">{{ $judul }}</h6>
                            <p class="text-muted small mb-0">{{ $desc }}</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach

    @if($is_admin)
        <div class="col-lg-4 col-md-6">
            <a href="{{ url('/pengaturan/akun') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100 border-primary">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi bi-gear fs-2 text-primary"></i>
                        <div>
                            <h6 class="mb-1">Pengaturan Sistem</h6>
                            <p class="text-muted small mb-0">Manajemen akun admin, testimoni &amp; layanan.</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endif
</div>
@endsection
