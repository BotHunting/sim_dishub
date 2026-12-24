@extends('layouts.admin', ['activeMenu' => 'terminal-armada', 'breadcrumb' => 'Armada Masuk & Keluar'])

@section('title', 'Armada Masuk & Keluar')

@section('content')
@php $isKeluar = $tab_aktif === 'keluar'; @endphp
<div class="container-fluid">
    @if(session('flash_success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('flash_error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-box-arrow-in-down fs-5"></i></div>
                <div><div class="fs-4 fw-bold">{{ $stat['masuk'] }}</div><div class="text-muted small">Armada Masuk Bulan Ini</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-box-arrow-up fs-5"></i></div>
                <div><div class="fs-4 fw-bold">{{ $stat['keluar'] }}</div><div class="text-muted small">Armada Keluar Bulan Ini</div></div>
            </div></div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-cash-coin fs-5"></i></div>
                <div><div class="fs-4 fw-bold">Rp {{ number_format($stat['retribusi'], 0, ',', '.') }}</div><div class="text-muted small">Retribusi Bulan Ini</div></div>
            </div></div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Form input cepat -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="tabArmada" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $isKeluar ? '' : 'active' }}" data-bs-toggle="tab" data-bs-target="#paneMasuk" type="button" role="tab">
                                <i class="bi bi-box-arrow-in-down me-1 text-success"></i>Kendaraan Masuk
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $isKeluar ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#paneKeluar" type="button" role="tab">
                                <i class="bi bi-box-arrow-up me-1 text-warning"></i>Kendaraan Keluar
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade {{ $isKeluar ? '' : 'show active' }}" id="paneMasuk" role="tabpanel">
                            @include('terminal.partials.form_masuk', [
                                'act' => url('/terminal/tambah-kendaraan'),
                                'sid' => '_mk',
                                'return' => $returnUrl,
                            ])
                        </div>
                        <div class="tab-pane fade {{ $isKeluar ? 'show active' : '' }}" id="paneKeluar" role="tabpanel">
                            @include('terminal.partials.form_keluar', [
                                'act' => url('/terminal/tambah-kendaraan'),
                                'sid' => '_kl',
                                'return' => $returnUrl,
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat 5 input terakhir hari ini -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>5 Input Terakhir Hari Ini</h6>
                    <a href="{{ $returnUrl }}" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Semua Data</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Waktu</th><th>Jenis</th><th>Kendaraan</th><th>Tujuan/Terminal</th></tr>
                            </thead>
                            <tbody>
                            @forelse($riwayat as $row)
                                <tr>
                                    <td class="text-nowrap">{{ \Carbon\Carbon::parse($row->waktu)->format('H:i') }}</td>
                                    <td><span class="badge bg-{{ $row->jenis === 'Masuk' ? 'success' : 'warning text-dark' }}">{{ $row->jenis }}</span></td>
                                    <td class="fw-semibold">{{ $row->nomor_kendaraan }}
                                        @if(!empty($row->jenis_angkutan))<span class="badge bg-info text-dark">{{ $row->jenis_angkutan }}</span>@endif
                                        <div class="text-muted small">{{ $row->trayek }} · {{ (int) $row->penumpang }} org</div></td>
                                    <td>{{ $row->terminal }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada input hari ini.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
