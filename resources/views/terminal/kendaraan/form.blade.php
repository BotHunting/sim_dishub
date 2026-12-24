@extends('layouts.admin', ['activeMenu' => 'terminal-armada', 'breadcrumb' => $mode === 'masuk' ? 'Catat Armada Masuk' : 'Catat Armada Keluar'])

@section('title', $mode === 'masuk' ? 'Catat Armada Masuk' : 'Catat Armada Keluar')

@section('content')
@php $isMasuk = $mode === 'masuk'; @endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-{{ $isMasuk ? 'box-arrow-in-down' : 'box-arrow-up' }} me-2 {{ $isMasuk ? 'text-success' : 'text-warning' }}"></i>{{ $isMasuk ? 'Catat Kendaraan Masuk' : 'Catat Kendaraan Keluar' }}</h5>
                    <div>
                        <a href="{{ url('/terminal/tambah-kendaraan') }}?return={{ urlencode(request()->getRequestUri()) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-grid me-1"></i>Input Cepat</a>
                        <a href="{{ $returnUrl }}" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Lihat Data</a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('flash_success'))
                        <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    @endif
                    @if(session('flash_error'))
                        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    @endif
                    @if($isMasuk)
                        @include('terminal.partials.form_masuk', [
                            'act' => url('/terminal/form-tambah-kendaraan-masuk'),
                            'sid' => '',
                            'return' => $returnUrl,
                        ])
                    @else
                        @include('terminal.partials.form_keluar', [
                            'act' => url('/terminal/form-tambah-kendaraan-keluar'),
                            'sid' => '',
                            'return' => $returnUrl,
                        ])
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
