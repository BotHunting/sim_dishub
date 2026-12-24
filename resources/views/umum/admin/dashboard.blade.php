@extends('layouts.admin', ['activeMenu' => 'tu', 'breadcrumb' => 'Dashboard Tata Usaha'])

@section('title', 'Dashboard Tata Usaha')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Dashboard Tata Usaha</h1>
            <p class="text-muted mb-0">Command Center administrasi — pelayanan, persuratan, kepegawaian, aset, dan laporan.</p>
        </div>
    </div>

    <!-- Kartu Statistik (klik untuk filter) -->
    <div class="row g-3 mb-4">
        @foreach ($stats_cards as $sc)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ url($sc['url']) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-{{ $sc['color'] }}">
                        <div class="card-body text-center py-3">
                            <i class="bi {{ $sc['icon'] }} fs-4 text-{{ $sc['color'] }}"></i>
                            <h4 class="mb-0 mt-1">{{ $sc['value'] }}</h4>
                            <small class="text-muted">{{ $sc['label'] }}</small>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Menu Singkat -->
    <div class="row g-3 mb-4">
        @foreach (array_slice($menus, 0, 4) as $m)
            <div class="col-md-3">
                <a href="{{ url($m[3]) }}" class="btn btn-outline-primary w-100 py-2"><i class="bi {{ $m[2] }} me-1"></i> {{ $m[0] }}</a>
            </div>
        @endforeach
    </div>

    <!-- Kartu Modul -->
    <div class="row g-3">
        @foreach ($menus as $m)
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi {{ $m[2] }} fs-1 text-primary mb-3"></i>
                        <h6 class="card-title">{{ $m[0] }}</h6>
                        <p class="card-text text-muted small">{{ $m[1] }}</p>
                        <a href="{{ url($m[3]) }}" class="btn btn-sm btn-primary">Kelola</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
