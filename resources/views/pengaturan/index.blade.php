@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')
@section('breadcrumb', 'Pengaturan Sistem')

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
                    <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Menu Pengaturan</h5>
                    @if (auth()->user()->isKepala())
                        <a href="{{ route('pengaturan.akun') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-people me-1"></i>Manajemen Akun</a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($menuPengaturan as [$slug, $judul, $desc, $icon, $warna])
                            <div class="col-md-6 col-lg-4">
                                <a href="{{ route('pengaturan.layanan.index', $slug) }}" class="card border h-100 text-decoration-none text-reset">
                                    <div class="card-body d-flex align-items-start gap-3">
                                        <div class="rounded-circle bg-{{ $warna }} bg-opacity-10 text-{{ $warna === 'warning' ? 'dark' : $warna }} d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px">
                                            <i class="bi {{ $icon }} fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $judul }}</div>
                                            <div class="text-muted small">{{ $desc }}</div>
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
