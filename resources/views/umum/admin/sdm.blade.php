@extends('layouts.admin', ['activeMenu' => 'tu-laporan', 'breadcrumb' => 'Laporan SDM'])

@section('title', 'Laporan SDM')

@section('content')
@php $totalPegawai = array_sum($data); @endphp
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-people me-2"></i>Laporan SDM</h5>
                <span class="badge bg-primary">{{ $totalPegawai }} Pegawai</span>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <div class="btn-group btn-group-sm">
                    @foreach (['nama_jabatan' => 'Jabatan', 'seksi' => 'Seksi', 'bidang' => 'Bidang'] as $s => $label)
                        <a href="{{ url('/umum/admin/sdm?sort=' . $s) }}" class="btn btn-{{ $sortBy === $s ? 'primary' : 'outline-primary' }}">{{ $label }}</a>
                    @endforeach
                </div>
                <a href="{{ url('/umum/admin/laporan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
        </div>
        <div class="card-body">
            @if ($data)
                <div style="position:relative;height:320px" class="mb-4">
                    <canvas id="pegawaiChart"></canvas>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:5%">No</th>
                                <th>{{ $sortLabel }}</th>
                                <th>Jumlah Pegawai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $k => $v)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $k }}</td>
                                    <td><span class="badge bg-primary rounded-pill">{{ $v }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-muted py-4 mb-0">Tidak ada data.</p>
            @endif
        </div>
    </div>
</div>
@if ($data)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('pegawaiChart'), {
    type: 'bar',
    data: {
        labels: @json(array_keys($data)),
        datasets: [{
            label: 'Jumlah Pegawai',
            data: @json(array_values($data)),
            backgroundColor: 'rgba(13,110,253,.55)',
            borderColor: 'rgba(13,110,253,1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
@endpush
@endif
@endsection
