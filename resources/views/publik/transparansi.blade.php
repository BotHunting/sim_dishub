@extends('layouts.public')

@section('title', 'Transparansi Data - SIM ' . $instansi->nama_singkat . '')
@section('meta_description', 'Pusat data terbuka (Open Data) ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Transparansi Data</h1>
                        <p class="mb-0">Pusat data terbuka (Open Data) {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} — seluruh angka diperbarui real-time dari database.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik per Bidang -->
    <section class="section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Kepegawaian per Bidang</h2>
            <p>Distribusi aparatur {{ $instansi->nama_singkat }}</p>
        </div>
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Total Pegawai</h5>
                            <p class="display-6 fw-bold text-primary mb-0">{{ $total_pegawai }}</p>
                            <small class="text-muted"> Aparatur {{ $instansi->nama_singkat }} tercatat</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light"><tr><th>Bidang</th><th class="text-end">Jumlah Pegawai</th></tr></thead>
                            <tbody>
                                @forelse($per_bidang as $b)
                                    <tr><td>{{ $b->bidang }}</td><td class="text-end">{{ (int) $b->total }}</td></tr>
                                @empty
                                    <tr><td colspan="2" class="text-center text-muted">Belum ada data pegawai.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Layanan per Modul -->
    <section class="section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Statistik Layanan</h2>
            <p>Akumulasi data operasional seluruh modul</p>
        </div>
        <div class="container">
            <div class="row gy-4">
                @foreach($stat_modul as $label => $nilai)
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="card shadow-sm text-center h-100">
                            <div class="card-body">
                                <div class="fs-3 fw-bold">{{ $nilai }}</div>
                                <small class="text-muted">{{ $label }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Statistik PKB -->
    <section class="section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Rekomendasi PKB</h2>
            <p>Total pengajuan per layanan</p>
        </div>
        <div class="container">
            <div class="row gy-4">
                @foreach($pkb as $label => $nilai)
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="card shadow-sm text-center h-100">
                            <div class="card-body">
                                <div class="fs-3 fw-bold">{{ $nilai }}</div>
                                <small class="text-muted">{{ $label }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="col-lg-2 col-md-4 col-6 d-flex">
                    <a href="{{ url('/pkb') }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center">
                        <i class="bi bi-search"></i>&nbsp;Cek Status Berkas
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Lokasi Parkir Resmi -->
    <section class="section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Lokasi Parkir Resmi</h2>
            <p>Titik parkir resmi di bawah pengelolaan {{ $instansi->nama_singkat }} — waspada pungli</p>
        </div>
        <div class="container">
            <div class="row gy-4">
                @forelse($lokasi_parkir as $lp)
                    <div class="col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $lp->lokasi }}</h5>
                                <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> {{ $lp->alamat }}</p>
                                <p class="small mb-0">{{ $lp->keterangan }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-info">Data lokasi parkir segera diperbarui.</div></div>
                @endforelse
            </div>
            <p class="text-muted small mt-3">
                <i class="bi bi-info-circle"></i> Rata-rata retribusi terminal tercatat <strong>Rp {{ number_format($avg_retribusi, 0, ',', '.') }}</strong> per kendaraan.
                Tarif resmi dapat diverifikasi di masing-masing modul layanan.
            </p>
        </div>
    </section>
@endsection
