@extends('layouts.admin')

@section('title', 'Pengaturan Layanan & Testimoni')
@section('breadcrumb', 'Pengaturan Layanan & Testimoni')

@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-briefcase me-2"></i>Pengaturan Layanan &amp; Testimoni</h5>
                    <a href="{{ route('pengaturan.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Pengaturan</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($menu as $m)
                            <div class="col-md-6 col-lg-4">
                                <a href="{{ route('pengaturan.layanan.index', $m['slug']) }}" class="card border h-100 text-decoration-none text-reset">
                                    <div class="card-body d-flex align-items-start gap-3">
                                        <div class="rounded-circle bg-{{ $m['warna'] }} bg-opacity-10 text-{{ $m['warna'] === 'warning' ? 'dark' : $m['warna'] }} d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px">
                                            <i class="bi {{ $m['icon'] }} fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $m['judul'] }}</div>
                                            <div class="text-muted small">{{ $m['desc'] }}</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
